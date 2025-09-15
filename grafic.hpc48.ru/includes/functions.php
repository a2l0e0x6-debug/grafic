<?php
require_once 'config.php';
require_once 'db.php';

/**
 * Генерация токена для подтверждения email
 */
function generateVerificationToken() {
    return bin2hex(random_bytes(32));
}

function calculateDuration($startTime, $endTime) {
    $start = new DateTime($startTime);
    $end = new DateTime($endTime);
    $diff = $start->diff($end);
    
    $hours = $diff->h;
    $minutes = $diff->i;
    
    return sprintf("%02d:%02d", $hours, $minutes);
}

/**
 * Отправка email для подтверждения регистрации
 */
function sendVerificationEmail($email, $token) {
    $verificationUrl = BASE_URL . "/verify.php?token=" . $token;
    
    $subject = "Подтверждение регистрации в WB Time";
    $message = "
    <html>
    <head>
        <title>Подтверждение регистрации</title>
        <style>
            body { font-family: Arial, sans-serif; line-height: 1.6; }
            .container { max-width: 600px; margin: 0 auto; padding: 20px; }
            .button {
                display: inline-block;
                padding: 10px 20px;
                background-color: #6632a8;
                color: white !important;
                text-decoration: none;
                border-radius: 4px;
                margin: 15px 0;
            }
        </style>
    </head>
    <body>
        <div class='container'>
            <h2>Подтвердите ваш email</h2>
            <p>Благодарим вас за регистрацию в системе учета рабочего времени WB Time!</p>
            <p>Для завершения регистрации, пожалуйста, подтвердите ваш email:</p>
            <a href='$verificationUrl' class='button'>Подтвердить Email</a>
            <p>Если вы не регистрировались в нашей системе, проигнорируйте это письмо.</p>
            <hr>
            <p>С уважением,<br>Команда WB Time</p>
        </div>
    </body>
    </html>
    ";
    
    $headers = "MIME-Version: 1.0\r\n";
    $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
    $headers .= "From: " . MAIL_FROM_NAME . " <" . MAIL_FROM . ">\r\n";
    $headers .= "Reply-To: " . MAIL_FROM . "\r\n";
    $headers .= "X-Mailer: PHP/" . phpversion();

    return mail($email, $subject, $message, $headers);
}

/**
 * Валидация пароля
 */
function validatePassword($password) {
    if (strlen($password) < 8) {
        return "Пароль должен содержать минимум 8 символов";
    }
    
    if (!preg_match('/[A-Z]/', $password)) {
        return "Пароль должен содержать хотя бы одну заглавную букву";
    }
    
    if (!preg_match('/[0-9]/', $password)) {
        return "Пароль должен содержать хотя бы одну цифру";
    }
    
    return true;
}

/**
 * Проверка сложности пароля
 */
function passwordStrength($password) {
    $strength = 0;
    
    // Длина пароля
    if (strlen($password) >= 8) $strength += 1;
    if (strlen($password) >= 12) $strength += 1;
    
    // Наличие разных типов символов
    if (preg_match('/[A-Z]/', $password)) $strength += 1;
    if (preg_match('/[0-9]/', $password)) $strength += 1;
    if (preg_match('/[^A-Za-z0-9]/', $password)) $strength += 1;
    
    return $strength;
}

/**
 * ФИО
 */

function getInitials($fullName) {
    $initials = '';
    $parts = explode(' ', $fullName);
    
    foreach ($parts as $part) {
        if (!empty(trim($part))) {
            $initials .= mb_substr(trim($part), 0, 1, 'UTF-8');
        }
    }
    
    return mb_strtoupper($initials, 'UTF-8');
}
/**
 * Генерация случайного пароля
 */
function generateRandomPassword($length = 12) {
    $chars = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%^&*()_-=+';
    $password = '';
    
    for ($i = 0; $i < $length; $i++) {
        $password .= $chars[random_int(0, strlen($chars) - 1)];
    }
    
    return $password;
}

/**
 * Проверка существования пользователя
 */
function userExists($field, $value) {
    global $pdo;
    
    $stmt = $pdo->prepare("SELECT id FROM users WHERE $field = ?");
    $stmt->execute([$value]);
    
    return $stmt->rowCount() > 0;
}

/**
 * Получение информации о пользователе
 */
function getUser($field, $value) {
    global $pdo;
    
    $stmt = $pdo->prepare("SELECT * FROM users WHERE $field = ?");
    $stmt->execute([$value]);
    
    return $stmt->fetch();
}

/**
 * Обновление данных пользователя
 */
function updateUser($user_id, $data) {
    global $pdo;
    
    $fields = [];
    $params = [];
    
    foreach ($data as $key => $value) {
        $fields[] = "$key = ?";
        $params[] = $value;
    }
    
    $params[] = $user_id;
    
    $sql = "UPDATE users SET " . implode(', ', $fields) . " WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    
    return $stmt->execute($params);
}

/**
 * Логирование действий пользователя
 */
function logAction($user_id, $action) {
    global $pdo;
    
    $stmt = $pdo->prepare("INSERT INTO user_logs (user_id, action, ip_address, user_agent) VALUES (?, ?, ?, ?)");
    $stmt->execute([
        $user_id,
        $action,
        $_SERVER['REMOTE_ADDR'],
        $_SERVER['HTTP_USER_AGENT']
    ]);
}

/**
 * Проверка CSRF-токена
 */
function checkCsrfToken() {
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        die("Недействительный CSRF-токен");
    }
}

/**
 * Генерация CSRF-токена
 */
