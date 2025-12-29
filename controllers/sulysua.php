<?php

    // Kết nối đến cơ sở dữ liệu
   

    // Kiểm tra kết nối
  

    // Lấy thông tin từ form chỉnh sửa

    $productName = $_GET['editProductName'];
    $productPrice = $_GET['editProductPrice'];
    $productQuantity = $_GET['editProductQuantity'];
    $anh=$_GET['editProductImage'];
    $categoryId = $_GET['editCategoryId'];
    $id=$_GET['id'];

    $conn = mysqli_connect("localhost", "root", "", "noithat");
    // Cập nhật dữ liệu trong cơ sở dữ liệu
    $sql = "UPDATE sanpham SET tensanpham='$productName', gia='$productPrice', soluong='$productQuantity', iddanhmuc='$categoryId', anh='$anh' WHERE id ='$id'";
    echo$sql;
    $ketqua = mysqli_query($conn, $sql);
    header('Location: quanlysp.php');
    // Đóng kết nối
    mysqli_close($conn);
    

?>
