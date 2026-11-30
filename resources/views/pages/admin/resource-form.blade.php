@extends('layouts.admin')
@section('title', ($record->exists ? 'Sửa ' : 'Thêm ').$title)
@section('toast-feedback', 'true')

@section('admin-content')
@php($isOffer = in_array($resource, ['promotions', 'vouchers'], true))

<div class="adm-page-header">
    <div>
        <nav class="adm-breadcrumb" aria-label="Breadcrumb">
            <a href="{{ route('admin.dashboard') }}">Tổng quan</a> /
            <a href="{{ route('admin.resources.index', $resource) }}">{{ $title }}</a> /
            <span class="text-main fw-semibold">{{ $record->exists ? 'Sửa' : 'Thêm mới' }}</span>
        </nav>
        <h1 class="adm-page-title">{{ ($record->exists ? 'Sửa ' : 'Thêm ').$title }}</h1>
    </div>
    <a href="{{ route('admin.resources.index', $resource) }}" class="btn-custom btn-custom-light">
        <i class="bi bi-arrow-left" aria-hidden="true"></i>
        <span>Quay lại</span>
    </a>
</div>

<form method="POST"
      action="{{ $record->exists ? route('admin.resources.update', ['resource' => $resource, 'record' => $record->id]) : route('admin.resources.store', $resource) }}"
      class="adm-card"
      @if ($isOffer) data-admin-offer-form @else data-admin-submit-guard @endif
      @if ($resource === 'products') enctype="multipart/form-data" @endif>
    @csrf
    @if ($record->exists)
        @method('PUT')
    @endif

    <div class="d-grid gap-3">
        @include('pages.admin.resource-fields')
    </div>

    <div class="adm-form-actions">
        <a href="{{ route('admin.resources.index', $resource) }}" class="btn-custom btn-custom-light">Hủy</a>
        <button type="submit" class="btn-custom btn-custom-primary">
            <i class="bi bi-check-lg" aria-hidden="true"></i>
            <span>Lưu thông tin</span>
        </button>
    </div>
</form>
@endsection
