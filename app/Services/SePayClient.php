<?php

namespace App\Services;

use Carbon\CarbonImmutable;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class SePayClient
{
    private const TRANSACTIONS_URL = 'https://userapi.sepay.vn/v2/transactions';

    public function configured(): bool
    {
        return filled(config('services.sepay.token'))
            && filled(config('services.sepay.account_number'))
            && filled(config('services.sepay.bank_code'));
    }

    public function qrUrl(string $code, int $amount): ?string
    {
        if (! $this->configured()) {
            return null;
        }

        return 'https://vietqr.app/img?'.http_build_query([
            'acc' => config('services.sepay.account_number'),
            'bank' => config('services.sepay.bank_code'),
            'amount' => $amount,
            'des' => $code,
            'template' => 'qronly',
        ], '', '&', PHP_QUERY_RFC3986);
    }

    public function transactions(
        string $code,
        int $amount,
        CarbonImmutable $from,
        CarbonImmutable $expiresAt,
        ?string $sinceId,
        int $page,
    ): ?array {
        if (! $this->configured() || ! $this->reserveRequest()) {
            return null;
        }

        $query = [
            'q' => $code,
            'transfer_type' => 'in',
            'amount_in_min' => $amount,
            'transaction_date_from' => $from->setTimezone('Asia/Ho_Chi_Minh')->toDateTimeString(),
            'transaction_date_to' => $expiresAt->setTimezone('Asia/Ho_Chi_Minh')->toDateTimeString(),
            'transaction_date_sort' => 'asc',
            'timestamp_format' => 'iso8601',
            'per_page' => 100,
            'page' => $page,
        ];
        if ($sinceId !== null) {
            $query['since_id'] = $sinceId;
        }

        try {
            $response = Http::acceptJson()->withToken(config('services.sepay.token'))
                ->connectTimeout(2)->timeout(3)->withoutRedirecting()
                ->get(self::TRANSACTIONS_URL, $query);
        } catch (ConnectionException) {
            return null;
        }

        if ($response->status() === 429) {
            Cache::put('sepay:retry-after', true, max(1, (int) ($response->header('Retry-After') ?: 4)));
        }
        if (! $response->ok() || $response->json('status') !== 'success') {
            return null;
        }

        $transactions = $response->json('data');
        $hasMore = $response->json('meta.pagination.has_more');

        return is_array($transactions) && is_bool($hasMore)
            ? ['transactions' => $transactions, 'has_more' => $hasMore]
            : null;
    }

    private function reserveRequest(): bool
    {
        return Cache::lock('sepay:rate-limit', 2)->get(function (): bool {
            if (Cache::has('sepay:retry-after')) {
                return false;
            }

            $now = now()->getTimestampMs();
            $recent = array_values(array_filter(
                Cache::get('sepay:request-times', []),
                fn (int $time) => $time > $now - 1000,
            ));
            if (count($recent) >= 3) {
                return false;
            }

            Cache::put('sepay:request-times', [...$recent, $now], 2);

            return true;
        });
    }
}
