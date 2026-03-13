<?php
include 'db_config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = $_POST['username'];
    $email = $_POST['email'];
    $pass = $_POST['password'];
    $confirm_pass = $_POST['confirm_password'];

    // 1. Kiểm tra mật khẩu khớp nhau
    if ($pass !== $confirm_pass) {
        die("Mật khẩu xác nhận không khớp!");
    }

    // 2. Mã hóa mật khẩu để bảo mật
    $hashed_pass = password_hash($pass, PASSWORD_DEFAULT);

    // 3. Chèn dữ liệu vào bảng dbwebbinh
    $sql = "INSERT INTO dbwebbinh (username, email, password) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $user, $email, $hashed_pass);

    if ($stmt->execute()) {
        echo "Đăng ký thành công! <a href='login.html'>Đăng nhập ngay</a>";
    } else {
        echo "Lỗi: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>