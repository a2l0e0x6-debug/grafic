<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

require_once '../includes/config.php';
require_once '../includes/db.php';
require_once '../includes/auth.php';

$response = ['success' => false, 'message' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    
    $username = $input['username'] ?? '';
    $password = $input['password'] ?? '';
    
    if (empty($username) || empty($password)) {
        $response['message'] = 'Необходимы логин и пароль';
        echo json_encode($response);
        exit;
    }
    
    if (login($username, $password)) {
        $response['success'] = true;
        $response['message'] = 'Успешный вход';
        $response['user'] = [
            'id' => $_SESSION['user']['id'],
            'username' => $_SESSION['user']['username'],
            'full_name' => $_SESSION['user']['full_name'],
            'role' => $_SESSION['user']['role']
        ];
        $response['token'] = session_id();
    } else {
        $response['message'] = 'Неверные учетные данные';
    }
} else {
    $response['message'] = 'Метод не поддерживается';
}

echo json_encode($response);
?>