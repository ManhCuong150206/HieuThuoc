@extends('layouts.admin')
@section('title', 'Quản lý đơn hàng')
@section('toast-feedback', 'true')

@section('admin-content')
<div class="admin-order-page">
    <div class="adm-page-header">
        <div>
            <nav class="adm-breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('admin.dashboard') }}">Tổng quan</a> / <span class="text-main fw-semibold">Đơn hàng</span>
            </nav>
            <h1 class="adm-page-title" tabindex="-1" data-admin-order-heading>Quản lý đơn hàng</h1>
            <p class="adm-page-desc">
                <strong class="adm-tabular" data-admin-order-count>{{ number_format($orders->total(), 0, ',', '.') }}</strong> đơn hàng
            </p>
        </div>
    </div>

    <div class="adm-card mb-4">
        <form class="d-flex flex-wrap align-items-center gap-2 mb-3" method="GET" action="{{ route('admin.orders.index') }}" aria-label="Tìm đơn hàng">
            @if ($orderListQuery['status'])
                <input type="hidden" name="status" value="{{ $orderListQuery['status'] }}">
            @endif
            <div class="table-search-box">
                <label class="sr-only" for="order-search">Mã đơn hàng</label>
                <i class="bi bi-search table-search-icon" aria-hidden="true"></i>
                <input id="order-search" name="q" type="search" maxlength="100"
                       class="form-control-custom table-search-input"
                       value="{{ $orderListQuery['q'] }}" placeholder="Nhập mã đơn hàng">
            </div>
            <button type="submit" class="btn-custom btn-custom-primary">
                <i class="bi bi-search" aria-hidden="true"></i>
                <span>Tìm kiếm</span>
            </button>
            @if (filled($orderListQuery['q']))
                <a class="btn-custom btn-custom-light" href="{{ route('admin.orders.index', ['status' => $orderListQuery['status']]) }}">
                    Xóa tìm kiếm
                </a>
            @endif
        </form>

        <nav class="adm-filter-tabs" aria-label="Lọc theo trạng thái đơn hàng">
            @foreach (['' => 'Tất cả', ...$statusLabels] as $status => $label)
                @continue(in_array($status, ['PROCESSING', 'DELIVERED'], true))
                <a class="adm-filter-tab"
                   href="{{ route('admin.orders.index', ['q' => $orderListQuery['q'], 'status' => $status ?: null]) }}"
                   @if (($orderListQuery['status'] ?? '') === $status) aria-current="page" @endif>{{ $label }}</a>
            @endforeach
        </nav>
    </div>

    <div class="admin-order-results" data-admin-order-results>
        @include('pages.admin.order-results')
    </div>
</div>
@endsection