function generateCsrfToken() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Редирект с сообщением
 */
function redirectWithMessage($url, $type, $message) {
    $_SESSION['flash_message'] = [
        'type' => $type,
        'text' => $message
    ];
    header("Location: $url");
    exit;
}

/**
 * Отображение flash-сообщений
 */
function displayFlashMessage() {
    if (!empty($_SESSION['flash_message'])) {
        $message = $_SESSION['flash_message'];
        echo "<div class='alert alert-{$message['type']}'>{$message['text']}</div>";
        unset($_SESSION['flash_message']);
    }
}

/**
 * Загрузка изображения с валидацией
 */
function uploadImage($file, $target_dir = "uploads/") {
    // Проверка ошибок загрузки
    if ($file['error'] !== UPLOAD_ERR_OK) {
        throw new Exception("Ошибка загрузки файла");
    }
    
    // Проверка типа файла
    $allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
    $file_type = mime_content_type($file['tmp_name']);
    
    if (!in_array($file_type, $allowed_types)) {
        throw new Exception("Допустимы только изображения JPG, PNG или GIF");
    }
    
    // Проверка размера файла (макс. 5MB)
    if ($file['size'] > 5 * 1024 * 1024) {
        throw new Exception("Файл слишком большой (максимум 5MB)");
    }
    
    // Генерация уникального имени файла
    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = uniqid() . '.' . $extension;
    $target_path = $target_dir . $filename;
    
    // Перемещение файла
    if (!move_uploaded_file($file['tmp_name'], $target_path)) {
        throw new Exception("Ошибка при сохранении файла");
    }
    
    return $target_path;
}

/**
 * Получение списка всех сотрудников
 */
function getAllEmployees() {
    global $pdo;
    
    $stmt = $pdo->query("SELECT * FROM employees ORDER BY name");
    return $stmt->fetchAll();
}

/**
 * Получение статистики по рабочему времени
 */
function getWorkTimeStats($employee_id, $period = 'month') {
    global $pdo;
    
    $date_condition = "";
    switch ($period) {
        case 'week':
            $date_condition = "AND date >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)";
            break;
        case 'month':
            $date_condition = "AND date >= DATE_SUB(CURDATE(), INTERVAL 1 MONTH)";
            break;
        case 'year':
            $date_condition = "AND date >= DATE_SUB(CURDATE(), INTERVAL 1 YEAR)";
            break;
    }
    
    $stmt = $pdo->prepare("
        SELECT 
            SUM(hours_worked) as total_hours,
            COUNT(DISTINCT date) as work_days,
            AVG(hours_worked) as avg_hours_per_day
        FROM time_records
        WHERE employee_id = ? AND hours_worked IS NOT NULL
        $date_condition
    ");
    
    $stmt->execute([$employee_id]);
    return $stmt->fetch();
}

/**
 * Получение настроек легенды из базы данных
 */
function getLegendSettings() {
    global $pdo;
    
    $defaultWorkPlaces = [
        'lenina_wb' => 'Ленина WB',
        'lenina_ozon' => 'Ленина Ozon', 
        'marksa' => 'Маркса',
        'shmidta' => 'Шмидта',
        'ispatova' => 'Исполатова',
        'other' => 'Другое'
    ];
    
    $defaultWorkPlaceColors = [
        'lenina_wb' => '#e3f2fd',
        'lenina_ozon' => '#fff3e0',
        'marksa' => '#e8f5e9',
        'shmidta' => '#f3e5f5',
        'ispatova' => '#ffebee',
        'other' => '#f5f5f5',
        'vacation' => '#fff8e1',
        'sick' => '#ffebee',
        'weekend' => '#f3e5f5'
    ];
    
    try {
        $stmt = $pdo->prepare("SELECT setting_value FROM settings WHERE setting_key = 'legend_settings'");
        $stmt->execute();
        $settings = $stmt->fetch();
        
        if ($settings && !empty($settings['setting_value'])) {
            $legendSettings = json_decode($settings['setting_value'], true);
            
            if ($legendSettings && is_array($legendSettings)) {
                // Объединяем с настройками по умолчанию
                if (!empty($legendSettings['work_place_names']) && is_array($legendSettings['work_place_names'])) {
                    $defaultWorkPlaces = array_merge($defaultWorkPlaces, $legendSettings['work_place_names']);
                }
                if (!empty($legendSettings['work_place_colors']) && is_array($legendSettings['work_place_colors'])) {
                    $defaultWorkPlaceColors = array_merge($defaultWorkPlaceColors, $legendSettings['work_place_colors']);
                }
                if (!empty($legendSettings['system_status_colors']) && is_array($legendSettings['system_status_colors'])) {
                    $defaultWorkPlaceColors = array_merge($defaultWorkPlaceColors, $legendSettings['system_status_colors']);
                }
            }
        }
    } catch (Exception $e) {
        error_log("Ошибка загрузки настроек легенды: " . $e->getMessage());
    }
    
    return [
        'work_places' => $defaultWorkPlaces,
        'work_place_colors' => $defaultWorkPlaceColors
    ];
}

function getWorkPlaceName($workPlaceKey) {
    $workPlaceNames = [
        'lenina_wb' => 'Ленина WB',
        'lenina_ozon' => 'Ленина Ozon',
        'marksa' => 'Маркса',
        'shmidta' => 'Шмидта',
        'ispatova' => 'Исполатова',
        'other' => 'Другое'
    ];
    
    return $workPlaceNames[$workPlaceKey] ?? $workPlaceKey;
}