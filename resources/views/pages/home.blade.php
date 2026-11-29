@extends('layouts.app')
@section('title', 'Nhà thuốc trực tuyến cho cả gia đình')
@section('body-class', 'storefront home')
@section('main-class', 'home-main')
@section('content')
    @php
        $promotions = [
            ['alt' => 'Chẳng tốn xu nào, quà vẫn ào ào', 'width' => 933, 'height' => 252, 'url' => route('products.index')],
            ['alt' => 'Trăm nỗi lo da, An Tâm lo nha. Giảm đến 35%', 'width' => 1855, 'height' => 569, 'url' => route('sale.index')],
        ];
        $smallBanners = [
            'Dịu nhẹ bảo vệ da bé từ lần tắm đầu tiên',
            'Heviho Kids, siro ho dịu nhẹ cho bé',
            'Sưu tầm 3 thẻ AR để đổi 1 hộp PregnaVie',
        ];
        $shortcuts = [
            ['label' => 'Cần mua thuốc', 'icon' => 'canmuathuoc.png', 'url' => route('products.index')],
            ['label' => 'Tư vấn với dược sĩ'],
            ['label' => 'Hóa đơn của tôi', 'icon' => 'hoadoncuatoi.png', 'url' => route('account.orders')],
            ['label' => 'Tìm nhà thuốc'],
            ['label' => 'Tiêm vắc xin'],
            ['label' => 'Tra thuốc chính hãng'],
        ];
    @endphp

    <section class="home-hero" data-home-carousel="10000" aria-labelledby="home-title">
        @foreach ($promotions as $promotion)
            <div @class(['home-hero-scene', 'is-active' => $loop->first]) data-carousel-slide
                @unless ($loop->first) inert aria-hidden="true" @endunless>
                <img class="home-hero-background" src="{{ asset('images/background/background'.$loop->iteration.'.png') }}"
                    alt="" fetchpriority="{{ $loop->first ? 'high' : 'low' }}">
                <div class="home-container home-hero-stage">
                    <a class="home-hero-banner" href="{{ $promotion['url'] }}">
                        <span class="home-hero-art">
                            <img src="{{ asset('images/banner/banner'.$loop->iteration.'.png') }}"
                                alt="{{ $promotion['alt'] }}" width="{{ $promotion['width'] }}" height="{{ $promotion['height'] }}"
                                fetchpriority="{{ $loop->first ? 'high' : 'low' }}">
                        </span>
                    </a>
                </div>
            </div>
        @endforeach

        <div class="home-container home-hero-stage home-hero-navigation" data-carousel-arrows>
            <div class="home-hero-arrows">
                <button type="button" class="home-hero-button" data-carousel-previous aria-label="Banner chính trước">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m15 6-6 6 6 6" /></svg>
                </button>
                <button type="button" class="home-hero-button" data-carousel-next aria-label="Banner chính tiếp theo">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m9 6 6 6-6 6" /></svg>
                </button>
            </div>
        </div>
        <h1 class="sr-only" id="home-title">Nhà thuốc trực tuyến cho cả gia đình</h1>

        <div class="home-container home-promotions">
            <div class="home-promotions-grid">
                <div class="home-small-carousel" data-home-carousel="5000" role="group" aria-label="Ưu đãi nổi bật">
                    @foreach ($smallBanners as $caption)
                        <div @class(['home-small-slide', 'is-active' => $loop->first]) data-carousel-slide
                            @unless ($loop->first) inert aria-hidden="true" @endunless>
                            <img src="{{ asset('images/banner-nho/'.$loop->iteration.'.png') }}" alt="{{ $caption }}"
                                width="1920" height="587" decoding="async" fetchpriority="{{ $loop->first ? 'auto' : 'low' }}">
                        </div>
                    @endforeach

                    <div class="home-small-arrows" data-carousel-arrows>
                        <button type="button" class="home-hero-button" data-carousel-previous aria-label="Ưu đãi trước">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m15 6-6 6 6 6" /></svg>
                        </button>
                        <button type="button" class="home-hero-button" data-carousel-next aria-label="Ưu đãi tiếp theo">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m9 6 6 6-6 6" /></svg>
                        </button>
                    </div>
                </div>

                <div class="home-promotions-side">
                    @if ($cancerGuide)
                        <a class="home-promotion-link" href="{{ route('posts.show', $cancerGuide) }}">
                    @endif
                        <img src="{{ asset('images/banner-nho/right/1.png') }}" alt="Hiểu về ung thư từ A–Z"
                            width="811" height="231" decoding="async">
                    @if ($cancerGuide)
                        </a>
                    @endif
                    <img src="{{ asset('images/banner-nho/right/2.png') }}" alt="Cập nhật địa chỉ theo nghị quyết mới"
                        width="1215" height="348" decoding="async">
                </div>
            </div>

            <ul class="home-shortcuts" aria-label="Tiện ích nhà thuốc">
                @foreach ($shortcuts as $shortcut)
                    <li>
                        @if (isset($shortcut['url']))
                            <a class="home-shortcut" href="{{ $shortcut['url'] }}">
                                <img src="{{ asset('images/icon/'.$shortcut['icon']) }}" alt="" width="96" height="95">
                                <span>{{ $shortcut['label'] }}</span>
                            </a>
                        @else
                            <span class="home-shortcut">{{ $shortcut['label'] }}</span>
                        @endif
                    </li>
                @endforeach
            </ul>
        </div>
        <x-flash-sale-panel id="san-pham-giam-gia" :items-id="$saleProducts->isNotEmpty() ? 'flash-sale-items' : null"
            :data-home-product-rail="$saleProducts->isNotEmpty() ? '' : null">
            @if ($saleProducts->isEmpty())
                <p class="sale-empty">Chưa có sản phẩm đang giảm giá.</p>
            @else
                <ul class="home-product-rail-list" id="flash-sale-items" aria-label="Sản phẩm đang giảm giá" tabindex="0" data-product-rail-list>
                    @foreach ($saleProducts as $product)
                        <x-sale-card :product="$product" />
                    @endforeach
                </ul>
            @endif

            <div class="home-offers-footer">
                @if ($saleProducts->isNotEmpty())
                    <button type="button" class="home-hero-button home-product-rail-arrow" data-product-rail-scroll="-1" aria-label="Xem sản phẩm giảm giá trước" aria-controls="flash-sale-items" hidden>
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m15 6-6 6 6 6" /></svg>
                    </button>
                @endif
                <a class="link" href="{{ route('sale.index') }}">Xem tất cả</a>
                @if ($saleProducts->isNotEmpty())
                    <button type="button" class="home-hero-button home-product-rail-arrow" data-product-rail-scroll="1" aria-label="Xem sản phẩm giảm giá tiếp theo" aria-controls="flash-sale-items" hidden>
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m9 6 6 6-6 6" /></svg>
                    </button>
                @endif
            </div>
        </x-flash-sale-panel>
    </section>

    <section class="home-section" id="danh-muc" aria-labelledby="danh-muc-title">
        <div class="home-container home-split">
            <div class="home-split-text">
                <x-section-title id="danh-muc-title" title="Thuốc, vitamin và dụng cụ y tế" />
                <ul class="category-rows">
                    @foreach ($categories as $category)
                        <li>
                            <a href="{{ route('categories.show', $category) }}">
                                <span class="category-rows-name">{{ $category->name }}</span>

                                <svg class="m-arrow" width="20" height="20" viewBox="0 0 20 20" aria-hidden="true">
                                    <path class="m-arrow__stem" d="M3 10h13" fill="none" stroke="currentColor"
                                        stroke-width="1.5" />
                                    <path class="m-arrow__head" d="m11 5 5 5-5 5" fill="none" stroke="currentColor"
                                        stroke-width="1.5" />
                                </svg>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
            <figure class="home-split-picture frame frame--photo" data-moment="picture-develops">
                <img src="{{ asset('images/home/blackmores-large.jpg') }}" alt="Hộp Blackmores Bio C 1000mg, 31 viên"
                    width="1300" height="1300" decoding="async">
            </figure>
        </div>
    </section>

    <section class="home-best-sellers" id="san-pham-ban-chay" aria-labelledby="san-pham-ban-chay-title">
        <div class="home-container home-best-sellers-panel" @if ($bestSellers->isNotEmpty()) data-home-product-rail @endif>
            <h2 class="home-best-sellers-title" id="san-pham-ban-chay-title">Sản phẩm bán chạy</h2>

            @if ($bestSellers->isNotEmpty())
                <div class="home-best-sellers-track">
                    <ul class="home-product-rail-list" id="best-seller-items" aria-label="Sản phẩm bán chạy" tabindex="0" data-product-rail-list>
                        @foreach ($bestSellers as $product)
                            <x-best-seller-card :product="$product" />
                        @endforeach
                    </ul>

                    <button type="button" class="home-hero-button home-product-rail-arrow" data-product-rail-scroll="-1" aria-label="Xem sản phẩm bán chạy trước" aria-controls="best-seller-items" hidden>
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m15 6-6 6 6 6" /></svg>
                    </button>
                    <button type="button" class="home-hero-button home-product-rail-arrow" data-product-rail-scroll="1" aria-label="Xem sản phẩm bán chạy tiếp theo" aria-controls="best-seller-items" hidden>
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m9 6 6 6-6 6" /></svg>
                    </button>
                </div>
            @else
                <p class="home-best-sellers-empty">Chưa có sản phẩm bán chạy.</p>
            @endif

            <a class="home-best-sellers-all" href="{{ route('products.index') }}">Xem tất cả sản phẩm</a>
        </div>
    </section>

    @if ($articles->isNotEmpty())
        <section class="home-section home-health" id="goc-suc-khoe" aria-labelledby="goc-suc-khoe-title">
            <div class="home-container">
                <div class="home-section-head">
                    <x-section-title id="goc-suc-khoe-title" title="Góc sức khỏe" />
                    <a class="link" href="{{ route('posts.index') }}">Đọc tất cả bài viết</a>
                </div>
                <div class="home-articles">
                    @foreach ($articles as $article)
                        <article @class(['home-article', 'home-article--featured' => $loop->first])>
                            <a class="home-article-link" href="{{ route('posts.show', $article) }}">
                                @if ($article->cover_url)
                                    <div class="home-article-cover">
                                        <img src="{{ $article->cover_url }}" alt="" loading="lazy" decoding="async">
                                    </div>
                                @endif
                                <div class="home-article-copy">
                                    @if ($loop->first)<p class="home-article-label">Bài viết nổi bật</p>@endif
                                    <h3>{{ $article->title }}</h3>
                                    @if ($loop->first)
                                        <p>{{ $article->healthGuide()['summary'] ?? \Illuminate\Support\Str::limit($article->content, 145, preserveWords: true) }}</p>
                                    @endif
                                    <div class="home-article-meta">
                                        <time datetime="{{ $article->published_at->toDateString() }}">{{ $article->published_at->format('d/m/Y') }}</time>
                                        <span aria-hidden="true">Đọc bài <span>↗</span></span>
                                    </div>
                                </div>
                            </a>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection
