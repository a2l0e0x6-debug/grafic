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
    $fullName = trim($_POST['full_name'] ?? ''); // Изменено с name на full_name
    $email = trim($_POST['email'] ?? '');
    $position = trim($_POST['position'] ?? '');
    $status = $_POST['status'] ?? 'working';
    $hiredDate = !empty($_POST['hired_date']) ? $_POST['hired_date'] : null;
    $firedDate = !empty($_POST['fired_date']) ? $_POST['fired_date'] : null;
    
    // Валидация дат
    $errors = [];
    
    if ($hiredDate && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $hiredDate)) {
        $errors[] = "Неверный формат даты приема";
    }
    
    if ($firedDate && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $firedDate)) {
        $errors[] = "Неверный формат даты увольнения";
    }
    
    if ($hiredDate && $firedDate && $firedDate < $hiredDate) {
        $errors[] = "Дата увольнения не может быть раньше даты приема";
    }
    
    // Основная валидация
    if (empty($fullName)) { // Изменено с name на full_name
        $errors[] = "ФИО обязательно для заполнения";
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
                    SET full_name = ?, email = ?, position = ?, status = ?, hired_date = ?, fired_date = ?
                    WHERE id = ?
                ");
                $stmt->execute([$fullName, $email, $position, $status, $hiredDate, $firedDate, $employeeId]); // Изменено с name на full_name
                
                $_SESSION['success'] = "Данные сотрудника обновлены";
            } else {
                // Добавление нового сотрудника
                $stmt = $pdo->prepare("
                    INSERT INTO employees (full_name, email, position, status, hired_date, fired_date)
                    VALUES (?, ?, ?, ?, ?, ?)
                ");
                $stmt->execute([$fullName, $email, $position, $status, $hiredDate, $firedDate]); // Изменено с name на full_name
                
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
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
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
            
            <form method="POST" class="employee-form" id="employeeForm">
                <div class="form-section">
                    <h3>Основная информация</h3>
                    
                    <div class="form-group">
                        <label for="full_name">ФИО:</label> <!-- Изменено с name на full_name -->
                        <input type="text" id="full_name" name="full_name"  
                               value="<?= htmlspecialchars($employee['full_name'] ?? $employee['name'] ?? '') ?>" required> <!-- Исправлено на full_name с fallback на name -->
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
                    
                   
                </div>
                
                <div class="form-section">
                    <h3>Даты трудоустройства</h3>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="hired_date">Дата приема:</label>
                            <input type="date" id="hired_date" name="hired_date" 
                                   value="<?= htmlspecialchars($employee['hired_date'] ?? '') ?>"
                                   class="date-input">
                            <small class="form-text">Формат: ГГГГ-ММ-ДД</small>
                        </div>
                        
                        <div class="form-group">
                            <label for="fired_date">Дата увольнения:</label>
                            <input type="date" id="fired_date" name="fired_date" 
                                   value="<?= htmlspecialchars($employee['fired_date'] ?? '') ?>"
                                   class="date-input">
                            <small class="form-text">Оставьте пустым, если сотрудник работает</small>
                        </div>
                    </div>
                    
               
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        <?= $employeeId ? 'Обновить' : 'Добавить' ?>
                    </button>
                    <a href="employees.php" class="btn btn-secondary">Отмена</a>
                    
                    <?php if ($employeeId > 0 && empty($employee['fired_date'])): ?>
                        <button type="button" class="btn btn-danger" onclick="fireEmployee()">
                            <i class="fas fa-user-times"></i> Уволить
                        </button>
                    <?php endif; ?>
                </div>
            </form>
        </main>
        
        <?php include '../includes/footer.php'; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/ru.js"></script>
    <script>
    // Инициализация datepicker
    flatpickr(".date-input", {
        locale: "ru",
        dateFormat: "Y-m-d",
        allowInput: true
    });
    
    // Автоматическое обновление статуса при изменении дат
    document.getElementById('hired_date').addEventListener('change', updateEmploymentStatus);
    document.getElementById('fired_date').addEventListener('change', updateEmploymentStatus);
    
    function updateEmploymentStatus() {
        const hiredDate = document.getElementById('hired_date').value;
        const firedDate = document.getElementById('fired_date').value;
        const today = new Date().toISOString().split('T')[0];
        
        let status = 'no_date';
        let badgeClass = 'bg-secondary';
        let statusText = 'Не указана дата приема';
        
        if (firedDate && firedDate <= today) {
            status = 'fired';
            badgeClass = 'bg-danger';
            statusText = 'Уволен';
        } else if (hiredDate && hiredDate <= today) {
            status = 'working';
            badgeClass = 'bg-success';
            statusText = 'Работает';
        } else if (hiredDate && hiredDate > today) {
            status = 'future_hire';
            badgeClass = 'bg-warning';
            statusText = 'Будущий сотрудник';
        }
        
        document.getElementById('employmentStatus').innerHTML = 
            `<span class="badge ${badgeClass}">${statusText}</span>`;
    }
    
    // Функция для быстрого увольнения
    function fireEmployee() {
        if (confirm('Вы уверены, что хотите уволить этого сотрудника?')) {
            const today = new Date().toISOString().split('T')[0];
            document.getElementById('fired_date').value = today;
            document.getElementById('status').value = 'working'; // Сбрасываем статус на "работает"
            updateEmploymentStatus();
            
            // Показываем сообщение
            alert('Дата увольнения установлена на сегодня. Нажмите "Обновить" для сохранения.');
        }
    }
    
    // Валидация формы
    document.getElementById('employeeForm').addEventListener('submit', function(e) {
        const hiredDate = document.getElementById('hired_date').value;
        const firedDate = document.getElementById('fired_date').value;
        
        if (hiredDate && firedDate && firedDate < hiredDate) {
            e.preventDefault();
            alert('Дата увольнения не может быть раньше даты приема!');
            return false;
        }
        
        if (firedDate && !hiredDate) {
            e.preventDefault();
            alert('Нельзя указать дату увольнения без даты приема!');
            return false;
        }
    });
    </script>

    <style>
    .form-section {
        background: #f8f9fa;
        padding: 20px;
        border-radius: 8px;
        margin-bottom: 20px;
        border-left: 4px solid #6632a8;
    }
    
    .form-section h3 {
        margin-top: 0;
        color: #6632a8;
        border-bottom: 1px solid #dee2e6;
        padding-bottom: 10px;
    }
    
    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
    }
    
    .status-preview {
        padding: 15px;
        background: white;
        border-radius: 6px;
        border: 1px solid #dee2e6;
    }
    
    .badge {
        font-size: 0.9em;
        padding: 6px 12px;
        border-radius: 20px;
    }
    
    .bg-success { background-color: #28a745; }
    .bg-danger { background-color: #dc3545; }
    .bg-warning { background-color: #ffc107; color: #212529; }
    .bg-secondary { background-color: #6c757d; }
    
    @media (max-width: 768px) {
        .form-row {
            grid-template-columns: 1fr;
        }
    }
    </style>
</body>
</html>