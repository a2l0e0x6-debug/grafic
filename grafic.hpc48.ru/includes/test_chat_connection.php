<?php
header('Content-Type: application/json');

// Подключаем auth.php, чтобы проверить сессии и функции
require_once 'auth.php';

$response = [];

// Проверяем подключение к базе данных
try {
    $stmt = $pdo->query("SELECT 1");
    $response['db'] = "OK";
} catch (Exception $e) {
    $response['db'] = "Ошибка подключения к базе данных: " . $e->getMessage();
}

// Проверяем сессию пользователя
if (isLoggedIn()) {
    $response['user'] = getCurrentUser();
} else {
    $response['user'] = null;
}

// Возвращаем JSON
echo json_encode($response, JSON_PRETTY_PRINT);
