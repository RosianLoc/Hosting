<?php
// ================== KẾT NỐI DATABASE ==================
$host = "localhost";
$user = "root";
$pass = "";
$db   = "phimweb";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}

// ================== CẤU HÌNH GỬI MAIL ==================
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php'; // cần cài bằng composer

function sendSuccessMail($email, $username) {
    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'yourgmail@gmail.com'; // ⚠️ Gmail của bạn
        $mail->Password   = 'your_app_password';   // ⚠️ App password (16 ký tự)
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        $mail->setFrom('yourgmail@gmail.com', 'PhimWeb');
        $mail->addAddress($email);

        $mail->isHTML(true);
        $mail->Subject = 'Đăng ký thành công!';
        $mail->Body    = "Xin chào <b>$username</b>,<br><br>Bạn đã đăng ký tài khoản thành công trên <b>PhimWeb</b>.<br><br>Chúc bạn xem phim vui vẻ!";

        $mail->send();
    } catch (Exception $e) {
        // Không cần báo lỗi mail ở đây, để tránh lộ cấu hình
    }
}
?>
