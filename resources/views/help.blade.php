@extends('layouts.app')
@section('title', 'Hỗ Trợ')

@section('content')
<div class="card" style="max-width:800px;">
    <h1>❓ Hướng Dẫn Sử Dụng</h1>
    
    <h3 style="margin-top:24px;">1. Tài Khoản Đăng Nhập Mặc Định</h3>
    <table>
        <tr><th>Vai Trò</th><th>Email</th><th>Mật Khẩu</th></tr>
        <tr><td>Super Admin</td><td>admin@admin.com</td><td>password</td></tr>
        <tr><td>Chi Nhánh 1</td><td>branch1@admin.com</td><td>password</td></tr>
    </table>
    
    <h3 style="margin-top:24px;">2. Quy Trình Sử Dụng Hàng Ngày</h3>
    <ol style="line-height:2; padding-left:20px; color:var(--text-muted);">
        <li>Mở <strong style="color:var(--text-main);">Nhập Hóa Đơn</strong> → Chọn thợ, dịch vụ/sản phẩm → Bấm Lưu.</li>
        <li>Hệ thống tự tính hoa hồng và trừ tồn kho.</li>
        <li>Cuối tháng xem <strong style="color:var(--text-main);">Bảng Lương</strong> để biết tổng thu nhập mỗi thợ.</li>
    </ol>

    <h3 style="margin-top:24px;">3. Logic Tính Hoa Hồng</h3>
    <table>
        <tr><th>Loại Dịch Vụ/SP</th><th>Công Thức HH</th></tr>
        <tr><td>Cắt Thường</td><td>comm_cut_normal của thợ (VD: 30,000đ)</td></tr>
        <tr><td>Cắt Trẻ Em</td><td>comm_cut_kid của thợ</td></tr>
        <tr><td>Cắt Vị Thành Niên</td><td>comm_cut_teen của thợ</td></tr>
        <tr><td>Hóa Chất (Uốn/Nhuộm)</td><td>30% × Giá dịch vụ</td></tr>
        <tr><td>Sản Phẩm (Gôm/Sáp)</td><td>comm_product (Cố định hoặc %)</td></tr>
        <tr><td>Máy Sấy/Thiết Bị</td><td>comm_machine (Cố định hoặc %)</td></tr>
    </table>
</div>
@endsection
