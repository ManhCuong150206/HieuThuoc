<section class="at-best" id="san-pham-ban-chay" aria-labelledby="san-pham-ban-chay-title">
    <div class="home-container at-best-panel" @if ($bestSellers->isNotEmpty()) data-home-product-rail @endif>
        <div class="at-best-dots" aria-hidden="true"></div>

        <div class="at-best-head">
            <div class="at-best-title-wrap">
                <span class="at-best-flame" aria-hidden="true">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M8.5 14.5A2.5 2.5 0 0 0 11 12c0-1.38-.5-2-1-3-1.072-2.143-.224-4.054 2-6 .5 2.5 2 4.9 4 6.5 2 1.6 3 3.5 3 5.5a7 7 0 1 1-14 0c0-1.153.433-2.294 1-3a2.5 2.5 0 0 0 2.5 2.5z" />
                    </svg>
                </span>
                <div>
                    <h2 class="at-best-title" id="san-pham-ban-chay-title">Sản phẩm bán chạy</h2>
                    <p class="at-best-sub">Những sản phẩm được khách hàng chọn mua nhiều nhất</p>
                </div>
            </div>

            <a class="at-best-all" href="{{ route('products.index') }}">
                <span>Xem tất cả</span>
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M5 12h14" /><path d="m12 5 7 7-7 7" />
                </svg>
            </a>
        </div>

        @if ($bestSellers->isNotEmpty())
            <div class="at-best-track">
                <ul class="at-best-list" id="best-seller-items" aria-label="Sản phẩm bán chạy" tabindex="0" data-product-rail-list>
                    @foreach ($bestSellers as $product)
                        @php
                            $price = $product->saleUnitPrice();
                            $regularPrice = $product->regularUnitPrice();
                            $productUrl = route('products.show', $product);
                        @endphp
                        <li class="at-best-card">
                            <div class="at-best-art">
                                <span @class(['at-best-rank', 'at-best-rank--top' => $loop->iteration <= 3]) aria-label="Hạng {{ $loop->iteration }}">
                                    {{ $loop->iteration }}
                                </span>
                                <x-product-image :product="$product" />
                            </div>

                            <span class="at-best-brand">{{ $product->brand ?: $product->category?->name }}</span>

                            <h3 class="at-best-name">
                                <a href="{{ $productUrl }}">{{ $product->name }}</a>
                            </h3>

                            <p class="at-best-price">
                                <x-sale-price :price="$price" :regular-price="$regularPrice" />
                            </p>

                            <div class="at-best-action">
                                @if ($product->canPurchase())
                                    <form method="POST" action="{{ route('cart.store', $product) }}" data-ajax-action="cart">
                                        @csrf
                                        <input type="hidden" name="quantity" value="1">
                                        <button type="submit" class="at-best-btn at-best-btn--buy" aria-label="Chọn mua {{ $product->name }}">
                                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z" />
                                                <path d="M3 6h18" />
                                                <path d="M16 10a4 4 0 0 1-8 0" />
                                            </svg>
                                            <span>Chọn mua</span>
                                        </button>
                                    </form>
                                @else
                                    <a class="at-best-btn at-best-btn--detail" href="{{ $productUrl }}" aria-label="Xem chi tiết {{ $product->name }}">
                                        Xem chi tiết
                                    </a>
                                @endif
                            </div>
                        </li>
                    @endforeach
                </ul>

                <button type="button" class="home-hero-button home-product-rail-arrow" data-product-rail-scroll="-1" aria-label="Trước" aria-controls="best-seller-items" hidden>
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m15 6-6 6 6 6" /></svg>
                </button>
                <button type="button" class="home-hero-button home-product-rail-arrow" data-product-rail-scroll="1" aria-label="Sau" aria-controls="best-seller-items" hidden>
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m9 6 6 6-6 6" /></svg>
                </button>
            </div>
        @else
            <p class="home-best-sellers-empty">Chưa có sản phẩm bán chạy.</p>
        @endif
    </div>
</section>
