@props(['resource', 'record', 'categories', 'promotionProducts', 'assignedProductIds'])

@php
$offerFields = ['name' => ['Tên ưu đãi', 'text', 150, true], 'description' => ['Mô tả', 'textarea', 500, false]];
$offerDates = ['starts_at' => ['Ngày bắt đầu', 'date', null, true], 'ends_at' => ['Ngày kết thúc', 'date', null, true]];
$fields = match ($resource) {
    'products' => [],
    'categories' => ['name' => ['Tên danh mục', 'text', 100, true]],
    'promotions' => [...$offerFields, 'discount_percent' => ['Phần trăm giảm (0–100)', 'number', null, true], ...$offerDates],
    'vouchers' => [...$offerFields, ...$offerDates],
    'posts' => ['title' => ['Tiêu đề', 'text', 200, true], 'content' => ['Nội dung', 'textarea', 500, true], 'cover_url' => ['Đường dẫn ảnh bìa', 'text', 500, false], 'published_at' => ['Ngày xuất bản (bắt buộc khi xuất bản)', 'date', null, false]],
};
@endphp

@if ($resource === 'products')
    <x-admin.product-fields :record="$record->exists ? $record : null" :categories="$categories" />
@endif

@foreach ($fields as $name => [$label, $type, $max, $required])
    @php
        $value = old($name, $type === 'date' ? $record->$name?->format('Y-m-d') : ($record->$name ?? ($name === 'discount_percent' ? 0 : '')));
    @endphp
    <div class="ui-field">
        <label for="field-{{ $name }}" class="form-label-custom">
            {{ $label }}@if ($required)<span class="form-label-required" aria-hidden="true">*</span>@endif
        </label>
        @if ($type === 'textarea')
            <textarea id="field-{{ $name }}" name="{{ $name }}" maxlength="{{ $max }}" rows="4"
                      @class(['form-control-custom', 'is-invalid-custom' => $errors->has($name)])
                      @required($required)>{{ $value }}</textarea>
        @else
            <input id="field-{{ $name }}" name="{{ $name }}" type="{{ $type }}" value="{{ $value }}"
                   @class(['form-control-custom', 'is-invalid-custom' => $errors->has($name)])
                   @if($max) maxlength="{{ $max }}" @endif
                   @if($type === 'number') min="0" max="100" step="1" @endif
                   @required($required)
                   @if($loop->first && ! $record->exists) autofocus @endif>
        @endif
        @error($name)
            <p class="form-feedback-custom invalid-custom mb-0">
                <i class="bi bi-exclamation-circle-fill" aria-hidden="true"></i> {{ $message }}
            </p>
        @enderror
    </div>
@endforeach

@if ($resource === 'vouchers')
    @include('pages.admin.voucher-fields')
@endif

@if (in_array($resource, ['promotions', 'vouchers'], true))
    <div class="ui-field">
        <label for="is-active" class="form-label-custom">Trạng thái</label>
        <select id="is-active" name="is_active" class="form-select-custom">
            <option value="1" @selected((int) old('is_active', $record->is_active ?? 1) === 1)>Đang bật</option>
            <option value="0" @selected((int) old('is_active', $record->is_active ?? 1) === 0)>Đã tắt</option>
        </select>
    </div>
@endif

@if ($resource === 'promotions')
    @include('pages.admin.promotion-products')
@endif

@if ($resource === 'posts')
    <div class="ui-field">
        <label for="post-status" class="form-label-custom">Trạng thái</label>
        <select id="post-status" name="status" class="form-select-custom">
            <option value="DRAFT" @selected(old('status', $record->status) === 'DRAFT')>Bản nháp</option>
            <option value="PUBLISHED" @selected(old('status', $record->status) === 'PUBLISHED')>Xuất bản</option>
        </select>
    </div>
@endif
