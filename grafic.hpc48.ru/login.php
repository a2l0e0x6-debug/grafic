<?php
require_once 'includes/config.php';
require_once 'includes/db.php';
require_once 'includes/auth.php';
require_once 'includes/functions.php';

// Если пользователь уже авторизован - перенаправляем
if (isLoggedIn()) {
    header('Location: index.php');
    exit;
}

$error = '';
$success = '';

// Обработка формы входа
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if (empty($email) || empty($password)) {
        $error = "Все поля обязательны для заполнения";
    } else {
        try {
            // Проверяем учетные данные по email
            $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
            $stmt->execute([$email]);
            $user = $stmt->fetch();
            
            if ($user) {
                // ВРЕМЕННО ОТКЛЮЧЕНА ПРОВЕРКА ВЕРИФИКАЦИИ EMAIL
                // --------------------------------------------------
                // Закомментированная проверка верификации:
                /*
                if (isset($user['is_verified']) && !$user['is_verified']) {
                    $error = "Аккаунт не подтвержден. Проверьте ваш email.";
                } 
                */
                // --------------------------------------------------
                
                // Проверяем пароль
                if (password_verify($password, $user['password_hash'])) {
                    // Успешная авторизация
                    $_SESSION['user'] = [
                        'id' => $user['id'],
                        'email' => $user['email'],
                        'full_name' => $user['full_name'],
                        'role' => $user['role'],
                        'employee_id' => $user['employee_id'],
                        'last_activity' => time()
                    ];
                    
                    // Перенаправляем на защищенную страницу
                    header('Location: /pages/dashboard.php');
                    exit;
                } else {
                    $error = "Неверный пароль";
                }
            } else {
                $error = "Пользователь с таким email не найден";
            }
        } catch (PDOException $e) {
            error_log("Login error: " . $e->getMessage());
            $error = "Ошибка при входе в систему";
        }
    }
}

// Показываем сообщение об успешной регистрации
if (isset($_GET['registration']) && $_GET['registration'] === 'success') {
    $success = "Регистрация прошла успешно! Теперь вы можете войти.";
}

// Показываем сообщение о верификации
if (isset($_GET['verified'])) {
    $success = "Ваш email успешно подтвержден! Теперь вы можете войти.";
}

// Получаем текущего пользователя (для отображения в заголовке после входа)
$currentUser = isset($_SESSION['user']) ? $_SESSION['user'] : null;
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Вход | WB Time</title>
    <link rel="stylesheet" href="/assets/css/style.css">
    <style>
        body {
            background-color: #f5f5f5;
            font-family: 'Arial', sans-serif;
        }
        .auth-container {
            max-width: 400px;
            margin: 50px auto;
            padding: 30px;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
        }
        .auth-title {
            text-align: center;
            color: #6632a8;
            margin-bottom: 30px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
        }
        .form-group input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 16px;
        }
        .btn-primary {
            background-color: #6632a8;
            color: white;
            padding: 12px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            width: 100%;
            transition: background-color 0.3s;
        }
        .btn-primary:hover {
            background-color: #5a2c95;
        }
        .alert {
            padding: 12px;
            margin-bottom: 20px;
            border-radius: 4px;
            font-size: 14px;
        }
        .alert-error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .auth-footer {
            text-align: center;
            margin-top: 20px;
            font-size: 14px;
        }
        .auth-footer a {
            color: #6632a8;
            text-decoration: none;
        }
        .auth-footer a:hover {
            text-decoration: underline;
        }
        .user-info {
            display: none; /* Скрываем на странице входа */
        }
        
        /* Стиль для информационного сообщения о временном отключении верификации */
        .info-notice {
            background-color: #e3f2fd;
            color: #0d47a1;
            border: 1px solid #bbdefb;
            padding: 10px;
            border-radius: 4px;
            margin-bottom: 20px;
            font-size: 14px;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="auth-container">
        <h1 class="auth-title">WB Time</h1>
        
        <!-- Информационное сообщение о временном отключении верификации -->
        <div class="info-notice">
            <strong>Внимание:</strong> Верификация email временно отключена. 
            Вы можете войти сразу после регистрации.
        </div>
        
        <?php if ($error): ?>
            <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
        <?php endif; ?>
        
        <form method="POST" action="/login.php">
            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" required 
                       value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
            </div>
            
            <div class="form-group">
                <label for="password">Пароль:</label>
                <input type="password" id="password" name="password" required>
            </div>
            
            <div class="form-group">
                <button type="submit" class="btn-primary">Войти</button>
            </div>
        </form>
        
        <div class="auth-footer">
            <p>Нет аккаунта? <a href="register.html">Зарегистрируйтесь</a></p>
            <p><a href="forgot-password.php">Забыли пароль?</a></p>
        </div>
    </div>
</body>
</html>