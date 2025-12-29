# Cấu Trúc Thư Mục Dự Án

## 📁 Mô tả cấu trúc

```
furn-master/
│
├── index.php              # Trang chủ chính
├── index1.php             # Trang chủ phụ
├── aa.php                 # File PHP khác
├── style11.css            # File CSS tùy chỉnh
│
├── 📁 auth/               # Xử lý đăng nhập/đăng ký
│   ├── sulydangnhap.php  # Xử lý đăng nhập
│   ├── sulydk.php        # Xử lý đăng ký
│   └── logout.php        # Xử lý đăng xuất
│
├── 📁 pages/              # Các trang hiển thị
│   ├── GioHang.php       # Trang giỏ hàng
│   ├── ban.php           # Trang bàn
│   ├── ghe.php           # Trang ghế
│   ├── giuong.php        # Trang giường
│   ├── danhmuc.php       # Trang danh mục
│   ├── donhang.php       # Trang đơn hàng
│   ├── giaohang.php      # Trang giao hàng
│   ├── nhanhang.php      # Trang nhận hàng
│   ├── thanhtoan.php     # Trang thanh toán
│   ├── xac-nhan-thanh-toan.php  # Xác nhận thanh toán
│   ├── thongtinsp.php    # Thông tin sản phẩm
│   ├── ttkh.php          # Thông tin khách hàng
│   ├── khachhang_sanpham.php  # Khách hàng & sản phẩm
│   ├── quanlybinhluan.php     # Quản lý bình luận
│   └── quanlysp.php      # Quản lý sản phẩm
│
├── 📁 controllers/        # Xử lý logic nghiệp vụ
│   ├── themgh.php        # Thêm vào giỏ hàng
│   ├── themsp_process.php # Thêm sản phẩm
│   ├── sua.php           # Sửa
│   ├── sulysua.php       # Xử lý sửa
│   ├── xoasp.php         # Xóa sản phẩm
│   ├── xoabl.php         # Xóa bình luận
│   ├── tinhtien.php      # Tính tiền
│   ├── sulytinhtien.php  # Xử lý tính tiền
│   └── dungtienthanhtoan.php  # Dùng tiền thanh toán
│
├── 📁 views/              # Giao diện HTML thuần
│   ├── login.html        # Trang đăng nhập
│   ├── signup.html       # Trang đăng ký
│   ├── pay.html          # Trang thanh toán
│   └── html.html         # File HTML khác
│
├── 📁 config/             # Cấu hình (dự phòng)
│   └── (chưa có file)
│
├── 📁 admin/              # Phần quản trị
│   └── (các file admin)
│
└── 📁 assets/             # Tài nguyên tĩnh
    ├── css/              # File CSS
    ├── js/               # File JavaScript
    ├── images/           # Hình ảnh
    ├── fonts/            # Font chữ
    └── logo/             # Logo

```

## 🎯 Mục đích tổ chức

- **auth/**: Tập trung xử lý authentication (đăng nhập, đăng ký, đăng xuất)
- **pages/**: Các trang hiển thị cho người dùng
- **controllers/**: Logic xử lý nghiệp vụ (CRUD operations)
- **views/**: Giao diện HTML tĩnh
- **config/**: Cấu hình database và các thiết lập (có thể thêm sau)
- **assets/**: Tài nguyên tĩnh (CSS, JS, images)
- **admin/**: Quản trị hệ thống

## 📝 Lưu ý

- Các đường dẫn trong code đã được cập nhật tương ứng với cấu trúc mới
- File chính `index.php` và `index1.php` vẫn giữ ở root để dễ truy cập
- Có thể tạo thêm file `config/database.php` để quản lý kết nối DB tập trung
