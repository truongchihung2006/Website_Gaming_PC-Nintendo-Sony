
# GAMING WORLD

## 1. Giới thiệu

Gaming World là website thương mại điện tử chuyên kinh doanh các thiết bị gaming.

Website cung cấp các sản phẩm:

- Máy chơi game Sony PlayStation.
- Máy chơi game Nintendo.
- Thiết bị PC Gaming.
- Phụ kiện chơi game dành cho PlayStation.
- Phụ kiện chơi game dành cho Nintendo.
- Phụ kiện PC Gaming.

## 2. Công nghệ sử dụng

- HTML5
- CSS3
- JavaScript
- PHP
- MySQL
- PDO
- XAMPP
- Visual Studio Code

## 3. Chức năng khách hàng

- Đăng ký tài khoản.
- Đăng nhập và đăng xuất.
- Xem danh sách sản phẩm.
- Tìm kiếm và lọc sản phẩm.
- Xem chi tiết sản phẩm.
- Xem biến thể sản phẩm.
- Thêm sản phẩm vào giỏ hàng.
- Cập nhật và xóa sản phẩm khỏi giỏ hàng.
- Đặt hàng.
- Theo dõi đơn hàng.
- Quản lý thông tin cá nhân.
- Gửi đánh giá sản phẩm.

## 4. Chức năng quản trị viên

- Dashboard thống kê tổng quan.
- Quản lý sản phẩm.
- Quản lý biến thể sản phẩm.
- Quản lý danh mục.
- Quản lý thương hiệu.
- Quản lý đơn hàng.
- Quản lý người dùng.
- Quản lý đánh giá.
- Quản lý tồn kho.
- Thống kê doanh thu.
- Thống kê sản phẩm bán chạy.

## 5. Cấu trúc cơ sở dữ liệu

Tên cơ sở dữ liệu: gaming_store

Các bảng chính:

- users
- categories
- brands
- products
- product_images
- product_variants
- carts
- cart_items
- orders
- order_items
- payments
- reviews

Các bảng sử dụng InnoDB.

## 6. Hướng dẫn cài đặt

### Bước 1: Cài đặt môi trường

Cài đặt XAMPP và Visual Studio Code.

Khởi động:

- Apache
- MySQL

### Bước 2: Đưa source vào thư mục htdocs

Sao chép thư mục gaming_store vào:

C:\xampp\htdocs\

### Bước 3: Tạo cơ sở dữ liệu

Truy cập:

http://localhost/phpmyadmin

Tạo cơ sở dữ liệu:

gaming_store

Sau đó import file SQL của dự án nếu đã có.

### Bước 4: Cấu hình kết nối

Mở file:

config/database.php

Cập nhật thông tin kết nối MySQL phù hợp với máy tính.

### Bước 5: Chạy website

Truy cập:

http://localhost/gaming_store/

Trang quản trị:

http://localhost/gaming_store/admin/

## 7. Yêu cầu môi trường

- PHP có hỗ trợ PDO MySQL.
- MySQL hoặc MariaDB.
- Apache.
- Trình duyệt web hiện đại.

## 8. Lưu ý

- Cần import cơ sở dữ liệu trước khi chạy website.
- Cần cấp quyền ghi cho thư mục uploads/products.
- Không sử dụng tài khoản quản trị mặc định trong môi trường thật.
- Không công khai mật khẩu cơ sở dữ liệu.
- Cần kiểm thử các chức năng trước khi triển khai chính thức.

## 9. Tác giả

Gaming World - Website bán thiết bị Gaming.
