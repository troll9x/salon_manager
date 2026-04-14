@extends('layouts.app')
@section('title', 'Chi tiết: ' . $branch->name)

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">🏢 {{ $branch->name }}</h1>
        <p class="page-subtitle">{{ $branch->address ?? 'Chưa có địa chỉ' }}</p>
    </div>
    <div style="display:flex; gap:10px;">
        <a href="{{ route('branches.edit', $branch) }}" class="btn-outline">✏ Sửa</a>
        <a href="{{ route('branches.index') }}" class="btn-outline">← Quay lại</a>
    </div>
</div>

<div class="detail-grid">
    <!-- Nhân viên thuộc chi nhánh -->
    <div class="detail-section glass-effect">
        <h3 class="form-section-title">👤 Nhân viên ({{ $branch->workers->count() }})</h3>
        @if($branch->workers->count() > 0)
        <div class="table-wrapper" style="border-radius:8px; overflow:hidden;">
            <table class="data-table" style="margin:0;">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Tên</th>
                        <th>HH Cắt Thường</th>
                        <th>HH Sản phẩm</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($branch->workers as $i => $w)
                    <tr>
                        <td>{{ $i+1 }}</td>
                        <td>{{ $w->name }}</td>
                        <td>{{ number_format($w->comm_cut_normal) }}đ</td>
                        <td>
                            @if($w->is_product_percent)
                                {{ $w->comm_product }}%
                            @else
                                {{ number_format($w->comm_product) }}đ
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <p style="color:var(--text-muted); padding:20px 0;">Chưa có nhân viên nào.</p>
        @endif
    </div>

    <!-- Tài khoản quản lý -->
    <div class="detail-section glass-effect">
        <h3 class="form-section-title">🔑 Tài khoản quản lý ({{ $branch->users->count() }})</h3>
        @if($branch->users->count() > 0)
        <div class="table-wrapper" style="border-radius:8px; overflow:hidden;">
            <table class="data-table" style="margin:0;">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Tên</th>
                        <th>Email</th>
                        <th>Role</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($branch->users as $i => $u)
                    <tr>
                        <td>{{ $i+1 }}</td>
                        <td>{{ $u->name }}</td>
                        <td>{{ $u->email }}</td>
                        <td><span class="badge badge-warning">{{ $u->role }}</span></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <p style="color:var(--text-muted); padding:20px 0;">Chưa có tài khoản quản lý nào.</p>
        @endif
    </div>
</div>
@endsection
