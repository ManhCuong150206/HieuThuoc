@extends('layouts.admin')
@section('title', 'Quản trị nhà thuốc')

@push('styles')
    <link rel="stylesheet" href="{{ asset('admin-assets/libs/apexcharts/apexcharts.css') }}">
@endpush

@section('admin-content')
<div class="adm-page-header">
    <div>
        <nav class="adm-breadcrumb" aria-label="Breadcrumb">
            <span>Quản trị</span> / <span class="text-main fw-semibold">Tổng quan</span>
        </nav>
        <h1 class="adm-page-title">Tổng quan nhà thuốc</h1>
        <p class="adm-page-desc">Dữ liệu trực tiếp từ cửa hàng.</p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('admin.report') }}" class="btn-custom btn-custom-light">
            <i class="bi bi-file-earmark-arrow-down" aria-hidden="true"></i>
            <span>Xuất báo cáo CSV</span>
        </a>
        <a href="{{ route('admin.orders.index') }}" class="btn-custom btn-custom-primary">
            <i class="bi bi-receipt" aria-hidden="true"></i>
            <span>Quản lý đơn hàng</span>
        </a>
    </div>
</div>

<section class="row g-4 mb-4" aria-label="Chỉ số tổng quan">
    @php
        $metrics = [
            ['Giá trị đơn chưa hủy', number_format($revenue, 0, ',', '.').'đ', 'bi-cash-stack'],
            ['Đơn hàng', number_format($orderCount, 0, ',', '.'), 'bi-receipt'],
            ['Sản phẩm', number_format($productCount, 0, ',', '.'), 'bi-capsule'],
            ['Khách hàng', number_format($customerCount, 0, ',', '.'), 'bi-people'],
        ];
    @endphp
    @foreach ($metrics as [$label, $value, $icon])
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="adm-stat-card">
                <div class="adm-stat-top">
                    <div>
                        <p class="adm-stat-label mb-2">{{ $label }}</p>
                        <div class="adm-stat-value">{{ $value }}</div>
                    </div>
                    <div class="adm-stat-icon" aria-hidden="true">
                        <i class="bi {{ $icon }}"></i>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</section>

<div class="row g-4">
    <div class="col-12 col-xl-7 d-flex flex-column">
        <section class="card h-100 mb-0 border border-light shadow-sm" aria-labelledby="daily-sales-heading">
            <div class="card-header align-items-start flex-wrap gap-2">
                <div>
                    <h2 id="daily-sales-heading" class="card-title">Sản phẩm bán theo ngày</h2>
                    <p class="adm-page-desc mt-1">Số lượng sản phẩm trong đơn đã giao hoặc hoàn thành, tính theo ngày đặt.</p>
                </div>
                <span class="badge-table neutral adm-tabular">
                    {{ $dailySales->first()['date']->format('d/m/Y') }} – {{ $dailySales->last()['date']->format('d/m/Y') }}
                </span>
            </div>

            <div id="daily-sales-chart"
                 data-labels='@json($dailySales->map(fn ($d) => $d["date"]->format("d/m"))->values())'
                 data-values='@json($dailySales->pluck("units")->values())'>
            </div>
        </section>
    </div>

    <div class="col-12 col-xl-5 d-flex flex-column">
        <section class="card h-100 mb-0 border border-light shadow-sm" aria-labelledby="recent-orders-heading">
            <div class="card-header">
                <h2 id="recent-orders-heading" class="card-title">Đơn hàng gần đây</h2>
                <a href="{{ route('admin.orders.index') }}" class="btn-custom btn-custom-light btn-custom-sm">
                    <span>Xem tất cả</span>
                    <i class="bi bi-arrow-right" aria-hidden="true"></i>
                </a>
            </div>

            @if ($orders->isNotEmpty())
                <div class="transaction-list">
                    @foreach ($orders as $order)
                        <div class="transaction-item">
                            <div class="transaction-icon bg-forest-light text-lime" aria-hidden="true">
                                <i class="bi bi-receipt"></i>
                            </div>
                            <div class="transaction-info">
                                <div class="transaction-name">
                                    <a href="{{ route('admin.orders.index', ['q' => $order->order_code]) }}" class="text-decoration-none">
                                        {{ $order->order_code }}
                                    </a>
                                </div>
                                <div class="transaction-date">{{ $order->recipient_name }}</div>
                            </div>
                            <div class="text-end ms-2 flex-shrink-0">
                                <div class="transaction-amount text-main adm-tabular mb-1">
                                    {{ number_format($order->total_amount, 0, ',', '.') }}đ
                                </div>
                                @include('partials.admin.status-badge', [
                                    'status' => $order->status,
                                    'label' => $statusLabels[$order->status] ?? $order->status,
                                ])
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="adm-empty">
                    <div class="adm-empty-icon" aria-hidden="true"><i class="bi bi-inbox"></i></div>
                    <p class="mb-0">Chưa có đơn hàng.</p>
                </div>
            @endif
        </section>
    </div>
</div>
@endsection

@push('scripts')
    <script src="{{ asset('admin-assets/libs/apexcharts/apexcharts.min.js') }}"></script>
    <script src="{{ asset('admin-assets/js/dashboard.js') }}"></script>
@endpush
