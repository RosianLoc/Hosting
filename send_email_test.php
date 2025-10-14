<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

// Tạo mã xác thực giả
$verifyCode = sprintf('%06d', mt_rand(0, 999999));

// Lưu mã vào session
session_start();
$_SESSION['verify_code'] = $verifyCode;
$_SESSION['verify_email'] = 'test@example.com';
$_SESSION['verify_time'] = time();

// Trả về thành công với mã hiển thị (để test)
echo json_encode([
    'success' => true, 
    'message' => "Mã xác thực (demo): $verifyCode. Trong thực tế sẽ gửi qua email."
]);
?>