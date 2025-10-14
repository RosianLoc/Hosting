<?php
header('Content-Type: application/json');

echo json_encode([
    'success' => true,
    'message' => 'PHP hoạt động bình thường',
    'php_version' => phpversion(),
    'openssl' => extension_loaded('openssl') ? 'có' : 'không',
    'sockets' => extension_loaded('sockets') ? 'có' : 'không'
]);
?>