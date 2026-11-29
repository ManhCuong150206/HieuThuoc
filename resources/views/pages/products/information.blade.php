@php
    $topics = collect([
        'thanh-phan' => ['label' => 'Thành phần', 'content' => $product->composition],
        'cong-dung' => ['label' => 'Công dụng', 'content' => $product->used_for],
        'cach-dung' => ['label' => 'Cách dùng', 'content' => $product->how_to_use],
        'tac-dung-phu' => ['label' => 'Tác dụng phụ', 'content' => $product->side_effects],
        'luu-y' => ['label' => 'Lưu ý', 'heading' => 'Chống chỉ định', 'content' => $product->contraindications],
    ])->filter(fn ($topic) => filled($topic['content']));
@endphp

<section class="product-information" aria-labelledby="product-information-title" data-product-information>
    <nav class="product-information-nav" aria-label="Mục lục thông tin sản phẩm">
        <a href="#mo-ta-san-pham" aria-current="location">Mô tả sản phẩm</a>
        @foreach ($topics as $id => $topic)
            <a href="#{{ $id }}">{{ $topic['label'] }}</a>
        @endforeach
    </nav>

    <div class="product-information-main">
        <header class="product-information-header">
            <h2 id="product-information-title">{{ $product->name }} là gì?</h2>
            <div class="product-information-size" data-information-size hidden>
                <span id="product-information-size-label">Kích thước chữ</span>
                <div class="product-information-size-options" role="group" aria-labelledby="product-information-size-label">
                    <button type="button" data-text-size="default" aria-pressed="true">Mặc định</button>
                    <button type="button" data-text-size="large" aria-pressed="false">Lớn hơn</button>
                </div>
            </div>
        </header>

        <div class="product-information-copy">
            <h3 id="mo-ta-san-pham" tabindex="-1">Mô tả sản phẩm</h3>
            <p>Sản phẩm thuộc danh mục {{ $category->name }}@if ($product->brand), của thương hiệu {{ $product->brand }}@endif.</p>
            @if ($topics->isEmpty())
                <p>Thông tin chi tiết đang được cập nhật.</p>
            @endif
            <div class="product-information-image">
                <x-product-image :product="$product" />
            </div>

            @if ($topics->isNotEmpty())
                <div id="product-information-topics">
                    @foreach ($topics as $id => $topic)
                        <div class="product-information-topic">
                            <h3 id="{{ $id }}" tabindex="-1">{{ $topic['heading'] ?? $topic['label'] }}</h3>
                            <p>{{ $topic['content'] }}</p>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        @if ($topics->isNotEmpty())
            <button type="button" class="product-information-toggle" data-information-toggle
                aria-controls="product-information-topics" aria-expanded="true" hidden>
                <span class="product-information-chevron" aria-hidden="true"></span>
                <span data-information-toggle-label>Thu gọn</span>
            </button>
        @endif
    </div>
</section>
