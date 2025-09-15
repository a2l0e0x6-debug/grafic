<?php
$pageTitle = "Главная панель";
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/functions.php';

// Проверяем права доступа - только админы могут редактировать
$isAdmin = ($_SESSION['user']['role'] === 'admin');

// Обработка параметров месяца
$currentMonth = $_GET['month'] ?? date('Y-m');
$prevMonth = date('Y-m', strtotime($currentMonth . ' -1 month'));
$nextMonth = date('Y-m', strtotime($currentMonth . ' +1 month'));

// Проверяем чтобы не уйти в будущее
if (strtotime($nextMonth) > strtotime(date('Y-m'))) {
    $nextMonth = date('Y-m');
}

// Получаем данные для выбранного месяца
$startDate = date('Y-m-01', strtotime($currentMonth));
$endDate = date('Y-m-t', strtotime($currentMonth));
$daysInMonth = date('t', strtotime($currentMonth));
$monthName = date('F Y', strtotime($currentMonth));

// Места работы по умолчанию
$workPlaces = [
    'lenina_wb' => 'Ленина WB',
    'lenina_ozon' => 'Ленина Ozon', 
    'marksa' => 'Маркса',
    'shmidta' => 'Шмидта',
    'ispatova' => 'Исполатова',
    'other' => 'Другое'
];

// Цвета для мест работы по умолчанию
$workPlaceColors = [
    'lenina_wb' => '#e3f2fd',
    'lenina_ozon' => '#fff3e0',
    'marksa' => '#e8f5e9',
    'shmidta' => '#f3e5f5',
    'ispatova' => '#ffebee',
    'other' => '#f5f5f5',
    'vacation' => '#fff8e1',
    'sick' => '#ffebee',
    'weekend' => '#f3e5f5'
];

// Загрузка настроек легенды из базы данных
try {
    $stmt = $pdo->prepare("SELECT setting_value FROM settings WHERE setting_key = 'legend_settings'");
    $stmt->execute();
    $settings = $stmt->fetch();
    
    if ($settings && !empty($settings['setting_value'])) {
        $legendSettings = json_decode($settings['setting_value'], true);
        
        if ($legendSettings && is_array($legendSettings)) {
            // Загружаем места работы
            if (!empty($legendSettings['work_place_names']) && is_array($legendSettings['work_place_names'])) {
                $workPlaces = array_merge($workPlaces, $legendSettings['work_place_names']);
            }
            if (!empty($legendSettings['work_place_colors']) && is_array($legendSettings['work_place_colors'])) {
                $workPlaceColors = array_merge($workPlaceColors, $legendSettings['work_place_colors']);
            }
            
            // Загружаем системные статусы
            if (!empty($legendSettings['system_status_colors']) && is_array($legendSettings['system_status_colors'])) {
                $workPlaceColors = array_merge($workPlaceColors, $legendSettings['system_status_colors']);
            }
        }
    }
} catch (Exception $e) {
    error_log("Ошибка загрузки настроек легенды: " . $e->getMessage());
}

