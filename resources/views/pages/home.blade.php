@extends('layouts.app')
@section('title', 'Nhà thuốc trực tuyến cho cả gia đình')
@section('body-class', 'storefront home')
@section('main-class', 'home-main')
@section('content')
    @php
        $homeImages = 'images/optimized/home';
        $bannerSizes = '(max-width: 1023px) calc(100vw - 2 * (50px + clamp(2px, .6vw, 12px))), (max-width: 1147px) calc(100vw - 2 * max(4vw, 50px + .6vw)), 1000px';
        $smallBannerSizes = '(max-width: 639px) calc(100vw - 2 * (50px + clamp(2px, .6vw, 12px))), (max-width: 1147px) calc(61vw - 8px), 660px';
        $promotions = [
            ['image' => 'first', 'sources' => [311, 622, 933], 'width' => 933, 'height' => 252, 'background' => [1452, 720],
                'alt' => 'Chẳng tốn xu nào, quà vẫn ào ào', 'url' => route('products.index')],
            ['image' => 'second', 'sources' => [560, 1000, 1484], 'width' => 1855, 'height' => 569, 'background' => [1468, 844],
                'alt' => 'Trăm nỗi lo da, An Tâm lo nha. Giảm đến 35%', 'url' => route('sale.index')],
        ];
        $smallBanners = [
            'first' => 'Dịu nhẹ bảo vệ da bé từ lần tắm đầu tiên',
            'second' => 'Heviho Kids, siro ho dịu nhẹ cho bé',
            'third' => 'Sưu tầm 3 thẻ AR để đổi 1 hộp PregnaVie',
        ];
        $articleCovers = [
            '/images/health/cancer-guide.jpg' => asset($homeImages.'/health/cancer-guide.webp'),
            '/images/health/blood-pressure.jpg' => asset($homeImages.'/health/blood-pressure.webp'),
            '/images/health/handwashing.jpg' => asset($homeImages.'/health/handwashing.webp'),
        ];
    @endphp

    @push('preloads')
        <link rel="preload" as="image" href="{{ asset($homeImages.'/background/first.webp') }}" fetchpriority="high">
    @endpush

    <section class="home-hero" data-home-carousel="10000" aria-labelledby="home-title">
        @foreach ($promotions as $promotion)
            @php
                $banner = $homeImages.'/banner/'.$promotion['image'];
                [$small, $medium, $large] = $promotion['sources'];
            @endphp
            <div @class(['home-hero-scene', 'is-active' => $loop->first]) data-carousel-slide
                @unless ($loop->first) inert aria-hidden="true" @endunless>
                @unless ($loop->first)<template>@endunless
                <img class="home-hero-background" src="{{ asset($homeImages.'/background/'.$promotion['image'].'.webp') }}"
                    width="{{ $promotion['background'][0] }}" height="{{ $promotion['background'][1] }}" alt=""
                    @if ($loop->first) fetchpriority="high" @else loading="lazy" decoding="async" fetchpriority="low" @endif>
                <div class="home-container home-hero-stage">
                    <a class="home-hero-banner" href="{{ $promotion['url'] }}">
                        <span class="home-hero-art">
                            <img src="{{ asset("$banner-$large.webp") }}"
                                srcset="{{ asset("$banner-$small.webp") }} {{ $small }}w, {{ asset("$banner-$medium.webp") }} {{ $medium }}w, {{ asset("$banner-$large.webp") }} {{ $large }}w"
                                sizes="{{ $bannerSizes }}"
                                alt="{{ $promotion['alt'] }}" width="{{ $promotion['width'] }}" height="{{ $promotion['height'] }}"
                                @if ($loop->first) fetchpriority="high" @else loading="lazy" decoding="async" fetchpriority="low" @endif>
                        </span>
                    </a>
                </div>
                @unless ($loop->first)</template>@endunless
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
                    @foreach ($smallBanners as $image => $caption)
                        @php($banner = $homeImages.'/promotions/'.$image)
                        <div @class(['home-small-slide', 'is-active' => $loop->first]) data-carousel-slide
                            @unless ($loop->first) inert aria-hidden="true" @endunless>
                            @unless ($loop->first)<template>@endunless
                            <img src="{{ asset("$banner-1200.webp") }}" alt="{{ $caption }}"
                                srcset="{{ asset("$banner-480.webp") }} 480w, {{ asset("$banner-800.webp") }} 800w, {{ asset("$banner-1200.webp") }} 1200w"
                                sizes="{{ $smallBannerSizes }}" width="1920" height="587" decoding="async"
                                @unless ($loop->first) loading="lazy" fetchpriority="low" @endunless>
                            @unless ($loop->first)</template>@endunless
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
                        <img src="{{ asset($homeImages.'/promotions/cancer-guide.webp') }}" alt="Hiểu về ung thư từ A–Z"
                            width="811" height="231" decoding="async">
                    @if ($cancerGuide)
                        </a>
                    @endif
                    <img src="{{ asset($homeImages.'/promotions/address.webp') }}" alt="Cập nhật địa chỉ theo nghị quyết mới"
                        width="1215" height="348" decoding="async">
                </div>
            </div>

            <ul class="home-shortcuts" aria-label="Danh mục sản phẩm và tin tức sức khỏe">
                @foreach ($categories as $category)
                    <li>
                        <a class="home-shortcut" href="{{ route('categories.show', $category) }}">{{ $category->name }}</a>
                    </li>
                @endforeach
                <li>
                    <a class="home-shortcut" href="{{ route('posts.index') }}">Tin tức sức khỏe</a>
                </li>
            </ul>
        </div>
        @include('partials.home.flash-sale')
    </section>

    @include('partials.home.trust')

    @include('partials.home.categories')

    @include('partials.home.best-sellers')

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
                                        <img src="{{ $articleCovers[$article->cover_url] ?? $article->cover_url }}" alt="" loading="lazy" decoding="async">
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

    @include('partials.home.order-steps')
@endsection
