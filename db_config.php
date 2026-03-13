<?php
$host = "localhost";
$db_user = "root"; // Mặc định của XAMPP
$db_pass = "";     // Mặc định là trống
$db_name = "webbinh"; // Tên database trong ảnh của bạn

$conn = new mysqli($host, $db_user, $db_pass, $db_name);

if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}
?>