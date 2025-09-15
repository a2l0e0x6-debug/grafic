<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

require_once '../includes/config.php';
require_once '../includes/db.php';

$response = ['success' => false, 'message' => ''];

// Проверка авторизации
session_id($_SERVER['HTTP_AUTHORIZATION'] ?? '');
session_start();

if (!isset($_SESSION['user'])) {
    $response['message'] = 'Не авторизован';
    echo json_encode($response);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
$action = $input['action'] ?? ''; // start, end, update
$workPlace = $input['work_place'] ?? 'other';

try {
    $stmt = $pdo->prepare("
        SELECT id, full_name 
        FROM employees 
        WHERE full_name LIKE ?
    ");
    $stmt->execute(['%' . $_SESSION['user']['full_name'] . '%']);
    $employee = $stmt->fetch();
    
    if (!$employee) {
        $response['message'] = 'Сотрудник не найден';
        echo json_encode($response);
        exit;
    }
    
    $today = date('Y-m-d');
    $now = date('H:i:s');
    
    switch ($action) {
        case 'start':
            // Начало рабочего дня
            $stmt = $pdo->prepare("
                INSERT INTO time_records_dashboard 
                (employee_id, date, start_time, work_place) 
                VALUES (?, ?, ?, ?)
            ");
            $stmt->execute([$employee['id'], $today, $now, $workPlace]);
            $response['success'] = true;
            $response['message'] = 'Рабочий день начат';
            break;
            
        case 'end':
            // Окончание рабочего дня
            $stmt = $pdo->prepare("
                UPDATE time_records_dashboard 
                SET end_time = ?, hours_worked = TIMESTAMPDIFF(MINUTE, start_time, ?)/60 
                WHERE employee_id = ? AND date = ? AND end_time IS NULL
            ");
            $stmt->execute([$now, $now, $employee['id'], $today]);
            $response['success'] = true;
            $response['message'] = 'Рабочий день завершен';
            break;
            
        case 'update':
            // Ручное добавление времени
            $date = $input['date'] ?? $today;
            $hours = $input['hours'] ?? 0;
            $status = $input['status'] ?? '';
            
            if ($status) {
                $stmt = $pdo->prepare("
                    INSERT INTO time_records_dashboard 
                    (employee_id, date, status) 
                    VALUES (?, ?, ?)
                    ON DUPLICATE KEY UPDATE status = VALUES(status)
                ");
                $stmt->execute([$employee['id'], $date, $status]);
            } else {
                $stmt = $pdo->prepare("
                    INSERT INTO time_records_dashboard 
                    (employee_id, date, hours_worked, work_place) 
                    VALUES (?, ?, ?, ?)
                    ON DUPLICATE KEY UPDATE 
                    hours_worked = VALUES(hours_worked), 
                    work_place = VALUES(work_place)
                ");
                $stmt->execute([$employee['id'], $date, $hours, $workPlace]);
            }
            $response['success'] = true;
            $response['message'] = 'Данные обновлены';
            break;
            
        default:
            $response['message'] = 'Неизвестное действие';
    }
    
} catch (PDOException $e) {
    $response['message'] = 'Ошибка базы данных: ' . $e->getMessage();
}

echo json_encode($response);
?>