@extends('layouts.app')
@section('title', 'Thanh toán mã QR')
@section('content')
@php($pending = $payment->status === 'PENDING')
<div class="site-container confirmation-area qr-payment-page"
     @if ($pending)
         data-qr-payment data-status-url="{{ route('checkout.qr.status', $order) }}"
         data-remaining-ms="{{ $remainingMs }}" data-csrf="{{ csrf_token() }}"
     @endif>
    <header class="confirmation-card" data-enter>
        <div>
            <h1>Thanh toán mã QR</h1>
            <p class="confirmation-code">Mã đơn hàng <strong>{{ $order->order_code }}</strong></p>
        </div>
    </header>
    <section class="checkout-panel qr-payment-panel" aria-label="Thông tin chuyển khoản">
        @if ($pending && $remainingMs > 0)
            <div class="qr-payment-details" data-qr-details>
                <div class="qr-payment-image">
                    @if ($qrUrl)
                        <img src="{{ $qrUrl }}" width="240" height="240" alt="Mã VietQR chuyển khoản cho đơn hàng" referrerpolicy="no-referrer" data-qr-image>
                        <p class="checkout-note" data-qr-image-error hidden>Không tải được ảnh QR. Hãy tải lại trang để thử lại.</p>
                    @else
                        <p class="checkout-note">Mã QR hiện chưa khả dụng.</p>
                    @endif
                </div>
                <div class="qr-payment-transfer">
                    <p>Quét mã bằng ứng dụng ngân hàng để chuyển khoản.</p>
                    <dl class="qr-payment-amount">
                        <dt>Số tiền cần chuyển</dt>
                        <dd>{{ number_format($payment->amount, 0, ',', '.') }}đ</dd>
                    </dl>
                    <div class="ui-field">
                        <label for="qr-payment-code">Nội dung chuyển khoản</label>
                        <div class="qr-payment-copy">
                            <input id="qr-payment-code" type="text" value="{{ $payment->payment_code }}" readonly data-qr-code>
                            <x-button variant="outline" data-qr-copy>Sao chép</x-button>
                        </div>
                        <p class="checkout-note" role="status" data-qr-copy-status hidden></p>
                    </div>
                    <p class="qr-payment-timer">
                        @php($seconds = (int) ceil($remainingMs / 1000))
                        Hết hạn sau <time role="timer" datetime="{{ $payment->expires_at->toIso8601String() }}" data-qr-timer>{{ sprintf('%02d:%02d', intdiv($seconds, 60), $seconds % 60) }}</time>
                    </p>
                </div>
            </div>
        @endif
        <p class="qr-payment-status" role="status" data-qr-status>
            @if ($pending)
                {{ $remainingMs > 0 ? 'Đang chờ nhận chuyển khoản…' : 'Mã QR đã hết hạn. Đang đối soát chuyển khoản…' }}
            @elseif ($payment->status === 'EXPIRED')
                Mã QR đã hết hạn. Đơn hàng đã được hủy.
            @else
                Đơn hàng đã được hủy.
            @endif
        </p>
        <x-button :href="route('account.orders')" variant="outline" class="qr-payment-orders">Xem đơn hàng</x-button>
    </section>
</div>
@endsection
