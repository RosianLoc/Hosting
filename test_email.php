<?php
$to = "ntri97543@gmail.com"; // Thay bằng email của bạn
$subject = "Test Email";
$message = "Đây là email test từ XAMPP";
$headers = "From: email-cua-ban@gmail.com";

if(mail($to, $subject, $message, $headers)) {
    echo "Email đã gửi thành công!";
} else {
    echo "Lỗi gửi email!";
}
?>