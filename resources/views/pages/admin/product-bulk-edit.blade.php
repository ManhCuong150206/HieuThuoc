<dialog class="admin-bulk-dialog" aria-labelledby="product-bulk-title" data-bulk-dialog>
    @php($hasBulkErrors = old('scope') && $errors->any())
    <form method="POST" action="{{ route('admin.products.bulk-update') }}" data-bulk-form>
        @csrf
        @method('PATCH')
        <input type="hidden" name="q" value="{{ $search }}">
        <input type="hidden" name="page" value="{{ $records->currentPage() }}">
        <input type="hidden" name="scope">
        <input type="hidden" name="ids">
        <input type="hidden" name="selected_count">

        <header class="mb-3">
            <h2 id="product-bulk-title" class="h5 fw-bold mb-1">Sửa hàng loạt</h2>
            <p class="small text-muted mb-0">
                <span data-bulk-dialog-count></span>. Để trống hoặc chọn “Giữ nguyên” cho mục bạn muốn giữ.
            </p>
        </header>

        @if ($hasBulkErrors)
            <div class="alert-custom alert-custom-danger mb-3" role="alert" data-bulk-errors>
                <i class="bi bi-exclamation-triangle-fill alert-custom-icon" aria-hidden="true"></i>
                <ul class="mb-0 ps-3">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="row g-3 mb-4">
            <div class="col-12 col-sm-6">
                <label for="bulk-quantity" class="form-label-custom">Tồn kho mới mỗi sản phẩm</label>
                <input id="bulk-quantity" name="quantity" type="number" min="0" max="1000000" step="1"
                       class="form-control-custom"
                       value="{{ $hasBulkErrors && is_scalar(old('quantity')) ? old('quantity') : '' }}">
            </div>
            <div class="col-12 col-sm-6">
                <label for="bulk-price" class="form-label-custom">Giá bán mới (đ)</label>
                <input id="bulk-price" name="price" type="number" min="0" max="1000000000" step="1"
                       class="form-control-custom"
                       value="{{ $hasBulkErrors && is_scalar(old('price')) ? old('price') : '' }}">
            </div>
            <div class="col-12 col-sm-6">
                <label for="bulk-category" class="form-label-custom">Danh mục</label>
                <select id="bulk-category" name="category_id" class="form-select-custom">
                    <option value="">Giữ nguyên</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected($hasBulkErrors && (int) old('category_id') === $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12 col-sm-6">
                <label for="bulk-status" class="form-label-custom">Trạng thái</label>
                <select id="bulk-status" name="is_active" class="form-select-custom">
                    <option value="">Giữ nguyên</option>
                    <option value="1" @selected($hasBulkErrors && old('is_active') === '1')>Hiện / Đang bán</option>
                    <option value="0" @selected($hasBulkErrors && old('is_active') === '0')>Ẩn / Ngừng bán</option>
                </select>
            </div>
        </div>

        <div class="d-flex flex-wrap justify-content-end gap-2">
            <button type="button" class="btn-custom btn-custom-light" data-bulk-close>Hủy</button>
            <button type="submit" class="btn-custom btn-custom-primary" data-bulk-submit disabled>Áp dụng thay đổi</button>
        </div>
    </form>
</dialog>
