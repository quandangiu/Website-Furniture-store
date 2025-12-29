<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "GET") {
    $username = $_GET['username'];
    $password = $_GET['password'];

    $mysqli = mysqli_connect("localhost","root","","noithat");
   
 
  

    // Kiểm tra kết nối
    if ($mysqli->connect_error) {
        die("Lỗi kết nối đến cơ sở dữ liệu: " . $mysqli->connect_error);
    }

    // Chạy truy vấn để kiểm tra tên người dùng và mật khẩu
    $query = "SELECT * FROM users WHERE username = '$username' AND password = '$password'";
    $result = $mysqli->query($query);
   

  
    if ($result->num_rows == 1) {
        // Đăng nhập thành công, tạo phiên làm việc và chuyển hướng đến trang chào mừng
        $row = $result->fetch_assoc();
        $_SESSION["user_id"] = $row["id"];
        $_SESSION["username"] = $row["username"];
        $_SESSION["role"] = $row["role"];

        if ($_SESSION["role"] === 'admin') {
            header("Location: ../pages/quanlysp.php");
        } else {
            header("Location: ../index.php");
        }


        // Chuyển hướng đến trang chào mừng sau khi đăng nhập
        exit();


        
    } else {
        // Đăng nhập thất bại, quay lại trang đăng nhập
        echo 'Đăng nhập thất bại. Vui lòng thử lại.';
    }

    $mysqli->close();
}
?>
