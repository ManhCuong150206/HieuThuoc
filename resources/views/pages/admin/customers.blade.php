@extends('layouts.admin')
@section('title', 'Khách hàng')

@section('admin-content')
<div class="adm-page-header">
    <div>
        <nav class="adm-breadcrumb" aria-label="Breadcrumb">
            <a href="{{ route('admin.dashboard') }}">Tổng quan</a> / <span class="text-main fw-semibold">Khách hàng</span>
        </nav>
        <h1 class="adm-page-title">Tài khoản khách hàng</h1>
        <p class="adm-page-desc adm-tabular">{{ number_format($accounts->total(), 0, ',', '.') }} tài khoản</p>
    </div>
</div>

<section class="table-card-custom">
    <div class="table-responsive">
        <table class="table-custom adm-table-sticky">
            <thead>
                <tr>
                    <th scope="col">Tài khoản</th>
                    <th scope="col">Thông tin</th>
                    <th scope="col">Trạng thái</th>
                    <th scope="col" class="text-end">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($accounts as $account)
                    <tr>
                        <td>
                            <div class="table-user-cell">
                                <div class="table-user-avatar d-inline-flex align-items-center justify-content-center text-white fw-bold" aria-hidden="true">
                                    {{ mb_strtoupper(mb_substr($account->username, 0, 1, 'UTF-8'), 'UTF-8') }}
                                </div>
                                <div>
                                    <div class="table-user-name">{{ $account->username }}</div>
                                    <div class="table-user-sub">{{ $account->role }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="adm-table-wrap-cell">
                            <div class="fw-semibold">{{ $account->profile?->full_name }}</div>
                            @if ($account->profile?->email)
                                <div class="table-user-sub">{{ $account->profile->email }}</div>
                            @endif
                            @if ($account->profile?->phone)
                                <div class="table-user-sub adm-tabular">{{ $account->profile->phone }}</div>
                            @endif
                        </td>
                        <td>
                            @include('partials.admin.status-badge', [
                                'status' => $account->is_active,
                                'label' => $account->is_active ? 'Hoạt động' : 'Đã khóa',
                            ])
                        </td>
                        <td class="text-end">
                            @if (strtolower($account->role) !== 'admin')
                                <form method="POST" action="{{ route('admin.customers.update', $account) }}" class="d-inline" data-admin-submit-guard>
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="is_active" value="{{ $account->is_active ? 0 : 1 }}">
                                    <button type="submit" @class([
                                        'btn-custom btn-custom-sm',
                                        'btn-custom-outline-danger' => $account->is_active,
                                        'btn-custom-outline-primary' => !$account->is_active,
                                    ])>
                                        <i class="bi {{ $account->is_active ? 'bi-lock' : 'bi-unlock' }}" aria-hidden="true"></i>
                                        <span>{{ $account->is_active ? 'Khóa' : 'Mở khóa' }}</span>
                                    </button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4">
                            <div class="adm-empty">
                                <div class="adm-empty-icon" aria-hidden="true"><i class="bi bi-people"></i></div>
                                <p class="mb-0">Chưa có tài khoản.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $accounts->links('partials.admin.pagination') }}
</section>
@endsection
