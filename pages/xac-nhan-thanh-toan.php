<html>
<?php
if (isset($_POST['confirm_order'])) {
    // Thực hiện các xử lý khi người dùng xác nhận thanh toán
    echo "Đã xác nhận thanh toán. Thực hiện các bước cần thiết.";
    header('Location: tinhtien.php');
}

?>

</html>
<?php
// Lấy thông tin từ URL và xử lý
foreach ($_GET as $key => $value) {
    if (strpos($key, 'id') === 0 && isset($_GET['quantity' . substr($key, 2)]) && isset($_GET['name' . substr($key, 2)])) {
        $id = $value;
        $quantity = $_GET['quantity' . substr($key, 2)];
        $name = urldecode($_GET['name' . substr($key, 2)]);

        // Thực hiện xử lý với thông tin sản phẩm (ví dụ: lưu vào CSDL, gửi đơn hàng, ...)
        echo "ID sản phẩm: " . $id . ", Số lượng: " . $quantity . ", Tên sản phẩm: " . $name . "<br>";
        $conn = mysqli_connect("localhost","root","","noithat");

        // Kiểm tra kết nối
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        // Trừ đi số lượng sản phẩm ban đầu trong CSDL
        $sql = "UPDATE sanpham SET soluong = soluong - $quantity WHERE id = $id";
        if ($conn->query($sql) === TRUE) {
           
        } else {
            echo "Lỗi cập nhật số lượng sản phẩm: " . $conn->error . "<br>";
        }

        // Reset cột giohang
        $sql_reset = "UPDATE sanpham SET giohang = 0";
        if ($conn->query($sql_reset) === TRUE) {
            
        } else {
            echo "Lỗi reset cột giohang: " . $conn->error . "<br>";
        }

        // Đóng kết nối CSDL
        $conn->close();
    }
}
?>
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

            echo "ID sản phẩm: " . $id . ", Số lượng: " . $quantity . ", Tên sản phẩm: " . $name . "<br>";
            $conn = mysqli_connect("localhost", "root", "", "noithat");

            // Kiểm tra kết nối
            if ($conn->connect_error) {
                die("Connection failed: " . $conn->connect_error);
            }

            // Thêm thông tin vào bảng giaohang với thông tin người dùng
            $sql_insert_giaohang = "INSERT INTO giaohang (id_sanpham, tensanpham, soluong, iduser) 
                                    VALUES ('$id', '$name', '$quantity', '$id_user')";

            if ($conn->query($sql_insert_giaohang) === TRUE) {
                
            } else {
                echo "Lỗi thêm thông tin vào bảng giaohang: " . $conn->error . "<br>";
            }
            
            // Trừ đi số lượng sản phẩm ban đầu trong CSDL
            $sql = "UPDATE sanpham SET soluong = soluong - $quantity WHERE id = $id";
if ($conn->query($sql) === TRUE) {
   
} else {
    echo "Lỗi cập nhật số lượng sản phẩm: " . $conn->error . "<br>";
}

            // Reset cột giohang
            $sql_reset = "UPDATE sanpham SET giohang = 0";
            if ($conn->query($sql_reset) === TRUE) {
                echo "Đã reset cột giohang.<br>";
            } else {
                echo "Lỗi reset cột giohang: " . $conn->error . "<br>";
            }

            // Đóng kết nối CSDL
            $conn->close();
        }
    }
} else {
    echo "Người dùng chưa đăng nhập.<br>";
}
?>