# 💈 Salon Management System

Hệ thống quản lý salon tóc đa chi nhánh, xây dựng bằng Laravel 9.

---

## ✅ Đã làm được

### 🏗️ Kiến trúc & Cấu trúc

- [x] Framework: **Laravel 9** (PHP 8.0+)
- [x] Database: **MySQL** với đầy đủ migrations (16 file)
- [x] Service Layer tách biệt: `CommissionCalculatorService`
- [x] Phân quyền 2 cấp: `super_admin` và `branch_admin`
- [x] Seeder mẫu: 2 chi nhánh, user tài khoản, nhân viên, dịch vụ, sản phẩm demo

### 🔐 Xác thực (Auth)

- [x] Đăng nhập / Đăng xuất
- [x] Middleware bảo vệ toàn bộ routes nội bộ
- [x] Phân quyền theo role (`super_admin` thấy tất cả, `branch_admin` chỉ thấy chi nhánh mình)

### 👷 Quản lý Nhân viên (Workers)

- [x] Danh sách nhân viên (lọc theo chi nhánh)
- [x] Thêm nhân viên mới với đầy đủ các mức hoa hồng
- [x] Sửa thông tin nhân viên
- [x] Xóa nhân viên
- [x] Cấu hình hoa hồng riêng cho từng người:
  - `comm_cut_normal` – Cắt người lớn thường
  - `comm_cut_kid` – Cắt trẻ em
  - `comm_cut_teen` – Cắt vị thành niên
  - `comm_product` – Bán sản phẩm thường (tiền cố định hoặc %)
  - `comm_machine` – Bán máy (tiền cố định hoặc %)
  - Cờ `is_product_percent` / `is_machine_percent` (hoa hồng theo % hay tiền cố định)

### 💇 Quản Lý Dịch Vụ (Services)

- [x] CRUD đầy đủ (Thêm / Sửa / Xóa / Xem)
- [x] Phân loại dịch vụ theo type: `HoaChat`, `CatThuong`, `CatTreEm`, `CatViThanhNien`, `Khac`
- [x] Hoa hồng cố định (`fixed_commission`) hoặc tính theo % (HoaChat = 30%)
- [x] Giao diện quản lý hiện đại, nhóm theo loại dịch vụ

### 📦 Quản Lý Sản Phẩm (Products)

- [x] CRUD đầy đủ
- [x] Phân loại: `normal` / `machine`
- [x] Quản lý tồn kho (`stock`)
- [x] Lịch sử nhập/xuất kho (`ProductMovement`)
- [x] Nhập hàng (nhập kho thủ công) và xuất tự động khi bán

### 🧾 Giao Dịch (Transactions)

- [x] Tạo hóa đơn mới (chọn nhân viên, dịch vụ, sản phẩm)
- [x] Tính hoa hồng tự động theo `CommissionCalculatorService`
- [x] Lưu thông tin khách hàng (tên, SĐT – tuỳ chọn)
- [x] Ghi thông tin: doanh thu dịch vụ, doanh thu sản phẩm, hoa hồng, tổng bill
- [x] Tự động trừ tồn kho khi bán sản phẩm
- [x] Ghi lịch sử xuất kho (`ProductMovement` type=`sale`)

### 🧮 Tính Hoa Hồng (CommissionCalculatorService)

- [x] Hoa hồng dịch vụ:
  - `HoaChat` → 30% giá dịch vụ (hoặc cố định nếu có `fixed_commission`)
  - `CatThuong` → `comm_cut_normal` của nhân viên
  - `CatTreEm` → `comm_cut_kid`
  - `CatViThanhNien` → `comm_cut_teen`
- [x] Hoa hồng sản phẩm:
  - Loại `machine` → `comm_machine` (cố định hoặc %)
  - Loại `normal` → `comm_product` (cố định hoặc %)

### 📊 Dashboard

