@extends('layouts.app')
@section('title', 'Bảng Lương Thợ')

@section('content')
<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:24px; flex-wrap:wrap; gap:12px;">
    <h1>💰 Bảng Lương Thợ</h1>
    <form method="GET" style="display:flex; gap:8px; align-items:center;">
        <label style="color:var(--text-muted);">Tháng:</label>
        <input type="month" name="month" value="{{ $month }}" style="width:auto;">
        <button type="submit" class="btn" style="padding:10px 20px;">Xem</button>
    </form>
</div>

<div class="card">
    <table>
        <thead>
            <tr>
                <th>Tên Thợ</th>
                <th>Số HĐ</th>
                <th>Tổng DV</th>
                <th>Tổng SP</th>
                <th>Tổng HH (Lương)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($workers as $w)
            <tr>
                <td style="font-weight:600;">{{ $w->name }}</td>
                <td>{{ $w->transaction_count }}</td>
                <td>{{ number_format($w->month_service_total) }} đ</td>
                <td>{{ number_format($w->month_product_total) }} đ</td>
                <td class="text-success" style="font-size:18px; font-weight:700;">{{ number_format($w->month_commission) }} đ</td>
            </tr>
            @endforeach
            @if($workers->isEmpty())
            <tr><td colspan="5" style="text-align:center; padding:40px; color:var(--text-muted);">Chưa có dữ liệu tháng này</td></tr>
            @endif
        </tbody>
    </table>
</div>
@endsection
