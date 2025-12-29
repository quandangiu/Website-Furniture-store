<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $productName = $_POST["productName"];
    $productImage = $_FILES["productImage"]["name"];
    $productPrice = $_POST["productPrice"];
    $productQuantity = $_POST["productQuantity"];
    $categoryId = $_POST["categoryId"];

    // Xử lý lưu ảnh vào thư mục và thêm thông tin sản phẩm vào cơ sở dữ liệu ở đây

    // Ví dụ lưu ảnh vào thư mục uploads
    $targetDir = "uploads/";
    $targetFile = $targetDir . basename($_FILES["productImage"]["name"]);
    move_uploaded_file($_FILES["productImage"]["tmp_name"], $targetFile);

    // Kết nối cơ sở dữ liệu và thêm thông tin sản phẩm
    $conn = mysqli_connect("localhost", "root", "", "noithat");
    $sql = "INSERT INTO sanpham (tensanpham, gia,soluong, iddanhmuc, anh,giohang,sptrungbay,danggh) VALUES ('$productName','$productPrice', '$productQuantity','$categoryId','$productImage',0,0,0)";
    mysqli_query($conn, $sql);
    mysqli_close($conn);
    
    // Chuyển hướng về trang danh sách sản phẩm sau khi thêm
    header("Location: quanlysp.php");
    exit();
}
?>
