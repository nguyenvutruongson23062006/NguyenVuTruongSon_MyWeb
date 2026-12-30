# MyShop Laptop

Dự án website bán laptop và phụ kiện, thực hiện trong Lab 6 môn Lập trình Web 1.

## Sinh viên

Nguyễn Vũ Trường Sơn

## Chạy dự án

1. Đặt thư mục `NguyenVuTruongSon_MyWeb` trong `C:\xampp\htdocs`.
2. Mở XAMPP và khởi động Apache, MySQL.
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

Các chức năng quản trị sẽ được bổ sung theo các bước tiếp theo của Lab 6.

## Nội dung tìm hiểu

- [B2 — Mô hình MVC](docs/B2-MVC.md)
- [B3 — Luồng xử lý MVC](docs/B3-Luong-xu-ly.md)

## Cơ sở dữ liệu

- [C1 — Thiết kế cơ sở dữ liệu](docs/C1-Thiet-ke-CSDL.md)

- [C2 — Tạo cơ sở dữ liệu myshop](database/myshop.sql) dùng bộ ký tự utf8mb4 và collation utf8mb4_unicode_ci.

### Dữ liệu mẫu và nhập SQL

File `database/myshop.sql` được xuất từ MySQL, gồm bốn bảng `categories`,
`brands`, `products`, `users` với 5 danh mục, 5 thương hiệu, 20 sản phẩm và
3 dòng người dùng. Ba tài khoản mẫu đang ngừng hoạt động và chưa được thiết lập
mật khẩu.

Để nhập trên máy mới, mở phpMyAdmin, chọn Import và chọn `database/myshop.sql`.
File tạo cơ sở dữ liệu và bảng, vì vậy hãy nhập vào môi trường chưa có các bảng
này. Dữ liệu hiện có sẽ không được tự động ghi đè.

## D — DatabasePDO, Model và DAO

- `config/DatabasePDO.php` kết nối đến `myshop` trên MySQL XAMPP.
- `models/` có các lớp `Category`, `Brand`, `Product`, `User`.
- `CategoryDAO` và `BrandDAO` có `getAll()`, `getById()`, `insert()`, `update()`, `delete()`.
- `ProductDAO` có `getAll()` theo phạm vi Lab 6.
- `UserDAO` có các thao tác danh sách, xem, thêm, cập nhật thông tin và xóa.
- `BaseDAO` dùng chung kết nối và thao tác truy vấn. Các DAO để ngoại lệ được xử lý tại Controller.

`UserDAO::insert()` nhận giá trị cho cột `password_hash`. Phần thiết lập và đổi
mật khẩu chưa được triển khai trong bước này. Ba tài khoản mẫu vẫn đang ngừng hoạt động.
