@php($freeShipping = old('discount_type', $record->discount_type) === 'free_shipping')

<div class="ui-field">
    <label for="field-code" class="form-label-custom">
        Mã voucher<span class="form-label-required" aria-hidden="true">*</span>
    </label>
    <input id="field-code" name="code" value="{{ old('code', $record->code) }}" maxlength="32" pattern="[A-Za-z0-9_\-]{1,32}"
           @class(['form-control-custom', 'is-invalid-custom' => $errors->has('code')])
           autocapitalize="characters" autocomplete="off" spellcheck="false" required>
    @error('code')
        <p class="form-feedback-custom invalid-custom mb-0">
            <i class="bi bi-exclamation-circle-fill" aria-hidden="true"></i> {{ $message }}
        </p>
    @enderror
</div>

<div class="ui-field">
    <label for="voucher-type" class="form-label-custom">Hình thức ưu đãi</label>
    <select id="voucher-type" name="discount_type" class="form-select-custom" data-admin-voucher-type>
        <option value="percent" @selected(! $freeShipping)>Giảm theo phần trăm</option>
        <option value="free_shipping" @selected($freeShipping)>Miễn phí giao hàng</option>
    </select>
</div>

<div class="ui-field" data-admin-voucher-percent @if ($freeShipping) hidden @endif>
    <label for="field-discount_percent" class="form-label-custom">
        Phần trăm giảm<span class="form-label-required" aria-hidden="true">*</span>
    </label>
    <input id="field-discount_percent" name="discount_percent" type="number" min="1" max="100" step="1"
           @class(['form-control-custom', 'is-invalid-custom' => $errors->has('discount_percent')])
           value="{{ old('discount_percent', $record->discount_percent ?: '') }}" required @disabled($freeShipping)>
    @error('discount_percent')
        <p class="form-feedback-custom invalid-custom mb-0">
            <i class="bi bi-exclamation-circle-fill" aria-hidden="true"></i> {{ $message }}
        </p>
    @enderror
</div>

<div class="ui-field">
    <label for="field-minimum_subtotal" class="form-label-custom">Đơn tối thiểu (đ)</label>
    <input id="field-minimum_subtotal" name="minimum_subtotal" type="number" min="0" max="2000000000" step="1"
           @class(['form-control-custom', 'is-invalid-custom' => $errors->has('minimum_subtotal')])
           value="{{ old('minimum_subtotal', $record->minimum_subtotal) }}">
</div>

<div class="ui-field">
    <label for="field-usage_limit" class="form-label-custom">Giới hạn lượt sử dụng</label>
    <input id="field-usage_limit" name="usage_limit" type="number" min="{{ max(1, $record->uses_count) }}" max="2000000000" step="1"
           @class(['form-control-custom', 'is-invalid-custom' => $errors->has('usage_limit')])
           value="{{ old('usage_limit', $record->usage_limit) }}" aria-describedby="voucher-use-hint">
    <p class="small text-muted mb-0 mt-1" id="voucher-use-hint">
        Để trống nếu không giới hạn. Đã dùng {{ number_format($record->uses_count, 0, ',', '.') }} lượt.
    </p>
</div>
