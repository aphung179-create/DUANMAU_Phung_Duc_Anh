### Cấu trúc thư mục

1. commons // File dùng chung cả dự án
2. uploads // Folder lưu trữ file upload

3. controllers // Xử lý logic
4. models // Thao tác cơ sở dữ liệu
5. views // Hiển thị
6. index.php // Điều hướng


// Không sử dụng đường dẫn tuyệt đối(file.php)
localhost/mvc-basic/trang-chu.php - Không dùng cách này nữa
-> Dùng route: Gọi đến hàm trong controller để thực thi(hàm không trả về)
- Hàm không trả về: không có return - Chỉ dùng để thực thi đoạn mã, và hàm này không trả về giá trị
- Hàm có trả về: Có return - Thực thi đoạn mã và trả về giá trị

Class - object - Hàm - Mảng


Mô hình MVC 
- Model: Dùng để tương tác với cơ sở dữ liệu
- View: Hiển trị, nhận yêu cầu người dùng
- Controller: Dùng để thực thi các đoạn mã xử lý logic


- Cấu hình DB trong file commons/env.php

## Đăng nhập và phân quyền

- Mở ứng dụng và đăng nhập bằng tài khoản có trong bảng `users`.
- Tài khoản `user` được chuyển đến trang chủ người dùng; `?act=user` chỉ dành cho vai trò này.
- `?act=admin` chỉ dành cho tài khoản có `role = 'admin'`.
- Tài khoản có `status = 'locked'` không thể đăng nhập.
- Mật khẩu trong `users.password` phải được lưu bằng `password_hash($password, PASSWORD_DEFAULT)`.
- Để đổi quyền, cập nhật cột `role` thành `admin` hoặc `user` cho đúng tài khoản trong database.

## Danh mục sản phẩm

- Chạy `database/add_categories.sql` một lần để tạo bảng `categories` và liên kết sản phẩm qua `products.category_id`.
- Chạy tiếp `database/add_category_image.sql` một lần để thêm ảnh danh mục.
- Chạy `database/seed_clothing_shoe_categories.sql` để tạo danh mục mẫu và phân loại ba sản phẩm mẫu.
- Trang chủ user hiển thị danh mục đang hoạt động cùng số sản phẩm đang hoạt động.
- Trang chủ user cũng hiển thị sản phẩm đang hoạt động, giá, tồn kho và danh mục (nếu đã gán).
- Admin quản lý sản phẩm tại `?act=admin-products`: thêm, sửa, xóa, chọn danh mục và bật/tắt trạng thái.
- User có thể thêm sản phẩm đang bán vào giỏ hàng tại `?act=cart`; giỏ hàng được lưu trong session và kiểm tra theo tồn kho.
- Giỏ hàng hiện chưa tạo đơn hàng hoặc thanh toán.
- Sản phẩm mẫu A được gán vào Quần áo; B và C vào Giày dép. Các sản phẩm khác có thể được gán qua `products.category_id`.
- Admin quản lý danh mục tại `?act=admin`; user chỉ xem danh mục. Tạo, sửa, xóa đều gửi POST kèm CSRF token.
- Ảnh danh mục hỗ trợ JPG, PNG, WEBP, tối đa 5 MB; khi sửa không chọn ảnh mới thì ảnh cũ được giữ lại.