// Получаем статистику из базы данных
try {
    // 1. Общее количество сотрудников
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM employees");
    $totalEmployees = $stmt->fetch()['total'];

    // 2. Сотрудники на работе сегодня
    $stmt = $pdo->query("SELECT COUNT(*) as working FROM employees WHERE status = 'working'");
    $workingToday = $stmt->fetch()['working'];

    // 3. Сотрудники в отпуске
    $stmt = $pdo->query("SELECT COUNT(*) as vacation FROM employees WHERE status = 'vacation'");
    $onVacation = $stmt->fetch()['vacation'];

    // 4. Получаем всех сотрудников
    $stmt = $pdo->query("SELECT id, full_name, fired_date FROM employees ORDER BY fired_date");
    $employees = $stmt->fetchAll();
    
    // Фильтр для уволенных сотрудников
    $showDismissed = isset($_GET['show_dismissed']) && $_GET['show_dismissed'] == 1;
    if (!$showDismissed) {
        $employees = array_filter($employees, function($employee) {
            return empty($employee['fired_date']) || $employee['fired_date'] > date('Y-m-d');
        });
    }

    // 5. Получаем данные для графика смен для выбранного месяца
    $stmt = $pdo->prepare("
        SELECT id, employee_id, date, hours_worked, status, work_place 
        FROM time_records_dashboard 
        WHERE date BETWEEN ? AND ?
        ORDER BY employee_id, date, id
    ");
    $stmt->execute([$startDate, $endDate]);
    $dashboardRecords = $stmt->fetchAll();

    // Группируем записи по сотрудникам и датам (все записи для каждой даты)
    $dashboardData = [];
    foreach ($dashboardRecords as $record) {
        $dashboardData[$record['employee_id']][$record['date']][] = $record;
    }

    // 6. Получаем данные из time_records для сравнения
    $comparisonData = [];
    $stmt = $pdo->prepare("
        SELECT employee_id, date, hours_worked, status, work_place 
        FROM time_records 
        WHERE date BETWEEN ? AND ?
        ORDER BY employee_id, date, id
    ");
    $stmt->execute([$startDate, $endDate]);
    $comparisonRecords = $stmt->fetchAll();

    foreach ($comparisonRecords as $record) {
        $comparisonData[$record['employee_id']][$record['date']][] = $record;
    }

} catch (PDOException $e) {
    $error = "Ошибка загрузки данных: " . $e->getMessage();
}

// Вспомогательные функции для нормализации данных
function normStatus($s) {
    if (!isset($s) || $s === null) return '';
    $s = mb_strtolower(trim((string)$s), 'UTF-8');
    // трактуем 'work' как отсутствие статуса (рабочий день)
    if ($s === 'work') $s = '';
    return $s;
}

function normPlace($p) {
    if (!isset($p) || $p === null) return '';
    return mb_strtolower(trim((string)$p), 'UTF-8');
}

function normHours($h) {
    if (!isset($h) || $h === null || $h === '') return 0.0;
    return (float)$h;
}

// Функция для сравнения одиночных записей
function compareSingleRecord($a, $b) {
    // Защита от неинициализированных переменных
    if (!isset($a)) $a = null;
    if (!isset($b)) $b = null;

    // Оба пустые
    if (!$a && !$b) return 'match';
    // Один есть, другого нет
    if (!$a || !$b) return 'mismatch';

    // Нормализация статусов
    $statusA = normStatus($a['status'] ?? '');
    $statusB = normStatus($b['status'] ?? '');

    // Есть системные статусы — сравниваем только их
    if ($statusA !== '' || $statusB !== '') {
        return $statusA === $statusB ? 'match' : 'mismatch';
    }

    // Оба — рабочие дни: сравниваем часы и место
    $hoursA = normHours($a['hours_worked'] ?? ($a['hours'] ?? 0));
    $hoursB = normHours($b['hours_worked'] ?? ($b['hours'] ?? 0));
    $placeA = normPlace($a['work_place'] ?? '');
    $placeB = normPlace($b['work_place'] ?? '');

    $hoursTolerance = 0.1; // 6 минут
    $hoursMatch = abs($hoursA - $hoursB) <= $hoursTolerance;
    $placeMatch = $placeA === $placeB;

    return ($hoursMatch && $placeMatch) ? 'match' : 'mismatch';
}

// Функция для сравнения массивов записей
function compareRecords($dashboardRecords, $comparisonRecords) {
    // Если это не массивы, преобразуем в массивы
    if (!is_array($dashboardRecords)) $dashboardRecords = $dashboardRecords ? [$dashboardRecords] : [];
    if (!is_array($comparisonRecords)) $comparisonRecords = $comparisonRecords ? [$comparisonRecords] : [];
    
    // Если количество записей разное - несоответствие
    if (count($dashboardRecords) !== count($comparisonRecords)) {
        return 'mismatch';
    }
    
    // Если обе пустые - соответствие
    if (count($dashboardRecords) === 0 && count($comparisonRecords) === 0) {
        return 'match';
    }
    
    // Сортируем записи для сравнения (по месту работы, затем по часам)
    usort($dashboardRecords, function($a, $b) {
        $placeCompare = ($a['work_place'] ?? '') <=> ($b['work_place'] ?? '');
        if ($placeCompare !== 0) return $placeCompare;
        return ($a['hours_worked'] ?? 0) <=> ($b['hours_worked'] ?? 0);
    });
    
    usort($comparisonRecords, function($a, $b) {
        $placeCompare = ($a['work_place'] ?? '') <=> ($b['work_place'] ?? '');
        if ($placeCompare !== 0) return $placeCompare;
        return ($a['hours_worked'] ?? 0) <=> ($b['hours_worked'] ?? 0);
    });
    
    // Сравниваем каждую пару записей
    for ($i = 0; $i < count($dashboardRecords); $i++) {
        $result = compareSingleRecord($dashboardRecords[$i], $comparisonRecords[$i]);
        if ($result !== 'match') {
            return 'mismatch';
        }
    }
    
    return 'match';
}

// Функция для описания записи
function getRecordDescription($records) {
    if (!is_array($records)) {
        $records = $records ? [$records] : [];
    }
    
    if (empty($records)) {
        return 'Нет данных';
    }
    
    $descriptions = [];
    $totalHours = 0;
    
    foreach ($records as $record) {
        if (!empty($record['status'])) {
            switch($record['status']) {
                case 'vacation': $descriptions[] = 'Отпуск'; break;
                case 'sick': $descriptions[] = 'Больничный'; break;
                case 'weekend': $descriptions[] = 'Выходной'; break;
                default: $descriptions[] = $record['status'];
            }
        } else {
            $hours = round($record['hours_worked'] ?? 0, 1);
            $totalHours += $hours;
            global $workPlaces;
            $place = $workPlaces[$record['work_place']] ?? $record['work_place'] ?? 'Не указано';
            $descriptions[] = "{$hours}ч ({$place})";
        }
    }
    
    if (count($descriptions) > 1) {
        return "Несколько мест: " . implode(', ', $descriptions);
    }
    
    return $descriptions[0] ?? 'Нет данных';
}

// Функция для создания градиента из нескольких цветов
function createGradient($colors) {
    if (count($colors) === 1) {
        return $colors[0];
    }
    
    $gradient = 'linear-gradient(135deg, ';
    $colorStops = [];
    $step = 100 / (count($colors) - 1);
    
    foreach ($colors as $index => $color) {
        $position = $index * $step;
        $colorStops[] = "{$color} {$position}%";
    }
    
    $gradient .= implode(', ', $colorStops) . ')';
    return $gradient;
}

// Обработка формы редактирования (только для админов)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_dashboard_day']) && $isAdmin) {
    $recordId = (int)($_POST['record_id'] ?? 0);
    $employeeId = (int)($_POST['employee_id'] ?? 0);
    $date = $_POST['date'] ?? '';
    $hours = $_POST['hours'] ?? '';
    $status = $_POST['status'] ?? '';
    $workPlace = $_POST['work_place'] ?? '';
    $additionalWork = isset($_POST['additional_work']) ? (int)$_POST['additional_work'] : 0;
    
    try {
        // Начинаем транзакцию
        $pdo->beginTransaction();
        
        // Проверяем, есть ли уже записи за эту дату
        $checkStmt = $pdo->prepare("SELECT id, status, work_place, hours_worked FROM time_records_dashboard WHERE employee_id = ? AND date = ? ORDER BY id");
        $checkStmt->execute([$employeeId, $date]);
        $existingRecords = $checkStmt->fetchAll();
        
        if ($status === 'work') {
            // РАБОЧИЙ ДЕНЬ
            if (!empty($existingRecords)) {
                // Если есть существующие записи, проверяем их тип
                $hasStatusRecord = !empty($existingRecords[0]['status']);
                
                if ($hasStatusRecord) {
                    // Если первая запись - статус (отпуск/больничный), удаляем все и создаем рабочие
                    $pdo->prepare("DELETE FROM time_records_dashboard WHERE employee_id = ? AND date = ?")
                        ->execute([$employeeId, $date]);
                    
                    // Создаем основную запись
                    $stmt = $pdo->prepare("INSERT INTO time_records_dashboard (employee_id, date, hours_worked, status, work_place) VALUES (?, ?, ?, NULL, ?)");
                    $stmt->execute([$employeeId, $date, $hours, $workPlace]);
                    
                    // Дополнительное место работы
                    if ($additionalWork && !empty($_POST['additional_work_place']) && !empty($_POST['additional_hours'])) {
                        $additionalWorkPlace = $_POST['additional_work_place'];
                        $additionalHours = $_POST['additional_hours'];
                        $stmt->execute([$employeeId, $date, $additionalHours, $additionalWorkPlace]);
                    }
                } else {
                    // Если это рабочие записи, обновляем существующие
                    if (count($existingRecords) >= 1) {
                        // Обновляем первую запись
                        $stmt = $pdo->prepare("UPDATE time_records_dashboard SET hours_worked = ?, work_place = ? WHERE id = ?");
                        $stmt->execute([$hours, $workPlace, $existingRecords[0]['id']]);
                        
                        // Дополнительное место работы
                        if ($additionalWork && !empty($_POST['additional_work_place']) && !empty($_POST['additional_hours'])) {
                            $additionalWorkPlace = $_POST['additional_work_place'];
                            $additionalHours = $_POST['additional_hours'];
                            
                            if (count($existingRecords) >= 2) {
                                // Обновляем вторую запись
                                $stmt->execute([$additionalHours, $additionalWorkPlace, $existingRecords[1]['id']]);
                                
                                // Удаляем лишние записи (если больше 2)
                                if (count($existingRecords) > 2) {
                                    $extraIds = array_slice(array_column($existingRecords, 'id'), 2);
                                    $placeholders = implode(',', array_fill(0, count($extraIds), '?'));
                                    $pdo->prepare("DELETE FROM time_records_dashboard WHERE id IN ($placeholders)")->execute($extraIds);
                                }
                            } else {
                                // Создаем вторую запись
                                $stmt = $pdo->prepare("INSERT INTO time_records_dashboard (employee_id, date, hours_worked, status, work_place) VALUES (?, ?, ?, NULL, ?)");
                                $stmt->execute([$employeeId, $date, $additionalHours, $additionalWorkPlace]);
                            }
                        } else {
                            // Удаляем дополнительные записи, если не нужно доп. место
                            if (count($existingRecords) > 1) {
                                $extraIds = array_slice(array_column($existingRecords, 'id'), 1);
                                $placeholders = implode(',', array_fill(0, count($extraIds), '?'));
                                $pdo->prepare("DELETE FROM time_records_dashboard WHERE id IN ($placeholders)")->execute($extraIds);
                            }
                        }
                    }
                }
            } else {
                // Нет существующих записей - создаем новые
                $stmt = $pdo->prepare("INSERT INTO time_records_dashboard (employee_id, date, hours_worked, status, work_place) VALUES (?, ?, ?, NULL, ?)");
                $stmt->execute([$employeeId, $date, $hours, $workPlace]);
                
                if ($additionalWork && !empty($_POST['additional_work_place']) && !empty($_POST['additional_hours'])) {
                    $additionalWorkPlace = $_POST['additional_work_place'];
                    $additionalHours = $_POST['additional_hours'];
                    $stmt->execute([$employeeId, $date, $additionalHours, $additionalWorkPlace]);
                }
            }
        } else {
            // СТАТУС (отпуск/больничный/выходной)
            if (!empty($existingRecords)) {
                // Проверяем тип существующих записей
                $hasStatusRecord = !empty($existingRecords[0]['status']);
                
                if ($hasStatusRecord) {
                    // Если уже есть запись статуса, обновляем первую
                    $stmt = $pdo->prepare("UPDATE time_records_dashboard SET status = ?, hours_worked = NULL, work_place = NULL WHERE id = ?");
                    $stmt->execute([$status, $existingRecords[0]['id']]);
                    
                    // Удаляем остальные записи
                    if (count($existingRecords) > 1) {
                        $extraIds = array_slice(array_column($existingRecords, 'id'), 1);
                        $placeholders = implode(',', array_fill(0, count($extraIds), '?'));
                        $pdo->prepare("DELETE FROM time_records_dashboard WHERE id IN ($placeholders)")->execute($extraIds);
                    }
                } else {
                    // Если это рабочие записи, удаляем все и создаем статус
                    $pdo->prepare("DELETE FROM time_records_dashboard WHERE employee_id = ? AND date = ?")
                        ->execute([$employeeId, $date]);
                    
                    $stmt = $pdo->prepare("INSERT INTO time_records_dashboard (employee_id, date, hours_worked, status, work_place) VALUES (?, ?, NULL, ?, NULL)");
                    $stmt->execute([$employeeId, $date, $status]);
                }
            } else {
                // Нет записей - создаем статус
                $stmt = $pdo->prepare("INSERT INTO time_records_dashboard (employee_id, date, hours_worked, status, work_place) VALUES (?, ?, NULL, ?, NULL)");
                $stmt->execute([$employeeId, $date, $status]);
            }
        }
        
        $pdo->commit();
        $success = "Запись сохранена";
        
        // Обновляем страницу с сохранением месяца
        header("Location: dashboard.php?month=" . $currentMonth);
        exit;
        
    } catch (Exception $e) {
        $pdo->rollBack();
        $error = "Ошибка при сохранении: " . $e->getMessage();
    }
}

// Обработка удаления (только для админов)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_dashboard_day']) && $isAdmin) {
    $recordId = (int)($_POST['record_id'] ?? 0);
    
    try {
        $stmt = $pdo->prepare("DELETE FROM time_records_dashboard WHERE id = ?");
        $stmt->execute([$recordId]);
        $success = "Запись удалена";
        
        // Обновляем страницу с сохранением месяца
        header("Location: dashboard.php?month=" . $currentMonth);
        exit;
        
    } catch (PDOException $e) {
        $error = "Ошибка при удалении: " . $e->getMessage();
    }
}

