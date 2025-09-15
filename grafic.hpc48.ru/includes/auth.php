<?php
require_once 'db.php';
require_once 'functions.php';

// Обработка выхода из системы
if (isset($_GET['logout'])) {
    logout();
    header('Location: ../login.php');
    exit;
}

// Получение текущего пользователя через API
if (isset($_GET['action']) && $_GET['action'] === 'get_user') {
    $user = getCurrentUser();
    if ($user) {
        echo json_encode(['success' => true, 'user' => $user]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Not logged in']);
    }
    exit;
}

/**
 * Регистрация нового пользователя
 */
function registerUser($email, $password, $fullName, $role = 'employee') {
    global $pdo;
    
    try {
        // Проверяем, существует ли пользователь
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        
        if ($stmt->rowCount() > 0) {
            return ['success' => false, 'message' => 'Пользователь с таким email уже существует'];
        }
        
        // Хешируем пароль
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        
        // Сначала создаем запись в employees
        $stmt = $pdo->prepare("INSERT INTO employees (full_name, email, status) VALUES (?, ?, 'working')");
        $stmt->execute([$fullName, $email]);
        $employeeId = $pdo->lastInsertId();
        
        // Затем создаем пользователя с привязкой к employee_id
        $stmt = $pdo->prepare("INSERT INTO users (email, password_hash, full_name, role, employee_id) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$email, $hashedPassword, $fullName, $role, $employeeId]);
        
        return ['success' => true, 'message' => 'Регистрация прошла успешно'];
    } catch (PDOException $e) {
        return ['success' => false, 'message' => 'Ошибка при регистрации: ' . $e->getMessage()];
    }
}

/**
 * Аутентификация пользователя
 */
function login($email, $password) {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        
        if ($user && password_verify($password, $user['password_hash'])) {
            // Обновляем хеш пароля, если нужно
            if (password_needs_rehash($user['password_hash'], PASSWORD_DEFAULT)) {
                $newHash = password_hash($password, PASSWORD_DEFAULT);
                $pdo->prepare("UPDATE users SET password_hash = ? WHERE id = ?")
                    ->execute([$newHash, $user['id']]);
            }
            
            // Записываем пользователя в сессию с employee_id
            $_SESSION['user'] = [
                'id' => $user['id'],
                'email' => $user['email'],
                'full_name' => $user['full_name'],
                'role' => $user['role'],
                'employee_id' => $user['employee_id'],
                'last_activity' => time()
            ];
            
            return true;
        }
        
        return false;
    } catch (PDOException $e) {
        error_log("Login error: " . $e->getMessage());
        return false;
    }
}

/**
 * Проверка аутентификации
 */
function isLoggedIn() {
    if (!isset($_SESSION['user'])) {
        return false;
    }
    
    // Проверка времени бездействия (30 минут)
    if (isset($_SESSION['user']['last_activity']) && 
        (time() - $_SESSION['user']['last_activity'] > 1800)) {
        logout();
        return false;
    }
    
    // Обновляем время последней активности
    $_SESSION['user']['last_activity'] = time();
    
    return true;
}

/**
 * Проверка роли пользователя
 */
function hasRole($requiredRole) {
    return isLoggedIn() && $_SESSION['user']['role'] === $requiredRole;
}

/**
 * Выход из системы
 */
function logout() {
    // Уничтожаем все данные сессии
    $_SESSION = array();
    
    // Если требуется уничтожить сессию, также удаляем сессионные cookie
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params["path"], $params["domain"],
            $params["secure"], $params["httponly"]
        );
    }
    
    // Наконец, уничтожаем сессию
    session_destroy();
}

/**
 * Получение текущего пользователя
 */
function getCurrentUser() {
    return isLoggedIn() ? $_SESSION['user'] : null;
}

/**
 * Получение текущего employee_id
 */
function getCurrentEmployeeId() {
    if (isLoggedIn() && isset($_SESSION['user']['employee_id'])) {
        return $_SESSION['user']['employee_id'];
    }
    return null;
}

/**
 * Получение данных текущего сотрудника
 */
function getCurrentEmployee() {
    global $pdo;
    
    $employeeId = getCurrentEmployeeId();
    if (!$employeeId) {
        return null;
    }
    
    try {
        $stmt = $pdo->prepare("SELECT * FROM employees WHERE id = ?");
        $stmt->execute([$employeeId]);
        return $stmt->fetch();
    } catch (PDOException $e) {
        error_log("Error getting employee data: " . $e->getMessage());
        return null;
    }
}

/**
 * Перенаправление для неавторизованных пользователей
 */
function requireAuth() {
    if (!isLoggedIn()) {
        header('Location: /login.php');
        exit;
    }
}

/**
 * Перенаправление для пользователей без нужных прав
 */
function requireRole($role) {
    requireAuth();
    
    if (!hasRole($role)) {
        header('Location: /dashboard.php');
        exit;
    }
}

/**
 * Проверка, принадлежит ли запись текущему сотруднику
 */
function isCurrentEmployeeRecord($recordEmployeeId) {
    $currentEmployeeId = getCurrentEmployeeId();
    return $currentEmployeeId && $currentEmployeeId == $recordEmployeeId;
}

/**
 * Проверка доступа к записи (для обычных сотрудников)
 */
function canAccessRecord($recordEmployeeId) {
    // Админы имеют доступ ко всем записям
    if (hasRole('admin')) {
        return true;
    }
    
    // Обычные сотрудники имеют доступ только к своим записям
    return isCurrentEmployeeRecord($recordEmployeeId);
}