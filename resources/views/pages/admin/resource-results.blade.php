@php($isOffer = in_array($resource, ['promotions', 'vouchers'], true))

<section class="table-card-custom" data-admin-resource-results
    @if ($resource === 'products')
        data-admin-product-selection
        data-account-id="{{ auth()->id() }}"
        data-search="{{ $search }}"
        data-total="{{ $records->total() }}"
        @if (session('admin_products_bulk_saved')) data-bulk-saved @endif
        @if ($deletedProduct = session('admin_product_deleted')) data-deleted-product="{{ $deletedProduct }}" @endif
    @endif
>
    <div class="table-header-control">
        <p class="mb-0 fw-semibold adm-tabular">
            {{ $resource === 'products' ? number_format($records->total(), 0, ',', '.').' sản phẩm' : 'Tổng: '.number_format($records->total(), 0, ',', '.') }}
        </p>

        @if ($resource === 'products')
            <div class="d-flex flex-wrap align-items-center gap-2" data-bulk-controls hidden>
                <p class="mb-0 small fw-semibold text-main me-1" role="status" data-bulk-count>Đã chọn 0 sản phẩm</p>
                <button type="button" class="btn-custom btn-custom-light btn-custom-sm" data-bulk-all hidden>
                    Chọn tất cả {{ number_format($records->total(), 0, ',', '.') }} sản phẩm{{ $search !== null ? ' tìm được' : '' }}
                </button>
                <button type="button" class="btn-custom btn-custom-light btn-custom-sm" data-bulk-clear hidden>Bỏ chọn</button>
                <button type="button" class="btn-custom btn-custom-secondary btn-custom-sm" data-bulk-open disabled>
                    <i class="bi bi-pencil-square" aria-hidden="true"></i>
                    <span>Sửa hàng loạt</span>
                </button>
            </div>
        @endif
    </div>

    @if ($resource === 'products')
        @include('pages.admin.product-bulk-edit')
    @endif

    <div class="table-responsive">
        <table class="table-custom"
               @if ($resource === 'products') role="table" aria-label="Sản phẩm và tồn kho" @endif>
            <thead role="rowgroup">
                <tr role="row">
                    @if ($resource === 'products')
                        <th scope="col" role="columnheader" class="text-center">
                            <input type="checkbox" class="form-check-input-custom" aria-label="Chọn tất cả sản phẩm trên trang này" data-bulk-page disabled>
                        </th>
                        <th scope="col" role="columnheader">Sản phẩm</th>
                        <th scope="col" role="columnheader" class="text-end">Giá bán</th>
                        <th scope="col" role="columnheader" class="text-end">Tồn kho</th>
                        <th scope="col" role="columnheader">Trạng thái</th>
                    @else
                        <th scope="col" role="columnheader">ID</th>
                        <th scope="col" role="columnheader">Tên</th>
                        <th scope="col" role="columnheader">Thông tin</th>
                    @endif
                    <th scope="col" role="columnheader" class="text-end">Thao tác</th>
                </tr>
            </thead>
            <tbody role="rowgroup">
                @forelse ($records as $record)
                    <tr role="row">
                        @if ($resource === 'products')
                            <td role="cell" class="text-center">
                                <input type="checkbox" class="form-check-input-custom" value="{{ $record->id }}" aria-label="Chọn {{ $record->name }}" data-bulk-product disabled>
                            </td>
                            <td role="cell" class="adm-table-wrap-cell">
                                <div class="table-user-cell">
                                    <div class="adm-table-thumb" aria-hidden="true">
                                        <x-product-image :product="$record" fallback="Chưa có ảnh" width="44" height="44" />
                                    </div>
                                    <div>
                                        <div class="table-product-name">{{ $record->name }}</div>
                                        <div class="table-user-sub adm-tabular">Mã #{{ $record->id }}</div>
                                    </div>
                                </div>
                            </td>
                            <td role="cell" class="text-end table-amount adm-tabular">
                                {{ number_format($record->price, 0, ',', '.') }}đ
                            </td>
                            <td role="cell" class="text-end adm-tabular">
                                {{ number_format($record->quantity, 0, ',', '.') }}
                            </td>
                            <td role="cell">
                                @include('partials.admin.status-badge', [
                                    'status' => $record->is_active,
                                    'label' => $record->is_active ? 'Đang bán' : 'Đã ẩn',
                                ])
                            </td>
                        @else
                            <td role="cell" class="table-order-id adm-tabular">{{ $record->id }}</td>
                            <td role="cell" class="table-product-name adm-table-wrap-cell">
                                {{ $resource === 'posts' ? $record->title : $record->name }}
                            </td>
                            <td role="cell" class="adm-table-wrap-cell">
                                @if ($isOffer)
                                    <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                                        <span class="fw-semibold">{{ $record->discount_type === 'free_shipping' ? 'Miễn phí giao hàng' : 'Giảm '.$record->discount_percent.'%' }}</span>
                                        @include('partials.admin.status-badge', [
                                            'status' => $record->is_active,
                                            'label' => $record->is_active ? 'Đang bật' : 'Đã tắt',
                                        ])
                                        <span class="small text-muted adm-tabular">{{ $record->starts_at->format('d/m/Y') }}–{{ $record->ends_at->format('d/m/Y') }}</span>
                                    </div>
                                    @if ($resource === 'vouchers')
                                        <div class="small">
                                            <strong>{{ $record->code }}</strong>
                                            <span class="text-muted adm-tabular">
                                                · Đã dùng {{ number_format($record->uses_count, 0, ',', '.') }}
                                                @if ($record->usage_limit !== null)
                                                    / {{ number_format($record->usage_limit, 0, ',', '.') }} lượt
                                                    · Còn {{ number_format(max(0, $record->usage_limit - $record->uses_count), 0, ',', '.') }} lượt
                                                @else
                                                    lượt · Không giới hạn
                                                @endif
                                            </span>
                                        </div>
                                        @if ($record->minimum_subtotal)
                                            <div class="small text-muted adm-tabular">Đơn từ {{ number_format($record->minimum_subtotal, 0, ',', '.') }}đ</div>
                                        @endif
                                    @else
                                        <div class="small text-muted">{{ $record->applies_to_all_products ? 'Tất cả sản phẩm' : number_format($record->products_count, 0, ',', '.').' sản phẩm được áp dụng' }}</div>
                                    @endif
                                @elseif ($resource === 'posts')
                                    @include('partials.admin.status-badge', [
                                        'status' => $record->status,
                                        'label' => $record->status === 'PUBLISHED' ? 'Đã xuất bản' : 'Bản nháp',
                                    ])
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                        @endif

                        <td role="cell" class="text-end">
                            <div class="d-inline-flex align-items-center justify-content-end gap-1">
                                <a class="table-btn-action" aria-haspopup="dialog" aria-controls="resource-create-dialog"
                                   data-admin-edit-open="{{ $record->id }}"
                                   title="Sửa" aria-label="Sửa {{ $resource === 'posts' ? $record->title : $record->name }}"
                                   href="{{ route('admin.resources.edit', ['resource' => $resource, 'record' => $record->id, 'q' => $search, 'page' => $records->currentPage() > 1 ? $records->currentPage() : null]) }}">
                                    <i class="bi bi-pencil" aria-hidden="true"></i>
                                </a>

                                @if (! $isOffer || $record->is_active)
                                    @php($disableLabel = match ($resource) { 'categories' => 'Xóa', 'vouchers' => 'Tắt mã', default => 'Ngừng / ẩn' })
                                    <form method="POST" class="d-inline"
                                        @if ($isOffer)
                                            action="{{ route('admin.resources.destroy', ['resource' => $resource, 'record' => $record->id, 'q' => $search, 'page' => $records->currentPage()]) }}" data-admin-offer-disable
                                        @else
                                            action="{{ route('admin.resources.destroy', ['resource' => $resource, 'record' => $record->id]) }}" data-confirm="{{ $resource === 'categories' ? 'Xóa danh mục này?' : 'Ngừng sử dụng / ẩn mục này?' }}"
                                        @endif>
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="table-btn-action @if ($resource === 'categories') delete @endif"
                                                title="{{ $disableLabel }}"
                                                aria-label="{{ $disableLabel }} {{ $resource === 'posts' ? $record->title : $record->name }}">
                                            <i class="bi {{ $resource === 'categories' ? 'bi-trash' : 'bi-eye-slash' }}" aria-hidden="true"></i>
                                        </button>
                                    </form>
                                @endif

                                @if ($resource === 'products')
                                    <form method="POST" class="d-inline" action="{{ route('admin.products.destroy', $record->id) }}"
                                          data-confirm="Xóa vĩnh viễn «{{ $record->name }}»? Sản phẩm sẽ được gỡ khỏi các giỏ hàng.">
                                        @csrf
                                        @method('DELETE')
                                        @if ($search !== null)
                                            <input type="hidden" name="q" value="{{ $search }}">
                                        @endif
                                        <button type="submit" class="table-btn-action delete"
                                                title="Xóa vĩnh viễn" aria-label="Xóa {{ $record->name }}">
                                            <i class="bi bi-trash" aria-hidden="true"></i>
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr role="row">
                        <td role="cell" colspan="{{ $resource === 'products' ? 6 : 4 }}">
                            <div class="adm-empty">
                                <div class="adm-empty-icon" aria-hidden="true"><i class="bi bi-inbox"></i></div>
                                <p class="mb-0">Chưa có dữ liệu phù hợp.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $records->links('partials.admin.pagination') }}
</section>
