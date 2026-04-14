@extends('layouts.app')
@section('title', 'Quản Lý Thợ / Nhân Viên')

@section('content')
<div class="grid-2">
    <div>
        <h1>Danh Sách Nhân Viên</h1>
        <div class="card">
            <table>
                <thead>
                    <tr>
                        <th>Tên Thợ</th>
                        <th>Cơ sở</th>
                        <th>Định Mức Hoa Hồng</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($workers as $w)
                    <tr>
                        <td style="font-weight:600;">{{ $w->name }}</td>
                        <td>{{ $w->branch->name ?? '—' }}</td>
                        <td class="text-success" style="font-size:13px; line-height:1.8;">
                            Cắt thường: {{ number_format($w->comm_cut_normal) }}đ<br>
                            Cắt trẻ em: {{ number_format($w->comm_cut_kid) }}đ<br>
                            Vị thành niên: {{ number_format($w->comm_cut_teen) }}đ<br>
                            Bán SP: {{ number_format($w->comm_product) }}{{ $w->is_product_percent ? '%' : 'đ' }}<br>
                            Bán Máy: {{ number_format($w->comm_machine) }}{{ $w->is_machine_percent ? '%' : 'đ' }}
                        </td>
                        <td>
                            <a href="{{ route('workers.edit', $w->id) }}" style="color:var(--accent); text-decoration:none; margin-right:8px; font-weight:600;">Sửa</a>
                            <form method="POST" action="{{ route('workers.destroy', $w->id) }}" onsubmit="return confirm('Xóa nhân sự này?');" style="display:inline;">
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
        <h1>Thêm Nhân Sự Mới</h1>
        <div class="card">
            <form method="POST" action="{{ route('workers.store') }}">
                @csrf
                <div class="form-group">
                    <label>Tên Thợ</label>
                    <input type="text" name="name" required placeholder="VD: Anh Hiếu">
                </div>
                <div class="grid-2">
                    <div class="form-group">
                        <label>HH Cắt Thường</label>
                        <input type="number" name="comm_cut_normal" required placeholder="30000">
                    </div>
                    <div class="form-group">
                        <label>HH Cắt Trẻ Em</label>
                        <input type="number" name="comm_cut_kid" required placeholder="20000">
                    </div>
                    <div class="form-group">
                        <label>HH Vị Thành Niên</label>
                        <input type="number" name="comm_cut_teen" required placeholder="25000">
                    </div>
                    <div class="form-group">
                        <label>HH Bán Sản Phẩm</label>
                        <div style="display:flex; gap:8px; align-items:center;">
                            <input type="number" name="comm_product" required placeholder="10000" style="flex:1;">
                            <label style="margin:0; font-size:12px; white-space:nowrap; cursor:pointer;">
                                <input type="checkbox" name="is_product_percent" style="width:14px;"> %
                            </label>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>HH Bán Máy Sấy</label>
                        <div style="display:flex; gap:8px; align-items:center;">
                            <input type="number" name="comm_machine" required placeholder="50000" style="flex:1;">
                            <label style="margin:0; font-size:12px; white-space:nowrap; cursor:pointer;">
                                <input type="checkbox" name="is_machine_percent" style="width:14px;"> %
                            </label>
                        </div>
                    </div>
                </div>
                @if(auth()->user()->isSuperAdmin())
                <div class="form-group">
                    <label>Chi Nhánh</label>
                    <select name="branch_id" required>
                        @foreach($branches as $b)
                            <option value="{{ $b->id }}">{{ $b->name }}</option>
                        @endforeach
                    </select>
                </div>
                @endif
                <button type="submit" class="btn btn-block">Thêm Nhân Sự</button>
            </form>
        </div>
    </div>
</div>
@endsection
