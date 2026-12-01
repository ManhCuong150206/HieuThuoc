@php
// Chỉnh sửa thông tin liên hệ, mạng xã hội và chính sách tại đây
$storeInfo = [
'hotline' => '1900 0000',
'hotline_href' => 'tel:19000000',
'hours' => '08:00 – 21:00, hằng ngày',
'email' => 'cskh@antampharmacy.vn',
'address' => ' TP. Hồ Chí Minh',
'socials' => [
'facebook' => '#',
'zalo' => '#',
'youtube' => '#',
],
'policies' => [

],
];
@endphp

<footer class="site-footer at-footer">
    <div class="site-container">
        <div class="at-footer-main">
            <div class="at-footer-brand">
                <a class="at-footer-logo" href="{{ route('home') }}" aria-label="An Tâm Pharmacy — Trang chủ">
                    <img src="{{ asset(request()->routeIs('home') ? 'images/optimized/home/logo-426.webp' : 'images/logo2.png') }}"
                        @if (request()->routeIs('home'))
                            srcset="{{ asset('images/optimized/home/logo-213.webp') }} 213w, {{ asset('images/optimized/home/logo-426.webp') }} 426w"
                            sizes="121px" loading="lazy" decoding="async"
                        @endif
                        alt="An Tâm Pharmacy" width="426" height="170">
                </a>
                <p class="at-footer-desc">Nhà thuốc trực tuyến: thuốc không kê đơn, vitamin và đồ chăm sóc cá nhân, giao tận nhà.</p>
                <div class="at-footer-socials">
                    <a class="at-footer-social" href="{{ $storeInfo['socials']['facebook'] }}" aria-label="Facebook An Tâm Pharmacy">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z" />
                        </svg>
                    </a>
                    <a class="at-footer-social" href="{{ $storeInfo['socials']['zalo'] }}" aria-label="Zalo An Tâm Pharmacy">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z" />
                        </svg>
                    </a>
                    <a class="at-footer-social" href="{{ $storeInfo['socials']['youtube'] }}" aria-label="YouTube An Tâm Pharmacy">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M2.5 17a24.12 24.12 0 0 1 0-10 2 2 0 0 1 1.4-1.4 49.56 49.56 0 0 1 16.2 0A2 2 0 0 1 21.5 7a24.12 24.12 0 0 1 0 10 2 2 0 0 1-1.4 1.4 49.55 49.55 0 0 1-16.2 0A2 2 0 0 1 2.5 17" />
                            <path d="m10 15 5-3-5-3z" />
                        </svg>
                    </a>
                </div>
            </div>

            <div>
                <h3 class="at-footer-col-title">Danh mục</h3>
                <ul class="at-footer-links">
                    @foreach (($navigationCategories ?? \App\Models\Category::orderBy('id')->get()) as $navigationCategory)
                    <li><a href="{{ route('categories.show', $navigationCategory) }}">{{ $navigationCategory->name }}</a></li>
                    @endforeach
                </ul>
            </div>

            <div>
                <h3 class="at-footer-col-title">Tài khoản</h3>
                <ul class="at-footer-links">
                    <li><a href="{{ route('account.index') }}">Thông tin cá nhân</a></li>
                    <li><a href="{{ route('account.orders') }}">Đơn hàng của tôi</a></li>
                    @guest
                    <li><a href="{{ route('login') }}">Đăng nhập</a></li>
                    @endguest
                </ul>
            </div>

            <div>
                <h3 class="at-footer-col-title">Về An Tâm</h3>
                <ul class="at-footer-links">
                    <li><a href="{{ route('about') }}" @if (request()->routeIs('about')) aria-current="page" @endif>Giới thiệu</a></li>
                    <li><a href="{{ route('posts.index') }}">Tin tức sức khỏe</a></li>
                    <li><a href="{{ route('sale.index') }}">Sản phẩm khuyến mãi</a></li>
                </ul>
            </div>

            <div>
                <h3 class="at-footer-col-title">Liên hệ</h3>
                <a class="at-footer-hotline" href="{{ $storeInfo['hotline_href'] }}">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z" />
                    </svg>
                    {{ $storeInfo['hotline'] }}
                </a>
                <div class="at-footer-contact-list">
                    <p class="at-footer-contact-item">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="12" r="10" />
                            <path d="M12 6v6l4 2" />
                        </svg>
                        <span>{{ $storeInfo['hours'] }}</span>
                    </p>
                    <p class="at-footer-contact-item">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect width="20" height="16" x="2" y="4" rx="2" />
                            <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7" />
                        </svg>
                        <a href="mailto:{{ $storeInfo['email'] }}">{{ $storeInfo['email'] }}</a>
                    </p>
                    <p class="at-footer-contact-item">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z" />
                            <circle cx="12" cy="10" r="3" />
                        </svg>
                        <span>{{ $storeInfo['address'] }}</span>
                    </p>
                </div>
            </div>
        </div>



        <div class="at-footer-bottom">
            <p>© {{ date('Y') }} An Tâm Pharmacy. Bảo lưu mọi quyền.</p>
            <div class="at-footer-policies">
                @foreach ($storeInfo['policies'] as $policy)
                <a href="{{ $policy['url'] }}">{{ $policy['label'] }}</a>@unless ($loop->last)<span aria-hidden="true">·</span>@endunless
                @endforeach
            </div>
            @yield('footer-credit')
        </div>
    </div>
</footer>
