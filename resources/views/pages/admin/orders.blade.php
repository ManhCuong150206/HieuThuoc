@extends('layouts.admin')
@section('title', 'Quản lý đơn hàng')
@section('toast-feedback', 'true')

@section('admin-content')
<div class="admin-order-page">
    <header class="admin-order-title">
        <h1 tabindex="-1" data-admin-order-heading>Quản lý đơn hàng</h1>
        <p class="admin-order-count"><strong data-admin-order-count>{{ number_format($orders->total(), 0, ',', '.') }}</strong> đơn hàng</p>
    </header>

    <div class="admin-order-toolbar">
        <form class="admin-list-search" method="GET" action="{{ route('admin.orders.index') }}" aria-label="Tìm đơn hàng">
            @if ($orderListQuery['status'])
                <input type="hidden" name="status" value="{{ $orderListQuery['status'] }}">
            @endif
            <div class="ui-field admin-list-search-field">
                <label class="sr-only" for="order-search">Mã đơn hàng</label>
                <x-icon name="search" :size="16" />
                <input id="order-search" name="q" type="search" maxlength="100" value="{{ $orderListQuery['q'] }}" placeholder="Nhập mã đơn hàng">
            </div>
            <x-button type="submit" variant="outline">Tìm kiếm</x-button>
            @if (filled($orderListQuery['q']))
                <a class="text-action" href="{{ route('admin.orders.index', ['status' => $orderListQuery['status']]) }}">Xóa tìm kiếm</a>
            @endif
        </form>
        <nav class="admin-order-tabs" aria-label="Lọc theo trạng thái đơn hàng">
            @foreach (['' => 'Tất cả', ...$statusLabels] as $status => $label)
                <a href="{{ route('admin.orders.index', ['q' => $orderListQuery['q'], 'status' => $status ?: null]) }}"
                    @if (($orderListQuery['status'] ?? '') === $status) aria-current="page" @endif>{{ $label }}</a>
            @endforeach
        </nav>
    </div>

    <div class="admin-order-results" data-admin-order-results>
        @include('pages.admin.order-results')
    </div>
</div>
@endsection
