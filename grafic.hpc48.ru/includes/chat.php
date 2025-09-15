<?php
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/auth.php'; // Добавьте если нужно
require_once __DIR__ . '/config.php';




// chat.php - исправленная версия
error_reporting(E_ALL);
ini_set('display_errors', '0');

// Буферизация вывода
ob_start();

// Настройки сессии
session_set_cookie_params([
    'lifetime' => 86400,
    'path' => '/',
    'domain' => '.hpc48.ru',
    'secure' => true,
    'httponly' => true,
    'samesite' => 'Lax'
]);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


// После session_start()
error_log("=== CHAT SESSION ===");
error_log("Session ID: " . session_id());
error_log("Session name: " . session_name());
error_log("User in session: " . (isset($_SESSION['user']) ? 'YES' : 'NO'));

if (isset($_SESSION['user'])) {
    error_log("User data: " . print_r($_SESSION['user'], true));
}

error_log("Cookies: " . print_r($_COOKIE, true));
error_log("Request method: " . $_SERVER['REQUEST_METHOD']);




ob_clean();
header('Content-Type: application/json; charset=utf-8');

// Проверяем авторизацию
if (!isset($_SESSION['user'])) {
    echo json_encode([
        'success' => false, 
        'message' => 'Требуется авторизация'
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

$currentUser = $_SESSION['user'];

// Вспомогательные функции
function updateOnlineStatus($pdo, $userId) {
    $stmt = $pdo->prepare("
        INSERT INTO user_online_status (user_id, is_online, last_seen) 
        VALUES (?, true, NOW())
        ON DUPLICATE KEY UPDATE is_online = true, last_seen = NOW()
    ");
    $stmt->execute([$userId]);
}

function getOnlineUsers($pdo) {
    $stmt = $pdo->prepare("
        SELECT u.id, u.full_name, u.role, uos.last_seen
        FROM user_online_status uos
        LEFT JOIN users u ON uos.user_id = u.id
        WHERE uos.is_online = true AND uos.last_seen > DATE_SUB(NOW(), INTERVAL 5 MINUTE)
        ORDER BY u.full_name
    ");
    $stmt->execute();
    return $stmt->fetchAll();
}

try {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception('Используйте POST запросы');
    }

    $action = $_POST['action'] ?? '';
    
    if (empty($action)) {
        throw new Exception('Не указано действие');
    }
    
    // Подключаем БД
    require_once __DIR__ . '/db.php';
    
    $response = ['success' => false, 'message' => ''];
    
    switch ($action) {
        case 'send_message':
            $message = trim($_POST['message'] ?? '');
            $image = $_FILES['image'] ?? null;
            $reply_to = isset($_POST['reply_to']) ? intval($_POST['reply_to']) : null;
            
            if (empty($message) && empty($image)) {
                throw new Exception('Введите сообщение или выберите изображение');
            }

            // Вставляем сообщение
            $stmt = $pdo->prepare("INSERT INTO chat_messages (user_id, message, message_type) VALUES (?, ?, ?)");
$stmt->execute([
    $currentUser['id'], 
    $message, // emoji уже в правильной кодировке
    $messageType
]);
            
           
            
       
            
            // Обработка изображения
            if ($image && $image['error'] === UPLOAD_ERR_OK) {
                $messageId = $pdo->lastInsertId();
                $uploadDir = __DIR__ . '/../uploads/chat/';
                
                if (!file_exists($uploadDir)) {
                    mkdir($uploadDir, 0777, true);
                }
                
                $fileName = $messageId . '_' . time() . '_' . basename($image['name']);
                $filePath = $uploadDir . $fileName;
                
                if (move_uploaded_file($image['tmp_name'], $filePath)) {
                    $updateStmt = $pdo->prepare("UPDATE chat_messages SET image = ? WHERE id = ?");
                    $updateStmt->execute(['/uploads/chat/' . $fileName, $messageId]);
                }
            }
            
            // Обновляем онлайн статус
            updateOnlineStatus($pdo, $currentUser['id']);
            
            $response = ['success' => true, 'message' => 'Сообщение отправлено'];
            break;
            
        case 'get_messages':
            $lastId = intval($_POST['last_id'] ?? 0);
            
            // Упрощенный запрос без реакций и reply (пока не добавлены в БД)
            $query = "
                SELECT 
                    cm.*, 
                    u.full_name
                FROM chat_messages cm 
                LEFT JOIN users u ON cm.user_id = u.id 
                WHERE cm.id > ? 
                ORDER BY cm.created_at ASC 
                LIMIT 50
            ";
            
            $stmt = $pdo->prepare($query);
            $stmt->execute([$lastId]);
            $messages = $stmt->fetchAll();
            
            $formattedMessages = [];
            foreach ($messages as $msg) {
                $userName = $msg['full_name'] ?? $currentUser['full_name'] ?? 'Аноним';
                
                $formattedMessages[] = [
                    'id' => $msg['id'],
                    'user_name' => $userName,
                    'message' => htmlspecialchars($msg['message'] ?? ''),
                    'image' => $msg['image'],
                    'type' => $msg['message_type'],
                    'time' => date('H:i', strtotime($msg['created_at'])),
                    'is_own' => $msg['user_id'] == $currentUser['id']
                ];
            }
            
            $response = ['success' => true, 'messages' => $formattedMessages];
            break;
            
        case 'get_online_users':
            $onlineUsers = getOnlineUsers($pdo);
            $response = ['success' => true, 'online_users' => $onlineUsers];
            break;
            
        case 'update_online_status':
            updateOnlineStatus($pdo, $currentUser['id']);
            $response = ['success' => true];
            break;
            
        default:
            throw new Exception('Неизвестное действие: ' . $action);
    }
    
    ob_clean();
    echo json_encode($response, JSON_UNESCAPED_UNICODE);
    
} catch (Exception $e) {
    ob_clean();
    echo json_encode([
        'success' => false,
        'message' => 'Ошибка: ' . $e->getMessage()
    ], JSON_UNESCAPED_UNICODE);
}

ob_end_flush();
?>