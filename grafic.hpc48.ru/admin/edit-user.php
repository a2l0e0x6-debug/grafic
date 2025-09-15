<?php
require_once '../includes/auth.php';
require_once '../includes/db.php';

if ($_SESSION['user']['role'] !== 'admin') {
    header('Location: ../index.php');
    exit;
}

if (isset($_GET['id'])) {
    $userId = $_GET['id'];
    
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $fullName = trim($_POST['full_name']);
        $username = trim($_POST['username']);
        $role = trim($_POST['role']);
        
        try {
            $stmt = $pdo->prepare("UPDATE users SET full_name = ?, username = ?, role = ? WHERE id = ?");
            $stmt->execute([$fullName, $username, $role, $userId]);
            $success = "Данные пользователя обновлены";
        } catch (PDOException $e) {
            $error = "Ошибка при обновлении: " . $e->getMessage();
        }
    }
    
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$userId]);
    $user = $stmt->fetch();
} else {
    header('Location: users.php');
    exit;
}
?>

<!-- Форма редактирования -->
<form method="POST">
    <div class="form-group">
        <label>ФИО</label>
        <input type="text" name="full_name" value="<?= htmlspecialchars($user['full_name']) ?>" required>
    </div>
    <!-- Остальные поля формы -->
</form>