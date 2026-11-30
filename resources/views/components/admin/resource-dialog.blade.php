@props(['resource', 'title', 'record', 'categories', 'promotionProducts'])

@php($heading = match ($resource) {
    'products' => 'Thêm sản phẩm',
    'categories' => 'Thêm danh mục',
    'promotions' => 'Thêm khuyến mãi',
    'vouchers' => 'Thêm voucher',
    'posts' => 'Thêm bài viết',
})

<dialog id="resource-create-dialog" class="admin-resource-dialog" aria-labelledby="resource-create-title"
    data-edit-title="Sửa {{ mb_strtolower($title, 'UTF-8') }}"
    @if ($errors->productCreate->any() || request()->boolean('them')) data-open-on-load @endif>
    <form method="POST" action="{{ route('admin.resources.store', ['resource' => $resource, ...request()->only(['q', 'page'])]) }}" enctype="multipart/form-data" data-admin-create-form>
        @csrf
        <input type="hidden" name="_method" value="PUT" disabled>
        <header class="admin-resource-dialog-header">
            <h2 id="resource-create-title" data-admin-form-title>{{ $heading }}</h2>
            <button type="button" class="admin-resource-dialog-close" aria-label="Đóng hộp thoại" data-admin-create-close>&times;</button>
        </header>
        <div class="admin-resource-dialog-fields" data-admin-create-fields>
            <ul class="alert-custom alert-custom-danger flex-column align-items-start ps-4 mb-3" role="alert" tabindex="-1" data-admin-create-errors hidden></ul>
            <p class="small text-muted mb-0" role="status" data-admin-form-loading hidden>Đang tải thông tin…</p>
            <div class="admin-resource-form-fields" data-admin-form-content>
                @if ($errors->productCreate->any())
                    <div class="alert-custom alert-custom-danger mb-2" role="alert">
                        <i class="bi bi-exclamation-circle-fill alert-custom-icon" aria-hidden="true"></i>
                        <div class="alert-custom-content">Vui lòng kiểm tra các trường được báo lỗi.</div>
                    </div>
                @endif
                <x-admin.resource-fields :resource="$resource" :record="$record" :categories="$categories" :promotion-products="$promotionProducts" :assigned-product-ids="[]" />
            </div>
        </div>
        <footer class="admin-resource-dialog-actions">
            <button type="button" class="btn-custom btn-custom-light" data-admin-create-close>Hủy</button>
            <button type="submit" class="btn-custom btn-custom-primary">Lưu thông tin</button>
        </footer>
    </form>
</dialog>
