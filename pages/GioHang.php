<?php

session_start();

// Kiểm tra xem người dùng đã đăng nhập chưa
if (!isset($_SESSION["user_id"])) {
    
    header("Location: ../views/login.html"); // Chuyển hướng nếu chưa đăng nhập
    exit();

}
?>
<!DOCTYPE html>
<html lang="en">
    <body>
<head>
    <style>
    .cart-container {
  max-width: 800px;
  margin: 0 auto;
  padding: 20px;
  background-color: #f7f7f7;
  border: 1px solid #ddd;
  border-radius: 8px;
}

h2 {
  color: #333;
}

.cart-items {
  margin-top: 20px;
}

.cart-item {
  display: flex;
  align-items: center;
  margin-bottom: 20px;
}

.cart-item img {
  width: 100px;
  height: 100px;
  margin-right: 20px;
}

.item-details {
  flex: 1;
}

h3 {
  color: #555;
  margin-bottom: 5px;
}

p {
  color: #777;
  margin: 0;
}

input[type="number"] {
  width: 50px;
  padding: 5px;
  margin-top: 5px;
}

.cart-total {
  margin-top: 20px;
  text-align: right;
}

.checkout-button {
  background-color: #4caf50;
  color: #fff;
  padding: 10px 20px;
  border: none;
  border-radius: 5px;
  cursor: pointer;
}

.checkout-button:hover {
  background-color: #45a049;
}

body {
  font-family: Arial, sans-serif;
  background-color: #f0f0f0;
  margin: 0;
  padding: 0;
}

    </style>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Web bán thức ăn </title>
    <link rel="stylesheet" href="style11.css">
</head>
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
              <a href="">Xác nhận thanh toán</a>
          </div>
          <div class="item">
              <a href="giaohang.php">Giao Hàng</a>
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

<div class="cart-container">
    <h2>Giỏ Hàng</h2>
    <?php
 $conn = mysqli_connect("localhost","root","","noithat");
 $sql = "SELECT*FROM sanpham WHERE giohang= 1";
$ketqua = mysqli_query($conn, $sql);
$tong =0;
$index=0;
while($row = mysqli_fetch_array($ketqua))
	{
    $index=$row['id'];
    $tien=$row['gia'];
    $tong = $tong+$tien;
    
	?>
    <div class="cart-items">
      <div class="cart-item">
        <img src="assets/images/collection/<?php echo $row['anh'];?>" alt="Product 1">
        <div class="item-details">
    
          <h3><?php echo $row['tensanpham']; ?></h3>
          <p>$<?php echo $row['gia']; ?></p>
          <p><?php echo $index?></p>
          <p>Số Lượng</p><input type="number" id="quantity<?php echo $index; ?>" name="quantity" min="1" max="10" value="1" required>
         

        </div>
      </div>
    
    </div>
    <?php } ?>
    <div class="cart-total">
   
      
      <button class="checkout-button" onclick="proceedToCheckout()">Thủ tục thanh toán </button>
    </div>
  </div>
    </body>
    


</div>

<script>
    function proceedToCheckout() {
        // Chuẩn bị một mảng để lưu trữ thông tin số lượng và tên sản phẩm
        var productsInfo = [];

        // Lấy thông tin số lượng từ mỗi sản phẩm và thêm vào mảng
        <?php
        $ketqua = mysqli_query($conn, "SELECT*FROM sanpham WHERE giohang= 1");
        while ($row = mysqli_fetch_array($ketqua)) {
        ?>
            var quantityValue = document.getElementById('quantity<?php echo $row['id']; ?>').value;
            var productName = '<?php echo $row['tensanpham']; ?>';

            // Thêm thông tin vào mảng
            productsInfo.push({
                id: <?php echo $row['id']; ?>,
                quantity: quantityValue,
                name: productName
            });
        <?php } ?>

        // Chuyển hướng đến trang thanh toán và truyền thông tin qua URL
        var queryString = '';

        for (var i = 0; i < productsInfo.length; i++) {
            queryString += '&id' + i + '=' + productsInfo[i].id + '&quantity' + i + '=' + productsInfo[i].quantity + '&name' + i + '=' + encodeURIComponent(productsInfo[i].name);
        }

        window.location.href = 'thanhtoan.php?' + queryString.substring(1); // Bỏ qua ký tự "&" đầu tiên
    }
</script>

</html>
