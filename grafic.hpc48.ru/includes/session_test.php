<?php
session_set_cookie_params([
    'lifetime' => 86400,
    'path' => '/',
    'domain' => '.hpc48.ru',
    'secure' => true,
    'httponly' => true,
    'samesite' => 'Lax'
]);

session_start();

header('Content-Type: application/json');

echo json_encode([
    'session_id' => session_id(),
    'session_name' => session_name(),
    'user_in_session' => isset($_SESSION['user']),
    'user_data' => $_SESSION['user'] ?? null,
    'cookies' => $_COOKIE
]);
?>