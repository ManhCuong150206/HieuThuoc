@extends('layouts.app')
@section('title', 'Giỏ hàng')
@section('content')
    <div class="at-cart">
        <nav class="at-cart-breadcrumb" aria-label="Breadcrumb">
            <ol>
                <li><a href="{{ route('home') }}">Trang chủ</a></li>
                <li>
                    <svg class="at-cart-breadcrumb-sep" width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="m6 4 4 4-4 4" />
                    </svg>
                    <span class="at-cart-breadcrumb-current" aria-current="page">Giỏ hàng</span>
                </li>
            </ol>
        </nav>

        <header class="at-cart-header">
            <h1 class="at-cart-title">Giỏ hàng của bạn</h1>
        </header>

        <section class="at-cart-empty" data-cart-empty @if ($items->isNotEmpty()) hidden @endif>
            <div class="at-cart-empty-icon" aria-hidden="true">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="9" cy="21" r="1" />
                    <circle cx="20" cy="21" r="1" />
                    <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6" />
                </svg>
            </div>
            <h2 tabindex="-1">Giỏ hàng của bạn đang trống</h2>
            <p>Khám phá các sản phẩm chăm sóc sức khỏe tại An Tâm Pharmacy.</p>
            <a href="{{ route('products.index') }}" class="at-cart-empty-cta">Khám phá sản phẩm</a>
        </section>

        @if ($items->isNotEmpty())
            <div class="at-cart-layout" data-cart-selection>
                <section class="at-cart-panel" aria-label="Danh sách sản phẩm trong giỏ">
                    <div class="at-cart-panel-head">
                        <label class="at-cart-select-all">
                            <input type="checkbox" class="at-cart-checkbox" data-cart-select-all>
                            <h2 class="at-cart-panel-title">Sản phẩm trong giỏ (<span data-cart-quantity>{{ $quantity }}</span>)</h2>
                        </label>

                        <form method="POST" action="{{ route('cart.clear') }}" class="at-cart-clear-form" data-ajax-action="cart">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="at-cart-clear-btn">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M3 6h18" />
                                    <path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6" />
                                    <path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2" />
                                </svg>
                                <span>Xóa toàn bộ giỏ</span>
                            </button>
                        </form>
                    </div>

                    <div class="at-cart-list">
                        @foreach ($items as $item)
                            @php($canCheckout = $item->product->canPurchase($item->quantity))
                            <article class="cart-row at-cart-row" data-cart-row="{{ $item->id }}">
                                <label class="at-cart-select">
                                    <input type="checkbox" class="at-cart-checkbox" name="items[]" value="{{ $item->id }}" form="cart-checkout"
                                        data-cart-item data-unit-price="{{ $item->product->saleUnitPrice() }}"
                                        @checked($canCheckout && in_array($item->id, $selectedIds, true)) @disabled(!$canCheckout)>
                                    <span class="sr-only">Chọn {{ $item->product->name }} để đặt hàng</span>
                                </label>

                                <a href="{{ route('products.show', $item->product_id) }}" class="at-cart-thumb">
                                    <x-product-image :product="$item->product" width="72" height="72" />
                                </a>

                                <div class="at-cart-info">
                                    @if ($item->product->brand)
                                        <p class="at-cart-brand">{{ $item->product->brand }}</p>
                                    @endif
                                    <h3 class="at-cart-name">
                                        <a href="{{ route('products.show', $item->product_id) }}">{{ $item->product->name }}</a>
                                    </h3>
                                    <p class="at-cart-unit-price">
                                        <span>Đơn giá:</span>
                                        <del class="sale-price-original" data-cart-regular-price @if ($item->product->regularUnitPrice() === $item->product->saleUnitPrice()) hidden @endif>{{ number_format($item->product->regularUnitPrice(), 0, ',', '.') }}đ</del>
                                        <span data-cart-unit-price>{{ number_format($item->product->saleUnitPrice(), 0, ',', '.') }}đ</span>
                                    </p>
                                    <p class="at-cart-line-qty-text" data-cart-line-quantity>Số lượng: {{ $item->quantity }}</p>
                                    @unless ($canCheckout)
                                        <p class="at-cart-unavailable" data-cart-unavailable>Sản phẩm không đủ điều kiện đặt hàng. Vui lòng cập nhật hoặc xóa.</p>
                                    @endunless
                                </div>

                                <div class="at-cart-qty-col">
                                    <form method="POST" action="{{ route('cart.update', $item->id) }}" class="quantity-form" data-ajax-action="cart">
                                        @csrf
                                        @method('PUT')
                                        <label class="sr-only" for="quantity-{{ $item->id }}">Số lượng {{ $item->product->name }}</label>
                                        <div class="at-cart-stepper" data-cart-stepper>
                                            <button type="button" data-cart-step="-1" aria-label="Giảm số lượng {{ $item->product->name }}">−</button>
                                            <input id="quantity-{{ $item->id }}" name="quantity" type="number" min="1"
                                                max="{{ max(1, $item->product->maxCartQuantity()) }}" value="{{ $item->quantity }}" required>
                                            <button type="button" data-cart-step="1" aria-label="Tăng số lượng {{ $item->product->name }}">+</button>
                                        </div>
                                    </form>

                                    <form method="POST" action="{{ route('cart.destroy', $item->id) }}" class="at-cart-remove-form" data-ajax-action="cart">
                                        @csrf
                                        @method('DELETE')
                                        <button class="at-cart-remove-btn" type="submit">
                                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <path d="M3 6h18" />
                                                <path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6" />
                                            </svg>
                                            <span>Xóa</span>
                                        </button>
                                    </form>
                                </div>

                                <div class="at-cart-total-col">
                                    <span class="at-cart-total-label">Thành tiền</span>
                                    <p class="cart-price">{{ number_format($item->subtotal(), 0, ',', '.') }}đ</p>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </section>

                <aside class="at-cart-summary" aria-label="Tóm tắt giỏ hàng">
                    <h2 class="at-cart-summary-title">Tóm tắt giỏ hàng</h2>

                    <dl class="summary-list" data-cart-summary hidden>
                        <div>
                            <dt>Số lượng đã chọn</dt>
                            <dd data-selected-quantity>0</dd>
                        </div>
                    </dl>

                    <dl class="summary-total" data-cart-summary hidden>
                        <dt>Tạm tính</dt>
                        <dd data-selected-total aria-live="polite">0đ</dd>
                    </dl>

                    <x-order-voucher form="cart-checkout" context="cart" />

                    <dl class="summary-list" data-cart-voucher-savings hidden>
                        <div>
                            <dt data-cart-saving-label></dt>
                            <dd data-cart-saving></dd>
                        </div>
                        <div data-cart-discounted-row>
                            <dt>Sau giảm giá</dt>
                            <dd data-cart-discounted></dd>
                        </div>
                    </dl>

                    <p class="at-cart-note" data-selection-hint>Tích vào sản phẩm bạn muốn mua.</p>
                    <p class="at-cart-note" data-selection-fees hidden>Phí giao hàng được hiển thị ở bước thanh toán.</p>
                    <p class="at-cart-error" role="alert" tabindex="-1" data-checkout-errors hidden></p>

                    <form id="cart-checkout" class="at-cart-checkout-form" method="POST" action="{{ route('checkout.select') }}">
                        @csrf
                        <button type="submit" class="at-cart-btn at-cart-btn--primary">Tiến hành đặt hàng</button>
                    </form>

                    <a href="{{ route('products.index') }}" class="at-cart-btn at-cart-btn--outline">Tiếp tục mua sắm</a>
                </aside>
            </div>
        @endif
    </div>
@endsection
