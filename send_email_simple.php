<?php
error_reporting(0);
ini_set('display_errors', 0);

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

try {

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

// Tạo mã xác thực
$verifyCode = sprintf('%06d', mt_rand(0, 999999));

// Cấu hình SMTP
$smtp_server = "smtp.gmail.com";
$smtp_port = 587;
$smtp_username = "ntri97543@gmail.com"; // Thay email của bạn
$smtp_password = "rpen exbq fvmw zigb"; // Thay App Password của bạn

// Tạo socket connection
$socket = fsockopen($smtp_server, $smtp_port, $errno, $errstr, 30);

if (!$socket) {
    echo json_encode(['success' => false, 'message' => 'Không thể kết nối SMTP']);
    exit;
}

// SMTP commands
fgets($socket, 515);
fputs($socket, "EHLO localhost\r\n");
fgets($socket, 515);

fputs($socket, "STARTTLS\r\n");
fgets($socket, 515);

stream_socket_enable_crypto($socket, true, STREAM_CRYPTO_METHOD_TLS_CLIENT);

fputs($socket, "EHLO localhost\r\n");
fgets($socket, 515);

fputs($socket, "AUTH LOGIN\r\n");
fgets($socket, 515);

fputs($socket, base64_encode($smtp_username) . "\r\n");
fgets($socket, 515);

fputs($socket, base64_encode($smtp_password) . "\r\n");
$response = fgets($socket, 515);

if (strpos($response, '235') === false) {
    fclose($socket);
    echo json_encode(['success' => false, 'message' => 'Lỗi xác thực email']);
    exit;
}

// Gửi email
fputs($socket, "MAIL FROM: <$smtp_username>\r\n");
fgets($socket, 515);

fputs($socket, "RCPT TO: <$email>\r\n");
fgets($socket, 515);

fputs($socket, "DATA\r\n");
fgets($socket, 515);

$message = "Subject: Mã xác thực đăng ký - Phim5\r\n";
$message .= "From: $smtp_username\r\n";
$message .= "To: $email\r\n";
$message .= "Content-Type: text/html; charset=UTF-8\r\n\r\n";
$message .= "<h2>Xác thực tài khoản</h2>";
$message .= "<p>Mã xác thực của bạn là: <strong style='font-size: 24px; color: #007bff;'>$verifyCode</strong></p>";
$message .= "<p>Mã này có hiệu lực trong 10 phút.</p>";
$message .= "\r\n.\r\n";

fputs($socket, $message);
fgets($socket, 515);

fputs($socket, "QUIT\r\n");
fclose($socket);

// Lưu mã vào session
session_start();
$_SESSION['verify_code'] = $verifyCode;
$_SESSION['verify_email'] = $email;
$_SESSION['verify_time'] = time();

echo json_encode(['success' => true, 'message' => 'Mã xác thực đã được gửi đến email của bạn']);

} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Lỗi hệ thống: ' . $e->getMessage()]);
}
?>