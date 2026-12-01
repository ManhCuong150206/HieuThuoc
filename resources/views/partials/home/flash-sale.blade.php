<section class="home-container at-flash" id="san-pham-giam-gia" aria-labelledby="san-pham-giam-gia-title"
    @if ($saleProducts->isNotEmpty()) data-home-product-rail @endif>
    <div class="at-flash-stripes" aria-hidden="true"></div>

    <header class="at-flash-head">
        <div class="at-flash-title-wrap">
            <span class="home-offers-badge" aria-hidden="true">HOT<br>SALE</span>
            <div>
                <h2 class="at-flash-title" id="san-pham-giam-gia-title">Flash Sale</h2>
                <p class="at-flash-sub">Giá tốt trong thời gian có hạn</p>
            </div>
        </div>

        @if ($saleProducts->isNotEmpty())
            <a class="at-flash-cta" href="#flash-sale-items">
                <span>Xem ngay</span>
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M5 12h14" /><path d="m12 5 7 7-7 7" />
                </svg>
            </a>
        @endif
    </header>

    <div class="at-flash-body">
        @if ($saleProducts->isEmpty())
            <p class="sale-empty">Chưa có sản phẩm đang giảm giá.</p>
        @else
            <div class="at-flash-track">
                <ul @class(['at-flash-list', 'at-flash-list--centered' => $saleProducts->count() < 5])
                    id="flash-sale-items" aria-label="Sản phẩm đang giảm giá" tabindex="0" data-product-rail-list>
                    @foreach ($saleProducts as $product)
                        @php
                            $price = $product->saleUnitPrice();
                            $regularPrice = $product->regularUnitPrice();
                            $productUrl = route('products.show', $product);
                        @endphp
                        <li class="at-flash-card">
                            <div class="at-flash-art">
                                <span class="at-flash-discount">
                                    <svg width="12" height="12" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                        <path d="M13 2 3 14h9l-1 8 10-12h-9l1-8z" />
                                    </svg>
                                    Giảm {{ $product->product_discount_percent }}%
                                </span>
                                <x-product-image :product="$product" :thumbnail="true" decoding="async" />
                            </div>

                            <p class="at-flash-brand">{{ $product->brand ?: $product->category?->name }}</p>

                            <h3 class="at-flash-name">
                                <a href="{{ $productUrl }}">{{ $product->name }}</a>
                            </h3>

                            <div class="at-flash-price-block">
                                <p class="at-flash-price">
                                    <x-sale-price :price="$price" :regular-price="$regularPrice" />
                                </p>
                                @if ($price < $regularPrice)
                                    <span class="at-flash-save">Tiết kiệm {{ number_format($regularPrice - $price, 0, ',', '.') }}đ</span>
                                @endif
                            </div>

                            <div class="at-flash-action">
                                <a class="at-flash-btn" href="{{ $productUrl }}" aria-label="Xem chi tiết {{ $product->name }}">
                                    Xem chi tiết
                                </a>
                            </div>
                        </li>
                    @endforeach
                </ul>

                <button type="button" class="home-hero-button home-product-rail-arrow" data-product-rail-scroll="-1" aria-label="Trước" aria-controls="flash-sale-items" hidden>
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m15 6-6 6 6 6" /></svg>
                </button>
                <button type="button" class="home-hero-button home-product-rail-arrow" data-product-rail-scroll="1" aria-label="Sau" aria-controls="flash-sale-items" hidden>
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m9 6 6 6-6 6" /></svg>
                </button>
            </div>
        @endif

        <div class="at-flash-footer">
            <a class="at-flash-all" href="{{ route('sale.index') }}">
                <span>Xem tất cả</span>
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M5 12h14" /><path d="m12 5 7 7-7 7" />
                </svg>
            </a>
        </div>
    </div>
</section>
