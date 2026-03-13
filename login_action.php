<?php
session_start();
include 'db_config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = $_POST['username'];
    $pass = $_POST['password'];

    $sql = "SELECT * FROM dbwebbinh WHERE username = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $user);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        
        if (password_verify($pass, $row['password'])) {
            // Đăng nhập thành công -> Vào trang chủ
            $_SESSION['user'] = $row['username']; 
            header("Location: index.php"); 
            exit(); 
        } else {
            // SAI MẬT KHẨU: Hiện popup và quay lại login.html
            echo "<script>
                    alert('❌ Sai mật khẩu rồi bạn ơi! Vui lòng nhập lại.');
                    window.location.href = 'login.html';
                  </script>";
        }
    } else {
        // KHÔNG TỒN TẠI TÀI KHOẢN: Hiện popup và quay lại login.html
        echo "<script>
                alert('⚠️ Tài khoản này không tồn tại. Vui lòng kiểm tra lại!');
                window.location.href = 'login.html';
              </script>";
    }

    $stmt->close();
    $conn->close();
}
?>