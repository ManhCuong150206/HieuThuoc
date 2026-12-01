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
    private const RECONCILIATION_MINUTES = 2;

    public function __construct(private SePayClient $sepay, private OrderService $orders) {}

    public function check(Payment $payment): Payment
    {
        if ($payment->status !== 'PENDING') {
            return $payment;
        }

        $key = 'sepay:payment:'.$payment->payment_code;

        return Cache::lock($key.':poll', 10)->get(fn () => $this->poll($payment->refresh(), $key))
            ?: $payment->refresh();
    }

    private function poll(Payment $payment, string $key): Payment
    {
        if ($payment->status !== 'PENDING') {
            return $payment;
        }

        $expiresAt = $payment->expires_at;
        $expired = $expiresAt->lessThanOrEqualTo(now());
        if ($expired) {
            $key .= ':reconcile';
        }
        if (Cache::has($key.':recent')) {
            return $payment;
        }

        $cursor = Cache::get($key.':cursor', ['since_id' => null, 'page' => 1, 'last_id' => null]);
        $from = $expiresAt->subMinutes(Payment::QR_EXPIRY_MINUTES);
        $result = $this->sepay->transactions(
            $payment->payment_code, $payment->amount, $from->startOfMinute(), $expiresAt, $cursor['since_id'], $cursor['page'],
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

            if ($result['has_more']) {
                $cursor['page']++;
                Cache::put($key.':cursor', $cursor, $expired ? 300 : $expiresAt);
            } elseif ($expired) {
                // Re-scan the payment window while waiting for newly visible transfers.
                Cache::forget($key.':cursor');
                if ($expiresAt->addMinutes(self::RECONCILIATION_MINUTES)->lessThanOrEqualTo(now())) {
                    return $this->orders->resolveQrPayment($payment);
                }
            } else {
                // The provider's cursor advances only after the entire search has been read.
                $cursor = ['since_id' => $cursor['last_id'] ?? $cursor['since_id'], 'page' => 1, 'last_id' => null];
                Cache::put($key.':cursor', $cursor, $expiresAt);
            }
        }

        Cache::put($key.':recent', 'PENDING', 3);

        return $payment->refresh();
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

        // A transfer can be reported at the start of its minute with seconds set to zero.
        return $transactionAt !== false
            && ($transactionAt >= $from || $transactionAt == $from->startOfMinute())
            && $transactionAt < $payment->expires_at;
    }
}
