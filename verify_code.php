<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
$code = $input['code'] ?? '';

// Kiểm tra mã xác thực
if (!isset($_SESSION['verify_code']) || !isset($_SESSION['verify_time'])) {
    echo json_encode(['success' => false, 'message' => 'Không tìm thấy mã xác thực']);
    exit;
}

// Kiểm tra thời gian hết hạn (10 phút)
if (time() - $_SESSION['verify_time'] > 600) {
    unset($_SESSION['verify_code'], $_SESSION['verify_email'], $_SESSION['verify_time']);
    echo json_encode(['success' => false, 'message' => 'Mã xác thực đã hết hạn']);
    exit;
}

// Kiểm tra mã
if ($code === $_SESSION['verify_code']) {
    // Xóa mã sau khi xác thực thành công
    unset($_SESSION['verify_code'], $_SESSION['verify_time']);
    echo json_encode(['success' => true, 'message' => 'Xác thực thành công']);
} else {
    echo json_encode(['success' => false, 'message' => 'Mã xác thực không đúng']);
}
?>