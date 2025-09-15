<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

if (!isLoggedIn()) {
    header('Location: ../login.php');
    exit;
}

$currentUser = $_SESSION['user'];
$userInitials = getInitials($currentUser['full_name'] ?? $currentUser['username'] ?? '');
$currentPage = basename($_SERVER['PHP_SELF']);
$isAdmin = $currentUser['role'] === 'admin';

// Проверяем состояние боковой панели из cookie
$sidebarCollapsed = isset($_COOKIE['sidebar_collapsed']) && $_COOKIE['sidebar_collapsed'] === 'true';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle ?? 'Учет рабочего времени') ?> | WB Time</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="<?= $sidebarCollapsed ? 'sidebar-collapsed' : '' ?>">
    <div class="app-container">
        <!-- Боковая панель -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <div class="logo">
                    <i class="fas fa-clock"></i>
                    <span class="logo-text">WB Time</span>
                </div>
                <button class="sidebar-toggle" title="Свернуть/развернуть панель">
                    <i class="fas fa-chevron-left"></i>
                </button>
            </div>
            
            <div class="user-profile">
                <div class="user-avatar"><?= $userInitials ?></div>
                <div class="user-info">
                    <div class="user-name"><?= htmlspecialchars($currentUser['full_name'] ?? $currentUser['username']) ?></div>
                    <div class="user-role"><?= htmlspecialchars(ucfirst($currentUser['role'])) ?></div>
                </div>
            </div>
            
            <nav class="sidebar-nav">
                <ul>
                    <li class="<?= $currentPage === 'dashboard.php' ? 'active' : '' ?>">
                        <a href="dashboard.php">
                            <i class="fas fa-home"></i>
                            <span class="nav-text">Главная</span>
                        </a>
                    </li>
                    <li class="<?= $currentPage === 'time-tracking.php' ? 'active' : '' ?>">
                        <a href="time-tracking.php">
                            <i class="fas fa-user-clock"></i>
                            <span class="nav-text">Мое время</span>
                        </a>
                    </li>
                    
                    <?php if ($isAdmin): ?>
                    <li class="<?= $currentPage === 'legend-points-manager.php' ? 'active' : '' ?>">
                        <a href="legend-points-manager.php">
                            <i class="fas fa-palette"></i>
                            <span class="nav-text">Легенда и баллы</span>
                        </a>
                    </li>
                    <?php endif; ?>
                    
                    <?php if ($isAdmin): ?>
                    <li class="<?= $currentPage === 'employees.php' ? 'active' : '' ?>">
                        <a href="employees.php">
                            <i class="fas fa-users"></i>
                            <span class="nav-text">Сотрудники</span>
                        </a>
                    </li>
                    <?php endif; ?>
                    
                    <li class="<?= $currentPage === 'reports.php' ? 'active' : '' ?>">
                        <a href="reports.php">
                            <i class="fas fa-chart-bar"></i>
                            <span class="nav-text">Отчеты</span>
                        </a>
                    </li>
                </ul>
            </nav>
            
            <div class="sidebar-footer">
                <a href="../includes/auth.php?logout" class="logout-btn">
                    <i class="fas fa-sign-out-alt"></i>
                    <span class="nav-text">Выйти</span>
                </a>
            </div>
        </aside>

        <!-- Основное содержимое -->
        <main class="main-content">
            <header class="main-header">
                <button class="sidebar-toggle-mobile" title="Меню">
                    <i class="fas fa-bars"></i>
                </button>
                <span><?= htmlspecialchars($pageTitle ?? 'Учет рабочего времени') ?></span>
                
                <div class="header-actions">
                    <button class="theme-toggle">
                        <i class="fas fa-moon light-icon"></i>
                        <i class="fas fa-sun dark-icon"></i>
                    </button>
                    <div class="notifications">
                        <i class="fas fa-bell"></i>
                        <span class="badge">3</span>
                    </div>
                </div>
            </header>
            
            <div class="content-wrapper">