// Проверяем, запрошено ли частичное обновление
$isPartialRequest = isset($_GET['partial']) && $_GET['partial'] == 1;

if ($isPartialRequest) {
    ob_start();
    ?>
    <div class="monthly-table-container">
        <table class="monthly-table">
            <thead>
                <tr>
                    <th>Сотрудник</th>
                    <?php for ($day = 1; $day <= $daysInMonth; $day++): 
                        $currentDate = date('Y-m-', strtotime($currentMonth)) . str_pad($day, 2, '0', STR_PAD_LEFT);
                        $isWeekend = in_array(date('N', strtotime($currentDate)), [6, 7]);
                        $isToday = $currentDate === date('Y-m-d');
                    ?>
                        <th class="<?= $isWeekend ? 'weekend' : '' ?> <?= $isToday ? 'today' : '' ?>">
                            <?= $day ?><br>
                            <small><?= date('D', strtotime($currentDate)) ?></small>
                            <?php if ($isToday): ?>
                                <div class="today-indicator"></div>
                            <?php endif; ?>
                        </th>
                    <?php endfor; ?>
                    <th>Итого</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($employees as $employee): 
                    $totalHours = 0;
                    $workDays = 0;
                ?>
                    <tr>
                        <td class="employee-name-cell">
                            <div class="employee-info">
                                <div class="employee-avatar">
                                    <?= getInitials($employee['full_name']) ?>
                                </div>
                                <div class="employee-name">
                                    <?= htmlspecialchars($employee['full_name']) ?>
                                </div>
                            </div>
                        </td>
                        
                        <?php for ($day = 1; $day <= $daysInMonth; $day++): 
                            $currentDate = date('Y-m-', strtotime($currentMonth)) . str_pad($day, 2, '0', STR_PAD_LEFT);
                            $records = $dashboardData[$employee['id']][$currentDate] ?? [];
                            $comparisonRecords = $comparisonData[$employee['id']][$currentDate] ?? [];
                            
                            $comparisonResult = compareRecords($records, $comparisonRecords);
                            $borderStyle = '';
                            
                            if ($comparisonResult === 'match') {
                                $borderStyle = 'border-bottom: 2px solid #28a745;';
                            } elseif ($comparisonResult === 'mismatch') {
                                $borderStyle = 'border-bottom: 2px solid #dc3545;';
                            }
                            
                            $hasRecord = !empty($records);
                            $recordId = $hasRecord ? ($records[0]['id'] ?? 0) : 0;
                            
                            $displayValue = '-';
                            $cellStyle = '';
                            $tooltip = 'Нет данных';
                            $cellClass = $isAdmin ? 'day-cell editable-day' : 'day-cell';
                            
                            if ($hasRecord) {
                                $firstRecord = $records[0];
                                if (!empty($firstRecord['status'])) {
                                    switch($firstRecord['status']) {
                                        case 'vacation': 
                                            $displayValue = 'О';
                                            $cellStyle = 'background-color: ' . ($workPlaceColors['vacation'] ?? '#fff8e1');
                                            $tooltip = 'Отпуск';
                                            break;
                                        case 'sick': 
                                            $displayValue = 'Б';
                                            $cellStyle = 'background-color: ' . ($workPlaceColors['sick'] ?? '#ffebee');
                                            $tooltip = 'Больничный';
                                            break;
                                        case 'weekend': 
                                            $displayValue = 'В';
                                            $cellStyle = 'background-color: ' . ($workPlaceColors['weekend'] ?? '#f3e5f5');
                                            $tooltip = 'Выходной';
                                            break;
                                        default: 
                                            $displayValue = $firstRecord['status'];
                                            $tooltip = $firstRecord['status'];
                                    }
                                } else {
                                    // Для рабочих дней считаем общее количество часов
                                    foreach ($records as $record) {
                                        if (empty($record['status'])) {
                                            $totalHours += $record['hours_worked'] ?? 0;
                                        }
                                    }
                                    $workDays++;
                                    $displayValue = round($totalHours, 1);
                                    
                                    // Создаем градиент если несколько мест работы
                                    $gradientColors = [];
                                    foreach ($records as $record) {
                                        if (empty($record['status'])) {
                                            $workPlaceKey = $record['work_place'] ?? 'other';
                                            $color = $workPlaceColors[$workPlaceKey] ?? $workPlaceColors['other'];
                                            $gradientColors[] = $color;
                                        }
                                    }
                                    
                                    if (count($gradientColors) > 1) {
                                        $cellStyle = 'background: ' . createGradient($gradientColors) . ';';
                                    } else if (!empty($gradientColors)) {
                                        $cellStyle = 'background-color: ' . $gradientColors[0] . ';';
                                    } else {
                                        $cellStyle = 'background-color: #f5f5f5;';
                                    }
                                    
                                    $tooltip = getRecordDescription($records);
                                }
                            }
                            ?>
                            <td>
                                <div class="<?= $cellClass ?>" 
                                     data-id="<?= $recordId ?>"
                                     data-employee-id="<?= $employee['id'] ?>"
                                     data-date="<?= $currentDate ?>"
                                     data-hours="<?= $hasRecord && empty($records[0]['status']) ? $records[0]['hours_worked'] : '' ?>"
                                     data-status="<?= $hasRecord ? ($records[0]['status'] ?? '') : '' ?>"
                                     data-work-place="<?= $hasRecord && empty($records[0]['status']) ? ($records[0]['work_place'] ?? '') : '' ?>"
                                     data-comparison="<?= $comparisonResult ?>"
                                     style="<?= $cellStyle ?> <?= $borderStyle ?>"
                                     title="<?= htmlspecialchars($tooltip) ?>">
                                    <?= $displayValue ?>
                                    <?php if ($isAdmin): ?>
                                        <div class="cell-tooltip"><?= htmlspecialchars($tooltip) ?></div>
                                    <?php endif; ?>
                                </div>
                            </td>
                        <?php endfor; ?>
                        
                        <td class="total-cell">
                            <strong><?= round($totalHours, 1) ?>ч</strong>
                            <small><?= $workDays ?> дн.</small>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php
    $content = ob_get_clean();
    echo $content;
    exit;
}
?>

