<?php
require_once '../includes/auth.php';
require_once '../includes/db.php';
require_once '../includes/functions.php';

if (!isLoggedIn()) {
    header('Location: ../login.php');
    exit;
}

// Текущий пользователь
$currentUser = $_SESSION['user'];
$isAdmin = ($currentUser['role'] === 'admin');

// Обработка формы фильтров
$filterWorkPlace = $_GET['work_place'] ?? '';
$filterMonth = $_GET['month'] ?? date('Y-m');

// Генерируем список последних 6 месяцев
$months = [];
for ($i = 0; $i < 6; $i++) {
    $date = date('Y-m', strtotime("-$i months"));
    $months[$date] = date('F Y', strtotime($date . '-01'));
}

// Получение данных для отчетов
$reports = [];
$workPlaces = [];
$pointsStats = [];

try {
    // Получаем список рабочих мест из time_records_dashboard
    $stmt = $pdo->query("SELECT DISTINCT work_place FROM time_records_dashboard WHERE work_place IS NOT NULL AND work_place != ''");
    $workPlaces = $stmt->fetchAll(PDO::FETCH_COLUMN);

    // Формируем SQL запрос для отчетов по часам из time_records_dashboard
    $sql = "SELECT 
                e.full_name as name, 
                trd.work_place,
                SUM(trd.hours_worked) as total_hours,
                COUNT(trd.id) as work_shifts
            FROM time_records_dashboard trd
            JOIN employees e ON trd.employee_id = e.id
            WHERE DATE_FORMAT(trd.date, '%Y-%m') = :month
                AND trd.work_place IS NOT NULL
                AND trd.hours_worked > 0";
    
    if (!empty($filterWorkPlace)) {
        $sql .= " AND trd.work_place = :work_place";
    }
    
    $sql .= " GROUP BY e.id, trd.work_place
              ORDER BY trd.work_place, e.full_name";
    
    $stmt = $pdo->prepare($sql);
    $params = [':month' => $filterMonth];
    
    if (!empty($filterWorkPlace)) {
        $params[':work_place'] = $filterWorkPlace;
    }
    
    $stmt->execute($params);
    $reports = $stmt->fetchAll();

    // ДЕБАГ: Проверим, есть ли записи в time_records_dashboard за выбранный месяц
    $debugSql = "SELECT COUNT(*) as count FROM time_records_dashboard WHERE DATE_FORMAT(date, '%Y-%m') = :month AND work_place IS NOT NULL AND hours_worked > 0";
    $debugStmt = $pdo->prepare($debugSql);
    $debugStmt->execute([':month' => $filterMonth]);
    $debugResult = $debugStmt->fetch();
    
    echo "<!-- DEBUG: Записей в time_records_dashboard за $filterMonth: " . $debugResult['count'] . " -->";

    // Получаем статистику по баллам по каждому рабочему месту из time_records_dashboard
    $pointsSql = "SELECT 
                    trd.work_place,
                    COALESCE(wpp.points_per_hour, 0) as points_per_hour,
                    SUM(trd.hours_worked) as total_hours,
                    SUM(trd.hours_worked * COALESCE(wpp.points_per_hour, 0)) as total_points,
                    COUNT(DISTINCT trd.employee_id) as employees_count,
                    COUNT(trd.id) as work_shifts
                FROM time_records_dashboard trd
                JOIN employees e ON trd.employee_id = e.id
                LEFT JOIN work_place_points wpp ON trd.work_place = wpp.work_place_key 
                    AND wpp.effective_month <= :effective_month_end
                    AND (wpp.effective_month = (
                        SELECT MAX(wpp2.effective_month) 
                        FROM work_place_points wpp2 
                        WHERE wpp2.work_place_key = trd.work_place 
                        AND wpp2.effective_month <= :effective_month_end
                    ))
                WHERE DATE_FORMAT(trd.date, '%Y-%m') = :month
                    AND trd.work_place IS NOT NULL
                    AND trd.hours_worked > 0";
    
    if (!empty($filterWorkPlace)) {
        $pointsSql .= " AND trd.work_place = :work_place";
    }
    
    $pointsSql .= " GROUP BY trd.work_place, wpp.points_per_hour
                   ORDER BY total_points DESC";

    $stmt = $pdo->prepare($pointsSql);
    $pointsParams = [
        ':month' => $filterMonth,
        ':effective_month_end' => $filterMonth . '-31'
    ];
    
    if (!empty($filterWorkPlace)) {
        $pointsParams[':work_place'] = $filterWorkPlace;
    }
    
    $stmt->execute($pointsParams);
    $pointsStats = $stmt->fetchAll();

    // ДЕБАГ: Выведем полученные данные
    echo "<!-- DEBUG: pointsStats count: " . count($pointsStats) . " -->";
    foreach ($pointsStats as $stat) {
        echo "<!-- DEBUG: " . $stat['work_place'] . " - hours: " . $stat['total_hours'] . ", shifts: " . $stat['work_shifts'] . " -->";
    }

} catch (PDOException $e) {
    $error = "Ошибка при получении данных: " . $e->getMessage();
    echo "<!-- DEBUG ERROR: " . $e->getMessage() . " -->";
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Отчеты - Учет рабочего времени</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
</head>
<body>
    <div class="container">
        <?php include '../includes/header.php'; ?>
        
        <main>
            <h1>Отчеты по рабочему времени</h1>
            
            <!-- Фильтры -->
            <div class="report-filters">
                <form method="get">
                    <div class="filter-row">
                        <div class="filter-group">
                            <label for="work_place">Пункт (Место работы):</label>
                            <select id="work_place" name="work_place">
                                <option value="">Все пункты</option>
                                <?php foreach ($workPlaces as $wp): ?>
                                    <?php if (!empty($wp)): ?>
                                        <option value="<?= htmlspecialchars($wp) ?>" 
                                            <?= ($wp === $filterWorkPlace) ? 'selected' : '' ?>>
                                            <?= htmlspecialchars(getWorkPlaceName($wp)) ?>
                                        </option>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="filter-group">
                            <label for="month">Месяц:</label>
                            <select id="month" name="month">
                                <?php foreach ($months as $value => $label): ?>
                                    <option value="<?= htmlspecialchars($value) ?>" 
                                        <?= ($value === $filterMonth) ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($label) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <button type="submit" class="btn">Применить</button>
                    </div>
                </form>
            </div>
            
            <!-- Статистика по баллам -->
            <div class="points-statistics">
                <h2>Статистика по баллам за <?= date('F Y', strtotime($filterMonth . '-01')) ?></h2>
                
                <?php if (!empty($error)): ?>
                    <div class="alert error"><?= $error ?></div>
                <?php elseif (empty($pointsStats)): ?>
                    <div class="alert info">
                        Нет данных по баллам для отображения за выбранный период.
                        <?php if ($debugResult['count'] > 0): ?>
                            <br>Записей найдено: <?= $debugResult['count'] ?>, но нет данных по рабочим местам.
                        <?php endif; ?>
                    </div>
                <?php else: ?>
                    <table>
                        <thead>
                            <tr>
                                <th>Пункт (Место работы)</th>
                                <th>Баллов в час</th>
                                <th>Отработано часов</th>
                                <th>Всего баллов</th>
                                <th>Кол-во сотрудников</th>
                                <th>Рабочих смен</th>
                                <th>Среднее в смену</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $totalHours = 0;
                            $totalPoints = 0;
                            $totalWorkShifts = 0;
                            $totalEmployees = 0;
                            ?>
                            <?php foreach ($pointsStats as $stat): ?>
                                <?php 
                                $totalHours += $stat['total_hours'];
                                $totalPoints += $stat['total_points'];
                                $totalWorkShifts += $stat['work_shifts'];
                                $totalEmployees += $stat['employees_count'];
                                $avgPerShift = $stat['work_shifts'] > 0 ? $stat['total_points'] / $stat['work_shifts'] : 0;
                                ?>
                                <tr>
                                    <td><?= htmlspecialchars(getWorkPlaceName($stat['work_place'])) ?></td>
                                    <td><?= $stat['points_per_hour'] ?></td>
                                    <td><?= round($stat['total_hours'], 2) ?></td>
                                    <td><strong><?= round($stat['total_points']) ?></strong></td>
                                    <td><?= $stat['employees_count'] ?></td>
                                    <td><?= $stat['work_shifts'] ?></td>
                                    <td><?= round($avgPerShift, 2) ?></td>
                                </tr>
                            <?php endforeach; ?>
                            <!-- Итоговая строка -->
                            <tr class="total-row">
                                <td><strong>Итого:</strong></td>
                                <td>-</td>
                                <td><strong><?= round($totalHours, 2) ?></strong></td>
                                <td><strong><?= round($totalPoints) ?></strong></td>
                                <td><strong><?= $totalEmployees ?></strong></td>
                                <td><strong><?= $totalWorkShifts ?></strong></td>
                                <td><strong><?= $totalWorkShifts > 0 ? round($totalPoints / $totalWorkShifts, 2) : 0 ?></strong></td>
                            </tr>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
            
            <!-- Результаты по сотрудникам -->
            <div class="report-results">
                <h2>Отчет по сотрудникам</h2>
                
                <?php if (!empty($error)): ?>
                    <div class="alert error"><?= $error ?></div>
                <?php elseif (empty($reports)): ?>
                    <div class="alert info">Нет данных для отображения</div>
                <?php else: ?>
                    <table>
                        <thead>
                            <tr>
                                <th>Сотрудник</th>
                                <th>Пункт (Место работы)</th>
                                <th>Отработано часов</th>
                                <th>Рабочих смен</th>
                                <th>Среднее в смену</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($reports as $report): ?>
                                <tr>
                                    <td><?= htmlspecialchars($report['name']) ?></td>
                                    <td><?= htmlspecialchars(getWorkPlaceName($report['work_place'])) ?></td>
                                    <td><?= round($report['total_hours'], 2) ?></td>
                                    <td><?= $report['work_shifts'] ?></td>
                                    <td>
                                        <?= $report['work_shifts'] > 0 
                                            ? round($report['total_hours'] / $report['work_shifts'], 2) 
                                            : 0 ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        </main>
    </div>

    <style>
        .points-statistics {
            margin-bottom: 2rem;
            padding: 1rem;
            background: #f9f9f9;
            border-radius: 8px;
        }
        
        .points-statistics h2 {
            margin-top: 0;
            color: #333;
        }
        
        .total-row {
            background-color: #e8f5e8;
            font-weight: bold;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 1rem;
        }
        
        th, td {
            padding: 0.75rem;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        
        th {
            background-color: #f2f2f2;
            font-weight: bold;
        }
        
        .alert {
            padding: 1rem;
            margin: 1rem 0;
            border-radius: 4px;
        }
        
        .alert.error {
            background-color: #ffebee;
            color: #c62828;
            border: 1px solid #ef5350;
        }
        
        .alert.info {
            background-color: #e3f2fd;
            color: #1565c0;
            border: 1px solid #42a5f5;
        }
    </style>
</body>
</html>