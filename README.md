# Hệ thống Quản lý Khóa học và Đăng ký Học viên (Laravel)

Dự án được xây dựng nhằm mục đích quản lý danh sách khóa học, học viên và theo dõi doanh thu ghi danh tại các trung tâm đào tạo.

## 🚀 Tính năng chính
- **Dashboard:** Thống kê doanh thu và số lượng học viên theo từng khóa học.
- **Quản lý Khóa học:** CRUD khóa học, thiết lập trạng thái xuất bản.
- **Đăng ký (Enrollment):** - Form đăng ký thông minh (tự động tạo học viên mới nếu email chưa tồn tại).
    - Chống trùng lặp đăng ký.
    - Ghi nhận ngày đăng ký chính xác (GMT+7).
- **Tìm kiếm:** Bộ lọc danh sách ghi danh theo khóa học.

## 🛠 Yêu cầu hệ thống
- PHP >= 8.1
- Composer
- MySQL

## 💻 Hướng dẫn cài đặt

**Bước 1: Clone dự án**
```bash
git clone [Dán link GitHub của bạn vào đây]
cd [Tên thư mục dự án]
Bước 2: Cài đặt thư viện

Bash
composer install
Bước 3: Cấu hình môi trường

Tạo file .env từ file mẫu: cp .env.example .env

Mở file .env và cấu hình Database:

Plaintext
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=quanlykhoahoc
DB_USERNAME=root
DB_PASSWORD=
Bước 4: Khởi tạo ứng dụng và Database

Bash
php artisan key:generate
php artisan migrate --seed
Bước 5: Chạy dự án

Bash
php artisan serve
Truy cập: http://127.0.0.1:8000