<div class="dashboard-content">
    <?php if (isset($error)): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    
    <?php if (isset($success)): ?>
        <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

<!-- Модальное окно редактирования дня -->
<div id="editDashboardDayModal" class="modal" style="display: none;">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Редактирование дня <span id="editDashboardDayDate"></span></h5>
                <button type="button" class="close" onclick="dashboard.closeModal()">&times;</button>
            </div>
            <form method="POST" id="editDashboardDayForm">
                <input type="hidden" name="record_id" id="editDashboardDayId">
                <input type="hidden" name="employee_id" id="editDashboardEmployeeId">
                <input type="hidden" name="date" id="editDashboardDayDateField">
                <input type="hidden" name="update_dashboard_day" value="1">
                
                <div class="modal-body">
                    <div class="form-group">
                        <label>Тип дня:</label>
                        <div class="day-type-selector">
                            <label class="day-type-option">
                                <input type="radio" name="status" value="work" checked> 
                                <span class="day-type-label">Рабочий день</span>
                            </label>
                            <label class="day-type-option">
                                <input type="radio" name="status" value="vacation"> 
                                <span class="day-type-label">Отпуск (О)</span>
                            </label>
                            <label class="day-type-option">
                                <input type="radio" name="status" value="sick"> 
                                <span class="day-type-label">Больничный (Б)</span>
                            </label>
                            <label class="day-type-option">
                                <input type="radio" name="status" value="weekend"> 
                                <span class="day-type-label">Выходной (В)</span>
                            </label>
                        </div>
                    </div>
                    
                    <div class="form-group" id="dashboardWorkDetailsGroup">
                        <div class="form-group">
                            <label for="editDashboardWorkPlace">Место работы:</label>
                            <select id="editDashboardWorkPlace" name="work_place" class="form-control">
                                <?php foreach ($workPlaces as $key => $place): ?>
                                    <option value="<?= htmlspecialchars($key) ?>"><?= htmlspecialchars($place) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="editDashboardDayHours">Отработано часов:</label>
                            <input type="number" step="0.1" min="0" max="24" id="editDashboardDayHours" name="hours" class="form-control" placeholder="8.0">
                        </div>
                        
                        <div class="form-group">
                            <label>
                                <input type="checkbox" id="additionalWorkCheckbox" name="additional_work" value="1">
                                Добавить еще одно место работы
                            </label>
                        </div>
                        
                        <div id="additionalWorkGroup" style="display: none; margin-top: 15px; padding: 15px; background-color: #f9f9f9; border-radius: 5px;">
                            <div class="form-group">
                                <label for="additionalWorkPlace">Дополнительное место работы:</label>
                                <select id="additionalWorkPlace" name="additional_work_place" class="form-control">
                                    <?php foreach ($workPlaces as $key => $place): ?>
                                        <option value="<?= htmlspecialchars($key) ?>"><?= htmlspecialchars($place) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label for="additionalHours">Отработано часов (дополнительно):</label>
                                <input type="number" step="0.1" min="0" max="24" id="additionalHours" name="additional_hours" class="form-control">
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="dashboard.closeModal()">Отмена</button>
                    <button type="submit" class="btn btn-primary">Сохранить</button>
                    <button type="button" class="btn btn-danger" id="deleteDashboardDayBtn" style="display: none;">Удалить</button>
                </div>
            </form>
        </div>
    </div>
