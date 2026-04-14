@extends('layouts.app')
@section('title', 'Lịch Sử Nhập Xuất Kho')

@section('content')
<div style="margin-bottom: 24px;">
    <a href="{{ route('products.index') }}" style="color:var(--text-muted); text-decoration:none;">&larr; Quay lại danh mục Kho</a>
</div>

<div class="grid-2">
    <div>
        <h1>Tạo Mới Phiếu Nhập / Xuất</h1>
        <div class="card">
            <form method="POST" action="{{ route('products.store-movement') }}">
                @csrf
                <div class="form-group">
                    <label>Hành Động</label>
                    <select name="type" required>
                        <option value="import">Nhập Kho (Cộng Tồn)</option>
                        <option value="export">Xuất Kho Thủ Công (Hủy/Mất mát/Luân Chuyển)</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Sản Phẩm</label>
                    <select name="product_id" required>
                        <option value="">-- Trỏ vào sản phẩm --</option>
                        @foreach($products as $p)
                            <option value="{{ $p->id }}">{{ $p->name }} (Đang tồn: {{ $p->stock }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label>Số lượng Giao dịch (Chiếc/Lon)</label>
                    <input type="number" name="quantity" required placeholder="Lượng nhập/xuất" min="1">
                </div>
                <div class="form-group">
                    <label>Ghi Chú Tính Toán</label>
                    <input type="text" name="note" placeholder="VD: Nhập thêm từ kho Hà Nội, hoặc Date cận nên xuất hủy">
                </div>
                
                <button type="submit" class="btn btn-block" style="background:#10b981;">Tạo Phiếu Kho</button>
            </form>
        </div>
    </div>

    <div>
        <h1>Nhật Ký Tồn Kho</h1>
        <div class="card" style="max-height: 600px; overflow-y:auto;">
            <table>
                <thead>
                    <tr>
                        <th>Ngày</th>
                        <th>Sản Phẩm</th>
                        <th>Hành Động</th>
                        <th>SL</th>
                        <th>Ghi chú</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($movements as $m)
                    <tr>
                        <td>{{ $m->created_at->format('d/m H:i') }}</td>
                        <td style="font-weight:600;">{{ $m->product->name ?? 'SP Xóa' }}</td>
                        <td>
                            @if($m->type === 'import')
                                <span style="color:var(--success)">+ Nhập Hàng</span>
                            @elseif($m->type === 'sale')
                                <span style="color:var(--accent)">- Bán cho KH</span>
                            @else
                                <span style="color:var(--danger)">- Xuất Bỏ</span>
                            @endif
                        </td>
                        <td style="font-weight:bold;">{{ $m->quantity }}</td>
                        <td style="font-size:12px; color:var(--text-muted); max-width:120px;">{{ \Illuminate\Support\Str::limit($m->note, 30) }}</td>
                    </tr>
                    @endforeach
                    @if($movements->isEmpty())
                        <tr><td colspan="5">Chưa có phát sinh nhập xuất</td></tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
