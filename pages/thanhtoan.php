

<!-- Form xác nhận -->
<html>
    <body>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Xác nhận đơn hàng</title>
    <link rel="stylesheet" href="style11.css">
    <style>
       
       body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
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
    </style>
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
              <a href="">xác nhận </a>
          </div>
          <div class="item">
              <a href="giaohang.php">giao hàng</a>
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

    <div class="container">
        <h2>Xác nhận đơn hàng</h2> <br>
        <div class="product-info">
        <?php
// Bắt đầu phiên làm việc
session_start();

// Kiểm tra nếu người dùng đã đăng nhập
if (isset($_SESSION['user_id'])) {
    // Lấy thông tin người dùng từ session
    $id_user = $_SESSION['user_id'];

    // Lấy thông tin từ URL và xử lý
    foreach ($_GET as $key => $value) {
        if (strpos($key, 'id') === 0 && isset($_GET['quantity' . substr($key, 2)]) && isset($_GET['name' . substr($key, 2)])) {
            $id = $value;
            $quantity = $_GET['quantity' . substr($key, 2)];
            $name = urldecode($_GET['name' . substr($key, 2)]);
            

           
            $conn = mysqli_connect("localhost", "root", "", "noithat");
            $sql1 = "SELECT*FROM sanpham WHERE id='$id'";
            $ketqua = mysqli_query($conn, $sql1);
            while($row = mysqli_fetch_array($ketqua))
	        {   echo '<img src="assets/images/collection/' . $row['anh'] . '" alt="slider image"><br>';
                $anh=$row['anh'];
                $gia=$row['gia'];
                $tong = $row['gia'];
            }
            $t=$t+$tong*$quantity;
            echo  "Tên sản phẩm: " . $name ."<br>". "Số lượng : " . $quantity  . "<br>"; 
            if ($conn->connect_error) {
                die("Connection failed: " . $conn->connect_error);
            }

            // Thêm thông tin vào bảng giaohang với thông tin người dùng
            $sql_insert_giaohang = "INSERT INTO giaohang (id, tensanpham, soluong, iduser,anh,gia) 
                                    VALUES ('$id', '$name', '$quantity', '$id_user','$anh','$gia') ";

            if ($conn->query($sql_insert_giaohang) === TRUE) {
               
            } else {
                echo "Lỗi thêm thông tin vào bảng giaohang: " . $conn->error . "<br>";
            }
            $sql = "UPDATE sanpham SET soluong = soluong - $quantity WHERE id = $id";
if ($conn->query($sql) === TRUE) {
   
} else {
    echo "Lỗi cập nhật số lượng sản phẩm: " . $conn->error . "<br>";
}
//them số tiền 

// reset gio hang
            $sql_reset = "UPDATE sanpham SET giohang = 0";
            if ($conn->query($sql_reset) === TRUE) {
               
            } else {
                echo "Lỗi reset cột giohang: " . $conn->error . "<br>";
            }

            // Đóng kết nối CSDL
            $conn->close();
        }
        
    }
    
    echo"tổng tiền cần thanh toán :".$t;
} else {
    echo "Người dùng chưa đăng nhập.<br>";
}
?>

        <form action="xac-nhan-thanh-toan.php" method="post">
            <button type="submit" name="confirm_order">Xác nhận thanh toán</button>
        </form>
    </div>
</div>
</body>

</html>
