<?php
// debug_includes.php - диагностика подключения файлов
error_reporting(E_ALL);
ini_set('display_errors', '1');
ini_set('log_errors', '1');

echo "<h2>Диагностика подключения includes файлов</h2>";
echo "<pre>";

// Проверим базовые настройки
echo "PHP Version: " . PHP_VERSION . "\n";
echo "Current dir: " . __DIR__ . "\n";
echo "\n";

// 1. Проверяем config.php
echo "=== Проверка config.php ===\n";
try {
    if (file_exists('includes/config.php')) {
        require_once 'includes/config.php';
        echo "✓ config.php подключен успешно\n";
        echo "DB_HOST: " . (defined('DB_HOST') ? DB_HOST : 'NOT_DEFINED') . "\n";
        echo "DB_NAME: " . (defined('DB_NAME') ? DB_NAME : 'NOT_DEFINED') . "\n";
    } else {
        echo "✗ includes/config.php не существует\n";
        echo "Путь: " . __DIR__ . '/includes/config.php' . "\n";
    }
} catch (Exception $e) {
    echo "✗ Ошибка в config.php: " . $e->getMessage() . "\n";
}
echo "\n";

// 2. Проверяем db.php
echo "=== Проверка db.php ===\n";
try {
    if (file_exists('includes/db.php')) {
        require_once 'includes/db.php';
        echo "✓ db.php подключен успешно\n";
        
        // Проверяем подключение к БД
        if (isset($pdo) && $pdo instanceof PDO) {
            echo "✓ PDO объект создан\n";
            // Простой запрос для проверки
            $stmt = $pdo->query("SELECT 1 as test");
            $result = $stmt->fetch();
            echo "✓ Запрос к БД выполнен: " . ($result['test'] ?? 'error') . "\n";
        } else {
            echo "✗ PDO объект не создан\n";
        }
    } else {
        echo "✗ includes/db.php не существует\n";
    }
} catch (Exception $e) {
    echo "✗ Ошибка в db.php: " . $e->getMessage() . "\n";
}
echo "\n";

// 3. Проверяем auth.php БЕЗ создания временного файла
echo "=== Проверка auth.php ===\n";
try {
    if (file_exists('includes/auth.php')) {
        // Просто проверяем синтаксис файла
        $authContent = file_get_contents('includes/auth.php');
        
        // Проверяем, есть ли в файле вывод до <?php
        if (strpos($authContent, '<?php') !== 0) {
            echo "✗ В файле есть вывод перед <?php\n";
            $first100 = substr($authContent, 0, 100);
            echo "Начало файла: " . htmlspecialchars($first100) . "\n";
        } else {
            echo "✓ Файл начинается с <?php\n";
        }
        
        // Проверяем наличие BOM
        if (substr($authContent, 0, 3) === "\xEF\xBB\xBF") {
            echo "✗ Файл содержит BOM\n";
        } else {
            echo "✓ Файл не содержит BOM\n";
        }
        
        // Проверяем пути require_once
        if (strpos($authContent, "require_once __DIR__ . '/db.php'") !== false) {
            echo "✓ Используется правильный путь с __DIR__\n";
        } elseif (strpos($authContent, "require_once 'db.php'") !== false) {
            echo "⚠ Используется относительный путь (может быть проблемой)\n";
        }
        
        echo "✓ auth.php прошел базовую проверку\n";
        
    } else {
        echo "✗ includes/auth.php не существует\n";
    }
} catch (Exception $e) {
    echo "✗ Ошибка при проверке auth.php: " . $e->getMessage() . "\n";
}
echo "\n";

// 4. Проверяем functions.php
echo "=== Проверка functions.php ===\n";
try {
    if (file_exists('includes/functions.php')) {
        // Проверяем начало файла
        $funcContent = file_get_contents('includes/functions.php');
        
        if (strpos($funcContent, '<?php') !== 0) {
            echo "✗ В файле есть вывод перед <?php\n";
            $first100 = substr($funcContent, 0, 100);
            echo "Начало файла: " . htmlspecialchars($first100) . "\n";
        } else {
            echo "✓ Файл начинается с <?php\n";
        }
        
        if (substr($funcContent, 0, 3) === "\xEF\xBB\xBF") {
            echo "✗ Файл содержит BOM\n";
        } else {
            echo "✓ Файл не содержит BOM\n";
        }
        
        require_once 'includes/functions.php';
        echo "✓ functions.php подключен успешно\n";
        
    } else {
        echo "✗ includes/functions.php не существует\n";
    }
} catch (Exception $e) {
    echo "✗ Ошибка в functions.php: " . $e->getMessage() . "\n";
}
echo "\n";

// 5. Проверяем реальное подключение всех файлов вместе
echo "=== Проверка совместного подключения ===\n";
ob_start();

try {
    require_once 'includes/config.php';
    require_once 'includes/db.php';
    require_once 'includes/auth.php';
    require_once 'includes/functions.php';
    
    $output = ob_get_clean();
    
    if (!empty($output)) {
        echo "✗ Обнаружен нежелательный вывод:\n";
        echo htmlspecialchars($output) . "\n";
    } else {
        echo "✓ Лишнего вывода нет\n";
    }
    
    echo "✓ Все файлы подключены успешно\n";
    
} catch (Exception $e) {
    ob_clean();
    echo "✗ Ошибка при совместном подключении: " . $e->getMessage() . "\n";
}

echo "\n=== Диагностика завершена ===\n";
echo "</pre>";