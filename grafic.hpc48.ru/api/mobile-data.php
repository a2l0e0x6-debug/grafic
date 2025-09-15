<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

require_once '../includes/config.php';
require_once '../includes/db.php';

$response = ['success' => false, 'message' => ''];

// Проверка авторизации через токен
session_id($_SERVER['HTTP_AUTHORIZATION'] ?? '');
session_start();

if (!isset($_SESSION['user'])) {
    $response['message'] = 'Не авторизован';
    echo json_encode($response);
    exit;
}

$user = $_SESSION['user'];
$month = $_GET['month'] ?? date('Y-m');

try {
    $startDate = date('Y-m-01', strtotime($month));
    $endDate = date('Y-m-t', strtotime($month));
    
    // Получаем данные сотрудника
    $stmt = $pdo->prepare("
        SELECT id, full_name, position 
        FROM employees 
        WHERE id = ? OR full_name LIKE ?
    ");
    $stmt->execute([$user['id'], '%' . $user['full_name'] . '%']);
    $employee = $stmt->fetch();
    
    if (!$employee) {
        $response['message'] = 'Сотрудник не найден';
        echo json_encode($response);
        exit;
    }
    
    // Получаем данные графика
    $stmt = $pdo->prepare("
        SELECT date, hours_worked, status, work_place 
        FROM time_records_dashboard 
        WHERE employee_id = ? AND date BETWEEN ? AND ?
        ORDER BY date
    ");
    $stmt->execute([$employee['id'], $startDate, $endDate]);
    $records = $stmt->fetchAll();
    
    $response['success'] = true;
    $response['data'] = [
        'employee' => $employee,
        'month' => $month,
        'records' => $records,
        'work_places' => [
            'lenina_wb' => 'Ленина WB',
            'lenina_ozon' => 'Ленина Ozon',
            'marksa' => 'Маркса',
            'shmidta' => 'Шмидта', 
            'ispatova' => 'Исполатова',
            'other' => 'Другое'
        ]
    ];
    
} catch (PDOException $e) {
    $response['message'] = 'Ошибка базы данных';
}

echo json_encode($response);
?>