- [x] Doanh thu hôm nay
- [x] Hoa hồng hôm nay
- [x] Số giao dịch hôm nay
- [x] Top 5 nhân viên có hoa hồng cao nhất tháng

### 📈 Báo Cáo (Reports)

- [x] Báo cáo tháng: tổng doanh thu dịch vụ, sản phẩm, hoa hồng theo từng nhân viên
- [x] Lọc theo tháng
- [x] Super admin thấy tất cả chi nhánh

### 🏢 Quản Lý Chi Nhánh (Branches)

- [x] CRUD đầy đủ (Thêm / Sửa / Xóa / Xem)
- [x] Quản lý tài khoản Admin Chi Nhánh (tạo ngay khi tạo chi nhánh)
- [x] Thống kê số lượng nhân viên và tài khoản theo từng chi nhánh
- [x] Phân quyền chặt chẽ (Chỉ Super Admin mới có quyền quản lý chi nhánh)

---

## ❌ Còn Thiếu / Chưa Hoàn Thiện

### 🚨 Ưu Tiên Cao

- [ ] **Seeder có lỗi** – `Worker::create` dùng field `base_cut` nhưng model dùng `comm_cut_normal` & các trường mới → sẽ bị lỗi khi chạy seed
- [ ] **Service type trong seeder sai** – dùng `type=>'Cat'` nhưng enum thực tế là `CatThuong`, `CatTreEm`, v.v.
- [ ] **Không có trang xem lịch sử giao dịch** – chỉ có tạo mới, không có danh sách/chi tiết hóa đơn

### ⚠️ Ưu Tiên Trung Bình

- [ ] **Không có validation phía client** – form chưa có kiểm tra JS trước khi submit
- [ ] **Chưa có tính năng xóa giao dịch / hoàn tác** – không có rollback tồn kho
- [ ] **Báo cáo thiếu biểu đồ** – chỉ là bảng số, chưa có chart/visualization
- [ ] **Chưa có phân trang** – danh sách workers/products/services có thể tràn khi nhiều dữ liệu
- [ ] **Không có export báo cáo** – chưa xuất Excel / PDF
- [ ] **Chưa có Unit Tests** – không có test nào cho CommissionCalculatorService hay Controllers

### 💡 Cải Tiến Đề Xuất

- [ ] Thêm tính năng **tìm kiếm / lọc** trong danh sách nhân viên, sản phẩm
- [ ] Thêm **thông báo cảnh báo** khi tồn kho sắp hết
- [ ] Thêm **lịch sử đăng nhập** / audit log
- [ ] Hỗ trợ nhiều sản phẩm cùng loại trong 1 hóa đơn (hiện tại multi-select giới hạn 1 lần mỗi sản phẩm)
- [ ] Thêm **API RESTful** cho mobile app

---

## 🛠️ Yêu Cầu Hệ Thống

| Phần mềm | Phiên bản yêu cầu |
|---|---|
| PHP | >= 8.0.2 |
| Composer | >= 2.x |
| MySQL | >= 5.7 hoặc MariaDB >= 10.3 |
| Node.js | >= 16.x (cho Vite) |
| npm | >= 8.x |

---

## 🚀 Hướng Dẫn Cài Đặt & Chạy

### Bước 1 – Clone / Giải nén dự án

```bash
# Nếu dùng git:
git clone <repo-url> Salon
cd Salon

# Hoặc giải nén thẳng vào thư mục Salon
```

### Bước 2 – Cài đặt PHP dependencies

```bash
composer install
```

### Bước 3 – Tạo file môi trường

```bash
copy .env.example .env
php artisan key:generate
```

> Hoặc dùng file `.env` đã có sẵn (đã được cấu hình).

### Bước 4 – Cấu hình Database

