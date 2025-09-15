<?php
require_once 'includes/config.php';
require_once 'includes/db.php';

$token = $_GET['token'] ?? '';

if (empty($token)) {
    die("Неверная ссылка подтверждения");
}

try {
    $stmt = $pdo->prepare("SELECT id FROM users WHERE verification_token = ? AND is_verified = 0");
    $stmt->execute([$token]);
    
    if ($stmt->rowCount() === 1) {
        $user = $stmt->fetch();
        
        $pdo->prepare("UPDATE users SET is_verified = 1, verification_token = NULL WHERE id = ?")
            ->execute([$user['id']]);
            
        echo "Ваш email успешно подтвержден! Теперь вы можете <a href='/login.php'>войти</a>.";
    } else {
        // Проверяем, может email уже подтвержден
        $stmt = $pdo->prepare("SELECT id FROM users WHERE verification_token = ? AND is_verified = 1");
        $stmt->execute([$token]);
        
        if ($stmt->rowCount() === 1) {
            echo "Ваш email уже подтвержден. Вы можете <a href='/login.php'>войти</a>.";
        } else {
            echo "Неверный или устаревший токен подтверждения";
        }
    }
} catch (PDOException $e) {
    die("Ошибка при подтверждении email: " . $e->getMessage());
}