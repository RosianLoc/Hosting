<?php
session_start();
include 'config.php';

if (isset($_POST['signup'])) {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);

    // Kiểm tra email tồn tại chưa
    $check = $conn->query("SELECT * FROM users WHERE email='$email'");
    if ($check->num_rows > 0) {
        echo "<script>alert('Email đã tồn tại!'); window.location='signup.html';</script>";
    } else {
        $stmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $username, $email, $password);
        $stmt->execute();

        // Gửi email thông báo đăng ký thành công
        sendSuccessMail($email, $username);

        echo "<script>alert('Đăng ký thành công! Vui lòng đăng nhập.'); window.location='login.html';</script>";
    }
}
?>
