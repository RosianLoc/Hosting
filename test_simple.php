<?php
// Test gửi email đơn giản
$email = "ntri97543@gmail.com";
$verifyCode = "123456";

$smtp_server = "smtp.gmail.com";
$smtp_port = 587;
$smtp_username = "ntri97543@gmail.com";
$smtp_password = "rpen exbq fvmw zigb";

echo "Đang kết nối đến $smtp_server:$smtp_port...<br>";

$socket = fsockopen($smtp_server, $smtp_port, $errno, $errstr, 30);

if (!$socket) {
    echo "Lỗi kết nối: $errno - $errstr<br>";
    exit;
}

echo "Kết nối thành công!<br>";

// Đọc response đầu tiên
$response = fgets($socket, 515);
echo "Server: $response<br>";

// EHLO
fputs($socket, "EHLO localhost\r\n");
$response = fgets($socket, 515);
echo "EHLO: $response<br>";

// STARTTLS
fputs($socket, "STARTTLS\r\n");
$response = fgets($socket, 515);
echo "STARTTLS: $response<br>";

if (strpos($response, '220') === false) {
    echo "Lỗi STARTTLS<br>";
    fclose($socket);
    exit;
}

// Enable TLS
if (!stream_socket_enable_crypto($socket, true, STREAM_CRYPTO_METHOD_TLS_CLIENT)) {
    echo "Lỗi enable TLS<br>";
    fclose($socket);
    exit;
}

echo "TLS enabled thành công!<br>";

// EHLO lại sau TLS
fputs($socket, "EHLO localhost\r\n");
$response = fgets($socket, 515);
echo "EHLO after TLS: $response<br>";

fclose($socket);
echo "Test hoàn thành!";
?>