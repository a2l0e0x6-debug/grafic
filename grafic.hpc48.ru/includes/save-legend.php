<?php
require_once 'config.php';
require_once 'db.php';
require_once 'auth.php';

// Проверка авторизации и прав
if (!isLoggedIn() || $_SESSION['user']['role'] !== 'admin') {
    header('HTTP/1.1 403 Forbidden');
    echo json_encode(['success' => false, 'message' => 'Доступ запрещен']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);

if (!$input) {
    echo json_encode(['success' => false, 'message' => 'Неверные данные']);
    exit;
}

// Системные статусы, которые нельзя удалять
$systemStatuses = ['vacation', 'sick', 'weekend'];

try {
    // Загружаем текущие настройки
    $stmt = $pdo->prepare("SELECT setting_value FROM settings WHERE setting_key = 'legend_settings'");
    $stmt->execute();
    $currentSettings = $stmt->fetch();
    
    $legendSettings = [
        'work_place_colors' => [],
        'work_place_names' => [],
        'system_status_colors' => [],
        'system_status_names' => []
    ];
    
    if ($currentSettings) {
        $legendSettings = json_decode($currentSettings['setting_value'], true);
    }

    // Обрабатываем удаление (кроме системных статусов)
    if (!empty($input['delete'])) {
        foreach ($input['delete'] as $key => $value) {
            if ($value == '1' && !in_array($key, $systemStatuses)) {
                unset($legendSettings['work_place_colors'][$key]);
                unset($legendSettings['work_place_names'][$key]);
            }
        }
    }

    // Обновляем существующие и добавляем новые
    foreach ($input['names'] as $key => $name) {
        if (!empty($name) && isset($input['colors'][$key])) {
            if (in_array($key, $systemStatuses)) {
                // Системные статусы
                $legendSettings['system_status_colors'][$key] = $input['colors'][$key];
                $legendSettings['system_status_names'][$key] = $name;
            } else {
                // Места работы
                $legendSettings['work_place_colors'][$key] = $input['colors'][$key];
                $legendSettings['work_place_names'][$key] = $name;
            }
        }
    }

    // Обрабатываем изменение ключей
    if (!empty($input['new_keys'])) {
        foreach ($input['new_keys'] as $oldKey => $newKey) {
            if (isset($legendSettings['work_place_colors'][$oldKey]) && 
                isset($legendSettings['work_place_names'][$oldKey])) {
                
                // Переносим данные на новый ключ
                $legendSettings['work_place_colors'][$newKey] = $legendSettings['work_place_colors'][$oldKey];
                $legendSettings['work_place_names'][$newKey] = $legendSettings['work_place_names'][$oldKey];
                
                // Удаляем старый ключ
                unset($legendSettings['work_place_colors'][$oldKey]);
                unset($legendSettings['work_place_names'][$oldKey]);
            }
        }
    }

    // Сохраняем обновленные настройки
    $stmt = $pdo->prepare("
        INSERT INTO settings (setting_key, setting_value) 
        VALUES ('legend_settings', ?)
        ON DUPLICATE KEY UPDATE setting_value = ?
    ");
    $stmt->execute([json_encode($legendSettings), json_encode($legendSettings)]);
    
    echo json_encode(['success' => true, 'message' => 'Настройки сохранены']);
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Ошибка сохранения: ' . $e->getMessage()]);
}