@php
    // Chỉnh sửa thông tin liên hệ, mạng xã hội và chính sách tại đây
    $storeInfo = [
        'hotline' => '1900 0000',
        'hotline_href' => 'tel:19000000',
        'hours' => '08:00 – 21:00, hằng ngày',
        'email' => 'cskh@antampharmacy.vn',
        'address' => 'Số ..., đường ..., TP. Hồ Chí Minh',
        'socials' => [
            'facebook' => '#',
            'zalo' => '#',
            'youtube' => '#',
        ],
        'policies' => [
            ['label' => 'Chính sách bảo mật', 'url' => '#'],
            ['label' => 'Điều khoản sử dụng', 'url' => '#'],
            ['label' => 'Chính sách đổi trả', 'url' => '#'],
        ],
    ];
    // Nội dung mẫu dải cam kết — chỉnh theo chính sách thật của nhà thuốc
    $trustItems = [
        ['icon' => 'shield', 'title' => 'Sản phẩm chính hãng', 'sub' => 'Nguồn gốc rõ ràng, có hóa đơn'],
        ['icon' => 'chat', 'title' => 'Dược sĩ tư vấn', 'sub' => 'Hỗ trợ giải đáp khi dùng thuốc'],
        ['icon' => 'truck', 'title' => 'Giao tận nhà', 'sub' => 'Đóng gói cẩn thận, giao nhanh'],
        ['icon' => 'lock', 'title' => 'Thanh toán an toàn', 'sub' => 'Bảo mật thông tin thanh toán'],
    ];
@endphp

<footer class="site-footer at-footer">
    <div class="at-footer-trust">
        <div class="site-container at-footer-trust-grid">
            @foreach ($trustItems as $item)
                <div class="at-footer-trust-item">
                    <span class="at-footer-trust-icon" aria-hidden="true">
                        @if ($item['icon'] === 'shield')
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10Z" />
                                <path d="m9 12 2 2 4-4" />
                            </svg>
                        @elseif ($item['icon'] === 'chat')
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z" />
                            </svg>
                        @elseif ($item['icon'] === 'truck')
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M14 18V6a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2v11a1 1 0 0 0 1 1h2" />
                                <path d="M15 18H9" />
                                <path d="M19 18h2a1 1 0 0 0 1-1v-3.65a1 1 0 0 0-.22-.624l-3.48-4.35A1 1 0 0 0 17.52 8H14" />
                                <circle cx="17" cy="18" r="2" />
                                <circle cx="7" cy="18" r="2" />
                            </svg>
                        @else
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3" y="11" width="18" height="11" rx="2" ry="2" />
                                <path d="M7 11V7a5 5 0 0 1 10 0v4" />
                            </svg>
                        @endif
                    </span>
                    <div>
                        <p class="at-footer-trust-title">{{ $item['title'] }}</p>
                        <p class="at-footer-trust-sub">{{ $item['sub'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <div class="site-container">
        <div class="at-footer-main">
            <div class="at-footer-brand">
                <a class="at-footer-logo" href="{{ route('home') }}" aria-label="An Tâm Pharmacy — Trang chủ">
                    <img src="{{ asset('images/logo2.png') }}" alt="An Tâm Pharmacy" width="426" height="170">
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
                            <circle cx="12" cy="12" r="10" /><path d="M12 6v6l4 2" />
                        </svg>
                        <span>{{ $storeInfo['hours'] }}</span>
                    </p>
                    <p class="at-footer-contact-item">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect width="20" height="16" x="2" y="4" rx="2" /><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7" />
                        </svg>
                        <a href="mailto:{{ $storeInfo['email'] }}">{{ $storeInfo['email'] }}</a>
                    </p>
                    <p class="at-footer-contact-item">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z" /><circle cx="12" cy="10" r="3" />
                        </svg>
                        <span>{{ $storeInfo['address'] }}</span>
                    </p>
                </div>
            </div>
        </div>

        <p class="at-footer-disclaimer">
            Thông tin trên website chỉ mang tính chất tham khảo, không thay thế chẩn đoán hoặc chỉ định của bác sĩ. Vui lòng đọc kỹ hướng dẫn sử dụng và hỏi ý kiến dược sĩ/bác sĩ trước khi dùng thuốc.
        </p>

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
