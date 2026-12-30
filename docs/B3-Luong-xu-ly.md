# B3 — Luồng xử lý của ứng dụng MVC

## Sơ đồ luồng xử lý

```text
Trình duyệt gửi yêu cầu
          |
          v
     admin/index.php (điều hướng)
          |
          v
      Controller <----> Model / DAO <----> MySQL (qua PDO)
          |
          v
     View / Layout
          |
          v
Trình duyệt nhận trang HTML
```

## Ví dụ xem danh sách danh mục

1. Trình duyệt gửi yêu cầu đến `admin/index.php?page=category`.
2. `admin/index.php` đọc tham số `page` và chọn `CategoryController`.
3. Controller gọi `CategoryDAO` để lấy dữ liệu từ MySQL qua PDO.
4. DAO ánh xạ các dòng dữ liệu thành đối tượng `Category` và trả về Controller.
5. Controller đưa danh sách sang View danh mục trong Layout quản trị.
6. Trình duyệt nhận HTML và hiển thị danh sách.

Đây là luồng dự kiến khi hoàn thiện các lớp và chức năng quản trị ở những phần
tiếp theo của Lab 6.
