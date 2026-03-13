<?php
session_start();

// Nếu chưa có Session 'user' (chưa đăng nhập) -> Đá về trang login
if (!isset($_SESSION['user'])) {
    header("Location: login.html");
    exit();
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Trang chủ - Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="liquid-bg"></div>
    <div class="card" style="width: 500px;"> <h1>Trang Chủ Dashboard</h1>
        
        <p style="color: white; font-size: 18px;">
            Chào mừng bạn, <strong><?php echo $_SESSION['user']; ?></strong>!
        </p>
        
        <p style="color: rgba(255,255,255,0.7); margin-top: 15px;">
            Bạn đã đăng nhập thành công. Đây là khu vực dành riêng cho thành viên.
        </p>
        
        <a href="logout.php" class="btn-login" style="display: inline-block; text-decoration: none; margin-top: 30px; padding: 12px 20px;">Đăng xuất</a>
    </div>
</body>
</html>