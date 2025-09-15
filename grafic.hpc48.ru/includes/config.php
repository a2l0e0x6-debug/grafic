<?php
// Настройки для хостинга Host-Food
define('DB_HOST', 'localhost'); // Обычно 'localhost' на Host-Food
define('DB_NAME', 'h182898_gr'); // Замените на имя вашей БД
define('DB_USER', 'h182898_gr'); // Пользователь БД
define('DB_PASS', 'h182898_gr'); // Пароль к БД

// Базовые настройки приложения
define('BASE_URL', 'https://grafic.hpc48.ru'); // Полный URL вашего сайта
define('SITE_NAME', 'WB Time');
define('ADMIN_EMAIL', 'admin@grafic.hpc48.ru');

// Настройки сессии
session_start([
 'name' => 'WBTimeSession',
 'cookie_lifetime' => 86400, // 1 день
 'cookie_secure' => true, // Для HTTPS
  'cookie_httponly' => true,
  'use_strict_mode' => true
]);

// Настройки безопасности
define('CSRF_TOKEN_LIFETIME', 3600); // 1 час
define('MAX_LOGIN_ATTEMPTS', 5);
define('LOGIN_TIMEOUT', 300); // 5 минут при блокировке

// Настройки почты (для отправки писем подтверждения)
define('MAIL_FROM', 'noreply@grafic.hpc48.ru');
define('MAIL_FROM_NAME', 'WB Time');
define('MAIL_SMTP_HOST', 'smtp.host-food.ru'); // SMTP сервер Host-Food
define('MAIL_SMTP_PORT', 465); // Порт для SSL
define('MAIL_SMTP_SECURE', 'ssl');
define('MAIL_SMTP_AUTH', true);
define('MAIL_SMTP_USER', 'ваш-почтовый-аккаунт@ваш-домен.ru');
define('MAIL_SMTP_PASS', 'ваш-почтовый-пароль');

// Настройки отладки
define('DEBUG_MODE', true); // Поставьте false на продакшене
error_reporting(DEBUG_MODE ? E_ALL : 0);
ini_set('display_errors', DEBUG_MODE ? '1' : '0');
ini_set('log_errors', '1');
ini_set('error_log', __DIR__ . '/../logs/errors.log');

// Пути к файлам
define('UPLOADS_DIR', __DIR__ . '/../uploads/');
define('TEMPLATES_DIR', __DIR__ . '/../templates/');
define('LOGS_DIR', __DIR__ . '/../logs/');

// Автозагрузка классов (если используется)
spl_autoload_register(function ($class) {
    $file = __DIR__ . '/../classes/' . str_replace('\\', '/', $class) . '.php';
    if (file_exists($file)) {
        require $file;
    }
});

// Создание необходимых директорий при их отсутствии
$requiredDirs = [UPLOADS_DIR, LOGS_DIR];
foreach ($requiredDirs as $dir) {
    if (!file_exists($dir)) {
        mkdir($dir, 0755, true);
    }
}

// Проверка обязательных настроек
$requiredConstants = ['DB_HOST', 'DB_NAME', 'DB_USER', 'BASE_URL'];
foreach ($requiredConstants as $constant) {
    if (!defined($constant) || empty(constant($constant))) {
        die("Ошибка конфигурации: Не задана константа $constant");
    }
}

// Установка временной зоны
date_default_timezone_set('Europe/Moscow');

// Дополнительные настройки
define('PASSWORD_RESET_TIMEOUT', 3600); // 1 час для сброса пароля
define('ITEMS_PER_PAGE', 20); // Пагинация
define('MAX_FILE_SIZE', 5 * 1024 * 1024); // 5MB для загрузки файлов