@php($isOffer = in_array($resource, ['promotions', 'vouchers'], true))

<section @class(['admin-panel', 'admin-product-panel' => $resource === 'products']) data-admin-resource-results
    @if ($resource === 'products')
        data-admin-product-selection
        data-account-id="{{ auth()->id() }}"
        data-search="{{ $search }}"
        data-total="{{ $records->total() }}"
        @if (session('admin_products_bulk_saved')) data-bulk-saved @endif
        @if ($deletedProduct = session('admin_product_deleted')) data-deleted-product="{{ $deletedProduct }}" @endif
    @endif
>
    <div class="admin-resource-toolbar">
        <p>{{ $resource === 'products' ? number_format($records->total(), 0, ',', '.').' sản phẩm' : 'Tổng: '.number_format($records->total(), 0, ',', '.') }}</p>
        @if ($resource === 'products')
            <div class="admin-bulk-controls" data-bulk-controls hidden>
                <p role="status" data-bulk-count>Đã chọn 0 sản phẩm</p>
                <button type="button" class="text-action" data-bulk-all hidden>Chọn tất cả {{ number_format($records->total(), 0, ',', '.') }} sản phẩm{{ $search !== null ? ' tìm được' : '' }}</button>
                <button type="button" class="text-action" data-bulk-clear hidden>Bỏ chọn</button>
                <x-button variant="outline" data-bulk-open disabled>Sửa hàng loạt</x-button>
            </div>
        @endif
    </div>
    @if ($resource === 'products')
        @include('pages.admin.product-bulk-edit')
    @endif
    <div class="admin-table-scroll"><table @class(['data-table', 'admin-product-table' => $resource === 'products'])
        @if ($resource === 'products') role="table" aria-label="Sản phẩm và tồn kho" @endif>
        <thead role="rowgroup"><tr role="row">
            @if ($resource === 'products')
                <th scope="col" role="columnheader" class="admin-product-check-cell">
                    <label class="admin-product-check">
                        <input type="checkbox" aria-label="Chọn tất cả sản phẩm trên trang này" data-bulk-page disabled>
                        <span class="admin-product-mobile-label" aria-hidden="true">Chọn trang này</span>
                    </label>
                </th>
                <th scope="col" role="columnheader" class="admin-product-identity">Sản phẩm</th>
                <th scope="col" role="columnheader" class="num admin-product-price">Giá bán</th>
                <th scope="col" role="columnheader" class="num admin-product-stock">Tồn kho</th>
                <th scope="col" role="columnheader" class="admin-product-state">Trạng thái</th>
            @else
                <th scope="col" role="columnheader">ID</th><th scope="col" role="columnheader">Tên</th><th scope="col" role="columnheader">Thông tin</th>
            @endif
            <th scope="col" role="columnheader" class="admin-product-action-cell">Thao tác</th>
        </tr></thead>
        <tbody role="rowgroup">@forelse ($records as $record)
            <tr role="row">
                @if ($resource === 'products')
                    <td role="cell" class="admin-product-check-cell">
                        <label class="admin-product-check">
                            <input type="checkbox" value="{{ $record->id }}" aria-label="Chọn {{ $record->name }}" data-bulk-product disabled>
                        </label>
                    </td>
                    <td role="cell" class="admin-product-identity">
                        <div class="admin-product-item">
                            <div class="admin-product-thumb" aria-hidden="true">
                                <x-product-image :product="$record" fallback="Chưa có ảnh" width="52" height="52" />
                            </div>
                            <div>
                                <p>{{ $record->name }}</p>
                                <p class="admin-product-id">Mã #{{ $record->id }}</p>
                            </div>
                        </div>
                    </td>
                    <td role="cell" class="num admin-product-price">
                        <span class="admin-product-mobile-label" aria-hidden="true">Giá bán</span>
                        {{ number_format($record->price, 0, ',', '.') }}đ
                    </td>
                    <td role="cell" class="num admin-product-stock">
                        <span class="admin-product-mobile-label" aria-hidden="true">Tồn kho</span>
                        {{ number_format($record->quantity, 0, ',', '.') }}
                    </td>
                    <td role="cell" class="admin-product-state">
                        <x-badge :variant="$record->is_active ? 'pale' : 'muted'" class="admin-product-state-badge">{{ $record->is_active ? 'Đang bán' : 'Đã ẩn' }}</x-badge>
                    </td>
                @else
                    <td role="cell">{{ $record->id }}</td><td role="cell">{{ $resource === 'posts' ? $record->title : $record->name }}</td>
                    <td role="cell">
                        @if ($isOffer)
                            {{ $record->discount_type === 'free_shipping' ? 'Miễn phí giao hàng' : 'Giảm '.$record->discount_percent.'%' }} · {{ $record->is_active ? 'Đang bật' : 'Đã tắt' }} · {{ $record->starts_at->format('d/m/Y') }}–{{ $record->ends_at->format('d/m/Y') }}
                            @if ($resource === 'vouchers')
                                <div><strong>{{ $record->code }}</strong>
                                    <span class="admin-resource-note">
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
                                    <div class="admin-resource-note">Đơn từ {{ number_format($record->minimum_subtotal, 0, ',', '.') }}đ</div>
                                @endif
                            @else
                                <div class="admin-resource-note">{{ $record->applies_to_all_products ? 'Tất cả sản phẩm' : number_format($record->products_count, 0, ',', '.').' sản phẩm được áp dụng' }}</div>
                            @endif
                        @elseif ($resource === 'posts'){{ $record->status === 'PUBLISHED' ? 'Đã xuất bản' : 'Bản nháp' }}
                        @else—@endif
                    </td>
                @endif
                <td role="cell" class="admin-product-action-cell"><div @class(['inline-form', 'admin-product-actions' => $resource === 'products'])>
                    <a class="text-action" aria-haspopup="dialog" aria-controls="resource-create-dialog" data-admin-edit-open="{{ $record->id }}"
                        href="{{ route('admin.resources.edit', ['resource' => $resource, 'record' => $record->id, 'q' => $search, 'page' => $records->currentPage() > 1 ? $records->currentPage() : null]) }}">Sửa</a>
                    @if (! $isOffer || $record->is_active)
                        <form method="POST"
                            @if ($isOffer)
                                action="{{ route('admin.resources.destroy', ['resource' => $resource, 'record' => $record->id, 'q' => $search, 'page' => $records->currentPage()]) }}" data-admin-offer-disable
                            @else
                                action="{{ route('admin.resources.destroy', ['resource' => $resource, 'record' => $record->id]) }}" data-confirm="{{ $resource === 'categories' ? 'Xóa danh mục này?' : 'Ngừng sử dụng / ẩn mục này?' }}"
                            @endif>
                            @csrf @method('DELETE')<button type="submit" class="text-action">{{ match ($resource) { 'categories' => 'Xóa', 'vouchers' => 'Tắt mã', default => 'Ngừng / ẩn' } }}</button>
                        </form>
                    @endif
                    @if ($resource === 'products')
                        <form method="POST" action="{{ route('admin.products.destroy', $record->id) }}"
                            data-confirm="Xóa vĩnh viễn «{{ $record->name }}»? Sản phẩm sẽ được gỡ khỏi các giỏ hàng.">
                            @csrf
                            @method('DELETE')
                            @if ($search !== null)
                                <input type="hidden" name="q" value="{{ $search }}">
                            @endif
                            <button type="submit" class="text-action admin-product-delete" aria-label="Xóa {{ $record->name }}">Xóa</button>
                        </form>
                    @endif
                </div></td>
            </tr>
        @empty<tr role="row"><td role="cell" class="admin-resource-empty" colspan="{{ $resource === 'products' ? 6 : 4 }}">Chưa có dữ liệu phù hợp.</td></tr>@endforelse</tbody>
    </table></div>
    <x-pagination :paginator="$records" />
</section>
