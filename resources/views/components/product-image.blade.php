@props(['product', 'loading' => 'lazy', 'fallback' => 'Chưa có ảnh sản phẩm', 'thumbnail' => false])
<img src="{{ $product->imageSrc($thumbnail) }}" alt="{{ $product->name }}" loading="{{ $loading }}" data-product-image {{ $attributes }}>
<span class="product-image-fallback" hidden>{{ $fallback }}</span>
