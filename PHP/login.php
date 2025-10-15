<?php
session_start();
include 'config.php';

if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $result = $conn->query("SELECT * FROM users WHERE email='$email'");
    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            $_SESSION['user'] = $user['username'];
            header("Location: home.php");
        } else {
            echo "<script>alert('Sai mật khẩu!'); window.location='login.html';</script>";
        }
    } else {
        echo "<script>alert('Email không tồn tại!'); window.location='login.html';</script>";
    }
}
?>
