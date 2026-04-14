@extends('layouts.app')
@section('title', 'Quản Lý Kho Hàng')

@section('content')
<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:24px; flex-wrap:wrap; gap:12px;">
    <h1>Sản Phẩm & Kho Hàng</h1>
    <a href="{{ route('products.movements') }}" class="btn" style="background:#10b981;">📋 Lịch Sử Nhập/Xuất Kho</a>
</div>

<div class="grid-2">
    <div>
        <h2>Danh Mục Sản Phẩm</h2>
        <div class="card">
            <table>
                <thead>
                    <tr>
                        <th>Tên SP</th>
                        <th>Loại</th>
                        <th>Giá</th>
                        <th>Tồn Kho</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($products as $p)
                    <tr>
                        <td>
                            {{ $p->name }}
                            @if($p->stock <= 5)
                            <span style="font-size:10px; padding:2px 6px; background:var(--danger); color:white; border-radius:4px; margin-left:4px;">Sắp Hết</span>
                            @endif
                        </td>
                        <td>{{ $p->category === 'machine' ? '🔧 Máy' : '📦 SP' }}</td>
                        <td>{{ number_format($p->price) }} đ</td>
                        <td style="font-weight:700; font-size:18px;">{{ $p->stock }}</td>
                        <td>
                            <a href="{{ route('products.edit', $p->id) }}" style="color:var(--accent); text-decoration:none; margin-right:8px; font-weight:600;">Sửa</a>
                            <form method="POST" action="{{ route('products.destroy', $p->id) }}" onsubmit="return confirm('Xóa sản phẩm này?');" style="display:inline;">
                                @csrf @method('DELETE')
                                <button type="submit" style="color:var(--danger); background:none; border:none; cursor:pointer;">Xóa</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div>
        <h2>Thêm Sản Phẩm Mới</h2>
        <div class="card">
            <form method="POST" action="{{ route('products.store') }}">
                @csrf
                <div class="form-group">
                    <label>Tên Sản Phẩm / Máy</label>
                    <input type="text" name="name" required placeholder="Gôm, Sáp, Máy sấy...">
                </div>
                <div class="form-group">
                    <label>Phân Loại</label>
                    <select name="category" required>
                        <option value="product">📦 Sản phẩm thường (Gôm, Sáp, Dầu)</option>
                        <option value="machine">🔧 Máy sấy / Thiết bị</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Giá Bán Lẻ</label>
                    <input type="number" name="price" required placeholder="50000" min="0">
                </div>
                <input type="hidden" name="commission" value="0">
                @if(auth()->user()->isSuperAdmin())
                <div class="form-group">
                    <label>Chi Nhánh (trống = dùng chung)</label>
                    <select name="branch_id">
                        <option value="">— Dùng chung —</option>
                        @foreach($branches as $b)
                            <option value="{{ $b->id }}">{{ $b->name }}</option>
                        @endforeach
                    </select>
                </div>
                @endif
                <button type="submit" class="btn btn-block">Thêm Sản Phẩm</button>
                <p style="font-size:12px; color:var(--text-muted); margin-top:12px; text-align:center;">Sau khi tạo, vào Lịch Sử Kho để nhập số lượng tồn.</p>
            </form>
        </div>
    </div>
</div>
@endsection
