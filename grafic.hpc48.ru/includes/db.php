<?php
require_once 'config.php';

try {
    $pdo = new PDO(
        "mysql:host=".'localhost'.";dbname=".'h182898_gr'.";charset=utf8",
        'h182898_gr',
        'h182898_gr',
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );
} catch (PDOException $e) {
    die("Ошибка подключения к базе данных: " . $e->getMessage());
}