</div>

    <!-- ГРАФИК РАБОЧИХ СМЕН С ПОЛЬЗОВАТЕЛЯМИ -->
    <div class="time-tracking-card">
        <div class="card-header">
            <div class="month-navigation">
                <h2>График рабочих смен на  <select id="monthSelect" >
                    <?php for ($i = 0; $i < 12; $i++): 
                        $monthValue = date('Y-m', strtotime("-$i months"));
                        $monthLabel = date('F Y', strtotime($monthValue));
                        $selected = $monthValue === $currentMonth ? 'selected' : '';
                    ?>
                        <option value="<?= $monthValue ?>" <?= $selected ?>><?= $monthLabel ?></option>
                    <?php endfor; ?>
                </select> </h2>
                <?php if ($isAdmin): ?>
                    <button id="drag-mode-toggle" class="btn btn-sm btn-info">
                        <i class="fas fa-hand-paper"></i> Режим перетаскивания
                    </button>
                    
                    <!-- Чекбокс для показа уволенных -->
                    <div class="form-check" style="margin-left: 15px;">
                        <input type="checkbox" class="form-check-input" id="showDismissed" 
                               <?= $showDismissed ? 'checked' : '' ?>>
                        <label class="form-check-label" for="showDismissed">Показать уволенных</label>
                    </div>
                <?php endif; ?>     
            </div>
            
            <?php if ($isAdmin): ?>
                <p class="help-text">Режим администратора: нажмите на любую ячейку для редактирования</p>
            <?php else: ?>
                <p class="help-text">Просмотр графика</p>
            <?php endif; ?>
        </div>

        <div class="monthly-table-container">
            <table class="monthly-table">
                <thead>
                    <tr>
                        <th>Сотрудник</th>
                        <?php for ($day = 1; $day <= $daysInMonth; $day++): 
                            $currentDate = date('Y-m-', strtotime($currentMonth)) . str_pad($day, 2, '0', STR_PAD_LEFT);
                            $isWeekend = in_array(date('N', strtotime($currentDate)), [6, 7]);
                            $isToday = $currentDate === date('Y-m-d');
                        ?>
                            <th class="<?= $isWeekend ? 'weekend' : '' ?> <?= $isToday ? 'today' : '' ?>">
                                <?= $day ?><br>
                                <small><?= date('D', strtotime($currentDate)) ?></small>
                                <?php if ($isToday): ?>
                                    <div class="today-indicator"></div>
                                <?php endif; ?>
                            </th>
                        <?php endfor; ?>
                        <th>Итого</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($employees as $employee): 
                        $totalHours = 0;
                        $workDays = 0;
                    ?>
                        <tr class="<?= !empty($employee['fired_date']) && $employee['fired_date'] <= date('Y-m-d') ? 'dismissed-employee' : '' ?>">
                            <td class="employee-name-cell">
                                <div class="employee-info">
                                    <div class="employee-avatar" style="<?= !empty($employee['fired_date']) && $employee['fired_date'] <= date('Y-m-d') ? 'opacity: 0.6;' : '' ?>">
                                        <?= getInitials($employee['full_name']) ?>
                                    </div>
                                    <div class="employee-name" style="<?= !empty($employee['fired_date']) && $employee['fired_date'] <= date('Y-m-d') ? 'text-decoration: line-through; color: #999;' : '' ?>">
                                        <?= htmlspecialchars($employee['full_name']) ?>
                                        <?php if (!empty($employee['fired_date']) && $employee['fired_date'] <= date('Y-m-d')): ?>
                                            <small style="color: #dc3545;">(уволен <?= date('d.m.Y', strtotime($employee['fired_date'])) ?>)</small>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </td>
                            
                            <?php for ($day = 1; $day <= $daysInMonth; $day++): 
                                $currentDate = date('Y-m-', strtotime($currentMonth)) . str_pad($day, 2, '0', STR_PAD_LEFT);
                                $records = $dashboardData[$employee['id']][$currentDate] ?? [];
                                $comparisonRecords = $comparisonData[$employee['id']][$currentDate] ?? [];
                                
                                $comparisonResult = compareRecords($records, $comparisonRecords);
                                $borderStyle = '';
                                
                                if ($comparisonResult === 'match') {
                                    $borderStyle = 'border-bottom: 2px solid #28a745;';
                                } elseif ($comparisonResult === 'mismatch') {
                                    $borderStyle = 'border-bottom: 2px solid #dc3545;';
                                }
                                
                                $hasRecord = !empty($records);
                                $recordId = $hasRecord ? ($records[0]['id'] ?? 0) : 0;
                                
                                $displayValue = '-';
                                $cellStyle = '';
                                $tooltip = 'Нет данных';
                                $cellClass = $isAdmin ? 'day-cell editable-day' : 'day-cell';
                                
                                if ($hasRecord) {
                                    $firstRecord = $records[0];
                                    if (!empty($firstRecord['status'])) {
                                        switch($firstRecord['status']) {
                                            case 'vacation': 
                                                $displayValue = 'О';
                                                $cellStyle = 'background-color: ' . ($workPlaceColors['vacation'] ?? '#fff8e1');
                                                $tooltip = 'Отпуск';
                                                break;
                                            case 'sick': 
                                                $displayValue = 'Б';
                                                $cellStyle = 'background-color: ' . ($workPlaceColors['sick'] ?? '#ffebee');
                                                $tooltip = 'Больничный';
                                                break;
                                            case 'weekend': 
                                                $displayValue = 'В';
                                                $cellStyle = 'background-color: ' . ($workPlaceColors['weekend'] ?? '#f3e5f5');
                                                $tooltip = 'Выходной';
                                                break;
                                            default: 
                                                $displayValue = $firstRecord['status'];
                                                $tooltip = $firstRecord['status'];
                                        }
                                    } else {
                                        // Для рабочих дней считаем общее количество часов
                                        $dayHours = 0;
                                        foreach ($records as $record) {
                                            if (empty($record['status'])) {
                                                $dayHours += $record['hours_worked'] ?? 0;
                                            }
                                        }
                                        $totalHours += $dayHours;
                                        $workDays++;
                                        $displayValue = round($dayHours, 1);
                                        
                                        // Создаем градиент если несколько мест работы
                                        $gradientColors = [];
                                        foreach ($records as $record) {
                                            if (empty($record['status'])) {
                                                $workPlaceKey = $record['work_place'] ?? 'other';
                                                $color = $workPlaceColors[$workPlaceKey] ?? $workPlaceColors['other'];
                                                $gradientColors[] = $color;
                                            }
                                        }
                                        
                                        if (count($gradientColors) > 1) {
                                            $cellStyle = 'background: ' . createGradient($gradientColors) . ';';
                                        } else if (!empty($gradientColors)) {
                                            $cellStyle = 'background-color: ' . $gradientColors[0] . ';';
                                        } else {
                                            $cellStyle = 'background-color: #f5f5f5;';
                                        }
                                        
                                        $tooltip = getRecordDescription($records);
                                    }
                                }
                                ?>
                                <td>
                                    <div class="<?= $cellClass ?>" 
                                         data-id="<?= $recordId ?>"
                                         data-employee-id="<?= $employee['id'] ?>"
                                         data-date="<?= $currentDate ?>"
                                         data-hours="<?= $hasRecord && empty($records[0]['status']) ? $records[0]['hours_worked'] : '' ?>"
                                         data-status="<?= $hasRecord ? ($records[0]['status'] ?? '') : '' ?>"
                                         data-work-place="<?= $hasRecord && empty($records[0]['status']) ? ($records[0]['work_place'] ?? '') : '' ?>"
                                         data-comparison="<?= $comparisonResult ?>"
                                         style="<?= $cellStyle ?> <?= $borderStyle ?>"
                                         title="<?= htmlspecialchars($tooltip) ?>">
                                        <?= $displayValue ?>
                                        <?php if ($isAdmin): ?>
                                            <div class="cell-tooltip"><?= htmlspecialchars($tooltip) ?></div>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            <?php endfor; ?>
                            
                            <td class="total-cell">
                                <strong><?= round($totalHours, 1) ?>ч</strong>
                                <small><?= $workDays ?> дн.</small>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    
    <!-- БЛОК ЛЕГЕНДЫ С РЕДАКТИРОВАНИЕМ -->
    <div class="time-tracking-card">
        <div class="card-header">
            <h2>Легенда системы</h2>
            <?php if ($isAdmin): ?>
                <button class="btn btn-sm btn-primary" onclick="dashboard.toggleLegendEdit()">
                    <i class="fas fa-edit"></i> Редактировать
                </button>
            <?php endif; ?>
        </div>
        
        <div id="legend-view">
            <div class="color-legend">
                <h4>Места работы:</h4>
                <div class="legend-grid">
                    <?php foreach ($workPlaces as $key => $place): ?>
                        <div class="legend-item" data-key="<?= htmlspecialchars($key) ?>">
                            <span class="color-box" style="background-color: <?= htmlspecialchars($workPlaceColors[$key] ?? '#f5f5f5') ?>"></span>
                            <span class="legend-text"><?= htmlspecialchars($place) ?></span>
                            <span class="legend-key">(<?= htmlspecialchars($key) ?>)</span>
                        </div>
                    <?php endforeach; ?>
                </div>
                
                <h4>Системные статусы:</h4>
                <div class="legend-grid">
                    <?php foreach (['vacation', 'sick', 'weekend'] as $statusKey): ?>
                        <div class="legend-item" data-key="<?= htmlspecialchars($statusKey) ?>">
                            <span class="color-box" style="background-color: <?= htmlspecialchars($workPlaceColors[$statusKey] ?? '#f5f5f5') ?>"></span>
                            <span class="legend-text">
                                <?php
                                $statusText = '';
                                if ($statusKey === 'vacation') {
                                    $statusText = 'Отпуск (О)';
                                } elseif ($statusKey === 'sick') {
                                    $statusText = 'Больничный (Б)';
                                } elseif ($statusKey === 'weekend') {
                                    $statusText = 'Выходной (В)';
                                } else {
                                    $statusText = $statusKey;
                                }
                                echo htmlspecialchars($statusText);
                                ?>
                            </span>
                            <span class="legend-key">(<?= htmlspecialchars($statusKey) ?>)</span>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
        
        <?php if ($isAdmin): ?>
            <div id="legend-edit" style="display: none;">
                <form id="legend-edit-form">
                    <div class="legend-section">
                        <h4>Места работы:</h4>
                        <div class="legend-edit-container" id="work-places-container">
                            <?php foreach ($workPlaces as $key => $place): ?>
                                <div class="legend-edit-item" data-key="<?= htmlspecialchars($key) ?>">
                                    <input type="color" name="colors[<?= htmlspecialchars($key) ?>]" 
                                           value="<?= htmlspecialchars($workPlaceColors[$key] ?? '#f5f5f5') ?>" 
                                           class="color-picker">
                                    <input type="text" name="names[<?= htmlspecialchars($key) ?>]" 
                                           value="<?= htmlspecialchars($place) ?>" 
                                           class="form-control" 
                                           placeholder="Название места" required>
                                    <input type="text" name="keys[<?= htmlspecialchars($key) ?>]" 
                                           value="<?= htmlspecialchars($key) ?>" 
                                           class="form-control key-input" 
                                           placeholder="Ключ" required>
                                    <button type="button" class="btn btn-danger btn-sm" 
                                            onclick="dashboard.removeLegendItem(this)" title="Удалить">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <button type="button" class="btn btn-success btn-sm" 
                                onclick="dashboard.addNewLegendItem('work-places-container')">
                            <i class="fas fa-plus"></i> Добавить место работы
                        </button>
                    </div>
                    
                    <div class="legend-section">
                        <h4>Системные статусы:</h4>
                        <div class="legend-edit-container" id="statuses-container">
                            <?php foreach (['vacation', 'sick', 'weekend'] as $statusKey): ?>
                                <div class="legend-edit-item system-item" data-key="<?= htmlspecialchars($statusKey) ?>">
                                    <input type="color" name="colors[<?= htmlspecialchars($statusKey) ?>]" 
                                           value="<?= htmlspecialchars($workPlaceColors[$statusKey] ?? '#f5f5f5') ?>" 
                                           class="color-picker">
                                    <input type="text" name="names[<?= htmlspecialchars($statusKey) ?>]" 
                                           value="<?php
                                          $statusName = '';
                                          if ($statusKey === 'vacation') {
                                              $statusName = 'Отпуск';
                                          } elseif ($statusKey === 'sick') {
                                              $statusName = 'Больничный';
                                          } elseif ($statusKey === 'weekend') {
                                              $statusName = 'Выходной';
                                          } else {
                                              $statusName = $statusKey;
                                          }
                                          echo htmlspecialchars($statusName);
                                           ?>" 
                                           class="form-control" 
                                           placeholder="Название статуса" required>
                                    <input type="text" name="keys[<?= htmlspecialchars($statusKey) ?>]" 
                                           value="<?= htmlspecialchars($statusKey) ?>" 
                                           class="form-control key-input" 
                                           placeholder="Ключ" required
                                           disabled>
                                    <span class="system-badge">Системный</span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    
                    <div class="form-actions mt-3">
                        <button type="submit" class="btn btn-primary btn-sm">
                            <i class="fas fa-save"></i> Сохранить
                        </button>
                        <button type="button" class="btn btn-secondary btn-sm" 
                                onclick="dashboard.cancelEdit()">
                            Отмена
                        </button>
                    </div>
                </form>
            </div>
        <?php endif; ?>
    </div>

    <!-- СТАТИСТИКА -->
    <div class="stats-grid">
        <div class="stat-card bg-purple">
            <div class="stat-icon">
                <i class="fas fa-users"></i>
            </div>
            <div class="stat-info">
                <h3>Всего сотрудников</h3>
                <p><?= $totalEmployees ?></p>
            </div>
        </div>

        <div class="stat-card bg-green">
            <div class="stat-icon">
                <i class="fas fa-user-check"></i>
            </div>
            <div class="stat-info">
                <h3>На работе сегодня</h3>
                <p><?= $workingToday ?></p>
            </div>
        </div>

        <div class="stat-card bg-blue">
            <div class="stat-icon">
                <i class="fas fa-umbrella-beach"></i>
            </div>
            <div class="stat-info">
                <h3>В отпуске</h3>
                <p><?= $onVacation ?></p>
            </div>
        </div>

        <div class="stat-card bg-orange">
            <div class="stat-icon">
                <i class="fas fa-clock"></i>
            </div>
            <div class="stat-info">
                <h3>Часы за неделю</h3>
                <p>120/160 ч.</p>
            </div>
        </div>
    </div>
