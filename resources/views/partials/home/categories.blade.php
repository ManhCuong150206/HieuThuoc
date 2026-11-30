@php
    $categoryMeta = [
        'Thuốc không kê đơn' => [
            'theme' => 'mint',
            'featured' => true,
            'desc' => 'Giảm đau, hạ sốt, cảm cúm, tiêu hóa… mua ngay, không cần đơn.',
        ],
        'Thực phẩm chức năng' => [
            'theme' => 'peach',
            'featured' => false,
            'desc' => 'Vitamin, khoáng chất và hỗ trợ sức khỏe mỗi ngày.',
        ],
        'Dụng cụ y tế' => [
            'theme' => 'sky',
            'featured' => false,
            'desc' => 'Máy đo huyết áp, nhiệt kế, băng gạc, khẩu trang.',
        ],
        'Thuốc kê đơn' => [
            'theme' => 'sand',
            'featured' => false,
            'rx' => true,
            'desc' => 'Thuốc theo chỉ định, cần có đơn của bác sĩ.',
        ],
        'Chăm sóc cá nhân' => [
            'theme' => 'blush',
            'featured' => false,
            'desc' => 'Chăm sóc răng miệng, da, tóc và vệ sinh hằng ngày.',
        ],
    ];
@endphp

<section class="at-cats" id="danh-muc" aria-labelledby="danh-muc-title">
    <div class="at-cats-inner">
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
                        'desc' => 'Khám phá các sản phẩm thuộc nhóm '.$category->name.'.',
                    ];
                    $isFeatured = $meta['featured'] ?? false;
                @endphp
                <a @class([
                    'at-cat-card',
                    'at-cat-card--'.$meta['theme'],
                    'at-cat-card--featured' => $isFeatured,
                ]) href="{{ route('categories.show', $category) }}">
                    @if (!empty($meta['rx']))
                        <span class="at-cat-rx">Cần đơn bác sĩ</span>
                    @endif

                    <div class="at-cat-body">
                        <h3 class="at-cat-name">{{ $category->name }}</h3>
                        <p class="at-cat-text">{{ $meta['desc'] }}</p>
                        @if ($isFeatured)
                            <span class="at-cat-pill">
                                Khám phá ngay
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M5 12h14" /><path d="m12 5 7 7-7 7" />
                                </svg>
                            </span>
                        @else
                            <span class="at-cat-arrow" aria-hidden="true">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M5 12h14" /><path d="m12 5 7 7-7 7" />
                                </svg>
                            </span>
                        @endif
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>
