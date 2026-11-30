@php
    $categoryMeta = [
        'Thuốc không kê đơn' => [
            'theme' => 'mint',
            'featured' => true,
            'icon' => 'capsule',
            'desc' => 'Giảm đau, hạ sốt, cảm cúm, tiêu hóa… mua ngay, không cần đơn.',
        ],
        'Thực phẩm chức năng' => [
            'theme' => 'peach',
            'featured' => false,
            'icon' => 'leaf',
            'desc' => 'Vitamin, khoáng chất và hỗ trợ sức khỏe mỗi ngày.',
        ],
        'Dụng cụ y tế' => [
            'theme' => 'sky',
            'featured' => false,
            'icon' => 'stethoscope',
            'desc' => 'Máy đo huyết áp, nhiệt kế, băng gạc, khẩu trang.',
        ],
        'Thuốc kê đơn' => [
            'theme' => 'sand',
            'featured' => false,
            'icon' => 'rx',
            'rx' => true,
            'desc' => 'Thuốc theo chỉ định, cần có đơn của bác sĩ.',
        ],
        'Chăm sóc cá nhân' => [
            'theme' => 'blush',
            'featured' => false,
            'icon' => 'droplet',
            'desc' => 'Chăm sóc răng miệng, da, tóc và vệ sinh hằng ngày.',
        ],
    ];
@endphp

<section class="home-container at-cats" id="danh-muc" aria-labelledby="danh-muc-title">
    <div class="at-cats-head">
        <div>
            <p class="at-cats-eyebrow">Danh mục sản phẩm</p>
            <h2 class="at-cats-title" id="danh-muc-title">Mua sắm theo nhu cầu</h2>
            <p class="at-cats-desc">Chọn nhóm sản phẩm phù hợp với nhu cầu chăm sóc sức khỏe của bạn.</p>
        </div>
        <a class="at-cats-all" href="{{ route('products.index') }}">
            <span>Xem tất cả sản phẩm</span>
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M5 12h14" /><path d="m12 5 7 7-7 7" />
            </svg>
        </a>
    </div>

    <div class="at-cats-grid">
        @foreach ($categories as $category)
            @php
                $meta = $categoryMeta[$category->name] ?? [
                    'theme' => 'mint',
                    'featured' => false,
                    'icon' => 'capsule',
                    'desc' => 'Khám phá các sản phẩm thuộc nhóm '.$category->name.'.',
                ];
                $isFeatured = $meta['featured'] ?? false;
            @endphp
            <a @class([
                'at-cat-card',
                'at-cat-card--'.$meta['theme'],
                'at-cat-card--featured' => $isFeatured,
            ]) href="{{ route('categories.show', $category) }}">
                <div class="at-cat-top">
                    <span class="at-cat-icon" aria-hidden="true">
                        @if ($meta['icon'] === 'capsule')
                            <svg width="{{ $isFeatured ? 38 : 30 }}" height="{{ $isFeatured ? 38 : 30 }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                                <path d="m10.5 20.5 10-10a4.95 4.95 0 1 0-7-7l-10 10a4.95 4.95 0 1 0 7 7Z" />
                                <path d="m8.5 8.5 7 7" />
                            </svg>
                        @elseif ($meta['icon'] === 'leaf')
                            <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z" />
                                <path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12" />
                            </svg>
                        @elseif ($meta['icon'] === 'stethoscope')
                            <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M4.8 2.3A.3.3 0 1 0 5 2H4a2 2 0 0 0-2 2v5a6 6 0 0 0 6 6v0a6 6 0 0 0 6-6V4a2 2 0 0 0-2-2h-1a.2.2 0 1 0 .3.3" />
                                <path d="M8 15v1a6 6 0 0 0 6 6v0a6 6 0 0 0 6-6v-4" />
                                <circle cx="20" cy="10" r="2" />
                            </svg>
                        @elseif ($meta['icon'] === 'rx')
                            <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                                <path d="M14 2v6h6" />
                                <path d="M8 13h3a2 2 0 0 0 0-4H8v8" />
                                <path d="m11 13 4 4" />
                                <path d="m15 13-4 4" />
                            </svg>
                        @else
                            <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12 2.69l5.66 5.66a8 8 0 1 1-11.31 0z" />
                            </svg>
                        @endif
                    </span>

                    @if (!empty($meta['rx']))
                        <span class="at-cat-rx">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10Z" />
                            </svg>
                            Cần đơn bác sĩ
                        </span>
                    @endif
                </div>

                <div class="at-cat-body">
                    <div class="at-cat-copy">
                        <h3 class="at-cat-name">{{ $category->name }}</h3>
                        <p class="at-cat-text">{{ $meta['desc'] }}</p>
                        @if ($isFeatured)
                            <span class="at-cat-pill">
                                <span>Khám phá ngay</span>
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M5 12h14" /><path d="m12 5 7 7-7 7" />
                                </svg>
                            </span>
                        @endif
                    </div>

                    @unless ($isFeatured)
                        <span class="at-cat-arrow" aria-hidden="true">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M5 12h14" /><path d="m12 5 7 7-7 7" />
                            </svg>
                        </span>
                    @endunless
                </div>

                <svg class="at-cat-watermark" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    @if ($meta['icon'] === 'capsule')
                        <path d="m10.5 20.5 10-10a4.95 4.95 0 1 0-7-7l-10 10a4.95 4.95 0 1 0 7 7Z" /><path d="m8.5 8.5 7 7" />
                    @elseif ($meta['icon'] === 'leaf')
                        <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z" /><path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12" />
                    @elseif ($meta['icon'] === 'stethoscope')
                        <path d="M4.8 2.3A.3.3 0 1 0 5 2H4a2 2 0 0 0-2 2v5a6 6 0 0 0 6 6v0a6 6 0 0 0 6-6V4a2 2 0 0 0-2-2h-1a.2.2 0 1 0 .3.3" /><path d="M8 15v1a6 6 0 0 0 6 6v0a6 6 0 0 0 6-6v-4" /><circle cx="20" cy="10" r="2" />
                    @elseif ($meta['icon'] === 'rx')
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" /><path d="M14 2v6h6" />
                    @else
                        <path d="M12 2.69l5.66 5.66a8 8 0 1 1-11.31 0z" />
                    @endif
                </svg>
            </a>
        @endforeach
    </div>
</section>
