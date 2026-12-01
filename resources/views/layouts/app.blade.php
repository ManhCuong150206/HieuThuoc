<!doctype html>
<html lang="vi" data-type="product" data-radius="soft" data-buttons="solid" data-motion>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>@yield('title', 'Nhà thuốc trực tuyến') | An Tâm Pharmacy</title>
    <meta name="description" content="@yield('description', 'An Tâm Pharmacy bán thuốc không kê đơn, vitamin và đồ chăm sóc cá nhân trực tuyến, giao tận nhà với phí 25.000đ mỗi đơn.')">
    <meta name="page-type" content="product">
    <meta name="site-kind" content="other">
    <meta name="theme-color">
    <meta property="og:type" content="website">
    <meta property="og:title" content="@yield('title', 'Nhà thuốc trực tuyến') | An Tâm Pharmacy">
    <meta property="og:description" content="@yield('description', 'An Tâm Pharmacy bán thuốc không kê đơn, vitamin và đồ chăm sóc cá nhân trực tuyến, giao tận nhà với phí 25.000đ mỗi đơn.')">
    <meta property="og:image" content="{{ asset('images/logo2.png') }}">
    <meta name="twitter:card" content="summary_large_image">
    {{-- <link rel="canonical"> waits for the shop's own domain --}}
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    @stack('preloads')
    @php
        $isHome = request()->routeIs('home');
    @endphp
    @vite($isHome
        ? ['resources/css/homepage.css', 'resources/js/homepage.js']
        : ['resources/css/app.css', 'resources/js/app.js'])
    @unless ($isHome)
        <link rel="stylesheet" href="{{ asset('assets/motion/motion.css') }}">
    @endunless
    @stack('styles')
    <script>
        {
            const setThemeColor = () => {
                document.querySelector('meta[name="theme-color"]').content = getComputedStyle(document.documentElement)
                    .getPropertyValue('{{ $isHome ? '--color-paper' : '--color-page-background' }}').trim();
            };
            @if ($isHome)
                window.addEventListener('load', setThemeColor, { once: true });
            @else
                setThemeColor();
            @endif
        }
        @unless ($isHome)
            document.documentElement.classList.add('m-enter', 'mo-js');
            setTimeout(() => document.documentElement.classList.add('m-enter-done'), 700);
            setTimeout(() => document.documentElement.classList.add('mo-safe'), 2500);
        @endunless
    </script>
</head>

<body class="@yield('body-class', 'storefront')">
    @php
        $useToastFeedback = View::hasSection('toast-feedback');
        $toastMessage = $useToastFeedback ? ($errors->any() ? implode(' ', $errors->all()) : session('status')) : null;
        $toastAction = $toastMessage && !$errors->any() ? session('status_action') : null;
    @endphp
    @unless (request()->routeIs('admin.*'))
        @include('partials.header')
    @endunless
    <main id="main-content" class="@yield('main-class')" tabindex="-1">
        @if (session('status') && !$useToastFeedback && !View::hasSection('inline-status'))
            <div class="site-container feedback-message auth-success" role="status">{{ session('status') }}</div>
        @endif
        @if ($errors->any() && !$useToastFeedback && !View::hasSection('inline-validation'))
            <div class="site-container feedback-message feedback-error" role="alert">
                <p>Vui lòng kiểm tra lại thông tin:</p>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        @yield('content')
    </main>
    @unless (request()->routeIs('admin.*'))
        @include('partials.footer')
    @endunless
    @include('partials.health-chat')
    <button type="button" class="back-to-top" data-back-to-top aria-label="Về đầu trang" hidden>
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
            stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M12 19V5m-6 6 6-6 6 6" />
        </svg>
    </button>
    @stack('scripts')
    <div class="ajax-feedback" data-ajax-feedback data-login-url="{{ route('login') }}"
        data-cart-url="{{ route('cart.index') }}"
        @if ($toastMessage) data-state="{{ $errors->any() ? 'error' : 'success' }}" @else hidden @endif>
        <span class="ajax-feedback-mark" aria-hidden="true"></span>
        <div class="ajax-feedback-content">
            <p role="status" aria-live="polite" aria-atomic="true" data-ajax-message>{{ $toastMessage }}</p>
            <a class="ajax-feedback-action" data-ajax-link @if ($toastAction) href="{{ $toastAction['url'] }}" @else hidden @endif>{{ $toastAction['label'] ?? '' }}</a>
        </div>
        <button type="button" class="ajax-feedback-close" aria-label="Đóng thông báo" data-ajax-dismiss>×</button>
    </div>
    @unless ($isHome)
        <script type="module" src="{{ asset('assets/motion/motion.js') }}"></script>
        <script type="module" src="{{ asset('assets/moments/moments.js') }}"></script>
    @endunless
</body>

</html>
