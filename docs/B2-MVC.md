# B2 — Tìm hiểu mô hình MVC

MVC là cách tổ chức ứng dụng thành ba phần để dễ đọc và bảo trì.

## Model

Model biểu diễn dữ liệu và nghiệp vụ của ứng dụng. Trong MyShop Laptop,
`Category` biểu diễn một danh mục, gồm tên, slug và trạng thái. Các lớp Model
được đặt trong thư mục `models/`.

## View

View hiển thị dữ liệu cho người dùng. Ví dụ, trang danh sách danh mục trong
`views/admin/` sẽ trình bày tên và trạng thái của từng danh mục.

## Controller

Controller tiếp nhận yêu cầu, gọi lớp xử lý dữ liệu và chọn View để hiển thị.
Ví dụ, `CategoryController` lấy danh sách qua `CategoryDAO` rồi đưa dữ liệu
cho View danh mục. Các Controller quản trị nằm trong `controllers/admin/`.

## DAO trong dự án

DAO nằm trong `dao/`, chịu trách nhiệm truy cập cơ sở dữ liệu qua PDO và ánh xạ
kết quả vào Model. Controller gọi DAO để lấy hoặc lưu dữ liệu.
