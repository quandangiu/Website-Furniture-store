<!DOCTYPE html>
<html lang="en">
<head>
    <style>
        body {
  font-family: 'Arial', sans-serif;
  margin: 0;
  padding: 0;
  display: flex;
  align-items: center;
  justify-content: center;
  height: 100vh;
  background-color: #f0f0f0;
}

.container {
  width: 400px;
}

.checkout-form {
  background-color: #fff;
  padding: 20px;
  border-radius: 8px;
  box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
}

h2 {
  text-align: center;
  color: #333;
}

.form-group {
  margin-bottom: 20px;
}

label {
  display: block;
  margin-bottom: 8px;
  color: #555;
}

input,
textarea {
  width: 100%;
  padding: 10px;
  box-sizing: border-box;
  border: 1px solid #ccc;
  border-radius: 4px;
}

button {
  background-color: #4caf50;
  color: #fff;
  padding: 10px 20px;
  border: none;
  border-radius: 4px;
  cursor: pointer;
  font-size: 16px;
  transition: background-color 0.3s;
}

button:hover {
  background-color: #45a049;
}
    </style>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="styles.css">
  <title>Checkout Form</title>
</head>
<body>
  <div class="container">
    <form action="#" method="post" class="checkout-form">
      <h2>Thông tin thanh toán</h2>

      <div class="form-group">
        <label for="name">Họ và tên:</label>
        <input type="text" id="name" name="name" required>
      </div>

      <div class="form-group">
        <label for="email">Email:</label>
        <input type="email" id="email" name="email" required>
      </div>

      <div class="form-group">
        <label for="address">Địa chỉ:</label>
        <textarea id="address" name="address" required></textarea>
      </div>

      <div class="form-group">
        <label for="card-number">Số thẻ tín dụng:</label>
        <input type="text" id="card-number" name="card-number" required>
      </div>

      <div class="form-group">
        <label for="expiry-date">Ngày hết hạn:</label>
        <input type="text" id="expiry-date" name="expiry-date" placeholder="MM/YYYY" required>
      </div>

      <div class="form-group">
        <label for="cvv">CVV:</label>
        <input type="text" id="cvv" name="cvv" required>
      </div>

      <div class="form-group">
        <button type="submit">Thanh toán</button>
      </div>
    </form>
  </div>
</body>
</html>