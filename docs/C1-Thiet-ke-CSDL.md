# C1 — Thiết kế cơ sở dữ liệu MyShop

Cơ sở dữ liệu `myshop` dùng bộ ký tự `utf8mb4` và collation
`utf8mb4_unicode_ci`. Hệ thống bán laptop và phụ kiện gồm bốn bảng.

## Quan hệ giữa các bảng

```text
categories (1) ───── (N) products (N) ───── (1) brands

users: thông tin người dùng và vai trò trong hệ thống
```

- Một danh mục có nhiều sản phẩm. Mỗi sản phẩm thuộc một danh mục qua `category_id`.
- Một thương hiệu có nhiều sản phẩm. `brand_id` có thể để trống khi chưa có thương hiệu.
- `users` lưu tài khoản độc lập với ba bảng trên trong phạm vi Lab 6.

## categories — Danh mục

| Trường | Kiểu dữ liệu | Ý nghĩa |
| --- | --- | --- |
| id | INT, khóa chính, tự tăng | Mã danh mục |
| name | VARCHAR(100), bắt buộc | Tên danh mục |
| slug | VARCHAR(150), duy nhất | Chuỗi định danh dùng trong URL |
| description | TEXT | Mô tả |
| image | VARCHAR(255) | Tên hoặc đường dẫn ảnh |
| status | TINYINT, mặc định 1 | 1 hoạt động, 0 ngừng hoạt động |
| created_at | DATETIME | Thời điểm tạo |
| updated_at | DATETIME | Thời điểm cập nhật |

## brands — Thương hiệu

| Trường | Kiểu dữ liệu | Ý nghĩa |
| --- | --- | --- |
| id | INT, khóa chính, tự tăng | Mã thương hiệu |
| name | VARCHAR(100), bắt buộc | Tên thương hiệu |
| slug | VARCHAR(150), duy nhất | Chuỗi định danh dùng trong URL |
| description | TEXT | Mô tả thương hiệu |
| image | VARCHAR(255) | Tên hoặc đường dẫn logo |
| status | TINYINT, mặc định 1 | Trạng thái hoạt động |
| created_at | DATETIME | Thời điểm tạo |
| updated_at | DATETIME | Thời điểm cập nhật |

## products — Sản phẩm

| Trường | Kiểu dữ liệu | Ý nghĩa |
| --- | --- | --- |
| id | INT, khóa chính, tự tăng | Mã sản phẩm |
| category_id | INT, khóa ngoại, bắt buộc | Tham chiếu `categories.id` |
| brand_id | INT, khóa ngoại | Tham chiếu `brands.id` |
| sku | VARCHAR(50), duy nhất | Mã quản lý sản phẩm |
| name | VARCHAR(200), bắt buộc | Tên sản phẩm |
| slug | VARCHAR(250), duy nhất | Chuỗi định danh dùng trong URL |
| price | DECIMAL(12,2), mặc định 0 | Giá bán |
| sale_price | DECIMAL(12,2) | Giá khuyến mãi, có thể để trống |
| quantity | INT, mặc định 0 | Số lượng tồn kho |
| image | VARCHAR(255) | Ảnh đại diện |
| description | TEXT | Mô tả sản phẩm |
| is_featured | TINYINT, mặc định 0 | 1 nếu là sản phẩm nổi bật |
| status | TINYINT, mặc định 1 | Trạng thái hoạt động |
| created_at | DATETIME | Thời điểm tạo |
| updated_at | DATETIME | Thời điểm cập nhật |

## users — Người dùng

| Trường | Kiểu dữ liệu | Ý nghĩa |
| --- | --- | --- |
| id | INT, khóa chính, tự tăng | Mã người dùng |
| fullname | VARCHAR(100), bắt buộc | Họ tên |
| username | VARCHAR(50), duy nhất, bắt buộc | Tên đăng nhập |
| email | VARCHAR(150), duy nhất, bắt buộc | Email |
| password_hash | VARCHAR(255), bắt buộc | Giá trị băm của mật khẩu |
| phone | VARCHAR(20) | Số điện thoại |
| address | VARCHAR(255) | Địa chỉ |
| avatar | VARCHAR(255) | Tên hoặc đường dẫn ảnh đại diện |
| role | VARCHAR(20), mặc định customer | Vai trò admin, staff hoặc customer |
| status | TINYINT, mặc định 1 | 1 hoạt động, 0 bị khóa |
| created_at | DATETIME | Thời điểm tạo |
| updated_at | DATETIME | Thời điểm cập nhật |

Các trường thời gian dùng `CURRENT_TIMESTAMP` khi tạo bản ghi và cập nhật
`updated_at` khi bản ghi thay đổi.
