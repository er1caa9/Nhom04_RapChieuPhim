# CINEMA - HỆ THỐNG QUẢN LÝ RẠP CHIẾU PHIM

## 1. Giới thiệu đồ án

- Trường: Đại học Công Thương TP. Hồ Chí Minh (HUIT)
- Môn học: Lập trình mã nguồn mở
- Nhóm thực hiện: Nhóm 04
- Đề tài: Website quản lý rạp chiếu phim và đặt vé trực tuyến

Hệ thống hỗ trợ quản lý phim, phòng chiếu, ghế ngồi,
suất chiếu, đặt vé trực tuyến, thanh toán mô phỏng
và thống kê doanh thu.

## 2. Công nghệ sử dụng

- PHP 8.3+
- Laravel 13
- MySQL
- Eloquent ORM
- Blade Template
- HTML, CSS, JavaScript
- Bootstrap 5
- AJAX Fetch API
- Laragon
- Git và GitHub

## 3. Chức năng hệ thống

### Admin

- Đăng nhập và phân quyền.
- Quản lý thể loại phim.
- Quản lý phim và upload poster.
- Xóa mềm và khôi phục phim.
- Quản lý phòng chiếu.
- Quản lý sơ đồ ghế.
- Quản lý suất chiếu.
- Kiểm tra trùng lịch chiếu.
- Quản lý đơn đặt vé.
- Quản lý thanh toán.
- Quản lý khách hàng.
- Khóa và mở khóa tài khoản.
- Thống kê doanh thu.
- Dashboard tổng quan.

### Customer

- Đăng ký, đăng nhập và đăng xuất.
- Xem phim đang chiếu và sắp chiếu.
- Banner Carousel tự động.
- Tìm kiếm, lọc phim và phân trang.
- Tìm kiếm phim bằng AJAX.
- Xem chi tiết phim và lịch chiếu.
- Chọn ghế xem phim.
- Tự động tính tổng tiền.
- Đặt vé và thanh toán mô phỏng.
- Xem lịch sử đặt vé.
- In vé xem phim.

## 4. Hướng dẫn cài đặt

### Bước 1: Yêu cầu môi trường

- Laragon
- PHP 8.3 trở lên
- Composer
- MySQL
- Git

### Bước 2: Clone project

Mở Terminal Laragon:

```bash
cd C:\laragon\www
git clone https://github.com/er1caa9/Nhom04_RapChieuPhim.git RapChieuPhim
cd RapChieuPhim
```

### Bước 3: Cài đặt thư viện

```bash
composer install
```

### Bước 4: Tạo file cấu hình

```cmd
copy .env.example .env
```

```bash
php artisan key:generate
```

### Bước 5: Tạo cơ sở dữ liệu

Mở HeidiSQL hoặc MySQL và chạy:

```sql
CREATE DATABASE IF NOT EXISTS rapchieuphim
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;
```

Cấu hình file .env:

```env
APP_NAME="Cinema"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=rapchieuphim
DB_USERNAME=root
DB_PASSWORD=

SESSION_DRIVER=database
CACHE_STORE=database
FILESYSTEM_DISK=public
```

Điều chỉnh thông tin kết nối phù hợp với máy thực tế.

### Bước 6: Khởi tạo dữ liệu

Thực hiện trên cơ sở dữ liệu mới:

```bash
php artisan config:clear
php artisan migrate
php artisan db:seed
php artisan storage:link
php artisan optimize:clear
```

Không chạy migrate:fresh trên database đang có dữ liệu.

Poster có thể được bổ sung thông qua chức năng
quản lý phim của Admin.

### Bước 7: Chạy website

```bash
php artisan serve
```

Trang khách hàng:
http://127.0.0.1:8000

Trang quản trị:
http://127.0.0.1:8000/admin/dashboard

## 5. Tài khoản demo

| Vai trò  | Email                      | Mật khẩu        |
| -------- | -------------------------- | --------------- |
| Admin    | admin@rapchieuphim.test    | Admin@123456    |
| Customer | customer@rapchieuphim.test | Customer@123456 |

Các tài khoản trên chỉ sử dụng để demo đồ án.

## 6. Kỹ thuật áp dụng

- Mô hình MVC.
- Laravel Authentication.
- Middleware phân quyền.
- Eloquent Relationships.
- Migration và Seeder.
- Form Request Validation.
- CSRF Protection.
- Flash Message.
- Soft Delete.
- Laravel Storage.
- Transaction.
- Pessimistic Locking (lockForUpdate).
- Unique Constraint chống đặt trùng ghế.
- AJAX Fetch API.
- Responsive Design.

## 7. Cấu trúc thư mục

```text
RapChieuPhim/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   ├── Middleware/
│   │   └── Requests/
│   └── Models/
├── config/
├── database/
│   ├── migrations/
│   └── seeders/
├── public/
├── resources/
│   └── views/
│       ├── admin/
│       ├── customer/
│       ├── auth/
│       └── layouts/
├── routes/
├── storage/
├── tests/
├── .env.example
├── composer.json
└── README.md
```

## 8. Phân công công việc

| Thành viên   | MSSV     | Công việc                                                                     | Tỷ trọng dự kiến |
| ------------ | -------- | ----------------------------------------------------------------------------- | ---------------- |
| Thành viên 1 | Cập nhật | CSDL, Migration, Seeder, xác thực, phân quyền và quản lý khách hàng           | 25%              |
| Thành viên 2 | Cập nhật | Quản lý thể loại, phim, phòng chiếu, ghế và suất chiếu                        | 25%              |
| Thành viên 3 | Cập nhật | Giao diện Customer, AJAX, chọn ghế, đặt vé và chống đặt trùng ghế             | 25%              |
| Thành viên 4 | Cập nhật | Thanh toán, lịch sử vé, quản lý giao dịch, doanh thu, Dashboard và triển khai | 25%              |

Cả nhóm cùng tham gia kiểm thử, viết báo cáo
và chuẩn bị thuyết trình.

## 9. Hạn chế

- Chưa tích hợp cổng thanh toán thực tế.
- Chưa hỗ trợ hủy vé và hoàn tiền.
- Chưa hỗ trợ giữ ghế có thời gian hết hạn.
- Chưa hỗ trợ nhiều chi nhánh rạp chiếu phim.

## 10. Hướng phát triển

- Tích hợp VNPay và MoMo.
- Gửi vé qua email.
- Tạo mã QR kiểm tra vé.
- Bổ sung chương trình khuyến mãi.
- Quản lý nhiều chi nhánh rạp chiếu phim.

## 11. Tài liệu tham khảo

- Laravel: https://laravel.com/docs
- PHP: https://www.php.net/docs.php
- MySQL: https://dev.mysql.com/doc/
- Bootstrap: https://getbootstrap.com/docs/5.3/
- JavaScript: https://developer.mozilla.org/
- Git: https://git-scm.com/doc
- Laragon: https://laragon.org/

---

Đồ án Lập trình mã nguồn mở - Nhóm 04 - HUIT
