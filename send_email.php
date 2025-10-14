<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
$email = $input['email'] ?? '';

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success' => false, 'message' => 'Email không hợp lệ']);
    exit;
}

// Tạo mã xác thực 6 số
$verifyCode = sprintf('%06d', mt_rand(0, 999999));

// Nội dung email
$subject = 'Mã xác thực đăng ký - Phim5.edu.vaa.com.vn';
$message = "
<html>
<head>
    <title>Mã xác thực đăng ký</title>
</head>
<body>
    <h2>Xác thực tài khoản</h2>
    <p>Mã xác thực của bạn là: <strong style='font-size: 24px; color: #007bff;'>$verifyCode</strong></p>
    <p>Mã này có hiệu lực trong 10 phút.</p>
    <p>Nếu bạn không yêu cầu đăng ký, vui lòng bỏ qua email này.</p>
</body>
</html>
";

$headers = "MIME-Version: 1.0" . "\r\n";
$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
$headers .= "From: noreply@phim5.edu.vaa.com.vn" . "\r\n";

// Gửi email
if (mail($email, $subject, $message, $headers)) {
    // Lưu mã vào session để xác thực sau
    session_start();
    $_SESSION['verify_code'] = $verifyCode;
    $_SESSION['verify_email'] = $email;
    $_SESSION['verify_time'] = time();
    
    echo json_encode([
        'success' => true, 
        'message' => 'Mã xác thực đã được gửi đến email của bạn'
    ]);
} else {
    echo json_encode([
        'success' => false, 
        'message' => 'Không thể gửi email. Vui lòng thử lại sau.'
    ]);
}
?>