@extends('layouts.app')
@section('title', 'Sửa Chi Nhánh')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">✏ Sửa Chi Nhánh</h1>
        <p class="page-subtitle">{{ $branch->name }}</p>
    </div>
    <a href="{{ route('branches.index') }}" class="btn-outline">← Quay lại</a>
</div>

<div class="form-card glass-effect" style="max-width:680px;">
    <form method="POST" action="{{ route('branches.update', $branch) }}">
        @csrf @method('PUT')

        <div class="form-section">
            <h3 class="form-section-title">📍 Thông tin chi nhánh</h3>

            <div class="form-group">
                <label class="form-label">Tên chi nhánh <span class="required">*</span></label>
                <input type="text" name="name" class="form-input {{ $errors->has('name') ? 'is-error' : '' }}"
                    value="{{ old('name', $branch->name) }}" required>
                @error('name')<span class="error-msg">{{ $message }}</span>@enderror
            </div>

            <div class="form-group">
                <label class="form-label">Địa chỉ</label>
                <input type="text" name="address" class="form-input"
                    value="{{ old('address', $branch->address) }}"
                    placeholder="Số nhà, đường, quận/huyện, thành phố...">
            </div>
        </div>

        <!-- Danh sách admin hiện tại -->
        @if($admins->count() > 0)
        <div class="form-section" style="margin-top:28px;">
            <h3 class="form-section-title">👥 Admin hiện tại</h3>
            <div class="table-wrapper" style="border-radius:8px; overflow:hidden;">
                <table class="data-table" style="margin:0;">
                    <thead>
                        <tr>
                            <th>Tên</th>
                            <th>Email</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($admins as $admin)
                        <tr>
                            <td>{{ $admin->name }}</td>
                            <td>{{ $admin->email }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @endif

        <div class="form-actions" style="margin-top:28px;">
            <button type="submit" class="btn-primary">💾 Lưu thay đổi</button>
            <a href="{{ route('branches.index') }}" class="btn-outline">Huỷ</a>
        </div>
    </form>
</div>
@endsection
