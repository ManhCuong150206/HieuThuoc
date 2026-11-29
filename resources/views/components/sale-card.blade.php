@props(['product'])

<li class="sale-card">
    <div class="product-card-art sale-card-art">
        <x-product-image :product="$product" />
        <span class="sale-card-discount">Giảm {{ $product->product_discount_percent }}%</span>
    </div>
    <div class="sale-card-details">
        <p class="sale-card-brand">{{ $product->brand ?: $product->category?->name }}</p>
        <h3>{{ $product->name }}</h3>
        <p class="sale-card-price">
            <x-sale-price :price="$product->saleUnitPrice()" :regular-price="$product->regularUnitPrice()" />
        </p>
        <x-button variant="outline" class="sale-card-link" href="{{ route('products.show', $product) }}"
            :aria-label="'Xem chi tiết '.$product->name">Xem chi tiết</x-button>
    </div>
</li>
