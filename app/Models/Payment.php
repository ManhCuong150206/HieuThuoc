<?php

namespace App\Models;

use Carbon\CarbonImmutable;
use DateTimeInterface;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    public const QR_EXPIRY_MINUTES = 15;

    public $timestamps = false;

    protected $dateFormat = 'Y-m-d';

    protected $fillable = ['order_id', 'method', 'amount', 'status', 'created_at', 'paid_at', 'payment_code', 'expires_at', 'sepay_transaction_id'];

    protected function casts(): array
    {
        return ['amount' => 'integer', 'created_at' => 'date', 'paid_at' => 'date'];
    }

    protected function expiresAt(): Attribute
    {
        return Attribute::make(
            get: fn (?string $value) => $value === null ? null : CarbonImmutable::parse($value),
            set: fn (DateTimeInterface|string|null $value) => $value === null
                ? null
                : CarbonImmutable::parse($value)->setTimezone(config('app.timezone'))->toDateTimeString(),
        );
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }
}
