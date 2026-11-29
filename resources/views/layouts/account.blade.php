@extends('layouts.app')
@section('title', $accountPageTitle)

@section('content')
    <div class="site-container account-page" data-ui>
        <x-breadcrumb :items="request()->routeIs('account.orders')
            ? [['label' => 'Tài khoản', 'href' => route('account.index')], ['label' => $accountPageTitle]]
            : [['label' => $accountPageTitle]]" />
        <div class="account-layout">
            <aside class="account-nav">
                <div class="account-identity">
                    <div class="account-avatar"><x-icon name="account-user" :size="28" /></div>
                    <div>
                        <strong>{{ $profile?->full_name ?: $account->username }}</strong>
                        @if ($contact = $profile?->phone ?: $profile?->email)
                            <span>{{ $contact }}</span>
                        @endif
                    </div>
                </div>
                <nav class="account-links" aria-label="Điều hướng tài khoản">
                    <a href="{{ route('account.index') }}" @if (request()->routeIs('account.index')) aria-current="page" @endif>
                        <x-icon name="account-user" :size="18" />
                        <span>Thông tin cá nhân</span>
                    </a>
                    <a href="{{ route('account.orders') }}" @if (request()->routeIs('account.orders')) aria-current="page" @endif>
                        <x-icon name="bag" :size="18" />
                        <span>Đơn hàng của tôi</span>
                    </a>
                </nav>
            </aside>
            <div class="account-content">
                @yield('account-content')
            </div>
        </div>
    </div>
@endsection
