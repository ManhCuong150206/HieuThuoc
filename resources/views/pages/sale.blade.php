@extends('layouts.app')
@section('title', $category ? 'Flash Sale - '.$category->name : 'Flash Sale')
@section('description', 'Xem sản phẩm đang giảm giá tại An Tâm Pharmacy, cùng giá gốc và giá ưu đãi.')

@section('content')
    <div class="sale-banner">
        <h1 class="sr-only">Flash Sale An Tâm Pharmacy</h1>
        <img src="{{ asset('images/banner/bannerSale.png') }}" alt="Ưu đãi tháng 11, giảm 10%"
            width="2170" height="725" fetchpriority="high">
    </div>

    <x-flash-sale-panel class="sale-results" id="san-pham-sale" :title="$category?->name ?? 'Flash Sale'"
        :items-id="$products->isNotEmpty() ? 'flash-sale-items' : null">
        @if ($products->isEmpty())
            <p class="sale-empty">Chưa có sản phẩm đang giảm giá.</p>
        @else
            <ul class="sale-grid" id="flash-sale-items" aria-label="Sản phẩm đang giảm giá" tabindex="-1">
                @foreach ($products as $product)
                    <x-sale-card :product="$product" />
                @endforeach
            </ul>
            <p class="sale-results-count">{{ $products->total() }} sản phẩm</p>
        @endif
        <x-pagination :paginator="$products" />
    </x-flash-sale-panel>
@endsection
