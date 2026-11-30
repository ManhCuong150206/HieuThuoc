@extends('layouts.admin')
@section('title', 'Quản lý đánh giá')

@section('admin-content')
<div class="adm-page-header">
    <div>
        <nav class="adm-breadcrumb" aria-label="Breadcrumb">
            <a href="{{ route('admin.dashboard') }}">Tổng quan</a> / <span class="text-main fw-semibold">Đánh giá</span>
        </nav>
        <h1 class="adm-page-title">Quản lý đánh giá</h1>
    </div>
</div>

<div class="adm-card mb-4 p-3">
    <nav class="adm-filter-tabs border-0 pb-0" aria-label="Loại phản hồi">
        <a class="adm-filter-tab" href="{{ route('admin.reviews.index') }}" @if (!$showComments) aria-current="page" @endif>
            Đánh giá sản phẩm
        </a>
        <a class="adm-filter-tab" href="{{ route('admin.reviews.index', ['tab' => 'bai-viet']) }}" @if ($showComments) aria-current="page" @endif>
            Bình luận bài viết
        </a>
    </nav>
</div>

@forelse ($entries as $entry)
    <section class="adm-card mb-3">
        @if ($showComments)
            <div class="d-flex flex-wrap align-items-start justify-content-between gap-2 mb-2">
                <div>
                    <h2 class="h6 fw-bold mb-1">{{ $entry->post->title }}</h2>
                    <p class="small text-muted mb-0">{{ $entry->authorName() }} · {{ $entry->created_at->format('d/m/Y') }}</p>
                </div>
                @include('partials.admin.status-badge', [
                    'status' => $entry->admin_reply !== null ? 'COMPLETED' : 'PENDING',
                    'label' => $entry->admin_reply !== null ? 'Đã trả lời' : 'Chưa trả lời',
                ])
            </div>
            <p class="mb-3">{{ $entry->body }}</p>
            <div class="d-flex flex-wrap align-items-center gap-2">
                @if ($entry->post->isPublished())
                    <a class="btn-custom btn-custom-light btn-custom-sm"
                       href="{{ route('posts.show', ['post' => $entry->post, 'comment' => $entry->id]).'#binh-luan-'.$entry->id }}">
                        <i class="bi bi-eye" aria-hidden="true"></i>
                        <span>Xem bài viết</span>
                    </a>
                @else
                    <span class="badge-table neutral">Bài viết chưa công khai</span>
                @endif
            </div>
        @else
            @php($product = $entry->orderItem?->product)
            <div class="d-flex flex-wrap align-items-start justify-content-between gap-2 mb-2">
                <div>
                    <h2 class="h6 fw-bold mb-1">{{ $entry->orderItem?->product_name }} — {{ $entry->rating }}/5</h2>
                    <p class="small text-muted mb-0">{{ $entry->orderItem?->order?->user?->full_name ?? 'Khách hàng' }}</p>
                </div>
                @if ($product?->is_active && $entry->isPubliclyVisible())
                    @include('partials.admin.status-badge', [
                        'status' => $entry->admin_reply !== null ? 'COMPLETED' : 'PENDING',
                        'label' => $entry->admin_reply !== null ? 'Đã trả lời' : 'Chưa trả lời',
                    ])
                @endif
            </div>
            @if ($entry->comment !== null)
                <p class="mb-3">{{ $entry->comment }}</p>
            @endif
            <div class="d-flex flex-wrap align-items-center gap-2">
                @if ($product?->is_active)
                    @if ($entry->isPubliclyVisible())
                        <a class="btn-custom btn-custom-light btn-custom-sm"
                           href="{{ route('products.show', ['product' => $product, 'review' => $entry->id]).'#danh-gia-'.$entry->id }}">
                            <i class="bi bi-eye" aria-hidden="true"></i>
                            <span>Xem đánh giá</span>
                        </a>
                    @else
                        <a class="btn-custom btn-custom-light btn-custom-sm" href="{{ route('products.show', $product) }}">
                            <i class="bi bi-eye" aria-hidden="true"></i>
                            <span>Xem sản phẩm</span>
                        </a>
                        <span class="badge-table neutral">Đánh giá chưa công khai</span>
                    @endif
                @else
                    <span class="badge-table neutral">Sản phẩm chưa công khai</span>
                @endif
                <form method="POST" action="{{ route('admin.reviews.destroy', $entry) }}" data-confirm="Bạn có muốn xóa đánh giá này?">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-custom btn-custom-outline-danger btn-custom-sm">
                        <i class="bi bi-trash" aria-hidden="true"></i>
                        <span>Xóa đánh giá</span>
                    </button>
                </form>
            </div>
        @endif
    </section>
@empty
    <section class="adm-card adm-empty">
        <div class="adm-empty-icon" aria-hidden="true"><i class="bi bi-chat-left-text"></i></div>
        <p class="mb-0">{{ $showComments ? 'Chưa có bình luận bài viết.' : 'Chưa có đánh giá.' }}</p>
    </section>
@endforelse

{{ $entries->links('partials.admin.pagination') }}
@endsection
