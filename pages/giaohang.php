<!DOCTYPE html>
<html lang="en">
<body>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nhận Hàng</title>
    <link rel="stylesheet" href="style11.css">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }
        button {
            padding: 12px;
            border: none;
            border-radius: 5px;
            font-size: 15px;
            cursor: pointer;
            background-color: #3498db;
            color: #ffffff;
            transition: background-color 0.3s ease;
        }

        button:hover {
            background-color: #2980b9;
        }
        .container {
            max-width: 800px;
            margin: auto;
            padding: 20px;
            background-color: #fff;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
            margin-top: 50px;
        }

        h2 {
            text-align: center;
            color: #333333;
        }

        .product-info {
            border: 1px solid #ddd;
            padding: 10px;
            margin-bottom: 20px;
            border-radius: 5px;
        }

        .product-info h3 {
            margin-bottom: 10px;
        }

       

        .confirm-button:hover {
            background-color: #2980b9;
        }

        .confirmation-message {
            text-align: center;
            margin-top: 20px;
            padding: 10px;
            background-color: #27ae60;
            color: #ffffff;
            border-radius: 5px;
        }
    </style>
</head>
<body>

<div id="header">
  
<a href="" class="logo">
          <img src="assets/images/collection/logo2.png" alt="">
      </a>
      <div id="menu">
          <div class="item">
              <a href="index.php">Trang chủ</a>
          </div>
          <div class="item">
              <a href="index1.php">Sản phẩm</a>
          </div>
          <div class="item">
              <a href="GioHang.php">Giỏ Hàng</a>
          </div>
          <div class="item">
              <a href=""></a>
          </div>
          <div class="item">
              <a href="">Xác nhận </a>
          </div>
          <div class="item">
              <a href="">Giao Hàng</a>
          </div>
      </div>
 
      <div id="actions">
          <div class="item">
              <img src="assets1/user.png" alt="">
          </div>
          <div class="item">
              <img src="assets1/cart.png" alt="">
          </div>
      </div>
  </div>

</div>

<div class="container">
    <h2>Đang Giao</h2>
  
    <!-- Hiển thị thông tin sản phẩm nhận -->
    <div class="product-info">
    <?php 
    session_start();

    // Kiểm tra nếu người dùng đã đăng nhập
    if (isset($_SESSION['user_id'])) {
        // Lấy thông tin người dùng từ session
        $id_user = $_SESSION['user_id'];
    
    $conn = mysqli_connect("localhost","root","","noithat");
 $sql = "SELECT*FROM giaohang WHERE iduser='$id_user'";
$ketqua = mysqli_query($conn, $sql);

while($row = mysqli_fetch_array($ketqua))
	{?>
    <img src="assets/images/collection/<?php echo $row['anh'] ?>" alt="slider image">
        <h3>Tên sản phẩm :<?php echo$row['tensanpham'];?></h3>
         <p>Số Lượng:<?php echo$row['soluong'];?></p>
      
   <?php }
  } else {
    echo "Người dùng chưa đăng nhập.<br>";
}
   ?>
    <!-- Nút xác nhận đã nhận hàng -->
    <button class="confirm-button" onclick="window.location.href='nhanhang.php'">Đã nhận hàng</button>
    <!-- Hiển thị thông báo xác nhận -->
   
</div>

<script>
 
</script>

</body>
</html>