<?php
require_once '../includes/auth.php';
require_once '../includes/db.php';
require_once '../includes/functions.php';

// Проверка авторизации и прав доступа
if (!isLoggedIn() || $_SESSION['user']['role'] !== 'admin') {
    header('Location: ../login.php');
    exit;
}

// Получаем ID сотрудника из URL
$employeeId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Получаем данные сотрудника
$employee = [];
if ($employeeId > 0) {
    $stmt = $pdo->prepare("SELECT * FROM employees WHERE id = ?");
    $stmt->execute([$employeeId]);
    $employee = $stmt->fetch();
    
    if (!$employee) {
        $_SESSION['error'] = "Сотрудник не найден";
        header('Location: employees.php');
        exit;
    }
}

// Обработка формы
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $position = trim($_POST['position'] ?? '');
    $status = $_POST['status'] ?? 'working';
    
    // Валидация
    $errors = [];
    
    if (empty($name)) {
        $errors[] = "Имя обязательно для заполнения";
    }
    
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Некорректный email";
    }
    
    if (empty($errors)) {
        try {
            if ($employeeId > 0) {
                // Обновление существующего сотрудника
                $stmt = $pdo->prepare("
                    UPDATE employees 
                    SET name = ?, email = ?, position = ?, status = ?
                    WHERE id = ?
                ");
                $stmt->execute([$name, $email, $position, $status, $employeeId]);
                
                $_SESSION['success'] = "Данные сотрудника обновлены";
            } else {
                // Добавление нового сотрудника
                $stmt = $pdo->prepare("
                    INSERT INTO employees (name, email, position, status)
                    VALUES (?, ?, ?, ?)
                ");
                $stmt->execute([$name, $email, $position, $status]);
                
                $_SESSION['success'] = "Сотрудник добавлен";
                $employeeId = $pdo->lastInsertId();
            }
            
            header("Location: employees.php");
            exit;
            
        } catch (PDOException $e) {
            $errors[] = "Ошибка базы данных: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $employeeId ? 'Редактирование' : 'Добавление' ?> сотрудника | WB Time</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="container">
        <?php include '../includes/header.php'; ?>
        
        <main>
            <h1><?= $employeeId ? 'Редактирование сотрудника' : 'Добавление нового сотрудника' ?></h1>
            
            <?php if (!empty($errors)): ?>
                <div class="alert alert-danger">
                    <ul>
                        <?php foreach ($errors as $error): ?>
                            <li><?= htmlspecialchars($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>
            
            <form method="POST" class="employee-form">
                <div class="form-group">
                    <label for="name">ФИО:</label>
                    <input type="text" id="name" name="name" 
                           value="<?= htmlspecialchars($employee['name'] ?? '') ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="email">Email:</label>
                    <input type="email" id="email" name="email" 
                           value="<?= htmlspecialchars($employee['email'] ?? '') ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="position">Должность:</label>
                    <input type="text" id="position" name="position" 
                           value="<?= htmlspecialchars($employee['position'] ?? '') ?>">
                </div>
                
                <div class="form-group">
                    <label for="status">Статус:</label>
                    <select id="status" name="status">
                        <option value="working" <?= ($employee['status'] ?? '') === 'working' ? 'selected' : '' ?>>На работе</option>
                        <option value="remote" <?= ($employee['status'] ?? '') === 'remote' ? 'selected' : '' ?>>Удаленно</option>
                        <option value="vacation" <?= ($employee['status'] ?? '') === 'vacation' ? 'selected' : '' ?>>Отпуск</option>
                        <option value="sick" <?= ($employee['status'] ?? '') === 'sick' ? 'selected' : '' ?>>Больничный</option>
                    </select>
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        <?= $employeeId ? 'Обновить' : 'Добавить' ?>
                    </button>
                    <a href="employees.php" class="btn btn-secondary">Отмена</a>
                </div>
            </form>
        </main>
        
        <?php include '../includes/footer.php'; ?>
    </div>
</body>
</html>