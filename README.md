# 🛋️ Furn - Website Bán Nội Thất

[![PHP](https://img.shields.io/badge/PHP-7.4+-blue.svg)](https://php.net)
[![MySQL](https://img.shields.io/badge/MySQL-5.7+-orange.svg)](https://mysql.com)
[![Bootstrap](https://img.shields.io/badge/Bootstrap-3.3-purple.svg)](https://getbootstrap.com)
[![License](https://img.shields.io/badge/License-MIT-green.svg)](LICENSE)

Website thương mại điện tử chuyên về nội thất được xây dựng bằng PHP thuần, MySQL, HTML5, CSS3 và Bootstrap 3. Dự án cung cấp đầy đủ chức năng mua sắm trực tuyến cho khách hàng và quản lý sản phẩm cho admin.

## 📋 Mục Lục

- [Tính Năng](#-tính-năng)
- [Công Nghệ Sử Dụng](#-công-nghệ-sử-dụng)
- [Cấu Trúc Dự Án](#-cấu-trúc-dự-án)
- [Cài Đặt](#-cài-đặt)
- [Cấu Hình Database](#-cấu-hình-database)
- [Sử Dụng](#-sử-dụng)
- [Screenshots](#-screenshots)
- [Tác Giả](#-tác-giả)
- [License](#-license)

## ✨ Tính Năng

### 🔐 Hệ Thống Xác Thực
- ✅ Đăng ký tài khoản người dùng mới
- ✅ Đăng nhập với username/password
- ✅ Phân quyền User và Admin
- ✅ Đăng xuất an toàn
- ✅ Bảo vệ trang với session

### 🛍️ Chức Năng Khách Hàng
- ✅ **Xem sản phẩm**: Duyệt danh sách sản phẩm nội thất
- ✅ **Danh mục sản phẩm**: Phân loại theo loại (Bàn, Ghế, Giường, v.v.)
- ✅ **Chi tiết sản phẩm**: Xem thông tin chi tiết, hình ảnh, giá cả
- ✅ **Giỏ hàng**: 
  - Thêm sản phẩm vào giỏ
  - Xóa sản phẩm khỏi giỏ
  - Cập nhật số lượng
  - Tự động tính tổng tiền
- ✅ **Thanh toán**:
  - Nhập thông tin giao hàng
  - Xác nhận đơn hàng
  - Xử lý thanh toán
- ✅ **Quản lý đơn hàng**: Xem lịch sử đơn hàng
- ✅ **Bình luận**: Đánh giá và bình luận sản phẩm
- ✅ **Thông tin khách hàng**: Quản lý thông tin cá nhân

### 👨‍💼 Chức Năng Admin
- ✅ **Quản lý sản phẩm**:
  - Thêm sản phẩm mới
  - Sửa thông tin sản phẩm
  - Xóa sản phẩm
  - Upload hình ảnh sản phẩm
- ✅ **Quản lý đơn hàng**:
  - Xem danh sách đơn hàng
  - Cập nhật trạng thái đơn hàng
  - Xác nhận giao hàng
- ✅ **Quản lý bình luận**:
  - Xem tất cả bình luận
  - Xóa bình luận không phù hợp

### 🎨 Giao Diện
- ✅ Responsive design (Mobile, Tablet, Desktop)
- ✅ Bootstrap 3 framework
- ✅ Owl Carousel cho slider sản phẩm
- ✅ Font Awesome icons
- ✅ Hiệu ứng động (animate.css)
- ✅ Navigation menu hiện đại

## 🛠️ Công Nghệ Sử Dụng

### Backend
- **PHP** - Server-side scripting
- **MySQL** - Database management
- **Session** - User authentication

### Frontend
- **HTML5** - Semantic markup
- **CSS3** - Styling & animations
- **JavaScript/jQuery** - Interactivity
- **Bootstrap 3** - Responsive framework
- **Owl Carousel 2** - Product sliders
- **Font Awesome** - Icon library
- **Animate.css** - CSS animations

## 📁 Cấu Trúc Dự Án

```
furn-master/
│
├── 📄 index.php                    # Trang chủ chính
├── 📄 index1.php                   # Trang chủ phụ
├── 📄 style11.css                  # CSS tùy chỉnh
│
├── 📁 auth/                        # Xác thực & phân quyền
│   ├── sulydangnhap.php           # Xử lý đăng nhập
│   ├── sulydk.php                 # Xử lý đăng ký
│   └── logout.php                 # Xử lý đăng xuất
│
├── 📁 pages/                       # Các trang hiển thị
│   ├── GioHang.php                # Giỏ hàng
│   ├── ban.php                    # Danh mục bàn
│   ├── ghe.php                    # Danh mục ghế
│   ├── giuong.php                 # Danh mục giường
│   ├── danhmuc.php                # Trang danh mục
│   ├── thongtinsp.php             # Chi tiết sản phẩm
│   ├── thanhtoan.php              # Thanh toán
│   ├── xac-nhan-thanh-toan.php    # Xác nhận thanh toán
│   ├── donhang.php                # Đơn hàng
│   ├── giaohang.php               # Giao hàng
│   ├── nhanhang.php               # Nhận hàng
│   ├── ttkh.php                   # Thông tin khách hàng
│   ├── quanlysp.php               # Quản lý sản phẩm (Admin)
│   └── quanlybinhluan.php         # Quản lý bình luận (Admin)
│
├── 📁 controllers/                 # Logic xử lý
│   ├── themgh.php                 # Thêm vào giỏ hàng
│   ├── themsp_process.php         # Thêm sản phẩm
│   ├── sua.php                    # Form sửa
│   ├── sulysua.php                # Xử lý sửa
│   ├── xoasp.php                  # Xóa sản phẩm
│   ├── xoabl.php                  # Xóa bình luận
│   ├── tinhtien.php               # Tính tiền
│   ├── sulytinhtien.php           # Xử lý tính tiền
│   └── dungtienthanhtoan.php      # Thanh toán
│
├── 📁 views/                       # Giao diện HTML
│   ├── login.html                 # Trang đăng nhập
│   ├── signup.html                # Trang đăng ký
│   └── pay.html                   # Form thanh toán
│
├── 📁 admin/                       # Panel quản trị
│   └── ...
│
└── 📁 assets/                      # Tài nguyên tĩnh
    ├── css/                       # File CSS
    │   ├── bootstrap.min.css
    │   ├── style.css
    │   └── ...
    ├── js/                        # JavaScript
    │   ├── jquery.js
    │   ├── bootstrap.min.js
    │   └── ...
    ├── images/                    # Hình ảnh
    └── fonts/                     # Font chữ
```

## 🚀 Cài Đặt

### Yêu Cầu Hệ Thống
- PHP >= 7.4
- MySQL >= 5.7
- Apache/Nginx Web Server
- phpMyAdmin (optional)

### Các Bước Cài Đặt

1. **Clone repository**
```bash
git clone https://github.com/your-username/furn-master.git
cd furn-master
```

2. **Cấu hình Web Server**
   - Đặt project vào thư mục `htdocs` (XAMPP) hoặc `www` (WAMP)
   - Hoặc cấu hình virtual host

3. **Tạo Database**
```sql
CREATE DATABASE noithat;
```

4. **Import Database**
   - Mở phpMyAdmin
   - Chọn database `noithat`
   - Import file `database.sql` (nếu có)

5. **Tạo bảng Users** (nếu chưa có)
```sql
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('user', 'admin') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

6. **Cấu hình kết nối Database**
   - Mở các file PHP trong `auth/` và `controllers/`
   - Cập nhật thông tin kết nối:
```php
$mysqli = mysqli_connect("localhost", "root", "", "noithat");
```

7. **Khởi động server**
```bash
# Nếu dùng PHP built-in server
php -S localhost:8000

# Hoặc truy cập qua XAMPP/WAMP
http://localhost/furn-master
```

## 🔧 Cấu Hình Database

### Cấu trúc bảng chính

**Users Table**
```sql
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100),
    role ENUM('user', 'admin') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

**Products Table**
```sql
CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    price DECIMAL(10, 2) NOT NULL,
    category VARCHAR(50),
    image VARCHAR(255),
    stock INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

**Orders Table**
```sql
CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    total_amount DECIMAL(10, 2),
    status ENUM('pending', 'processing', 'shipped', 'delivered') DEFAULT 'pending',
    shipping_address TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);
```

**Comments Table**
```sql
CREATE TABLE comments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT,
    user_id INT,
    content TEXT,
    rating INT DEFAULT 5,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(id),
    FOREIGN KEY (user_id) REFERENCES users(id)
);
```

## 📖 Sử Dụng

### Cho Khách Hàng

1. **Đăng ký tài khoản**
   - Truy cập: `http://localhost/furn-master/views/signup.html`
   - Nhập thông tin và đăng ký

2. **Đăng nhập**
   - Truy cập: `http://localhost/furn-master/views/login.html`
   - Đăng nhập với tài khoản đã tạo

3. **Mua sắm**
   - Duyệt sản phẩm trên trang chủ
   - Xem chi tiết và thêm vào giỏ hàng
   - Thanh toán và hoàn tất đơn hàng

### Cho Admin

1. **Đăng nhập Admin**
   - Username: `admin`
   - Password: (theo cấu hình)

2. **Quản lý sản phẩm**
   - Truy cập: `pages/quanlysp.php`
   - Thêm/Sửa/Xóa sản phẩm

3. **Quản lý đơn hàng**
   - Xem và cập nhật trạng thái đơn hàng

4. **Quản lý bình luận**
   - Truy cập: `pages/quanlybinhluan.php`

## 🔒 Bảo Mật

⚠️ **Lưu ý quan trọng**: Dự án này là demo học tập. Trước khi deploy production, cần:

- ✅ Hash password với `password_hash()` thay vì lưu plaintext
- ✅ Sử dụng Prepared Statements để chống SQL Injection
- ✅ Validate và sanitize tất cả input
- ✅ Implement CSRF protection
- ✅ Sử dụng HTTPS
- ✅ Cấu hình session security

## 📸 Screenshots

_Thêm screenshots của project tại đây_

## 🤝 Đóng Góp

Mọi đóng góp đều được chào đón! Hãy:
1. Fork repository
2. Tạo branch mới (`git checkout -b feature/AmazingFeature`)
3. Commit changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to branch (`git push origin feature/AmazingFeature`)
5. Mở Pull Request

## 📝 To-Do List

- [ ] Thêm xác thực email
- [ ] Tích hợp thanh toán online (VNPay, Momo)
- [ ] Thêm chức năng tìm kiếm sản phẩm
- [ ] Lọc và sắp xếp sản phẩm
- [ ] Thêm wishlist
- [ ] Responsive mobile improvements
- [ ] Admin dashboard với charts
- [ ] Export đơn hàng ra Excel

## 👨‍💻 Tác Giả

**Your Name**
- GitHub: [@your-username](https://github.com/your-username)
- Email: your.email@example.com

## 📄 License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

## 🙏 Credits

## Credits:

- **Original Template**: [ThemeSINE - Furn Template](https://www.themesine.com)
- Bootstrap 3: https://getbootstrap.com
- jQuery: http://jquery.org
- Font Awesome: http://fontawesome.io
- Owl Carousel: https://owlcarousel2.github.io
- Animate.css: https://animate.style

---

⭐ **Nếu project này hữu ích, hãy cho một star nhé!** ⭐
