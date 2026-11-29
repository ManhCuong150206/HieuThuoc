<article class="site-container health-article health-feature">
    <div class="health-dateline">
        <x-breadcrumb :items="[['label' => 'Tin tức sức khỏe', 'href' => route('posts.index')]]" />
        <time datetime="{{ $post->published_at->toDateString() }}">Ngày {{ $post->published_at->format('d/m/Y') }}</time>
    </div>

    <div class="health-feature-grid">
        <header class="health-feature-heading" data-enter>
            <h1>{{ $post->title }}</h1>
        </header>

        <nav class="health-feature-nav" aria-labelledby="health-feature-nav-title">
            <p id="health-feature-nav-title" class="health-feature-nav-title">Mục lục</p>
            <ol>
                @foreach ($guide['sections'] as $section)
                    <li><a href="#{{ $section['id'] }}">{{ $section['title'] }}</a></li>
                @endforeach
            </ol>
        </nav>

        <div class="health-feature-body">
            <img class="health-feature-cover" src="{{ $post->cover_url }}" alt="{{ $guide['photo_alt'] }}"
                width="1440" height="810" fetchpriority="high">
            <p class="health-feature-intro">{{ $guide['summary'] }}</p>

            @foreach ($guide['sections'] as $section)
                <section class="health-feature-section" id="{{ $section['id'] }}">
                    <h2>{{ $section['title'] }}</h2>
                    <p>{{ $section['text'] }}</p>
                    @isset($section['after'])<p>{{ $section['after'] }}</p>@endisset
                </section>
            @endforeach

            <footer class="health-sources">
                <h2>Nguồn tham khảo</h2>
                <a href="{{ $guide['source_url'] }}">{{ $guide['source_name'] }}</a>
                @foreach ($guide['extra_sources'] ?? [] as $name => $url)<a href="{{ $url }}">{{ $name }}</a>@endforeach
                <p>Ảnh minh họa · <a href="{{ $guide['photo_url'] }}">{{ $guide['photo_credit'] }}</a></p>
                <a class="news-read" href="{{ route('posts.index') }}"><span aria-hidden="true">←</span> Tất cả tin tức sức khỏe</a>
            </footer>

            @include('pages.posts.comments')
        </div>
    </div>
</article>
