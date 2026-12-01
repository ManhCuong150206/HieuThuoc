@php
    $account = auth()->user();
    $accountUrl = $account ? route($account->isAdmin() ? 'admin.dashboard' : 'account.index') : route('login');
    $accountLabel = $account ? 'Tài khoản '.$account->username : 'Đăng nhập';
@endphp

<header class="site-header nav at-header" data-site-header>
    <a class="skip-link" href="#main-content">Bỏ qua, đến nội dung chính</a>

    <div class="header-top">
        <div class="site-container header-main">
            <a class="header-logo" href="{{ route('home') }}" aria-label="An Tâm Pharmacy — Trang chủ">
                <img src="{{ asset(request()->routeIs('home') ? 'images/optimized/home/logo-426.webp' : 'images/logo2.png') }}"
                    @if (request()->routeIs('home'))
                        srcset="{{ asset('images/optimized/home/logo-213.webp') }} 213w, {{ asset('images/optimized/home/logo-426.webp') }} 426w"
                        sizes="(max-width: 639px) 111px, (max-width: 1023px) 123px, 146px"
                    @endif
                    alt="An Tâm Pharmacy" width="426" height="170">
            </a>

            <form class="header-search" role="search" action="{{ route('products.index') }}" method="GET">
                <label for="header-search-bar" class="sr-only">Tìm sản phẩm</label>
                <input id="header-search-bar" type="search" name="q" value="{{ request('q') }}" maxlength="100"
                    placeholder="Tìm thuốc, vitamin, đồ chăm sóc…">
                <button type="submit" class="search-submit" aria-label="Tìm kiếm">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="11" cy="11" r="7" />
                        <path d="m20 20-3.5-3.5" />
                    </svg>
                    <span>Tìm kiếm</span>
                </button>
            </form>

            <div class="header-actions">
                <a class="header-action header-account @if (request()->routeIs('account.*', 'login', 'register')) is-active @endif"
                    href="{{ $accountUrl }}" aria-label="{{ $accountLabel }}">
                    <span class="header-account-icon" aria-hidden="true">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                            <circle cx="12" cy="7" r="4" />
                        </svg>
                    </span>
                    <span class="header-account-label">{{ $account?->username ?? 'Đăng nhập' }}</span>
                </a>

                <a class="header-action header-cart @if (request()->routeIs('cart.*', 'checkout.*')) is-active @endif"
                    href="{{ route('cart.index') }}" aria-label="Giỏ hàng, {{ $cartQuantity }} sản phẩm" data-cart-link>
                    <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z" />
                        <path d="M3 6h18" />
                        <path d="M16 10a4 4 0 0 1-8 0" />
                    </svg>
                    <span class="header-cart-label">Giỏ hàng</span>
                    <span class="header-cart-count" data-cart-count>{{ $cartQuantity }}</span>
                </a>

                @auth
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="header-logout">Đăng xuất</button>
                    </form>
                @endauth
            </div>

            <button type="button" class="header-toggle" aria-label="Mở menu" aria-expanded="false"
                aria-controls="header-drawer" data-nav-toggle>
                <span class="header-toggle-bars" aria-hidden="true"></span>
            </button>
        </div>
    </div>

    <div class="header-drawer" id="header-drawer">
        <nav class="site-container header-navigation" aria-label="Điều hướng chính">
            <ul class="header-menu">
                <li>
                    <a class="header-menu-link" href="{{ route('home') }}" @if (request()->routeIs('home')) aria-current="page" @endif>Trang chủ</a>
                </li>
                <li>
                    <details class="header-categories" data-nav-categories>
                        <summary @class(['header-menu-link', 'is-current' => request()->routeIs('categories.show', 'products.*')])>
                            Danh mục
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="m6 9 6 6 6-6" />
                            </svg>
                        </summary>
                        <ul class="header-category-list" id="header-category-list">
                            <li>
                                <a href="{{ route('products.index') }}" @if (request()->routeIs('products.index')) aria-current="page" @endif>Tất cả sản phẩm</a>
                            </li>
                            @foreach ($navigationCategories as $navigationCategory)
                                <li>
                                    <a href="{{ route('categories.show', $navigationCategory) }}"
                                        @if (request()->routeIs('categories.show') &&
                                                (string) request()->route('category')?->id === (string) $navigationCategory->id) aria-current="page" @endif>{{ $navigationCategory->name }}</a>
                                </li>
                            @endforeach
                        </ul>
                    </details>
                </li>
                <li>
                    <a class="header-menu-link" href="{{ route('about') }}" @if (request()->routeIs('about')) aria-current="page" @endif>Giới thiệu</a>
                </li>
                <li>
                    <button type="button" class="header-menu-link" aria-controls="health-chat-panel"
                        aria-haspopup="dialog" aria-expanded="false" data-chat-open>Tư vấn</button>
                </li>
                <li>
                    <a class="header-menu-link" href="{{ route('posts.index') }}" @if (request()->routeIs('posts.*')) aria-current="page" @endif>Tin tức sức khỏe</a>
                </li>
            </ul>
        </nav>
        <div class="site-container header-drawer-extra">
            @auth
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn--secondary full-width">Đăng xuất</button>
                </form>
            @else
                <a class="btn btn--secondary" href="{{ route('register') }}">Đăng ký tài khoản</a>
            @endauth
        </div>
    </div>
</header>
