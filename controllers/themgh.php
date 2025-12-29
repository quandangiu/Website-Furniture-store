<?php
session_start();

$conn = mysqli_connect("localhost","root","","noithat");


$sql = "UPDATE sanpham SET giohang=1  WHERE id= ".$_GET['idgh'];

$ketqua = mysqli_query($conn, $sql);
header('Location: thongtinsp.php?idsp='.$_GET['idgh'].'');

?>
