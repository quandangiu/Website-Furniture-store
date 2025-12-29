<?php
 $conn = mysqli_connect("localhost","root","","noithat");
 $sql = "DELETE FROM sanpham WHERE id = ". $_GET['idsp'] ;
$ketqua = mysqli_query($conn, $sql);
header('Location: quanlysp.php');
?>
