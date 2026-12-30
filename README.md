# MyShop Laptop

Dự án website bán laptop và phụ kiện, thực hiện trong Lab 6 môn Lập trình Web 1.

## Sinh viên

Nguyễn Vũ Trường Sơn

## Chạy dự án

1. Đặt thư mục `NguyenVuTruongSon_MyWeb` trong `C:\xampp\htdocs`.
2. Mở XAMPP và khởi động Apache.
3. Truy cập http://localhost/NguyenVuTruongSon_MyWeb/.
4. Mở http://localhost/NguyenVuTruongSon_MyWeb/admin/ để xem trang quản trị ban đầu.

## Cấu trúc thư mục

- `admin/` — điểm vào khu vực quản trị.
- `config/` — cấu hình kết nối và ứng dụng.
- `controllers/admin/`, `controllers/client/` — điều phối yêu cầu.
- `models/` — các lớp dữ liệu.
- `dao/` — truy cập cơ sở dữ liệu.
- `views/admin/`, `views/client/` — giao diện.
- `assets/css/`, `assets/js/`, `assets/images/` — tài nguyên giao diện.
- `uploads/` — thư mục dành cho tệp tải lên.
- `database/` — file SQL khởi tạo cơ sở dữ liệu.

## Công nghệ

- PHP
- HTML và CSS
- XAMPP

Các chức năng quản trị và cơ sở dữ liệu sẽ được bổ sung theo các bước tiếp theo của Lab 6.

## Nội dung tìm hiểu

- [B2 — Mô hình MVC](docs/B2-MVC.md)
- [B3 — Luồng xử lý MVC](docs/B3-Luong-xu-ly.md)

## Cơ sở dữ liệu

- [C1 — Thiết kế cơ sở dữ liệu](docs/C1-Thiet-ke-CSDL.md)

- [C2 — Tạo cơ sở dữ liệu myshop](database/myshop.sql) dùng bộ ký tự utf8mb4 và collation utf8mb4_unicode_ci.
