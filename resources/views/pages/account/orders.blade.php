@extends('layouts.account', ['accountPageTitle' => 'Đơn hàng của tôi'])

@section('account-content')
    <section class="account-orders" id="don-hang" aria-labelledby="account-orders-title">
        <h1 class="account-title" id="account-orders-title">Đơn hàng của tôi</h1>
        <nav class="order-filters" aria-label="Lọc đơn hàng theo trạng thái">
            @foreach ($filters as $key => $label)
                <a href="{{ route('account.orders', $key === 'all' ? [] : ['status' => $key]) }}"
                    @if ($key === $filter) aria-current="page" @endif>{{ $label }}</a>
            @endforeach
        </nav>
        @forelse ($orders as $order)
            <x-order-card :order="$order" :status-label="$statusLabels[strtoupper($order->status)] ?? $order->status" />
        @empty
            <div class="account-orders-empty">
                <div class="account-empty-art" aria-hidden="true">
                    <span class="account-box-inside"></span>
                    <span class="account-box-left"></span>
                    <span class="account-box-right"></span>
                    <span class="account-box-flap-left"></span>
                    <span class="account-box-flap-right"></span>
                </div>
                <h2>Bạn chưa có đơn hàng nào.</h2>
                <p>{{ $filter === 'all' ? 'Khám phá sản phẩm tại An Tâm Pharmacy.' : 'Bạn có thể xem các đơn ở mục Tất cả.' }}</p>
                <x-button :href="route('products.index')">Khám phá ngay</x-button>
            </div>
        @endforelse
        @if ($orders->hasPages())
            <nav class="profile-actions" aria-label="Các trang đơn hàng">
                @if ($orders->previousPageUrl())<x-button variant="outline" :href="$orders->previousPageUrl()">Trang trước</x-button>@endif
                <span>Trang {{ $orders->currentPage() }} / {{ $orders->lastPage() }}</span>
                @if ($orders->hasMorePages())<x-button variant="outline" :href="$orders->nextPageUrl()">Trang sau</x-button>@endif
            </nav>
        @endif
    </section>
@endsection
