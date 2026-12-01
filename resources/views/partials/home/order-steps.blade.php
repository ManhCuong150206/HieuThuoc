<section class="home-section home-order-steps" aria-labelledby="home-order-steps-title">
    <div class="home-container">
        <x-section-title id="home-order-steps-title" title="Cách đặt hàng tại An Tâm" />

        <ol class="home-order-steps-list" role="list">
            <li>
                <div class="home-order-step-art">
                    <img src="{{ asset('images/optimized/home/order/account.webp') }}" alt=""
                        width="457" height="340" loading="lazy" decoding="async">
                </div>
                <h3>1. Đăng nhập vào An Tâm</h3>
                <p>
                    @guest
                        <a class="text-action" href="{{ route('login') }}">Đăng nhập</a> hoặc
                        <a class="text-action" href="{{ route('register') }}">tạo tài khoản</a> để bắt đầu mua hàng.
                    @else
                        Dùng <a class="text-action" href="{{ route('account.index') }}">tài khoản An Tâm</a> của bạn để đặt hàng.
                    @endguest
                </p>
            </li>
            <li>
                <div class="home-order-step-art">
                    <img src="{{ asset('images/optimized/home/order/products.webp') }}" alt=""
                        width="670" height="400" loading="lazy" decoding="async">
                </div>
                <h3>2. Chọn sản phẩm và đặt hàng</h3>
                <p><a class="text-action" href="{{ route('products.index') }}">Chọn sản phẩm</a>, thêm vào giỏ rồi điền địa chỉ giao hàng khi thanh toán.</p>
            </li>
            <li>
                <div class="home-order-step-art">
                    <img src="{{ asset('images/optimized/home/order/delivery.webp') }}" alt=""
                        width="670" height="401" loading="lazy" decoding="async">
                </div>
                <h3>3. Nhận hàng tận nhà</h3>
                <p><a class="text-action" href="{{ route('account.orders') }}">Theo dõi đơn hàng</a> và nhận hàng tại địa chỉ bạn đã chọn.</p>
            </li>
        </ol>
    </div>
</section>

$query = Order::with('items.product', 'payments')
    ->when(
        $data['status'] ?? null,
        fn ($query, $status) => $query->where('status', $status)
    )
    ->when(
        $data['q'] ?? null,
        fn ($query, $text) => $query->where('order_code', 'like', '%'.$text.'%')
    )
    ->orderByDesc('id');

$orders = $query->paginate(15);