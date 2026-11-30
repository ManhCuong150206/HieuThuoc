<!doctype html>
<html lang="vi">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>@yield('title', 'Quản trị') | An Tâm Pharmacy</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">

    <link rel="stylesheet" href="{{ asset('admin-assets/libs/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('admin-assets/libs/bootstrap-icons/bootstrap-icons.css') }}">
    @stack('styles')
    <link rel="stylesheet" href="{{ asset('admin-assets/css/admin.css') }}">
    @vite(['resources/js/app.js'])
</head>

<body class="@yield('body-class', 'admin')">
    @php
        $authAccount = auth()->user();
        $displayName = $authAccount?->profile?->full_name ?: ($authAccount?->username ?? 'Quản trị viên');
        $displayEmail = trim($authAccount?->profile?->email ?? '');
        $initials = mb_strtoupper(mb_substr($displayName, 0, 1, 'UTF-8'), 'UTF-8');

        $useToastFeedback = View::hasSection('toast-feedback');
        $toastMessage = $useToastFeedback ? ($errors->any() ? implode(' ', $errors->all()) : session('status')) : null;
        $toastAction = $toastMessage && !$errors->any() ? session('status_action') : null;

        $resourceIcons = [
            'products' => 'bi-capsule',
            'categories' => 'bi-grid',
            'promotions' => 'bi-percent',
            'vouchers' => 'bi-ticket-perforated',
            'posts' => 'bi-newspaper',
        ];
    @endphp

    <aside class="sidebar-wrapper" id="sidebar" aria-label="Điều hướng quản trị">
        <a href="{{ route('admin.dashboard') }}" class="sidebar-brand adm-brand">
            <img src="{{ asset('images/logo-mark.png') }}" alt="An Tâm Pharmacy" class="adm-brand-logo">
            <span class="adm-brand-text">
                <span class="adm-brand-name">An Tâm Pharmacy</span>
                <span class="adm-brand-sub">Quản trị</span>
            </span>
        </a>

        <nav class="adm-sidebar-scroll" aria-label="Menu quản trị">
            <div class="sidebar-menu-section">
                <div class="sidebar-menu-title">Tổng quan</div>
                <ul class="sidebar-menu-list">
                    <li class="sidebar-menu-item">
                        <a href="{{ route('admin.dashboard') }}"
                           @class(['sidebar-menu-link', 'active' => request()->routeIs('admin.dashboard')])
                           @if (request()->routeIs('admin.dashboard')) aria-current="page" @endif
                           title="Tổng quan">
                            <i class="bi bi-speedometer2" aria-hidden="true"></i>
                            <span>Tổng quan</span>
                        </a>
                    </li>
                </ul>
            </div>

            <div class="sidebar-menu-section">
                <div class="sidebar-menu-title">Quản lý cửa hàng</div>
                <ul class="sidebar-menu-list">
                    <li class="sidebar-menu-item">
                        <a href="{{ route('admin.orders.index') }}"
                           @class(['sidebar-menu-link', 'active' => request()->routeIs('admin.orders.*')])
                           @if (request()->routeIs('admin.orders.*')) aria-current="page" @endif
                           title="Đơn hàng">
                            <i class="bi bi-receipt" aria-hidden="true"></i>
                            <span>Đơn hàng</span>
                        </a>
                    </li>
                    @foreach ($adminResources as $menuResource)
                        @php($isCurrentResource = request()->route('resource') === $menuResource->value)
                        <li class="sidebar-menu-item">
                            <a href="{{ route('admin.resources.index', $menuResource->value) }}"
                               @class(['sidebar-menu-link', 'active' => $isCurrentResource])
                               @if ($isCurrentResource) aria-current="page" @endif
                               title="{{ $menuResource->label() }}">
                                <i class="bi {{ $resourceIcons[$menuResource->value] ?? 'bi-folder' }}" aria-hidden="true"></i>
                                <span>{{ $menuResource->label() }}</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div class="sidebar-menu-section">
                <div class="sidebar-menu-title">Khách hàng &amp; Phản hồi</div>
                <ul class="sidebar-menu-list">
                    <li class="sidebar-menu-item">
                        <a href="{{ route('admin.customers.index') }}"
                           @class(['sidebar-menu-link', 'active' => request()->routeIs('admin.customers.*')])
                           @if (request()->routeIs('admin.customers.*')) aria-current="page" @endif
                           title="Khách hàng">
                            <i class="bi bi-people" aria-hidden="true"></i>
                            <span>Khách hàng</span>
                        </a>
                    </li>
                    <li class="sidebar-menu-item">
                        <a href="{{ route('admin.reviews.index') }}"
                           @class(['sidebar-menu-link', 'active' => request()->routeIs('admin.reviews.*')])
                           @if (request()->routeIs('admin.reviews.*')) aria-current="page" @endif
                           title="Đánh giá">
                            <i class="bi bi-chat-left-text" aria-hidden="true"></i>
                            <span>Đánh giá</span>
                        </a>
                    </li>
                </ul>
            </div>

            <div class="sidebar-menu-section">
                <div class="sidebar-menu-title">Cửa hàng</div>
                <ul class="sidebar-menu-list">
                    <li class="sidebar-menu-item">
                        <a href="{{ route('home') }}" class="sidebar-menu-link" title="Xem cửa hàng">
                            <i class="bi bi-shop" aria-hidden="true"></i>
                            <span>Xem cửa hàng</span>
                        </a>
                    </li>
                </ul>
            </div>
        </nav>

        <div class="sidebar-profile">
            <div class="sidebar-profile-img d-flex align-items-center justify-content-center fw-bold text-lime" aria-hidden="true">
                {{ $initials }}
            </div>
            <div class="sidebar-profile-info">
                <div class="sidebar-profile-name">{{ $displayName }}</div>
                @if ($displayEmail)
                    <div class="sidebar-profile-email">{{ $displayEmail }}</div>
                @endif
            </div>
        </div>
    </aside>

    <div class="main-wrapper">
        <header class="navbar-custom adm-navbar">
            <div class="navbar-left">
                <button class="btn-desktop-toggle d-none d-xl-flex align-items-center justify-content-center"
                        type="button" id="desktop-sidebar-toggle" aria-label="Thu gọn thanh bên" aria-pressed="false">
                    <i class="bi bi-chevron-bar-left" aria-hidden="true"></i>
                </button>
                <button class="sidebar-toggle-btn" type="button" id="sidebar-toggle" aria-label="Mở menu điều hướng" aria-expanded="false" aria-controls="sidebar">
                    <i class="bi bi-list" aria-hidden="true"></i>
                </button>

                <div class="adm-nav-context">
                    <span class="adm-nav-title">@yield('title', 'Quản trị')</span>
                    <span class="adm-nav-crumb">An Tâm Pharmacy · Quản trị</span>
                </div>
            </div>

            <div class="navbar-actions">
                <a href="{{ route('home') }}" class="btn-custom btn-custom-light btn-custom-sm d-none d-sm-inline-flex">
                    <i class="bi bi-box-arrow-up-right" aria-hidden="true"></i>
                    <span>Xem cửa hàng</span>
                </a>

                <div class="dropdown">
                    <button class="navbar-profile-btn dropdown-toggle" type="button" data-bs-toggle="dropdown"
                            aria-expanded="false" id="profile-dropdown">
                        <span class="navbar-profile-img d-inline-flex align-items-center justify-content-center bg-forest-medium text-white fw-bold" aria-hidden="true">
                            {{ $initials }}
                        </span>
                        <span class="navbar-profile-name d-none d-md-inline">{{ $displayName }}</span>
                        <i class="bi bi-chevron-down navbar-profile-caret" aria-hidden="true"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end dropdown-menu-custom" aria-labelledby="profile-dropdown">
                        <li class="dropdown-header">{{ $displayName }}</li>
                        @if ($displayEmail)
                            <li><span class="dropdown-item-text small text-muted px-3 pb-2 d-block">{{ $displayEmail }}</span></li>
                        @endif
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger w-100 border-0 bg-transparent">
                                    <i class="bi bi-box-arrow-right" aria-hidden="true"></i>
                                    <span>Đăng xuất</span>
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </header>

        <main id="main-content" class="adm-content-wrap" tabindex="-1">
            @if (session('status') && !$useToastFeedback && !View::hasSection('inline-status'))
                <div class="alert-custom alert-custom-success" role="status" data-auto-dismiss>
                    <i class="bi bi-check-circle-fill alert-custom-icon" aria-hidden="true"></i>
                    <div class="alert-custom-content">{{ session('status') }}</div>
                    <button class="alert-custom-close" type="button" aria-label="Đóng thông báo">
                        <i class="bi bi-x-lg" aria-hidden="true"></i>
                    </button>
                </div>
            @endif

            @if (session('error') && !$useToastFeedback)
                <div class="alert-custom alert-custom-danger" role="alert" data-auto-dismiss>
                    <i class="bi bi-exclamation-triangle-fill alert-custom-icon" aria-hidden="true"></i>
                    <div class="alert-custom-content">{{ session('error') }}</div>
                    <button class="alert-custom-close" type="button" aria-label="Đóng thông báo">
                        <i class="bi bi-x-lg" aria-hidden="true"></i>
                    </button>
                </div>
            @endif

            @if (session('warning') && !$useToastFeedback)
                <div class="alert-custom alert-custom-warning" role="status" data-auto-dismiss>
                    <i class="bi bi-exclamation-circle-fill alert-custom-icon" aria-hidden="true"></i>
                    <div class="alert-custom-content">{{ session('warning') }}</div>
                    <button class="alert-custom-close" type="button" aria-label="Đóng thông báo">
                        <i class="bi bi-x-lg" aria-hidden="true"></i>
                    </button>
                </div>
            @endif

            @if ($errors->any() && !$useToastFeedback && !View::hasSection('inline-validation'))
                <div class="alert-custom alert-custom-danger" role="alert">
                    <i class="bi bi-exclamation-triangle-fill alert-custom-icon" aria-hidden="true"></i>
                    <div class="alert-custom-content">
                        <strong>Vui lòng kiểm tra lại thông tin:</strong>
                        <ul class="mb-0 mt-1 ps-3">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    <button class="alert-custom-close" type="button" aria-label="Đóng thông báo">
                        <i class="bi bi-x-lg" aria-hidden="true"></i>
                    </button>
                </div>
            @endif

            @yield('admin-content')
        </main>

        <footer class="footer-custom">
            <div class="footer-left">
                <span class="footer-logo">An Tâm Pharmacy</span>
                <span class="footer-separator" aria-hidden="true">|</span>
                <span class="footer-copy">&copy; {{ date('Y') }} An Tâm Pharmacy</span>
            </div>
            <div class="footer-right">
                <ul class="footer-links">
                    <li><a href="{{ route('admin.dashboard') }}" class="footer-link">Tổng quan</a></li>
                    <li><a href="{{ route('home') }}" class="footer-link">Trang cửa hàng</a></li>
                </ul>
            </div>
        </footer>
    </div>

    <div class="ajax-feedback" data-ajax-feedback data-login-url="{{ route('login') }}"
         data-cart-url="{{ route('cart.index') }}"
         @if ($toastMessage) data-state="{{ $errors->any() ? 'error' : 'success' }}" @else hidden @endif>
        <span class="ajax-feedback-mark" aria-hidden="true"></span>
        <div class="ajax-feedback-content">
            <p role="status" aria-live="polite" aria-atomic="true" data-ajax-message>{{ $toastMessage }}</p>
            <a class="ajax-feedback-action" data-ajax-link
               @if ($toastAction) href="{{ $toastAction['url'] }}" @else hidden @endif>{{ $toastAction['label'] ?? '' }}</a>
        </div>
        <button type="button" class="ajax-feedback-close" aria-label="Đóng thông báo" data-ajax-dismiss>&times;</button>
    </div>

    <script src="{{ asset('admin-assets/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('admin-assets/js/admin.js') }}"></script>
    @stack('scripts')
</body>

</html>
