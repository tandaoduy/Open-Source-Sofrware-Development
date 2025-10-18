<?php
$servername = "localhost"; // hoặc 127.0.0.1
$username = "root";        // mặc định user root
$password = "";            // mặc định không có mật khẩu
$dbname = "test";          // tên database của bạn

// Tạo kết nối
$conn = new mysqli($servername, $username, $password, $dbname);

// Kiểm tra kết nối
if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}
echo "Kết nối thành công!";
$conn->close();
?>
