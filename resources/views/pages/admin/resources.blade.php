@extends('layouts.admin')
@section('title', $title)
@section('toast-feedback', 'true')

@section('admin-content')
<div class="adm-page-header">
    <div>
        <nav class="adm-breadcrumb" aria-label="Breadcrumb">
            <a href="{{ route('admin.dashboard') }}">Tổng quan</a> / <span class="text-main fw-semibold">{{ $title }}</span>
        </nav>
        <h1 class="adm-page-title">{{ $title }}</h1>
    </div>
    <button type="button" class="btn-custom btn-custom-primary" data-admin-create-open aria-haspopup="dialog" aria-controls="resource-create-dialog">
        <i class="bi bi-plus-lg" aria-hidden="true"></i>
        <span>Thêm mới</span>
    </button>
</div>

<x-admin.resource-dialog :resource="$resource" :title="$title" :record="$draft" :categories="$categories" :promotion-products="$promotionProducts" />

<div class="adm-card mb-4">
    @if ($resource === 'products')
        <form class="d-flex flex-wrap align-items-center gap-2" method="GET" aria-label="Tìm sản phẩm">
            <div class="table-search-box">
                <label class="sr-only" for="admin-search">Tên sản phẩm</label>
                <i class="bi bi-search table-search-icon" aria-hidden="true"></i>
                <input id="admin-search" name="q" type="search" class="form-control-custom table-search-input"
                       value="{{ $search }}" placeholder="Tìm theo tên sản phẩm" maxlength="100">
            </div>
            <button type="submit" class="btn-custom btn-custom-primary">
                <i class="bi bi-search" aria-hidden="true"></i>
                <span>Tìm kiếm</span>
            </button>
            @if (filled($search))
                <a class="btn-custom btn-custom-light" href="{{ route('admin.resources.index', $resource) }}">Xóa tìm kiếm</a>
            @endif
        </form>
    @else
        <form class="d-flex flex-wrap align-items-center gap-2" method="GET"
              @if (in_array($resource, ['promotions', 'vouchers'], true)) data-admin-offer-search @endif>
            <div class="table-search-box">
                <label class="sr-only" for="admin-search">Tìm kiếm</label>
                <i class="bi bi-search table-search-icon" aria-hidden="true"></i>
                <input id="admin-search" name="q" type="search" class="form-control-custom table-search-input"
                       value="{{ request('q') }}" placeholder="{{ $resource === 'vouchers' ? 'Tìm theo tên hoặc mã' : 'Tìm theo tên' }}" maxlength="100">
            </div>
            <button type="submit" class="btn-custom btn-custom-primary">
                <i class="bi bi-search" aria-hidden="true"></i>
                <span>Tìm kiếm</span>
            </button>
            @if (filled(request('q')))
                <a class="btn-custom btn-custom-light" href="{{ route('admin.resources.index', $resource) }}">Xóa tìm kiếm</a>
            @endif
        </form>
    @endif
</div>

@include('pages.admin.resource-results')
@endsection
