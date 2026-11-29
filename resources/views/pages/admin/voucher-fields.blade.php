@php($freeShipping = old('discount_type', $record->discount_type) === 'free_shipping')

<div class="ui-field">
    <label for="field-code">Mã voucher</label>
    <input id="field-code" name="code" value="{{ old('code', $record->code) }}" maxlength="32" pattern="[A-Za-z0-9_\-]{1,32}"
        autocapitalize="characters" autocomplete="off" spellcheck="false" required>
</div>
<div class="ui-field">
    <label for="voucher-type">Hình thức ưu đãi</label>
    <select id="voucher-type" name="discount_type" data-admin-voucher-type>
        <option value="percent" @selected(! $freeShipping)>Giảm theo phần trăm</option>
        <option value="free_shipping" @selected($freeShipping)>Miễn phí giao hàng</option>
    </select>
</div>
<div class="ui-field" data-admin-voucher-percent @if ($freeShipping) hidden @endif>
    <label for="field-discount_percent">Phần trăm giảm</label>
    <input id="field-discount_percent" name="discount_percent" type="number" min="1" max="100" step="1"
        value="{{ old('discount_percent', $record->discount_percent ?: '') }}" required @disabled($freeShipping)>
</div>
<div class="ui-field">
    <label for="field-minimum_subtotal">Đơn tối thiểu (đ)</label>
    <input id="field-minimum_subtotal" name="minimum_subtotal" type="number" min="0" max="2000000000" step="1"
        value="{{ old('minimum_subtotal', $record->minimum_subtotal) }}">
</div>
<div class="ui-field">
    <label for="field-usage_limit">Giới hạn lượt sử dụng</label>
    <input id="field-usage_limit" name="usage_limit" type="number" min="{{ max(1, $record->uses_count) }}" max="2000000000" step="1"
        value="{{ old('usage_limit', $record->usage_limit) }}" aria-describedby="voucher-use-hint">
    <p class="admin-resource-note" id="voucher-use-hint">Để trống nếu không giới hạn. Đã dùng {{ number_format($record->uses_count, 0, ',', '.') }} lượt.</p>
</div>
