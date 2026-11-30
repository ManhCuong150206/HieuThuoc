@forelse ($orders as $order)
    @php($next = \App\Services\OrderService::availableTransitions($order))
    <article class="adm-order-card" data-admin-order="{{ $order->id }}" data-order-status="{{ $order->status }}" aria-labelledby="order-code-{{ $order->id }}">
        <header class="adm-order-card-head">
            <div class="d-flex flex-wrap align-items-baseline gap-2">
                <h2 id="order-code-{{ $order->id }}" class="h6 fw-bold mb-0 adm-tabular" tabindex="-1">{{ $order->order_code }}</h2>
                <time class="small text-muted" datetime="{{ $order->created_at->toDateString() }}">{{ $order->created_at->format('d/m/Y') }}</time>
            </div>
            @include('partials.admin.status-badge', [
                'status' => $order->status,
                'label' => $statusLabels[$order->status] ?? $order->status,
            ])
        </header>

        <div class="adm-order-card-body">
            <div class="row g-4">
                <div class="col-12 col-lg-8">
                    <h3 id="order-items-{{ $order->id }}" class="sr-only">Sản phẩm trong đơn</h3>
                    <ul class="list-unstyled mb-0" aria-labelledby="order-items-{{ $order->id }}">
                        @foreach ($order->items as $item)
                            <li class="adm-order-item">
                                <div class="adm-table-thumb" aria-hidden="true">
                                    <x-product-image :product="$item->imageProduct()" fallback="Chưa có ảnh" width="60" height="60" />
                                </div>
                                <div class="flex-grow-1 min-width-0">
                                    <p class="fw-semibold mb-0">{{ $item->product_name }}</p>
                                    <p class="small text-muted mb-0">Số lượng {{ $item->quantity }}</p>
                                </div>
                                <strong class="adm-tabular flex-shrink-0">
                                    {{ number_format($item->unit_price * $item->quantity, 0, ',', '.') }}đ
                                </strong>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div class="col-12 col-lg-4 adm-order-recipient">
                    <h3 class="adm-kv-label text-uppercase fw-bold mb-2">Người nhận</h3>
                    <p class="fw-bold mb-1">{{ $order->recipient_name }}</p>
                    <p class="small text-muted mb-1 adm-tabular">{{ $order->recipient_phone }}</p>
                    <p class="small text-muted mb-0">{{ $order->shipping_address }}</p>
                </div>
            </div>
        </div>

        <footer class="adm-order-card-foot">
            <dl class="mb-0">
                <dt class="adm-kv-label">{{ $order->payment_method === 'QR' ? 'Thanh toán mã QR' : 'Thanh toán tiền mặt' }}</dt>
                <dd class="mb-0 fw-semibold small">
                    {{ $order->payments->contains('status', 'SUCCESS') ? 'Thành công' : ($order->payments->contains('status', 'EXPIRED') ? 'Hết hạn' : 'Chưa hoàn tất / đã hủy') }}
                </dd>
            </dl>

            @if ($next)
                <form method="POST" action="{{ route('admin.orders.update', ['order' => $order, ...$orderListQuery]) }}"
                      class="d-flex flex-wrap align-items-end gap-2" data-admin-order-update
                      aria-labelledby="order-code-{{ $order->id }}">
                    @csrf
                    @method('PUT')
                    <div>
                        <label for="order-status-{{ $order->id }}" class="form-label-custom mb-1">Chuyển trạng thái</label>
                        <select id="order-status-{{ $order->id }}" name="status" class="form-select-custom">
                            @foreach ($next as $status)
                                <option value="{{ $status }}">{{ $status === 'CANCELLED' ? 'Hủy đơn' : $statusLabels[$status] }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="btn-custom btn-custom-primary">Cập nhật</button>
                </form>
            @endif

            <dl class="mb-0 text-end ms-auto">
                <dt class="adm-kv-label">Tổng tiền</dt>
                <dd class="mb-0 fs-5 fw-bold adm-tabular">{{ number_format($order->total_amount, 0, ',', '.') }}đ</dd>
            </dl>
        </footer>
    </article>
@empty
    <div class="adm-card adm-empty">
        <div class="adm-empty-icon" aria-hidden="true"><i class="bi bi-receipt"></i></div>
        <p class="mb-0">Chưa có đơn hàng phù hợp.</p>
    </div>
@endforelse

{{ $orders->links('partials.admin.pagination') }}
