
<?php
session_start();

if (!isset($_SESSION["user_id"])) {
  
    header("Location: login.php"); // Chuyển hướng nếu chưa đăng nhập
    exit();
}

// Kiểm tra vai trò của người dùng
if ($_SESSION["role"] !== "admin") {
    // Nếu không phải admin, chuyển hướng về trang khác hoặc thông báo lỗi
  
    exit();
}

// Hiển thị nội dung trang welcome cho admin

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <style>
        body {
  margin: 0;
  font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
  background-color: #f4f4f4;
}

/* ... (các kiểu khác của cửa sổ thêm sản phẩm) ... */
/* Thêm vào file styles.css hoặc tạo một file riêng nếu bạn chưa có */

.add-product-form {
  display: none;
  position: fixed;
  top: 50%;
  left: 50%;
  transform: translate(-50%, -50%);
  width: 400px;
  max-width: 90%;
  background-color: #ffffff;
  padding: 30px;
  border-radius: 10px;
  box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
  z-index: 1000;
  opacity: 0;
  transition: opacity 0.3s ease-in-out;
}

.add-product-form.active {
  display: block;
  opacity: 1;
}

.add-product-form h2 {
  text-align: center;
  color: #333333;
}

.add-product-form form {
  display: flex;
  flex-direction: column;
}

.add-product-form label {
  margin-bottom: 8px;
  color: #555555;
}

.add-product-form input,
.add-product-form button {
  padding: 12px;
  margin-top: 10px;
  border: 1px solid #cccccc;
  border-radius: 5px;
  font-size: 16px;
}

.add-product-form button {
  background-color: #3498db;
  color: #ffffff;
  cursor: pointer;
  transition: background-color 0.3s ease;
}

.add-product-form button:hover {
  background-color: #2980b9;
}

.close-button {
  position: absolute;
  top: 15px;
  right: 15px;
  font-size: 20px;
  color: #888888;
  cursor: pointer;
}

.close-button:hover {
  color: #555555;
}

.logout-footer {
  position: fixed;
  bottom: 0;
  left: 0;
  width: ;
  padding: 10px;
  background-color: ;
  text-align: center;
}
.container {
  display: flex;
}

.sidebar {
  width: 200px;
  background-color: #2c3e50;
  padding: 20px;
  color: #ecf0f1;
  height: 100vh;
  overflow-y: auto;
  position: fixed; /* Giữ phần tree cố định */
}

.content {
  flex: 1;
  padding: 20px;
  margin-left: 250px; /* Tăng khoảng cách giữa phần tree và phần nội dung */
}
.button-group button {
  background-color: #2c3e50;
  color: #ecf0f1;
  padding: 20px 30px; /* Tăng kích thước nút */
  font-size: 32px;   /* Tăng kích thước chữ */
}
.sidebar h2 {
  color: #3498db;
  margin-bottom: 20px;
}

.sidebar ul {
  list-style: none;
  padding: 0;
}

.sidebar li {
  cursor: pointer;
  margin-bottom: 10px;
}

.content {
  flex: 1;
  padding: 20px;
}

h1 {
  color: #2c3e50;
}

.button-group {
  margin-bottom: 20px;
}

button {
  padding: 10px 15px;
  font-size: 16px;
  cursor: pointer;
  background-color: #c37650;
  color: #ecf0f1;
  border: none;
  border-radius: 5px;
  transition: background-color 0.3s ease;
}

button:hover {
  background-color: #273843;
}

#productTable {
  width: 100%;
  border-collapse: collapse;
  margin-top: 20px;
}

#productTable th, #productTable td {
  padding: 12px;
  text-align: left;
  border-bottom: 1px solid #bdc3c7;
}

#productTable th {
  background-color: #2c3e50;
  color: #ecf0f1;
}

#productTable td {
  background-color: #ecf0f1;
}

#productTable tbody tr:hover {
  background-color: #bdc3c7;
  cursor: pointer;
}
/* Thêm vào file styles.css hoặc tạo một file riêng nếu bạn chưa có */

.sidebar {
  width: 200px;
  background-color: #34495e;
  padding: 20px;
  color: #ecf0f1;
  height: 100vh;
  overflow-y: auto;
  position: fixed;
}

.sidebar h2 {
  color: #3498db;
  margin-bottom: 20px;
}

.sidebar ul {
  list-style: none;
  padding: 0;
}

.sidebar li {
  cursor: pointer;
  margin-bottom: 10px;
  transition: color 0.3s ease;
}

.sidebar li:hover {
  color: #ffffff;
}

.sidebar a {
  text-decoration: none;
  color: inherit;
}

.sidebar li a:hover {
  color: #ffffff;
}





