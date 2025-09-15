<?php
require_once 'includes/db.php';
require_once 'includes/functions.php';
require_once 'includes/mailer.php'; // Добавляем наш mailer

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password']);
    $fullName = trim($_POST['full_name']);

    // Валидация
    if (empty($email) || empty($password) || empty($fullName)) {
        $error = 'Все поля обязательны для заполнения';
    } elseif ($password !== $confirm_password) {
        $error = 'Пароли не совпадают';
    } elseif (strlen($password) < 6) {
        $error = 'Пароль должен содержать минимум 6 символов';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Некорректный формат email';
    } else {
        try {
            // Проверяем, существует ли пользователь с таким email
            $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
            $stmt->execute([$email]);
            
            if ($stmt->rowCount() > 0) {
                $error = 'Пользователь с таким email уже существует';
            } else {
                // Создаем запись сотрудника
                $stmt = $pdo->prepare("INSERT INTO employees (full_name, email, status) VALUES (?, ?, 'working')");
                $stmt->execute([$fullName, $email]);
                $employeeId = $pdo->lastInsertId();
                
                // Создаем пользователя с верификационным токеном
                $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
                $role = 'employee';
                $verificationToken = bin2hex(random_bytes(32));
                
                $stmt = $pdo->prepare("INSERT INTO users (email, password_hash, full_name, role, employee_id, verification_token, is_verified) VALUES (?, ?, ?, ?, ?, ?, 0)");
                $stmt->execute([$email, $hashedPassword, $fullName, $role, $employeeId, $verificationToken]);
                
                // Пытаемся отправить email
                if (sendVerificationEmail($email, $verificationToken, $fullName)) {
                    $success = 'Регистрация прошла успешно! Проверьте ваш email для подтверждения.';
                    header("Location: register_success.php");
                    exit;
                } else {
                    // Если email не отправился, все равно создаем пользователя, но помечаем как верифицированного
                    $stmt = $pdo->prepare("UPDATE users SET is_verified = 1 WHERE email = ?");
                    $stmt->execute([$email]);
                    
                    $success = 'Регистрация прошла успешно! Теперь вы можете войти.';
                    header("Refresh: 3; url=login.php");
                }
            }
        } catch (PDOException $e) {
            $error = 'Ошибка при регистрации: ' . $e->getMessage();
        }
    }
}
?>