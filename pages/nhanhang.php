<?php
// Bắt đầu phiên làm việc
session_start();

// Kiểm tra nếu người dùng đã đăng nhập
if (isset($_SESSION['user_id'])) {
    // Lấy thông tin người dùng từ session
    $id_user = $_SESSION['user_id'];

    // Mở kết nối CSDL
    $conn = mysqli_connect("localhost", "root", "", "noithat");

    // Kiểm tra kết nối
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Xóa dữ liệu từ bảng giaohang dựa trên điều kiện iduser
    $sql_delete_giaohang = "DELETE FROM giaohang WHERE iduser = '$id_user'";

    if ($conn->query($sql_delete_giaohang) === TRUE) {
        echo "Đã xóa dữ liệu từ bảng giaohang cho người dùng có ID $id_user.<br>";
    } else {
        echo "Lỗi xóa dữ liệu từ bảng giaohang: " . $conn->error . "<br>";
    }

    // Đóng kết nối CSDL
    $conn->close();
} else {
    echo "Người dùng chưa đăng nhập.<br>";
}
header('Location: giaohang.php');
?>