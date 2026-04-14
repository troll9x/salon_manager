@extends('layouts.app')
@section('title', 'Sửa Sản Phẩm')

@section('content')
<div style="margin-bottom:24px;">
    <a href="{{ route('products.index') }}" style="color:var(--text-muted); text-decoration:none;">&larr; Quay lại danh mục Kho</a>
</div>
<div class="card" style="max-width:600px; margin:0 auto;">
    <h1 style="margin-bottom:24px;">Chỉnh Sửa: {{ $product->name }}</h1>
    <form method="POST" action="{{ route('products.update', $product->id) }}">
        @csrf @method('PUT')

        <div class="form-group">
            <label>Tên Sản Phẩm / Máy</label>
            <input type="text" name="name" value="{{ $product->name }}" required>
        </div>

        <div class="form-group">
            <label>Phân Loại</label>
            <select name="category" required>
                <option value="product" {{ $product->category === 'product' ? 'selected' : '' }}>📦 Sản phẩm thường (Gôm, Sáp, Dầu)</option>
                <option value="machine" {{ $product->category === 'machine' ? 'selected' : '' }}>🔧 Máy sấy / Thiết bị</option>
            </select>
        </div>

        <div class="form-group">
            <label>Giá Bán Lẻ (Khách trả)</label>
            <input type="number" name="price" value="{{ $product->price }}" required min="0">
        </div>

        <div class="form-group" style="background:rgba(16,185,129,0.05); padding:16px; border-radius:10px; border:1px solid rgba(16,185,129,0.15);">
            <label style="color:var(--success); font-weight:600;">📦 Số Lượng Tồn Kho Hiện Tại</label>
            <input type="number" name="stock" value="{{ $product->stock }}" required min="0"
                style="border-color:rgba(16,185,129,0.3);">
            <div style="font-size:12px; color:var(--text-muted); margin-top:6px;">
                ⚠ Thay đổi trực tiếp tồn kho ở đây sẽ <strong>không</strong> ghi lịch sử nhập xuất. Để ghi lịch sử, dùng trang <a href="{{ route('products.movements') }}" style="color:var(--accent);">Nhập/Xuất Kho</a>.
            </div>
        </div>

        @if(auth()->user()->isSuperAdmin())
        <div class="form-group">
            <label>Chi Nhánh</label>
            <select name="branch_id">
                <option value="">— Dùng chung —</option>
                @foreach($branches as $b)
                    <option value="{{ $b->id }}" {{ $product->branch_id == $b->id ? 'selected' : '' }}>{{ $b->name }}</option>
                @endforeach
            </select>
        </div>
        @endif

        <input type="hidden" name="commission" value="{{ $product->commission }}">

        <div style="margin-top:24px;">
            <button type="submit" class="btn btn-block" style="background:#10b981;">💾 Cập Nhật Sản Phẩm</button>
        </div>
    </form>
</div>
@endsection