</div>

<!-- Контейнер для Drag & Drop элементов -->
<div id="drag-container" style="display: none; position: fixed; top: 100px; right: 20px; background: white; padding: 15px; border-radius: 10px; box-shadow: 0 5px 25px rgba(0,0,0,0.15); z-index: 10000; min-width: 20px;">
</div>

<div id="drag-help" style="display: none; position: fixed; bottom: 20px; right: 20px; background: white; padding: 10px; border-radius: 5px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); z-index: 10001;">
    <div style="font-size: 12px; color: #666;">
        <strong>Перетаскивание между ячейками:</strong><br>
        • Просто перетащите - перемещение<br>
        • Ctrl + перетащите - копирование<br>
        • Escape - отмена
    </div>
</div>

<?php if ($isAdmin): ?>
    <form method="POST" id="deleteDashboardDayForm" style="display: none;">
        <input type="hidden" name="record_id" id="deleteDashboardDayId">
        <input type="hidden" name="delete_dashboard_day" value="1">
    </form>

    <script>
        // Обработка уволенных
        document.getElementById('showDismissed').addEventListener('change', function() {
            const url = new URL(window.location.href);
            if (this.checked) {
                url.searchParams.set('show_dismissed', '1');
            } else {
                url.searchParams.delete('show_dismissed');
            }
            window.location.href = url.toString();
        });   
        
        // Добавим функции для работы с модальным окном в объект dashboard
        dashboard.toggleWorkDetails = function() {
            const isWorkDay = document.querySelector('#editDashboardDayModal input[name="status"]:checked').value === 'work';
            const workDetailsGroup = document.getElementById('dashboardWorkDetailsGroup');
            if (workDetailsGroup) {
                workDetailsGroup.style.display = isWorkDay ? 'block' : 'none';
            }
        };

        dashboard.toggleAdditionalWork = function() {
            const additionalWorkCheckbox = document.getElementById('additionalWorkCheckbox');
            const additionalWorkGroup = document.getElementById('additionalWorkGroup');
            
            if (additionalWorkCheckbox && additionalWorkGroup) {
                additionalWorkGroup.style.display = additionalWorkCheckbox.checked ? 'block' : 'none';
            }
        };

        dashboard.closeModal = function() {
            const modal = document.getElementById('editDashboardDayModal');
            if (modal) {
                modal.style.display = 'none';
            }
        };

        // Инициализация при загрузке
        document.addEventListener('DOMContentLoaded', function() {
            // Обработчики для радиокнопок
            const statusRadios = document.querySelectorAll('#editDashboardDayModal input[name="status"]');
            statusRadios.forEach(radio => {
                radio.addEventListener('change', function() {
                    dashboard.toggleWorkDetails();
                    dashboard.toggleAdditionalWork();
                });
            });
            
            // Обработчик для чекбокса дополнительного места работы
            const additionalWorkCheckbox = document.getElementById('additionalWorkCheckbox');
            if (additionalWorkCheckbox) {
                additionalWorkCheckbox.addEventListener('change', function() {
                    dashboard.toggleAdditionalWork();
                });
            }
            
            // Обработчик для кнопки удаления
            const deleteBtn = document.getElementById('deleteDashboardDayBtn');
            if (deleteBtn) {
                deleteBtn.addEventListener('click', function() {
                    if (confirm('Вы уверены, что хотите удалить эту запись?')) {
                        document.getElementById('deleteDashboardDayForm').submit();
                    }
                });
            }
            
            // Закрытие по клику вне модального окна
            const modal = document.getElementById('editDashboardDayModal');
            if (modal) {
                modal.addEventListener('click', function(e) {
                    if (e.target === modal) {
                        dashboard.closeModal();
                    }
                });
            }
            
            // Закрытие по ESC
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') {
                    dashboard.closeModal();
                }
            });
        });
        
        window.currentMonth = '<?= $currentMonth ?>';
        window.dashboardEmployees = {
            <?php foreach ($employees as $employee): ?>
                <?= $employee['id'] ?>: '<?= addslashes($employee['full_name'] ?? 'Неизвестный') ?>',
            <?php endforeach; ?>
        };
        window.workPlaceColors = <?= json_encode($workPlaceColors) ?>;
        window.workPlaces = <?= json_encode($workPlaces) ?>;
   
   //временный код 
   
