<?php
require_once 'includes/db.php';
require_once 'includes/auth.php';

header('Content-Type: application/json');

// Проверка подключения к БД
try {
    $pdo->query("SELECT 1");
    $db = "OK";
} catch (PDOException $e) {
    $db = "Ошибка: " . $e->getMessage();
}

// Проверка авторизации
$user = getCurrentUser();

echo json_encode([
    'db' => $db,
    'user' => $user
]);
