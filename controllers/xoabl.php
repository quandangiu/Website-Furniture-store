<?php
 $conn = mysqli_connect("localhost","root","","noithat");
 $sql = "DELETE FROM Binhluan WHERE idbl = ". $_GET['idbll'] ;
$ketqua = mysqli_query($conn, $sql);
header('Location: quanlybinhluan.php');
?>
