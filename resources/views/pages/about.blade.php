@extends('layouts.app')

@section('title', 'Giới thiệu')
@section('description', 'Tìm hiểu An Tâm Pharmacy, nhà thuốc trực tuyến với thuốc không kê đơn, vitamin, dụng cụ y tế và sản phẩm chăm sóc cá nhân giao tận nhà.')
@section('main-class', 'about-page')

@section('content')
    <section class="hero about-hero" aria-labelledby="about-title" data-enter>
        <div class="site-container wrap">
            <x-breadcrumb :items="[['label' => 'Giới thiệu']]" />
            <div class="hero-text about-grid">
                <div class="about-hero-copy">
                    <h1 id="about-title" data-enter-whole>Về An Tâm Pharmacy</h1>
                    <p class="hero__lead">An Tâm là nhà thuốc trực tuyến dành cho nhu cầu chăm sóc sức khỏe hằng ngày. Bạn có thể tìm thuốc không kê đơn, vitamin, dụng cụ y tế và sản phẩm chăm sóc cá nhân rồi đặt giao tận nhà.</p>
                    <x-button :href="route('products.index')">Xem sản phẩm</x-button>
                </div>
                <figure class="about-photo about-hero-photo hero__media">
                    <img src="{{ asset('images/about-packing.webp') }}" alt="Đôi tay đặt hộp sản phẩm chăm sóc cá nhân vào thùng giao hàng"
                        width="1200" height="900" fetchpriority="high">
                </figure>
            </div>
        </div>
    </section>

    <section class="about-guide" aria-labelledby="about-guide-title">
        <div class="site-container wrap about-grid">
            <div class="about-guide-copy">
                <h2 id="about-guide-title">Trước và sau khi đặt hàng</h2>
                <dl class="about-guide-list">
                    <div>
                        <dt>Tìm hiểu sản phẩm</dt>
                        <dd>Xem giá, thành phần và hướng dẫn sử dụng trên trang chi tiết sản phẩm.</dd>
                    </div>
                    <div>
                        <dt>Theo dõi đơn hàng</dt>
                        <dd>Xem phí giao hàng trước khi xác nhận và theo dõi trạng thái trong mục Đơn hàng của tôi.</dd>
                    </div>
                    <div>
                        <dt>Đọc thêm về sức khỏe</dt>
                        <dd>Tìm các bài viết về vận động, vệ sinh cá nhân và chăm sóc sức khỏe tại nhà.</dd>
                    </div>
                </dl>
                <x-button variant="outline" :href="route('posts.index')">Đọc tin sức khỏe</x-button>
            </div>
            <figure class="about-photo about-guide-photo" data-moment="picture-develops">
                <img src="{{ asset('images/health/blood-pressure.jpg') }}" alt="Người dùng máy đo huyết áp tại nhà"
                    width="1280" height="1146" loading="lazy" decoding="async">
            </figure>
        </div>
    </section>
@endsection

@section('footer-credit')
    <p>Ảnh đo huyết áp của <a class="about-photo-credit" href="{{ config('health_articles')['/images/health/blood-pressure.jpg']['photo_url'] }}">Beendy234 (CC0)</a></p>
@endsection
