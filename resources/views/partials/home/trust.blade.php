@php
    $trustItems = [
        ['icon' => 'shield', 'title' => 'Sản phẩm chính hãng', 'sub' => 'Nguồn gốc rõ ràng, có hóa đơn'],
        ['icon' => 'chat', 'title' => 'Dược sĩ tư vấn', 'sub' => 'Hỗ trợ giải đáp khi dùng thuốc'],
        ['icon' => 'truck', 'title' => 'Giao tận nhà', 'sub' => 'Đóng gói cẩn thận, giao nhanh'],
        ['icon' => 'lock', 'title' => 'Thanh toán an toàn', 'sub' => 'Bảo mật thông tin thanh toán'],
    ];
@endphp

<section class="at-trust" aria-label="Cam kết của An Tâm">
    <ul class="site-container at-trust-grid">
        @foreach ($trustItems as $item)
            <li class="at-trust-item">
                <span class="at-trust-icon" aria-hidden="true">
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
                    <p class="at-trust-title">{{ $item['title'] }}</p>
                    <p class="at-trust-sub">{{ $item['sub'] }}</p>
                </div>
            </li>
        @endforeach
    </ul>
</section>
