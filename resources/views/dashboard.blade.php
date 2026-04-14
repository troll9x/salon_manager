@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
<h1 style="margin-bottom:24px;">📊 Dashboard Tổng Quan</h1>

<div class="grid-3">
    <div class="card">
        <div style="color:var(--text-muted); font-size:14px;">Doanh Thu Hôm Nay</div>
        <div style="font-size:32px; font-weight:700; color:var(--accent); margin-top:8px;">{{ number_format($todayRevenue) }} đ</div>
    </div>
    <div class="card">
        <div style="color:var(--text-muted); font-size:14px;">Hoa Hồng Hôm Nay</div>
        <div style="font-size:32px; font-weight:700; color:var(--success); margin-top:8px;">{{ number_format($todayCommission) }} đ</div>
    </div>
    <div class="card">
        <div style="color:var(--text-muted); font-size:14px;">Số Hóa Đơn Hôm Nay</div>
        <div style="font-size:32px; font-weight:700; color:var(--text-main); margin-top:8px;">{{ $todayTransactions }}</div>
    </div>
</div>

<div class="card" style="margin-top:24px;">
    <h2>🏆 Top Thợ Tháng Này</h2>
    <table>
        <thead>
            <tr>
                <th>Hạng</th>
                <th>Tên Thợ</th>
                <th>Tổng Hoa Hồng Tháng</th>
            </tr>
        </thead>
        <tbody>
            @foreach($topWorkers as $i => $worker)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td style="font-weight:600;">{{ $worker->name }}</td>
                <td class="text-success">{{ number_format($worker->month_commission ?? 0) }} đ</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<div style="margin-top:24px; text-align:center;">
    <a href="{{ route('transactions.create') }}" class="btn" style="padding:16px 40px; font-size:18px;">➕ Tạo Hóa Đơn Mới</a>
</div>
@endsection
