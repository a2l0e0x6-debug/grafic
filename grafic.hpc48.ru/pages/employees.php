<?php
$pageTitle = "Сотрудники";
require_once __DIR__ . '/../includes/header.php';

// Проверка прав доступа
if ($_SESSION['user']['role'] !== 'admin') {
    header('Location: /dashboard.php');
    exit;
}

// Обработка добавления нового сотрудника
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_employee'])) {
    $fullName = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $position = trim($_POST['position']);
    $status = trim($_POST['status']);

    try {
        $stmt = $pdo->prepare("INSERT INTO employees (full_name, email, position, status) VALUES (?, ?, ?, ?)");
        $stmt->execute([$fullName, $email, $position, $status]);
        $_SESSION['success'] = "Сотрудник успешно добавлен";
        header("Location: employees.php");
        exit;
    } catch (PDOException $e) {
        $error = "Ошибка при добавлении сотрудника: " . $e->getMessage();
    }
}

// Обработка удаления сотрудника
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    
    try {
        $stmt = $pdo->prepare("DELETE FROM employees WHERE id = ?");
        $stmt->execute([$id]);
        $_SESSION['success'] = "Сотрудник успешно удален";
        header("Location: employees.php");
        exit;
    } catch (PDOException $e) {
        $error = "Ошибка при удалении сотрудника: " . $e->getMessage();
    }
}

// Получение списка всех сотрудников
$stmt = $pdo->query("SELECT * FROM employees ORDER BY full_name");
$employees = $stmt->fetchAll();

// Статусы сотрудников
$statuses = [
    'working' => 'На работе',
    'remote' => 'Удаленно',
    'vacation' => 'Отпуск',
    'sick' => 'Больничный'
];
?>

<div class="content">
    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success"><?= htmlspecialchars($_SESSION['success']) ?></div>
        <?php unset($_SESSION['success']); ?>
    <?php endif; ?>
    
    <?php if (isset($error)): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <div class="card">
        <div class="card-header">
            <h2>Список сотрудников</h2>
            <button class="btn btn-primary" data-toggle="modal" data-target="#addEmployeeModal">
                <i class="fas fa-plus"></i> Добавить сотрудника
            </button>
        </div>
        
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>ФИО</th>
                            <th>Email</th>
                            <th>Должность</th>
                            <th>Принят</th>
                            <th>Уволен</th>
                            <th>Статус</th>
                            <th>Действия</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($employees as $employee): ?>
                        <tr>
                            <td>
                                <div class="employee-info">
                                    <div class="employee-avatar">
                                        <?= getInitials($employee['full_name']) ?>
                                    </div>
                                    <div class="employee-name">
                                        <?= htmlspecialchars($employee['full_name']) ?>
                                    </div>
                                </div>
                            </td>
                            <td><?= htmlspecialchars($employee['email']) ?></td>
                            <td><?= htmlspecialchars($employee['position']) ?></td>
                            <td>
    <span class="date-field" onclick="editHireDate(<?= $employee['id'] ?>)">
        <?= $employee['hired_date'] ? htmlspecialchars($employee['hired_date']) : '—' ?>
    </span>
</td>
<td>
    <span class="date-field" onclick="editFireDate(<?= $employee['id'] ?>)">
        <?= $employee['fired_date'] ? htmlspecialchars($employee['fired_date']) : '—' ?>
    </span>
</td>
                            
                            
                            <td>
                                <span class="status-badge <?= $employee['status'] ?>">
                                    <?= $statuses[$employee['status']] ?? $employee['status'] ?>
                                </span>
                            </td>
                            <td class="actions">
                                <a href="edit-employee.php?id=<?= $employee['id'] ?>" class="btn btn-sm btn-edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="employees.php?delete=<?= $employee['id'] ?>" 
                                   class="btn btn-sm btn-delete" 
                                   onclick="return confirm('Вы уверены, что хотите удалить этого сотрудника?')">
                                    <i class="fas fa-trash-alt"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Модальное окно добавления сотрудника -->
<div class="modal fade" id="addEmployeeModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Добавить сотрудника</h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <div class="form-group">
                        <label>ФИО</label>
                        <input type="text" name="full_name" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Должность</label>
                        <input type="text" name="position" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Статус</label>
                        <select name="status" class="form-control" required>
                            <?php foreach ($statuses as $key => $value): ?>
                                <option value="<?= $key ?>"><?= $value ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Отмена</button>
                    <button type="submit" name="add_employee" class="btn btn-primary">Сохранить</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>