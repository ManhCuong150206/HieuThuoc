@props(['product'])

@php
    $price = $product->saleUnitPrice();
    $regularPrice = $product->regularUnitPrice();
    $productUrl = route('products.show', $product);
@endphp

<li class="best-seller-card">
    <div class="best-seller-card-meta">
        <span>{{ $product->brand ?: $product->category?->name }}</span>
        @if ($price < $regularPrice)
            <span class="best-seller-card-discount"><span class="sr-only">Giảm </span><span aria-hidden="true">-</span>{{ $product->product_discount_percent }}%</span>
        @endif
    </div>

    <div class="product-card-art best-seller-card-art">
        <x-product-image :product="$product" />
    </div>

    <h3 class="best-seller-card-name"><a href="{{ $productUrl }}">{{ $product->name }}</a></h3>
    <p class="best-seller-card-price"><x-sale-price :price="$price" :regular-price="$regularPrice" /></p>

    <div class="best-seller-card-action">
        @if ($product->canPurchase())
            <form method="POST" action="{{ route('cart.store', $product) }}" data-ajax-action="cart">
                @csrf
                <input type="hidden" name="quantity" value="1">
                <x-button type="submit" :aria-label="'Chọn mua '.$product->name">Chọn mua</x-button>
            </form>
        @else
            <x-button variant="outline" :href="$productUrl" :aria-label="'Xem chi tiết '.$product->name">Xem chi tiết</x-button>
        @endif
    </div>
</li>
