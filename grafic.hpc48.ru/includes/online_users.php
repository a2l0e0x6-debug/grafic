<?php
require_once 'auth.php';
require_once 'db.php';

header('Content-Type: application/json; charset=utf-8');

if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'users' => []]);
    exit;
}

// Обновляем время последней активности
$_SESSION['user']['last_activity'] = time();

try {
    // Берем всех пользователей с последней активностью менее 5 минут
    $stmt = $pdo->query("
        SELECT u.id, u.full_name
        FROM users u
        JOIN employees e ON u.employee_id = e.id
        WHERE TIMESTAMPDIFF(MINUTE, u.last_seen, NOW()) <= 5
    ");
    $users = $stmt->fetchAll();

    echo json_encode(['success' => true, 'users' => $users]);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'users' => []]);
}
