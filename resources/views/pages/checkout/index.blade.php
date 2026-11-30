@extends('layouts.app')
@section('title', 'Thanh toán')
@section('content')
<div class="site-container checkout-page">
    <header class="checkout-page-heading" data-enter>
        <x-breadcrumb :items="[['label' => 'Giỏ hàng', 'href' => route('cart.index')], ['label' => 'Thanh toán']]" />
        <h1>Thanh toán</h1>
    </header>
    <form method="POST" action="{{ route('checkout.store') }}" class="checkout-layout" data-checkout data-subtotal="{{ $subtotal }}" data-shipping="{{ $shippingFee }}"
        @if ($voucherQuote) data-voucher-quote="{{ json_encode($voucherQuote) }}" @endif>
        @csrf
        <input type="hidden" name="checkout_token" value="{{ $checkoutToken }}">
        <div class="checkout-card">
            <section class="checkout-section" id="thong-tin-giao-hang" aria-labelledby="shipping-title">
                <h2 id="shipping-title">Thông tin giao hàng</h2>
                <div class="field-pair">
                    <x-input id="recipient-name" name="recipient_name" label="Họ và tên người nhận" :value="old('recipient_name', $profile->full_name)" autocomplete="name" required :show-error="true" />
                    <x-input id="recipient-phone" name="recipient_phone" label="Số điện thoại" type="tel" :value="old('recipient_phone', $profile->phone)" autocomplete="tel" required :show-error="true" />
                </div>
                <x-input id="shipping-address" name="shipping_address" label="Địa chỉ giao hàng đầy đủ" :value="old('shipping_address', $profile->address)" placeholder="Số nhà, đường, phường/xã, tỉnh/thành phố" autocomplete="street-address" required :show-error="true" />
            </section>
            <section class="checkout-section" aria-labelledby="payments-title">
                <h2 id="payments-title">Phương thức thanh toán</h2>
                <div class="payment-options" role="radiogroup" aria-labelledby="payments-title">
                    <label class="payment-option">
                        <input type="radio" name="payment_method" value="COD" @checked(!$qrAvailable || old('payment_method', 'COD') !== 'QR') required>
                        <span><strong>Thanh toán tiền mặt</strong><small>Đơn và thanh toán được tự xác nhận thành công sau khi đặt hàng.</small></span>
                    </label>
                    <label @class(['payment-option', 'payment-unavailable' => !$qrAvailable])>
                        <input type="radio" name="payment_method" value="QR" @disabled(!$qrAvailable) @checked($qrAvailable && old('payment_method') === 'QR')>
                        <span><strong>Thanh toán mã QR</strong><small>{{ $qrAvailable ? 'Quét VietQR để chuyển khoản trong vòng 15 phút.' : 'Hiện chưa khả dụng.' }}</small></span>
                    </label>
                </div>
            </section>
        </div>
        <aside class="checkout-card checkout-order" aria-labelledby="checkout-order-title">
            <div class="checkout-order-head">
                <div>
                    <h2 id="checkout-order-title">Tóm tắt đơn hàng</h2>
                    <p class="checkout-note">{{ $items->sum('quantity') }} sản phẩm</p>
                </div>
                <a class="text-action" href="{{ route('cart.index') }}">Sửa giỏ hàng</a>
            </div>
            <ul class="checkout-order-items" aria-label="Sản phẩm trong đơn">
                @foreach ($items as $item)
                    <li class="checkout-order-item">
                        <div class="checkout-product-image">
                            <x-product-image :product="$item->product" fallback="Chưa có ảnh" width="52" height="52" />
                        </div>
                        <div>
                            <p class="checkout-product-name">{{ $item->product->name }}</p>
                            <p class="checkout-note">Số lượng {{ $item->quantity }}</p>
                        </div>
                        <x-sale-price :price="$item->subtotal()" :regular-price="$item->regularSubtotal()" />
                    </li>
                @endforeach
            </ul>
            @php
                $selectedPromotion = old('promotion_id');
                $promotionDiscount = is_numeric($selectedPromotion) ? ($promotionDiscounts[(int) $selectedPromotion] ?? 0) : 0;
                $selectedDiscount = $voucherQuote['discount_amount'] ?? $promotionDiscount;
                $quotedShipping = $voucherQuote['shipping_fee'] ?? $shippingFee;
            @endphp
            <div class="checkout-order-pricing">
                <x-order-voucher :value="$voucherCode" :context="$checkoutToken" />
                @if ($promotions->isNotEmpty())
                    <div class="ui-field">
                        <label for="promotion">Ưu đãi cho cả đơn</label>
                        <select id="promotion" name="promotion_id" data-promotion @disabled($voucherQuote !== null)>
                            <option value="" data-amount="0">Không áp dụng</option>
                            @foreach ($promotions as $promotion)
                                <option value="{{ $promotion->id }}" data-amount="{{ $promotionDiscounts[$promotion->id] }}" @selected(is_numeric($selectedPromotion) && (int) $selectedPromotion === $promotion->id)>{{ $promotion->name }} — giảm {{ $promotion->discount_percent }}%</option>
                            @endforeach
                        </select>
                    </div>
                @endif
                <dl class="summary-list">
                    <div><dt>Tạm tính</dt><dd data-checkout-subtotal>{{ number_format($subtotal, 0, ',', '.') }}đ</dd></div>
                    @if ($productSavings > 0)
                        <div class="checkout-note"><dt>Đã giảm trên sản phẩm</dt><dd>{{ number_format($productSavings, 0, ',', '.') }}đ</dd></div>
                    @endif
                    <div><dt>Phí vận chuyển</dt><dd data-checkout-shipping>{{ ($voucherQuote['shipping_discount'] ?? 0) > 0 ? 'Miễn phí' : number_format($quotedShipping, 0, ',', '.').'đ' }}</dd></div>
                    <div @if ($selectedDiscount === 0) hidden @endif data-checkout-discount>
                        <dt data-checkout-discount-label>{{ $voucherQuote ? 'Giảm giá voucher' : 'Giảm thêm cho đơn' }}</dt>
                        <dd data-discount>−{{ number_format($selectedDiscount, 0, ',', '.') }}đ</dd>
                    </div>
                </dl>
            </div>
            <div class="checkout-order-footer">
                <dl class="summary-total"><dt>Tổng thanh toán</dt><dd data-total>{{ number_format($subtotal - $selectedDiscount + $quotedShipping, 0, ',', '.') }}đ</dd></dl>
                <label class="check-label checkout-note">
                    <input type="checkbox" name="terms" value="1" required @checked(old('terms'))>
                    <span>Tôi đồng ý với điều khoản mua hàng và chính sách bảo mật.</span>
                </label>
                <p class="auth-field-error" role="alert" tabindex="-1" data-checkout-errors hidden></p>
                <x-button type="submit" class="full-width" data-place-order>Xác nhận đặt hàng</x-button>
                <p class="checkout-note">Ưu đãi, giá và tồn kho được kiểm tra lại khi xác nhận.</p>
            </div>
        </aside>
    </form>
</div>
@endsection
