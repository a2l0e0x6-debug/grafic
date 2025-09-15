<?php
header('Content-Type: application/json');

require_once 'auth.php';
require_once 'db.php';

// Эмулируем вывод сообщений чата
try {
    // Возьмём последние 10 сообщений
    $stmt = $pdo->prepare("SELECT c.id, c.message, c.created_at, u.full_name 
                           FROM chat_messages c 
                           LEFT JOIN users u ON c.user_id = u.id
                           ORDER BY c.created_at DESC
                           LIMIT 10");
    $stmt->execute();
    $messages = $stmt->fetchAll();

    echo json_encode([
        'success' => true,
        'messages' => $messages
    ], JSON_PRETTY_PRINT);
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ], JSON_PRETTY_PRINT);
}
