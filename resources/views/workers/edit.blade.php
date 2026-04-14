@extends('layouts.app')
@section('title', 'Sửa Thông Tin Thợ')

@section('content')
<div style="margin-bottom:24px;">
    <a href="{{ route('workers.index') }}" style="color:var(--text-muted); text-decoration:none;">&larr; Quay lại danh sách</a>
</div>
<div class="card" style="max-width:600px; margin:0 auto;">
    <h1 style="margin-bottom:24px;">Chỉnh Sửa: {{ $worker->name }}</h1>
    <form method="POST" action="{{ route('workers.update', $worker->id) }}">
        @csrf @method('PUT')
        <div class="form-group">
            <label>Tên Thợ</label>
            <input type="text" name="name" value="{{ $worker->name }}" required>
        </div>
        <h3 style="margin:20px 0 12px;">Định Mức Hoa Hồng</h3>
        <div class="grid-2">
            <div class="form-group">
                <label>HH Cắt Thường</label>
                <input type="number" name="comm_cut_normal" value="{{ $worker->comm_cut_normal }}" required>
            </div>
            <div class="form-group">
                <label>HH Cắt Trẻ Em</label>
                <input type="number" name="comm_cut_kid" value="{{ $worker->comm_cut_kid }}" required>
            </div>
            <div class="form-group">
                <label>HH Vị Thành Niên</label>
                <input type="number" name="comm_cut_teen" value="{{ $worker->comm_cut_teen }}" required>
            </div>
            <div class="form-group">
                <label>HH Bán Sản Phẩm</label>
                <div style="display:flex; gap:8px; align-items:center;">
                    <input type="number" name="comm_product" value="{{ $worker->comm_product }}" required style="flex:1;">
                    <label style="margin:0; font-size:12px; white-space:nowrap; cursor:pointer;">
                        <input type="checkbox" name="is_product_percent" value="1" {{ $worker->is_product_percent ? 'checked' : '' }} style="width:14px;"> Là %?
                    </label>
                </div>
            </div>
            <div class="form-group">
                <label>HH Bán Máy Sấy</label>
                <div style="display:flex; gap:8px; align-items:center;">
                    <input type="number" name="comm_machine" value="{{ $worker->comm_machine }}" required style="flex:1;">
                    <label style="margin:0; font-size:12px; white-space:nowrap; cursor:pointer;">
                        <input type="checkbox" name="is_machine_percent" value="1" {{ $worker->is_machine_percent ? 'checked' : '' }} style="width:14px;"> Là %?
                    </label>
                </div>
            </div>
        </div>
        @if(auth()->user()->isSuperAdmin())
        <div class="form-group">
            <label>Chi Nhánh</label>
            <select name="branch_id" required>
                @foreach($branches as $b)
                    <option value="{{ $b->id }}" {{ $worker->branch_id == $b->id ? 'selected' : '' }}>{{ $b->name }}</option>
                @endforeach
            </select>
        </div>
        @endif
        <button type="submit" class="btn btn-block" style="background:#10b981;">💾 Cập Nhật</button>
    </form>
</div>
@endsection