// Debug код
document.addEventListener('DOMContentLoaded', function() {
    console.log('=== DASHBOARD DEBUG ===');
    
    // Проверяем модальное окно
    const modal = document.getElementById('editDashboardDayModal');
    console.log('Модальное окно найдено:', !!modal);
    
    // Проверяем ячейки
    const editableCells = document.querySelectorAll('.editable-day');
    console.log('Редактируемые ячейки:', editableCells.length);
    
    // Проверяем загрузку dashboard.js
    console.log('Dashboard объект доступен:', typeof dashboard !== 'undefined');
    
    if (typeof dashboard !== 'undefined') {
        console.log('Dashboard функции доступны');
    } else {
        console.error('Dashboard.js не загружен!');
    }
    
    // Добавляем простой обработчик для теста
    editableCells.forEach((cell, index) => {
        cell.addEventListener('click', function() {
            console.log('Клик по ячейке', index, this.dataset);
            
            // Прямое открытие модального окна
            if (modal) {
                modal.style.display = 'block';
                console.log('Модальное окно открыто вручную');
            }
        });
    });
    
    // Проверяем наличие всех необходимых элементов
    const requiredElements = [
        'editDashboardDayId',
        'editDashboardEmployeeId', 
        'editDashboardDayDateField',
        'editDashboardDayDate',
        'editDashboardWorkPlace',
        'editDashboardDayHours',
        'additionalWorkCheckbox',
        'additionalWorkPlace', 
        'additionalHours',
        'deleteDashboardDayBtn'
    ];
    
    requiredElements.forEach(id => {
        const el = document.getElementById(id);
        console.log(`Элемент ${id}:`, el ? 'найден' : 'НЕ НАЙДЕН');
    });
});

   
   
   
   
    </script>
    
    <style>
        /* Стили для модального окна */
        .modal {
            display: none;
            position: fixed;
            z-index: 10000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(3px);
        }

        .modal-dialog {
            position: relative;
            margin: 5% auto;
            width: 90%;
            max-width: 500px;
            animation: modalFadeIn 0.3s ease;
        }

        @keyframes modalFadeIn {
            from {
                opacity: 0;
                transform: translateY(-50px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .modal-content {
            background-color: #fff;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            overflow: hidden;
        }

        .modal-header {
            padding: 20px;
            border-bottom: 1px solid #eee;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .modal-header h5 {
            margin: 0;
            font-size: 1.2rem;
        }

        .close {
            color: white;
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
            background: none;
            border: none;
            opacity: 0.8;
            transition: opacity 0.3s;
        }

        .close:hover {
            opacity: 1;
        }

        .modal-body {
            padding: 25px;
        }

        .modal-footer {
            padding: 20px;
            border-top: 1px solid #eee;
            display: flex;
            justify-content: flex-end;
            gap: 12px;
        }

        /* Стили для выбора типа дня */
        .day-type-selector {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            margin-bottom: 20px;
        }

        .day-type-option {
            display: flex;
            align-items: center;
            padding: 12px;
            border: 2px solid #e9ecef;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
            background: #f8f9fa;
        }

        .day-type-option:hover {
            border-color: #6632a8;
            background: #f0f0ff;
        }

        .day-type-option input[type="radio"]:checked + .day-type-label {
            color: #6632a8;
            font-weight: 600;
        }

        .day-type-option input[type="radio"]:checked {
            border-color: #6632a8;
        }

        .day-type-label {
            margin-left: 8px;
            font-weight: 500;
        }

        /* Формы */
        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #2c3e50;
        }

        .form-control {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e9ecef;
            border-radius: 8px;
            font-size: 16px;
            transition: border-color 0.3s;
        }

        .form-control:focus {
            border-color: #6632a8;
            outline: none;
            box-shadow: 0 0 0 3px rgba(102, 50, 168, 0.1);
        }

        .form-control-static {
            padding: 10px 0;
            font-weight: 500;
            color: #2c3e50;
            font-size: 16px;
        }

        /* Стили для дополнительного места работы */
        #additionalWorkGroup {
            border: 1px solid #e9ecef;
            border-radius: 6px;
            background-color: #f8f9fa;
            transition: all 0.3s ease;
        }

        #additionalWorkGroup .form-group {
            margin-bottom: 15px;
        }

        #additionalWorkGroup .form-group:last-child {
            margin-bottom: 0;
        }

        /* Кнопки */
        .btn {
            padding: 12px 24px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 500;
            font-size: 14px;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-primary {
            background: linear-gradient(135deg, #6632a8 0%, #8e44ad 100%);
            color: white;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #5a2c95 0%, #7d3c98 100%);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(102, 50, 168, 0.3);
        }

        .btn-secondary {
            background: #6c757d;
            color: white;
        }

        .btn-secondary:hover {
            background: #5a6268;
            transform: translateY(-2px);
        }

        .btn-danger {
            background: linear-gradient(135deg, #e74c3c 0%, #c0392b 100%);
            color: white;
        }

        .btn-danger:hover {
            background: linear-gradient(135deg, #c0392b 0%, #a93226 100%);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(231, 76, 60, 0.3);
        }

        /* Адаптивность */
        @media (max-width: 768px) {
            .modal-dialog {
                margin: 10% auto;
                width: 95%;
            }
            
            .day-type-selector {
                grid-template-columns: 1fr;
            }
            
            .modal-footer {
                flex-direction: column;
            }
            
            .btn {
                width: 100%;
                justify-content: center;
            }
        }
    </style>

    <script src="../assets/js/dashboard.js"></script>
    <style src="../assets/css/dashboard.css"></style>
<?php endif; ?>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>