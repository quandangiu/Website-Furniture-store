<?php
// Bắt đầu phiên làm việc
session_start();

// Kiểm tra nếu người dùng đã đăng nhập
if (isset($_SESSION['user_id'])) {
    // Lấy thông tin người dùng từ session
    $id_user = $_SESSION['user_id'];
  
    $conn1 = mysqli_connect("localhost","root","","noithat");
    $sql1 = "SELECT*FROM users WHERE id = $id_user";
   $ketqua1 = mysqli_query($conn1, $sql1);
 
   while( $row1 = mysqli_fetch_array($ketqua1))
   {
       $tenbl=$row1['username'];
   }  
 
    $id = $_GET['id'];
    $noidung = $_GET['noidung'];

    $con = mysqli_connect("localhost","root","","noithat");
    $sql = "INSERT INTO Binhluan(idsp,iduser,nd,ten) VALUES ('$id','$id_user','$noidung','$tenbl')";
    $query = mysqli_query($con, $sql);
    header("Location: thongtinsp.php?idsp=$id_user");
}
?>