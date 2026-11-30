<?php

namespace App\Services;

use App\Models\Payment;
use Carbon\CarbonImmutable;
use DateTimeImmutable;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class QrPaymentService
{
    public function __construct(private SePayClient $sepay, private OrderService $orders) {}

    public function expireIfDue(Payment $payment): Payment
    {
        return $payment->status === 'PENDING' && $payment->expires_at->lessThanOrEqualTo(now())
            ? $this->orders->resolveQrPayment($payment)
            : $payment;
    }

    public function check(Payment $payment): Payment
    {
        $payment = $this->expireIfDue($payment);
        if ($payment->status !== 'PENDING') {
            return $payment;
        }

        $key = 'sepay:payment:'.$payment->payment_code;

        return Cache::lock($key.':poll', 10)->get(fn () => $this->poll($payment->refresh(), $key))
            ?: $this->expireIfDue($payment->refresh());
    }

    private function poll(Payment $payment, string $key): Payment
    {
        $payment = $this->expireIfDue($payment);
        if ($payment->status !== 'PENDING' || Cache::has($key.':recent')) {
            return $payment;
        }

        $cursor = Cache::get($key.':cursor', ['since_id' => null, 'page' => 1, 'last_id' => null]);
        $expiresAt = $payment->expires_at;
        $from = $expiresAt->subMinutes(Payment::QR_EXPIRY_MINUTES);
        $result = $this->sepay->transactions(
            $payment->payment_code, $payment->amount, $from, $expiresAt, $cursor['since_id'], $cursor['page'],
        );

        if ($result !== null) {
            foreach ($result['transactions'] as $transaction) {
                $id = $transaction['id'] ?? null;
                if (! is_string($id) || ! Str::isUuid($id)) {
                    continue;
                }
                $cursor['last_id'] = $id;
                if (! $this->matches($transaction, $payment, $from)) {
                    continue;
                }

                try {
                    $payment = $this->orders->resolveQrPayment($payment, strtolower($id));
                } catch (UniqueConstraintViolationException $exception) {
                    if (! Payment::where('sepay_transaction_id', strtolower($id))->exists()) {
                        throw $exception;
                    }

                    continue;
                }
                if ($payment->status !== 'PENDING') {
                    return $payment;
                }
            }

            // The provider's cursor advances only after the entire search has been read.
            if ($result['has_more']) {
                $cursor['page']++;
            } else {
                $cursor = ['since_id' => $cursor['last_id'] ?? $cursor['since_id'], 'page' => 1, 'last_id' => null];
            }
            Cache::put($key.':cursor', $cursor, $expiresAt);
        }

        Cache::put($key.':recent', 'PENDING', 3);

        return $this->expireIfDue($payment->refresh());
    }

    private function matches(array $transaction, Payment $payment, CarbonImmutable $from): bool
    {
        $amount = $transaction['amount_in'] ?? null;
        $content = $transaction['transaction_content'] ?? null;
        $date = $transaction['transaction_date'] ?? null;
        if (($transaction['transfer_type'] ?? null) !== 'in'
            || ($transaction['account_number'] ?? null) !== (string) config('services.sepay.account_number')
            || ! is_int($amount) || $amount < $payment->amount
            || ! is_string($content) || stripos($content, $payment->payment_code) === false
            || ! is_string($date)) {
            return false;
        }

        $transactionAt = DateTimeImmutable::createFromFormat(DATE_ATOM, $date);

        return $transactionAt !== false && $transactionAt >= $from && $transactionAt < $payment->expires_at;
    }
}
