<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;

require 'vendor/autoload.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
$email = $input['email'] ?? '';

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success' => false, 'message' => 'Email không hợp lệ']);
    exit;
}

$verifyCode = sprintf('%06d', mt_rand(0, 999999));

$mail = new PHPMailer(true);

try {
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'ntri97543@gmail.com'; // Thay bằng email của bạn
    $mail->Password = 'your-app-password'; // Thay bằng App Password
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = 587;

    $mail->setFrom('ntri97543@gmail.com', 'Phim5 Website');
    $mail->addAddress($email);

    $mail->isHTML(true);
    $mail->Subject = 'Mã xác thực đăng ký - Phim5';
    $mail->Body = "
    <h2>Xác thực tài khoản</h2>
    <p>Mã xác thực của bạn là: <strong style='font-size: 24px; color: #007bff;'>$verifyCode</strong></p>
    <p>Mã này có hiệu lực trong 10 phút.</p>
    ";

    $mail->send();
    
    session_start();
    $_SESSION['verify_code'] = $verifyCode;
    $_SESSION['verify_email'] = $email;
    $_SESSION['verify_time'] = time();
    
    echo json_encode(['success' => true, 'message' => 'Mã xác thực đã được gửi']);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Lỗi: ' . $mail->ErrorInfo]);
}
?>