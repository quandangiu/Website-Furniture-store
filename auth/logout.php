<?php

session_start();

// Hủy phiên đăng nhập
session_unset();
session_destroy();

// Chuyển hướng về trang đăng nhập
header("Location: ../views/login.html");


?>