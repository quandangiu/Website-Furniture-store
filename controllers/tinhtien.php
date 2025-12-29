<?php

session_start();

// Kiểm tra xem người dùng đã đăng nhập chưa
if (!isset($_SESSION["user_id"])) {

    header("Location: ../views/login.html"); // Chuyển hướng nếu chưa đăng nhập
    exit();
} else $idd =$_SESSION["user_id"];
?>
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
    font-family: 'Arial', sans-serif;
    background-color: #f8f8f8;
    margin: 0;
    padding: 0;
}



#payment-form {
    max-width: 600px;
    margin: 20px auto;
    background-color: #fff;
    padding: 30px;
    border-radius: 8px;
    box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
}

h2 {
    color: #333;
}

label {
    display: block;
    margin-bottom: 8px;
    color: #555;
}

input,
select,
textarea {
    width: 100%;
    padding: 12px;
    margin-bottom: 20px;
    border: 1px solid #ccc;
    border-radius: 4px;
    box-sizing: border-box;
}

select {
    background-color: #f8f8f8;
}

button {
    background-color: #4caf50;
    color: #fff;
    padding: 12px 20px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
}

button:hover {
    background-color: #45a049;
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


</div>
<div id="payment-form">
        <h2>Thông Tin Thanh Toán</h2>
        <?php
                $conn = mysqli_connect("localhost","root","","noithat");
                $sql = "SELECT*FROM giaohang WHERE iduser =$idd";
                $ketqua = mysqli_query($conn, $sql);
                $d=0;
                while($row = mysqli_fetch_array($ketqua))
	            {  $d=$d+$row['soluong']*$row['gia'];
                 } ?>
        <form action="sulytinhtien.php" method="GET">
        <label for="total">Tổng Tiền</label>
<input type="text" id="total" name="total" value="$<?php echo$d; ?>" disabled>
            <label for="name">Tên Nhận Hàng:</label>
            <input type="text" id="name" name="name1" required>

            <label for="phone">Số Điện Thoại:</label>
            <input type="tel" id="phone" name="phone" required>

            <label for="payment-method">Phương Thức Thanh Toán:</label>
            <select id="payment-method" name="payment_method">
                <option value="cash">Tiền Mặt</option>
                <option value="transfer">Chuyển Khoản</option>
            </select>

            <label for="address">Địa Chỉ Cụ Thể:</label>
            <textarea id="address" name="diachi1" rows="4" required></textarea>

            <button type="submit">Xác Nhận Thanh Toán</button>
        </form>
    </div>

<script>
 
</script>

</body>
</html>