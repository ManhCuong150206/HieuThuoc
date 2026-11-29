@props(['product', 'loading' => 'lazy', 'fallback' => 'Chưa có ảnh sản phẩm'])
<img src="{{ $product->imageSrc() }}" alt="{{ $product->name }}" loading="{{ $loading }}" data-product-image {{ $attributes }}>
<span class="product-image-fallback" hidden>{{ $fallback }}</span>
