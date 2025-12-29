<?php

session_start();

// Kiểm tra xem người dùng đã đăng nhập chưa
if (!isset($_SESSION["user_id"])) {

    header("Location: ../views/login.html"); // Chuyển hướng nếu chưa đăng nhập
    exit();
} else $idd =$_SESSION["user_id"];


    // Kết nối đến cơ sở dữ liệu
   

    // Kiểm tra kết nối
  

    // Lấy thông tin từ form chỉnh sửa

    $a = $_GET['name1'];
    $b = $_GET['phone'];
    $c = $_GET['diachi1'];
   
    $conn = mysqli_connect("localhost", "root", "", "noithat");
    // Cập nhật dữ liệu trong cơ sở dữ liệu
    $sql = "UPDATE users SET ten='$a', sdt='$b', diachi='$c' WHERE id =$idd";
    echo$sql;
    $ketqua = mysqli_query($conn, $sql);
    header('Location: giaohang.php');
    // Đóng kết nối
    mysqli_close($conn);
    

?>