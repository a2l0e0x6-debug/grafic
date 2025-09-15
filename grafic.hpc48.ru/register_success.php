<?php
require_once 'includes/config.php';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Регистрация завершена</title>
    <link rel="stylesheet" href="/assets/css/style.css">
    <style>
        body {
            background-color: #f5f5f5;
            font-family: 'Arial', sans-serif;
        }
        .auth-container {
            max-width: 500px;
            margin: 50px auto;
            padding: 30px;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
            text-align: center;
        }
        .alert {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 4px;
            font-size: 16px;
        }
        .alert-info {
            background-color: #e3f2fd;
            color: #0d47a1;
            border: 1px solid #bbdefb;
        }
        .btn {
            display: inline-block;
            padding: 10px 20px;
            background-color: #6632a8;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="auth-container">
        <h1>Регистрация завершена!</h1>
        <div class="alert alert-info">
            На ваш email отправлено письмо с подтверждением. 
            Пожалуйста, проверьте вашу почту (включая папку "Спам").
        </div>
        <p>Если письмо не пришло в течение 5 минут, проверьте папку "Спам" или попробуйте войти - возможно ваш email уже подтвержден.</p>
        <a href="/login.php" class="btn">Перейти к странице входа</a>
    </div>
</body>
</html>