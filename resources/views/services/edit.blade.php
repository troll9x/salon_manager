@extends('layouts.app')
@section('title', 'Sửa Dịch Vụ')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">✏ Sửa Dịch Vụ</h1>
            <p class="page-subtitle">{{ $service->name }}</p>
        </div>
        <a href="{{ route('services.index') }}" class="btn-outline">← Quay lại</a>
    </div>

    <div class="form-card glass-effect" style="max-width:680px;">
        <form method="POST" action="{{ route('services.update', $service) }}">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label class="form-label">Tên Dịch Vụ <span class="required">*</span></label>
                <input type="text" name="name" class="form-input {{ $errors->has('name') ? 'is-error' : '' }}"
                    value="{{ old('name', $service->name) }}" required>
                @error('name')<span class="error-msg">{{ $message }}</span>@enderror
            </div>

            <div class="form-group">
                <label class="form-label">Phân Loại <span class="required">*</span></label>
                <select name="type" class="form-input" required>
                    @foreach($serviceTypes as $key => $label)
                        <option value="{{ $key }}" {{ old('type', $service->type) === $key ? 'selected' : '' }}>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Giá Dịch Vụ (Khách trả) <span class="required">*</span></label>
                    <input type="number" name="price" class="form-input" value="{{ old('price', $service->price) }}"
                        required min="0">
                    @error('price')<span class="error-msg">{{ $message }}</span>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label">HH Cố Định <span style="color:var(--text-muted); font-weight:400;">(tuỳ
                            chọn)</span></label>
                    <input type="number" name="fixed_commission" class="form-input"
                        value="{{ old('fixed_commission', $service->fixed_commission) }}" placeholder="Bỏ trống = theo loại"
                        min="0">
                </div>
            </div>

            @if(auth()->user()->isSuperAdmin())
                <div class="form-group">
                    <label class="form-label">Chi Nhánh</label>
                    <select name="branch_id" class="form-input">
                        <option value="">— Dùng chung (tất cả chi nhánh) —</option>
                        @foreach($branches as $b)
                            <option value="{{ $b->id }}" {{ old('branch_id', $service->branch_id) == $b->id ? 'selected' : '' }}>
                                {{ $b->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            @endif

            <div class="form-actions" style="margin-top:28px;">
                <button type="submit" class="btn-primary">💾 Lưu thay đổi</button>
                <a href="{{ route('services.index') }}" class="btn-outline">Huỷ</a>
            </div>
        </form>
    </div>
@endsection