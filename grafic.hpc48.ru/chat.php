<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/auth.php';

header('Content-Type: application/json; charset=utf-8');

$action = $_GET['action'] ?? '';

// --- Загрузка сообщений ---
if ($action === 'load') {
    try {
        $stmt = $pdo->prepare("
            SELECT m.id, m.message, m.created_at, u.full_name
            FROM messages m
            JOIN users u ON u.id = m.user_id
            ORDER BY m.created_at ASC
        ");
        $stmt->execute();
        $messages = $stmt->fetchAll(PDO::FETCH_ASSOC);

        echo json_encode([
            "success" => true,
            "messages" => $messages
        ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    } catch (Exception $e) {
        echo json_encode([
            "success" => false,
            "error" => $e->getMessage()
        ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    }
    exit;
}

// --- Отправка сообщения ---
if ($action === 'send') {
    if (!isLoggedIn()) {
        echo json_encode(["success" => false, "message" => "Вы не авторизованы"]);
        exit;
    }

    $user = getCurrentUser();
    $message = trim($_POST['message'] ?? '');

    if ($message === '') {
        echo json_encode(["success" => false, "message" => "Сообщение не может быть пустым"]);
        exit;
    }

    try {
        $stmt = $pdo->prepare("INSERT INTO messages (user_id, message) VALUES (:user_id, :message)");
        $stmt->execute([
            ':user_id' => $user['id'],
            ':message' => $message
        ]);

        echo json_encode(["success" => true], JSON_UNESCAPED_UNICODE);
    } catch (Exception $e) {
        echo json_encode([
            "success" => false,
            "error" => $e->getMessage()
        ], JSON_UNESCAPED_UNICODE);
    }
    exit;
}

// --- Онлайн пользователи ---
if ($action === 'online') {
    try {
        $stmt = $pdo->prepare("
            SELECT full_name, last_activity
            FROM users
            WHERE last_activity >= (UNIX_TIMESTAMP() - 300)
            ORDER BY full_name ASC
        ");
        $stmt->execute();
        $users = $stmt->fetchAll(PDO::FETCH_ASSOC);

        echo json_encode([
            "success" => true,
            "users" => $users
        ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    } catch (Exception $e) {
        echo json_encode([
            "success" => false,
            "error" => $e->getMessage()
        ], JSON_UNESCAPED_UNICODE);
    }
    exit;
}

// --- Если action не найден ---
echo json_encode([
    "success" => false,
    "message" => "Неизвестное действие"
], JSON_UNESCAPED_UNICODE);
