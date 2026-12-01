<?php

namespace App\Services;

use App\Models\Account;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Promotion;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class OrderService
{
    public const SHIPPING_FEE = 25000;

    public const STATUS_LABELS = [
        'PENDING' => 'Chờ xác nhận', 'CONFIRMED' => 'Đã xác nhận',
        'PROCESSING' => 'Đang xử lý', 'SHIPPING' => 'Đang giao',
        'DELIVERED' => 'Đã giao', 'COMPLETED' => 'Hoàn thành', 'CANCELLED' => 'Đã hủy',
    ];

    public const ADMIN_TRANSITIONS = [
        'PENDING' => ['CONFIRMED', 'CANCELLED'],
        'CONFIRMED' => ['SHIPPING', 'CANCELLED'],
        'PROCESSING' => ['SHIPPING', 'CANCELLED'],
        'SHIPPING' => ['COMPLETED'],
        'DELIVERED' => ['COMPLETED'],
    ];

    private const CUSTOMER_TRANSITIONS = [
        'PENDING' => ['CANCELLED'],
        'CONFIRMED' => ['CANCELLED'],
        'PROCESSING' => ['CANCELLED'],
        'SHIPPING' => ['DELIVERED'],
    ];

    public function __construct(
        private CartService $cart,
        private VoucherService $vouchers,
        private SePayClient $sepay,
        private OrderMailService $orderMail,
    ) {}

    public function place(Account $account, array $data, string $token, array $itemIds): Order
    {
        return DB::transaction(function () use ($account, $data, $token, $itemIds): Order {
            $profile = $this->cart->profile($account, true);
            $code = 'AT'.strtoupper(substr(hash('sha256', $token), 0, 24));
            $existing = $profile->orders()->where('order_code', $code)->first();
            if ($existing) {
                return $existing;
            }
            $method = $data['payment_method'];
            $isQr = $method === 'QR';
            if ($isQr && ! $this->sepay->configured()) {
                throw ValidationException::withMessages(['payment_method' => 'Thanh toán QR hiện chưa khả dụng. Vui lòng chọn tiền mặt.']);
            }

            $items = $profile->cartItems()->whereKey($itemIds)->orderBy('product_id')->lockForUpdate()->get();
            if ($items->isEmpty() || $items->count() !== count($itemIds)) {
                throw ValidationException::withMessages(['cart' => 'Sản phẩm đã chọn thay đổi. Vui lòng kiểm tra lại giỏ hàng.']);
            }
            $products = Product::whereIn('id', $items->pluck('product_id'))->orderBy('id')
                ->lockForUpdate()->get()->keyBy('id');
            $percentages = Promotion::productOffers()->whereIntegerInRaw('product_promotion.product_id', $products->modelKeys())
                ->orderBy('promotions.id')->orderBy('product_promotion.product_id')->lockForUpdate()
                ->get(['product_promotion.product_id', 'promotions.discount_percent'])
                ->groupBy('product_id')->map->max('discount_percent');
            $unitPrices = [];
            $subtotal = 0;
            foreach ($items as $item) {
                $product = $products->get($item->product_id);
                if (! $product) {
                    throw ValidationException::withMessages(['cart' => 'Có sản phẩm không còn tồn tại.']);
                }
                $this->cart->ensureAvailable($product, $item->quantity);
                $price = Product::discountedUnitPrice($product->regularUnitPrice(), (int) $percentages->get($product->id));
                $unitPrices[$product->id] = $price;
                $subtotal += $price * $item->quantity;
            }
            if ($subtotal > 2000000000 - self::SHIPPING_FEE) {
                throw ValidationException::withMessages(['cart' => 'Giá trị đơn hàng vượt giới hạn cho phép.']);
            }
            $promotion = null;
            $discount = 0;
            $shippingFee = self::SHIPPING_FEE;
            $voucherCode = null;
            if (isset($data['voucher_code'])) {
                $promotion = $this->vouchers->resolve($data['voucher_code'], $subtotal, lock: true);
                $discounts = $promotion->orderDiscounts($subtotal, $shippingFee);
                $discount = $discounts['discount_amount'];
                $shippingFee -= $discounts['shipping_discount'];
                $voucherCode = $promotion->code;
                $promotion->increment('uses_count');
            } elseif (! empty($data['promotion_id'])) {
                $promotion = Promotion::availableAtCheckout()->whereNull('code')->whereKey($data['promotion_id'])
                    ->lockForUpdate()->first();
                if (! $promotion) {
                    throw ValidationException::withMessages(['promotion_id' => 'Ưu đãi không còn hiệu lực.']);
                }
                if ($promotion->applies_to_all_products) {
                    $discount = $promotion->discountForSubtotal($subtotal);
                } elseif (! $promotion->products()->whereIntegerInRaw('products.id', $products->modelKeys())
                    ->lockForUpdate()->first(['products.id'])) {
                    throw ValidationException::withMessages(['promotion_id' => 'Ưu đãi không áp dụng cho các sản phẩm đã chọn.']);
                }
            }
            $total = $subtotal - $discount + $shippingFee;
            if ($isQr && $total <= 0) {
                throw ValidationException::withMessages(['payment_method' => 'Vui lòng chọn tiền mặt cho đơn có tổng thanh toán 0đ.']);
            }
            $order = $profile->orders()->create([
                'order_code' => $code, 'recipient_name' => $data['recipient_name'],
                'recipient_phone' => $data['recipient_phone'], 'shipping_address' => $data['shipping_address'],
                'subtotal' => $subtotal, 'promotion_id' => $promotion?->id, 'discount_amount' => $discount,
                'voucher_code' => $voucherCode, 'shipping_fee' => $shippingFee, 'total_amount' => $total,
                'payment_method' => $method, 'status' => 'PENDING', 'created_at' => today(),
            ]);
            foreach ($items as $item) {
                $product = $products[$item->product_id];
                $order->items()->create([
                    'product_id' => $product->id, 'product_name' => $product->name,
                    'unit_price' => $unitPrices[$product->id], 'quantity' => $item->quantity,
                ]);
                $product->decrement('quantity', $item->quantity);
            }
            $payment = ['method' => $method, 'amount' => $order->total_amount, 'created_at' => today()];
            $order->payments()->create($payment + ($isQr ? [
                'status' => 'PENDING',
                'payment_code' => 'Q'.strtoupper(Str::random(2).str_pad(base_convert((string) $order->id, 10, 36), 7, '0', STR_PAD_LEFT)),
                'expires_at' => now()->addMinutes(Payment::QR_EXPIRY_MINUTES),
            ] : ['status' => 'SUCCESS', 'paid_at' => today()]));
            $profile->cartItems()->whereKey($itemIds)->delete();

            return $order;
        }, 3);
    }

    public static function availableTransitions(Order $order, bool $customer = false): array
    {
        $transitions = $customer ? self::CUSTOMER_TRANSITIONS : self::ADMIN_TRANSITIONS;
        $next = $transitions[$order->status] ?? [];

        if ($order->payment_method !== 'QR') {
            return $next;
        }

        return $order->status === 'PENDING'
            ? ['CANCELLED']
            : array_values(array_diff($next, ['CANCELLED']));
    }

    public function transition(Order $order, string $status, bool $customer = false): void
    {
        DB::transaction(function () use ($order, $status, $customer): void {
            $order = Order::lockForUpdate()->findOrFail($order->id);
            if (($status === 'CANCELLED' && $order->status === 'CANCELLED')
                || ($customer && $status === 'DELIVERED' && in_array($order->status, ['DELIVERED', 'COMPLETED'], true))) {
                return;
            }
            if (! in_array($status, self::availableTransitions($order, $customer), true)) {
                throw ValidationException::withMessages(['order' => 'Không thể thay đổi trạng thái đơn hàng ở bước này.']);
            }
            if ($status === 'CANCELLED') {
                $this->cancel($order, 'FAILED');
                if (! $customer) {
                    $order->getConnection()->afterCommit(fn () => $this->orderMail->send($order, 'CANCELLED'));
                }

                return;
            }
            $order->update(['status' => $status]);
        }, 3);
    }

    public function resolveQrPayment(Payment $payment, ?string $transactionId = null): Payment
    {
        return DB::transaction(function () use ($payment, $transactionId): Payment {
            $order = Order::lockForUpdate()->findOrFail($payment->order_id);
            $payment = $order->payments()->lockForUpdate()->findOrFail($payment->id);
            if ($payment->status !== 'PENDING') {
                return $payment;
            }

            if ($transactionId === null && $payment->expires_at->lessThanOrEqualTo(now())) {
                $this->cancel($order, 'EXPIRED');

                return $payment->refresh();
            }

            if ($transactionId !== null) {
                $payment->update([
                    'status' => 'SUCCESS',
                    'paid_at' => today(),
                    'sepay_transaction_id' => $transactionId,
                ]);
                $order->update(['status' => 'CONFIRMED']);
            }

            return $payment;
        }, 3);
    }

    private function cancel(Order $order, string $paymentStatus): void
    {
        foreach ($order->items()->orderBy('product_id')->get() as $item) {
            Product::whereKey($item->product_id)->lockForUpdate()->firstOrFail()->increment('quantity', $item->quantity);
        }
        if ($order->payment_method === 'QR' && $order->voucher_code !== null) {
            Promotion::whereKey($order->promotion_id)->where('uses_count', '>', 0)->decrement('uses_count');
        }
        $order->payments()->update(['status' => $paymentStatus, 'paid_at' => null]);
        $order->update(['status' => 'CANCELLED']);
    }

    public function reorder(Account $account, Order $order): void
    {
        DB::transaction(function () use ($account, $order): void {
            $profile = $this->cart->profile($account, true);
            foreach ($order->items()->orderBy('product_id')->get() as $item) {
                $this->cart->add($account, $item->product_id, $item->quantity);
            }
        }, 3);
    }
}
