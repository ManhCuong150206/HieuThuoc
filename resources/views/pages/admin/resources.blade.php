@extends('layouts.admin')
@section('title', $title)
@section('toast-feedback', 'true')
@section('admin-content')
<header @class(['admin-heading', 'admin-product-heading' => $resource === 'products'])>
    <x-section-title :title="$title" :level="1" />
    <x-button data-admin-create-open aria-haspopup="dialog" aria-controls="resource-create-dialog">Thêm mới</x-button>
</header>
<x-admin.resource-dialog :resource="$resource" :title="$title" :record="$draft" :categories="$categories" :promotion-products="$promotionProducts" />
@if ($resource === 'products')
    <form class="admin-list-search admin-product-search" method="GET" aria-label="Tìm sản phẩm">
        <div class="ui-field admin-list-search-field">
            <label class="sr-only" for="admin-search">Tên sản phẩm</label>
            <x-icon name="search" :size="16" />
            <input id="admin-search" name="q" type="search" value="{{ $search }}" placeholder="Tìm theo tên sản phẩm" maxlength="100">
        </div>
        <x-button type="submit" variant="outline">Tìm kiếm</x-button>
    </form>
@else
    <form class="inline-form" method="GET" @if (in_array($resource, ['promotions', 'vouchers'], true)) data-admin-offer-search @endif><label class="sr-only" for="admin-search">Tìm kiếm</label><input id="admin-search" name="q" value="{{ request('q') }}" placeholder="{{ $resource === 'vouchers' ? 'Tìm theo tên hoặc mã' : 'Tìm theo tên' }}" maxlength="100"><x-button type="submit" variant="outline">Tìm kiếm</x-button></form>
@endif
@include('pages.admin.resource-results')
@endsection