Mở file `.env` và chỉnh các thông số sau:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=salon_app
DB_USERNAME=root
DB_PASSWORD=          # Để trống nếu không có mật khẩu MySQL
```

### Bước 5 – Tạo Database

Chạy lệnh sau để tạo database `salon_app` (cần MySQL đang chạy):

```bash
php setup_db.php
```

hoặc tạo thủ công trong phpMyAdmin / MySQL Workbench:

```sql
CREATE DATABASE IF NOT EXISTS salon_app CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### Bước 6 – Chạy Migrations

```bash
php artisan migrate
```

### Bước 7 – Chạy Seeder (dữ liệu mẫu)

> ⚠️ **Lưu ý**: Seeder hiện tại có thể có lỗi do một số trường không khớp. Nếu gặp lỗi, hãy bỏ qua bước này và tạo dữ liệu thủ công.

```bash
php artisan db:seed
```

### Bước 8 – Cài đặt Node.js dependencies & Build assets

```bash
npm install
npm run dev
```

> Để build production: `npm run build`

### Bước 9 – Cấp quyền thư mục (nếu cần)

```bash
# Windows (PowerShell với quyền Admin):
icacls storage /grant "Everyone:(OI)(CI)F"
icacls bootstrap\cache /grant "Everyone:(OI)(CI)F"
```

### Bước 10 – Chạy server

```bash
php artisan serve
```

Mở trình duyệt và truy cập: **http://localhost:8000**

---

## 🔑 Tài khoản mặc định (sau khi seed)

| Vai trò | Email | Mật khẩu |
|---|---|---|
| Super Admin | admin@admin.com | password |
| Admin Chi Nhánh 1 | branch1@admin.com | password |

---

## 📁 Cấu trúc thư mục chính

```
Salon/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── AuthController.php          # Đăng nhập/đăng xuất
│   │   │   ├── DashboardController.php     # Dashboard tổng quan
│   │   │   ├── TransactionController.php   # Tạo hóa đơn
│   │   │   ├── WorkerController.php        # CRUD nhân viên ✅
│   │   │   ├── ServiceController.php       # CRUD dịch vụ ✅
│   │   │   ├── ProductController.php       # CRUD sản phẩm + kho ✅
│   │   │   ├── ReportController.php        # Báo cáo tháng ✅
│   │   │   └── BranchController.php        # CRUD chi nhánh ✅
│   │   └── Middleware/
│   │       └── RoleMiddleware.php          # Middleware phân quyền (Super/Branch Admin) ✅
│   ├── Models/                             # Eloquent Models
│   └── Services/
│       └── CommissionCalculatorService.php # Logic tính hoa hồng ✅
├── database/
│   ├── migrations/                         # 16 file migration
│   └── seeders/DatabaseSeeder.php          # Dữ liệu mẫu
├── resources/views/                        # Blade templates
├── routes/web.php                          # Định nghĩa routes
├── .env                                    # Cấu hình môi trường
└── setup_db.php                            # Script tạo database
```

---

## 🐛 Xử lý lỗi thường gặp

### Lỗi: `Class 'App\Http\Middleware\RoleMiddleware' not found`
→ Middleware `RoleMiddleware` đã được tạo. Nếu vẫn lỗi, chạy lệnh: `composer dump-autoload`.

### Lỗi: `SQLSTATE[42S02]: Table doesn't exist`
→ Chạy lại: `php artisan migrate`

### Lỗi: `npm run dev` báo lỗi Vite
→ Kiểm tra Node.js đúng version: `node -v` (cần >= 16)

### Lỗi Permission trên Windows
→ Chạy terminal với quyền Administrator

### Trang trắng / lỗi 500
→ Kiểm tra file `.env` đã có `APP_KEY`, nếu không chạy: `php artisan key:generate`


---

## 📝 Ghi chú phát triển

- Dự án dùng **Laravel 9** không phải Laravel 10/11, một số cú pháp có thể khác
- Assets được build bằng **Vite** (không phải Mix)
- Không có package phân quyền (như Spatie), phân quyền được xử lý thủ công qua `role` field trong bảng `users`
