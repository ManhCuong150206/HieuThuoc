<?php

namespace App\Services;

use App\Models\Promotion;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Validation\ValidationException;

class VoucherService
{
    public function quote(?string $code, int $subtotal, int $shippingFee): array
    {
        $promotion = $code === null ? null : $this->resolve($code, $subtotal);
        $discounts = $promotion?->orderDiscounts($subtotal, $shippingFee) ?? ['discount_amount' => 0, 'shipping_discount' => 0];

        return [
            'code' => $promotion?->code,
            'subtotal' => $subtotal,
            'shipping_fee' => $shippingFee - $discounts['shipping_discount'],
            ...$discounts,
        ];
    }

    public function options(?int $subtotal): array
    {
        return $this->availableVouchers()
            ->whereNotNull('code')
            ->where(fn (Builder $query) => $query->whereNull('usage_limit')->orWhereColumn('uses_count', '<', 'usage_limit'))
            ->when($subtotal !== null, fn (Builder $query) => $query->where(
                fn (Builder $query) => $query->whereNull('minimum_subtotal')->orWhere('minimum_subtotal', '<=', $subtotal)
            ))
            ->orderBy('code')
            ->get(['code', 'discount_type', 'discount_percent', 'minimum_subtotal'])
            ->map(fn (Promotion $voucher) => [
                'code' => $voucher->code,
                'label' => $voucher->discount_type === Promotion::TYPE_FREE_SHIPPING
                    ? 'Miễn phí giao hàng' : 'Giảm '.$voucher->discount_percent.'%',
                'minimum_subtotal' => $voucher->minimum_subtotal,
            ])->all();
    }

    public function resolve(string $code, int $subtotal, bool $lock = false): Promotion
    {
        $promotion = $this->availableVouchers()
            ->where('code', strtoupper($code))
            ->when($lock, fn ($query) => $query->lockForUpdate())->first();

        if (! $promotion) {
            throw ValidationException::withMessages(['voucher_code' => 'Mã giảm giá không hợp lệ hoặc không còn hiệu lực.']);
        }
        if ($promotion->usage_limit !== null && $promotion->uses_count >= $promotion->usage_limit) {
            throw ValidationException::withMessages(['voucher_code' => 'Mã giảm giá đã hết lượt sử dụng.']);
        }
        if ($subtotal < ($promotion->minimum_subtotal ?? 0)) {
            $minimum = number_format($promotion->minimum_subtotal, 0, ',', '.');

            throw ValidationException::withMessages(['voucher_code' => "Mã này áp dụng cho đơn từ {$minimum}đ."]);
        }

        return $promotion;
    }

    private function availableVouchers(): Builder
    {
        return Promotion::availableAtCheckout()->where('applies_to_all_products', true);
    }
}
