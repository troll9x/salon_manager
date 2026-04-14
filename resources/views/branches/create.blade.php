@extends('layouts.app')
@section('title', 'Thêm Chi Nhánh Mới')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">🏢 Thêm Chi Nhánh Mới</h1>
        <p class="page-subtitle">Tạo chi nhánh và tài khoản admin (tuỳ chọn)</p>
    </div>
    <a href="{{ route('branches.index') }}" class="btn-outline">← Quay lại</a>
</div>

<div class="form-card glass-effect" style="max-width:680px;">
    <form method="POST" action="{{ route('branches.store') }}">
        @csrf

        <div class="form-section">
            <h3 class="form-section-title">📍 Thông tin chi nhánh</h3>
            <div class="form-group">
                <label class="form-label">Tên chi nhánh <span class="required">*</span></label>
                <input type="text" name="name" class="form-input {{ $errors->has('name') ? 'is-error' : '' }}"
                    value="{{ old('name') }}" placeholder="VD: Chi Nhánh Hà Nội" required>
                @error('name')<span class="error-msg">{{ $message }}</span>@enderror
            </div>

            <div class="form-group">
                <label class="form-label">Địa chỉ</label>
                <input type="text" name="address" class="form-input"
                    value="{{ old('address') }}" placeholder="Số nhà, đường, quận/huyện, thành phố...">
            </div>
        </div>

        <div class="form-section" style="margin-top:28px;">
            <h3 class="form-section-title">👤 Tạo tài khoản admin chi nhánh <span style="color:var(--text-muted); font-weight:400; font-size:0.85rem;">(tuỳ chọn)</span></h3>
            <p style="color:var(--text-muted); font-size:0.88rem; margin-bottom:16px;">Điền email + mật khẩu để tạo ngay tài khoản quản lý cho chi nhánh này.</p>

            <div class="form-group">
                <label class="form-label">Tên admin</label>
                <input type="text" name="admin_name" class="form-input"
                    value="{{ old('admin_name') }}" placeholder="Nguyễn Văn A">
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Email đăng nhập</label>
                    <input type="email" name="admin_email" class="form-input {{ $errors->has('admin_email') ? 'is-error' : '' }}"
                        value="{{ old('admin_email') }}" placeholder="admin@chinhanh.com">
                    @error('admin_email')<span class="error-msg">{{ $message }}</span>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label">Mật khẩu</label>
                    <input type="password" name="admin_password" class="form-input {{ $errors->has('admin_password') ? 'is-error' : '' }}"
                        placeholder="Tối thiểu 6 ký tự">
                    @error('admin_password')<span class="error-msg">{{ $message }}</span>@enderror
                </div>
            </div>
        </div>

        <div class="form-actions" style="margin-top:28px;">
            <button type="submit" class="btn-primary">✅ Tạo Chi Nhánh</button>
            <a href="{{ route('branches.index') }}" class="btn-outline">Huỷ</a>
        </div>
    </form>
</div>
@endsection