.logout-footer button:hover {
  background-color: #c0392b;
}

    </style>
  <meta charset="UTF-8">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="styles.css">
  <title>Quản lý sản phẩm</title>
</head>
<body>
  <div class="container">
    <div class="sidebar">

		<h2><li><a href="index.php">hello admin</a></li></h2>
        <ul id="categoryList">
            <li>
              <ul>
                
                <li><a href="quanlysp.php">san phâm trưng bày</a></li>
                <li><a href="ttkh.php">thông tin khách hang</a></li>
                <li><a href="danhmuc.php">danhmuc</a><li>
                <li><a href="donhang.php">Đơn Hàng</a><li>
                <li><a href="quanlybinhluan.php">Quản lý bình luận</a><li>
              
    
                       
                <li></li>
              </ul>
            </li>
            <li>
              <ul>
                <!-- Các mục khác của tree ở đây -->
              </ul>
            </li>
            <li>
              <ul>
                <!-- Các mục khác của tree ở đây -->
              </ul>
            </li>
            <!-- ... (Thêm mục mới nếu cần) -->
           
          </ul>
		  <div class="logout-footer">
          <button id="logoutButton">Đăng xuất</button>
        </div>
      </div>
    <div class="content">
  
   
      <button id="openAddProductWindow" class="add-product-button">Thêm sản phẩm</button>
    <div class="add-product-form" id="addProductForm">
    <span class="close-button" id="closeAddProductWindow">&times;</span>
    <h2>Thêm sản phẩm mới</h2>
    <form action="themsp_process.php" method="post" enctype="multipart/form-data">
     <!-- Thêm vào nơi bạn muốn hiển thị form -->

    
        <label for="productName">Tên sản phẩm:</label>
        <input type="text" id="productName" name="productName" required>

        <label for="productImage">Ảnh sản phẩm:</label>
        <input type="file" id="productImage" name="productImage" accept="image/*" required>

        <label for="productPrice">Giá sản phẩm:</label>
        <input type="text" id="productPrice" name="productPrice" value="quan" required>

        <label for="productQuantity">Số lượng:</label>
        <input type="text" id="productQuantity" name="productQuantity" required>

        <label for="categoryId">ID danh mục:</label>
        <input type="text" id="categoryId" name="categoryId" required>

        <button type="submit">Thêm sản phẩm</button>
   
    </form>
    </div>
  

      <table id="productTable">
        <thead>
          <tr>
            <th>ID</th>
			      <th>Ảnh</th>
            <th>Tên Sản phẩm</th>
            <th>Giá</th>
            <th>số lượng </th>
            <th>id danh mục</th>
            <th>Hành động</th>
            <th></th>
            
          </tr>
        </thead>
        <tbody>
        <?php
 $conn = mysqli_connect("localhost","root","","noithat");
 $sql = "SELECT*FROM sanpham ";
$ketqua = mysqli_query($conn, $sql);

while($row = mysqli_fetch_array($ketqua))
	{
    echo'<tr>';
    echo'<td>'.$row['id'].'</td>';
    echo '<td><img src="assets/images/collection/' . $row['anh'] . '" alt="new-arrivals images"></td>';

    echo'<td>'.$row['tensanpham'].'</td>';
    echo'<td>'.$row['gia'].'</td>';
    echo'<td>'.$row['soluong'].'</td>';
    echo'<td>'.$row['iddanhmuc'].'</td>';
    echo '<td><button onclick="confirmDelete(' . $row['id'] . ')">Xoá</button>';
    echo '<td><button onclick="confirmAction(' . $row['id'] . ')">Sửa</button> </td>';
    
    
   
    echo"</tr>";
	}
	mysqli_close($conn);
?>
			
			 
			 
        </tbody>
      </table>
    </div>
  </div>

</body>
<script>
  document.getElementById('openAddProductWindow').addEventListener('click', function () {
    document.getElementById('addProductForm').classList.add('active');
  });

  document.getElementById('closeAddProductWindow').addEventListener('click', function () {
    document.getElementById('addProductForm').classList.remove('active');
  });
  function confirmDelete(id) {
    var result = confirm("Bạn có chắc muốn xoá sản phẩm này?");
    if (result) {
      window.location.href = 'xoasp.php?idsp=' + id;
    }
  }
 // scripts.js

 function confirmAction(id) {
    var result = confirm("Bạn có chắc muốn sửa sản phẩm này không?");
    if (result) {
      window.location.href = 'sua.php?idsp=' + id;
    }
  }

// Đóng cửa sổ sửa sản phẩm khi click vào nút đóng
document.getElementById('closeEditProductWindow').addEventListener('click', function () {
    document.getElementById('editProductForm').classList.remove('active');
});


</script>

</html>
