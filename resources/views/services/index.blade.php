@extends('layouts.app')
@section('title', 'Quản Lý Dịch Vụ')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">💇 Quản Lý Dịch Vụ</h1>
        <p class="page-subtitle">Danh sách dịch vụ và bảng giá</p>
    </div>
</div>

<div class="grid-2">
    <!-- Danh sách dịch vụ -->
    <div>
        <div class="section-header">
            <h2 class="section-title">📋 Danh Sách Dịch Vụ ({{ $services->count() }})</h2>
        </div>

        @foreach($serviceTypes as $typeKey => $typeName)
            @php $filtered = $services->where('type', $typeKey); @endphp
            @if($filtered->count() > 0)
            <div style="margin-bottom: 20px;">
                <h3 style="font-size:14px; color:var(--accent); margin-bottom:10px; display:flex; align-items:center; gap:8px;">
                    @switch($typeKey)
                        @case('CatThuong') ✂ @break
                        @case('CatTreEm') 👶 @break
                        @case('CatViThanhNien') 🧑 @break
                        @case('HoaChat') 🧪 @break
                        @default 📌
                    @endswitch
                    {{ $typeName }}
                    <span class="badge badge-success">{{ $filtered->count() }}</span>
                </h3>
                <div class="table-wrapper glass-effect">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Tên Dịch Vụ</th>
                                <th>Giá</th>
                                <th>HH Cố Định</th>
                                <th>Chi Nhánh</th>
                                <th style="width:120px;"></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($filtered as $s)
                            <tr>
                                <td style="font-weight:500;">{{ $s->name }}</td>
                                <td class="text-accent">{{ number_format($s->price) }} đ</td>
                                <td>
                                    @if($s->fixed_commission)
                                        <span class="badge badge-warning">{{ number_format($s->fixed_commission) }} đ</span>
                                    @else
                                        <span style="color:var(--text-muted);">Theo loại</span>
                                    @endif
                                </td>
                                <td>
                                    @if($s->branch)
                                        {{ $s->branch->name }}
                                    @else
                                        <span style="color:var(--text-muted);">Dùng chung</span>
                                    @endif
                                </td>
                                <td>
                                    <div style="display:flex; gap:6px;">
                                        <a href="{{ route('services.edit', $s) }}" class="btn-outline btn-sm">✏</a>
                                        <form method="POST" action="{{ route('services.destroy', $s->id) }}" onsubmit="return confirm('Xóa dịch vụ {{ $s->name }}?');">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn-danger btn-sm">🗑</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            @endif
        @endforeach

        @if($services->count() === 0)
        <div class="empty-state">
            <div style="font-size:3rem; margin-bottom:12px;">💇</div>
            <p style="color:var(--text-muted);">Chưa có dịch vụ nào. Hãy thêm dịch vụ đầu tiên →</p>
        </div>
        @endif
    </div>

    <!-- Form thêm dịch vụ -->
    <div>
        <div class="section-header">
            <h2 class="section-title">➕ Thêm Dịch Vụ Mới</h2>
        </div>
        <div class="form-card glass-effect">
            <form method="POST" action="{{ route('services.store') }}">
                @csrf
                <div class="form-group">
                    <label class="form-label">Tên Dịch Vụ <span class="required">*</span></label>
                    <input type="text" name="name" class="form-input {{ $errors->has('name') ? 'is-error' : '' }}"
                        value="{{ old('name') }}" required placeholder="VD: Cạo mặt, Uốn tóc...">
                    @error('name')<span class="error-msg">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Phân Loại <span class="required">*</span></label>
                    <select name="type" class="form-input" required>
                        @foreach($serviceTypes as $key => $label)
                            <option value="{{ $key }}" {{ old('type') === $key ? 'selected' : '' }}>
                                {{ $label }}
                                @switch($key)
                                    @case('CatThuong') — (HH cắt thường của Thợ) @break
                                    @case('CatTreEm') — (HH cắt trẻ em của Thợ) @break
                                    @case('CatViThanhNien') — (HH vị thành niên) @break
                                    @case('HoaChat') — (Tính 30% giá DV) @break
                                    @case('Khac') — (Dùng HH cố định) @break
                                @endswitch
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Giá Dịch Vụ (Khách trả) <span class="required">*</span></label>
                        <input type="number" name="price" class="form-input" value="{{ old('price') }}" required placeholder="50000" min="0">
                        @error('price')<span class="error-msg">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label">HH Cố Định <span style="color:var(--text-muted); font-weight:400;">(tuỳ chọn)</span></label>
                        <input type="number" name="fixed_commission" class="form-input" value="{{ old('fixed_commission') }}" placeholder="Bỏ trống = theo loại" min="0">
                    </div>
                </div>

                @if(auth()->user()->isSuperAdmin())
                <div class="form-group">
                    <label class="form-label">Chi Nhánh</label>
                    <select name="branch_id" class="form-input">
                        <option value="">— Dùng chung (tất cả chi nhánh) —</option>
                        @foreach($branches as $b)
                            <option value="{{ $b->id }}" {{ old('branch_id') == $b->id ? 'selected' : '' }}>{{ $b->name }}</option>
                        @endforeach
                    </select>
                </div>
                @endif

                <!-- Hướng dẫn nhanh -->
                <div style="background:rgba(139,92,246,0.06); border:1px solid rgba(139,92,246,0.12); border-radius:10px; padding:14px; margin-bottom:20px; font-size:13px; color:var(--text-muted);">
                    <strong style="color:var(--accent);">💡 Cách tính hoa hồng:</strong>
                    <ul style="margin:8px 0 0 16px; list-style:disc;">
                        <li><strong>Cắt Thường</strong> → Lấy mức HH "Cắt thường" từ hồ sơ Thợ</li>
                        <li><strong>Cắt Trẻ Em</strong> → Lấy mức HH "Cắt trẻ em"</li>
                        <li><strong>Cắt Vị Thành Niên</strong> → Lấy mức HH "Cắt VTN"</li>
                        <li><strong>Hóa Chất</strong> → Tự động 30% giá dịch vụ</li>
                        <li><strong>HH Cố Định</strong> → Ghi đè tất cả, luôn dùng số cố định</li>
                    </ul>
                </div>

                <button type="submit" class="btn-primary" style="width:100%; justify-content:center;">✅ Thêm Dịch Vụ</button>
            </form>
        </div>
    </div>
</div>
@endsection
