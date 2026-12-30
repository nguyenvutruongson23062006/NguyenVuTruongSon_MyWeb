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
3 tài khoản mẫu (`admin`, `staff`, `customer`, mật khẩu mẫu `123456` đã được băm bằng `password_hash()`).

Để nhập trên máy mới, mở phpMyAdmin, chọn Import và chọn `database/myshop.sql`.
File tạo cơ sở dữ liệu và bảng, vì vậy hãy nhập vào môi trường chưa có các bảng
này. Dữ liệu hiện có sẽ không được tự động ghi đè.

## D — DatabasePDO, Model và DAO

- `config/DatabasePDO.php` kết nối đến `myshop` trên MySQL XAMPP.
- `models/` có các lớp `Category`, `Brand`, `Product`, `User`.
- `CategoryDAO` và `BrandDAO` có `getAll()`, `getById()`, `insert()`, `update()`, `delete()`.
- `ProductDAO` có `getAll()` theo phạm vi Lab 6.
- `UserDAO` có các thao tác danh sách, xem, thêm, cập nhật thông tin, đổi mật khẩu và xóa; tự động băm mật khẩu bằng `password_hash()` khi thêm hoặc đổi mật khẩu.
- `BaseDAO` dùng chung kết nối và thao tác truy vấn. Các DAO để ngoại lệ được xử lý tại Controller.

## E — Layout Admin

- `views/admin/layouts/main.php` ghép Header, Sidebar, Content và Footer.
- `views/admin/dashboard.php` hiển thị trang tổng quan.
- `assets/css/admin.css` bổ sung giao diện và bố cục trên màn hình nhỏ cho Bootstrap 5.
- Mở http://localhost/NguyenVuTruongSon_MyWeb/admin/ để xem layout.

Các thư mục `views/admin/category`, `brand`, `product`, `user` có đủ View
`index.php`, `create.php`, `edit.php`. Các View dùng chung phần bảng và biểu mẫu
trong `views/admin/partials/`.

Sidebar điều hướng đến các Controller ở câu F. Câu G nối biểu mẫu danh mục với DAO. Thông tin quản trị viên trên Header là nội dung minh họa.

### Cấu hình đường dẫn dùng chung

`config/app.php` khai báo `PROJECT_ROOT` cho đường dẫn tệp PHP và
`BASE_URL` cho đường dẫn URL của dự án. Trang Admin nạp cấu hình này trước
khi hiển thị Layout. Khi đổi tên thư mục dự án trong htdocs, URL tài nguyên
CSS được xác định theo tên thư mục mới.

Để kiểm tra Layout, mở `/NguyenVuTruongSon_MyWeb/admin/` và chọn lần lượt
Tổng quan, Danh mục, Thương hiệu, Sản phẩm và Người dùng trên Sidebar.
Các trang hiện là bản xem trước giao diện. Thao tác lưu dữ liệu cần
Controller và điều hướng của các phần tiếp theo.

## F — Controller và điều hướng Admin

- `controllers/admin/` chứa DashboardController, CategoryController, BrandController,
  ProductController và UserController.
- `admin/index.php` dùng switch để chọn Controller và hành động.
- BaseAdminController dùng Output Buffering để đưa View vào Layout.
- `test_buffer.php?mode=1`, `mode=2`, `mode=3` minh họa ba trường hợp Output Buffering.
- Các trang thương hiệu, sản phẩm và người dùng tải danh sách từ DAO theo phạm vi F.

## G — CRUD danh mục

- Mở `/NguyenVuTruongSon_MyWeb/admin/?page=category`.
- Chọn Thêm danh mục, Sửa hoặc Xóa. Biểu mẫu thêm và sửa kiểm tra tên,
  độ dài và trạng thái. Xóa yêu cầu xác nhận trong trình duyệt.
- Danh mục đang được sản phẩm sử dụng có thể không xóa được do khóa ngoại.
- Khởi động MySQL và nhập `database/myshop.sql` vào môi trường mới trước khi chạy.

Có thể chạy PHP tích hợp từ thư mục dự án bằng lệnh
`C:\xampp\php\php.exe -S localhost:8000` rồi mở
`http://localhost:8000/admin/?page=category`.
