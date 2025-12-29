<!DOCTYPE html>
<html>
<head>
    <title>thêm </title>
</head>
<body>

<tbody>
<h1>Sử lý thêm</h1>

  
 
 <?php
 $ten= $_GET['username'];
 $mk= $_GET['password'];
 $sdt=$_GET['sdt'];
 $email=$_GET['email'];
 $diachi=$_GET['diachi'];

 $conn = mysqli_connect("localhost","root","","noithat");
 $sql = "INSERT INTO users(username,password,sdt,email,role,diachi,ten) VALUES ('$ten','$mk','$sdt','$email','customer','$diachi',1)";
 echo$sql;
$ketqua = mysqli_query($conn, $sql);
header('Location: ../views/login.html');

 

?>



</tbody>
</html>