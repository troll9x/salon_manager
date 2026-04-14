@extends('layouts.app')
@section('title', 'Quản Lý Chi Nhánh')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">🏢 Quản Lý Chi Nhánh</h1>
        <p class="page-subtitle">Toàn bộ chi nhánh trong hệ thống</p>
    </div>
    <a href="{{ route('branches.create') }}" class="btn-primary">
        ➕ Thêm Chi Nhánh
    </a>
</div>

@if(session('error'))
    <div style="background:rgba(239,68,68,0.15); border:1px solid var(--danger); border-radius:10px; padding:14px; margin-bottom:20px; color:var(--danger);">
        ⚠ {{ session('error') }}
    </div>
@endif

<div class="branches-grid">
    @forelse($branches as $branch)
    <div class="branch-card glass-effect">
        <div class="branch-card-header">
            <div class="branch-icon">🏢</div>
            <div class="branch-info">
                <h3>{{ $branch->name }}</h3>
                <p>{{ $branch->address ?? 'Chưa có địa chỉ' }}</p>
            </div>
            <div class="branch-badge">CN#{{ $branch->id }}</div>
        </div>

        <div class="branch-stats">
            <div class="stat-item">
                <span class="stat-num">{{ $branch->workers_count }}</span>
                <span class="stat-label">Nhân viên</span>
            </div>
            <div class="stat-item">
                <span class="stat-num">{{ $branch->users_count }}</span>
                <span class="stat-label">Tài khoản</span>
            </div>
        </div>

        <div class="branch-actions">
            <a href="{{ route('branches.show', $branch) }}" class="btn-outline btn-sm">👁 Chi tiết</a>
            <a href="{{ route('branches.edit', $branch) }}" class="btn-outline btn-sm">✏ Sửa</a>
            <form method="POST" action="{{ route('branches.destroy', $branch) }}" onsubmit="return confirm('Xóa chi nhánh {{ $branch->name }}?')">
                @csrf @method('DELETE')
                <button type="submit" class="btn-danger btn-sm">🗑 Xóa</button>
            </form>
        </div>
    </div>
    @empty
    <div class="empty-state" style="grid-column:1/-1;">
        <div style="font-size:3rem; margin-bottom:12px;">🏢</div>
        <p style="color:var(--text-muted);">Chưa có chi nhánh nào. <a href="{{ route('branches.create') }}" style="color:var(--accent);">Tạo ngay</a></p>
    </div>
    @endforelse
</div>

<!-- Bảng tài khoản admin -->
<div class="section-header" style="margin-top:40px;">
    <h2 class="section-title">👥 Tài khoản Admin Chi Nhánh</h2>
</div>
<div class="table-wrapper glass-effect">
    <table class="data-table">
        <thead>
            <tr>
                <th>#</th>
                <th>Tên</th>
                <th>Email</th>
                <th>Chi Nhánh</th>
                <th>Role</th>
            </tr>
        </thead>
        <tbody>
            @foreach(\App\Models\User::where('role','branch_admin')->with('branch')->get() as $i => $u)
            <tr>
                <td>{{ $i+1 }}</td>
                <td>{{ $u->name }}</td>
                <td>{{ $u->email }}</td>
                <td>{{ $u->branch?->name ?? '—' }}</td>
                <td><span class="badge badge-warning">branch_admin</span></td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
