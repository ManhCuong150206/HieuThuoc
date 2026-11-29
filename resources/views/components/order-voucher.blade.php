@props(['form' => null, 'value' => null, 'context'])

<div class="order-voucher" data-voucher-url="{{ route('checkout.voucher') }}" data-voucher-key="{{ auth()->id() }}:{{ $context }}">
    <button type="button" class="order-voucher-toggle" aria-expanded="false" aria-controls="voucher-options"
        aria-describedby="voucher-feedback" data-voucher-toggle>
        <span>Mã giảm giá</span>
        <span class="order-voucher-selected" data-voucher-selected hidden></span>
        <span class="order-voucher-arrow" aria-hidden="true"></span>
    </button>
    <div id="voucher-options" class="order-voucher-options" data-voucher-options hidden>
        <p class="checkout-note order-voucher-list-status" role="status" data-voucher-list-status hidden></p>
        <ul data-voucher-list></ul>
    </div>
    <input type="hidden" name="voucher_code" value="{{ is_string($value) ? $value : '' }}" data-voucher-code @if ($form) form="{{ $form }}" @endif>
    <div class="order-voucher-status">
        <p class="checkout-note" id="voucher-feedback" role="status" data-voucher-feedback hidden></p>
        <button type="button" class="text-action" data-voucher-remove hidden>Bỏ mã</button>
    </div>
</div>
