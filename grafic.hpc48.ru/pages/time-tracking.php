
<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$pageTitle = "Учет времени";
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/functions.php';

// Функция для создания градиента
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

// Инициализация переменных
$success = '';
$error = '';
$currentRecord = null;
$stats = [];
$records = [];
$months = [];
$allRecords = [];
$selectedEmployeeId = '';
$employees = [];

// Загрузка настроек легенды из базы данных
$workPlaces = [
    'lenina_wb' => 'Ленина WB',
    'lenina_ozon' => 'Ленина Ozon', 
    'marksa' => 'Маркса',
    'shmidta' => 'Шмидта',
    'ispatova' => 'Исполатова',
    'other' => 'Другое'
];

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

// Проверка подключения PDO
if (!isset($pdo)) {
    die("Ошибка подключения к базе данных");
}

// Получаем ID текущего сотрудника
$employeeId = $_SESSION['user']['employee_id'];

if (!$employeeId) {
    die("Ошибка: не найден employee_id");
}

// Загрузка списка сотрудников для администратора
$employees = [];
if (isset($_SESSION['user']['role']) && $_SESSION['user']['role'] === 'admin') {
    try {
        $stmt = $pdo->prepare("SELECT id, full_name, email FROM employees WHERE status = 'working' ORDER BY full_name");
        $stmt->execute();
        $employees = $stmt->fetchAll();
        
    } catch (PDOException $e) {
        error_log("Ошибка загрузки списка сотрудников: " . $e->getMessage());
        $employees = [];
    }
}

// Обработка выбора сотрудника для администратора
if (isset($_SESSION['user']['role']) && $_SESSION['user']['role'] === 'admin') {
    if (isset($_GET['employee_id']) && !empty($_GET['employee_id'])) {
        $selectedEmployeeId = (int)$_GET['employee_id'];
        $stmt = $pdo->prepare("SELECT id FROM employees WHERE id = ? AND status = 'working'");
        $stmt->execute([$selectedEmployeeId]);
        if ($stmt->rowCount() === 0) {
            $selectedEmployeeId = $employeeId;
        }
    } else {
        $selectedEmployeeId = $employeeId;
    }
} else {
    $selectedEmployeeId = $employeeId;
}

// Обработка формы учета времени
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        if (isset($_POST['start_work'])) {
            // Начало рабочего дня с выбором места работы
            $workPlace = $_POST['work_place'] ?? 'lenina_wb';
            $startTime = $_POST['start_time'] ?? date('H:i:s');
            
            $stmt = $pdo->prepare("INSERT INTO time_records (employee_id, date, start_time, work_place) VALUES (?, CURDATE(), ?, ?)");
            $stmt->execute([$employeeId, $startTime, $workPlace]);
            $success = "Рабочий день начат";
        } 
        elseif (isset($_POST['end_work'])) {
            // Окончание рабочего дня
            $endTime = $_POST['end_time'] ?? date('H:i:s');
            
            $stmt = $pdo->prepare("UPDATE time_records SET end_time = ?, hours_worked = TIMESTAMPDIFF(MINUTE, start_time, ?)/60 WHERE employee_id = ? AND date = CURDATE() AND end_time IS NULL");
            $stmt->execute([$endTime, $endTime, $employeeId]);
            $success = "Рабочий день завершен";
        }
        elseif (isset($_POST['update_day'])) {
            // Редактирование дня
            $recordId = (int)$_POST['record_id'];
            $date = $_POST['date'];
            $hours = $_POST['hours'];
            $status = $_POST['status'];
            $workPlace = $_POST['work_place'];
            $additionalWork = isset($_POST['additional_work']) ? (int)$_POST['additional_work'] : 0;
            
            // Определяем employee_id для редактирования
            $editEmployeeId = $employeeId;
            if ($_SESSION['user']['role'] === 'admin' && isset($_POST['edit_employee_id'])) {
                $editEmployeeId = (int)$_POST['edit_employee_id'];
            }
            
            // Начинаем транзакцию
            $pdo->beginTransaction();
            
            try {
                // Проверяем, есть ли уже записи за эту дату
                $checkStmt = $pdo->prepare("SELECT id, status, work_place, hours_worked FROM time_records WHERE employee_id = ? AND date = ? ORDER BY id");
                $checkStmt->execute([$editEmployeeId, $date]);
                $existingRecords = $checkStmt->fetchAll();
                
                if ($status === 'work') {
                    // РАБОЧИЙ ДЕНЬ
                    if (!empty($existingRecords)) {
                        // Если есть существующие записи, проверяем их тип
                        $hasStatusRecord = !empty($existingRecords[0]['status']);
                        
                        if ($hasStatusRecord) {
                            // Если первая запись - статус (отпуск/больничный), удаляем все и создаем рабочие
                            $pdo->prepare("DELETE FROM time_records WHERE employee_id = ? AND date = ?")
                                ->execute([$editEmployeeId, $date]);
                            
                            // Создаем основную запись
                            $stmt = $pdo->prepare("INSERT INTO time_records (employee_id, date, hours_worked, status, work_place) VALUES (?, ?, ?, NULL, ?)");
                            $stmt->execute([$editEmployeeId, $date, $hours, $workPlace]);
                            
                            // Дополнительное место работы
                            if ($additionalWork && !empty($_POST['additional_work_place']) && !empty($_POST['additional_hours'])) {
                                $additionalWorkPlace = $_POST['additional_work_place'];
                                $additionalHours = $_POST['additional_hours'];
                                $stmt->execute([$editEmployeeId, $date, $additionalHours, $additionalWorkPlace]);
                            }
                        } else {
                            // Если это рабочие записи, обновляем существующие
                            if (count($existingRecords) >= 1) {
                                // Обновляем первую запись
                                $stmt = $pdo->prepare("UPDATE time_records SET hours_worked = ?, work_place = ? WHERE id = ?");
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
                                            $pdo->prepare("DELETE FROM time_records WHERE id IN ($placeholders)")->execute($extraIds);
                                        }
                                    } else {
                                        // Создаем вторую запись
                                        $stmt = $pdo->prepare("INSERT INTO time_records (employee_id, date, hours_worked, status, work_place) VALUES (?, ?, ?, NULL, ?)");
                                        $stmt->execute([$editEmployeeId, $date, $additionalHours, $additionalWorkPlace]);
                                    }
                                } else {
                                    // Удаляем дополнительные записи, если не нужно доп. место
                                    if (count($existingRecords) > 1) {
                                        $extraIds = array_slice(array_column($existingRecords, 'id'), 1);
                                        $placeholders = implode(',', array_fill(0, count($extraIds), '?'));
                                        $pdo->prepare("DELETE FROM time_records WHERE id IN ($placeholders)")->execute($extraIds);
                                    }
                                }
                            }
                        }
                    } else {
                        // Нет существующих записей - создаем новые
                        $stmt = $pdo->prepare("INSERT INTO time_records (employee_id, date, hours_worked, status, work_place) VALUES (?, ?, ?, NULL, ?)");
                        $stmt->execute([$editEmployeeId, $date, $hours, $workPlace]);
                        
                        if ($additionalWork && !empty($_POST['additional_work_place']) && !empty($_POST['additional_hours'])) {
                            $additionalWorkPlace = $_POST['additional_work_place'];
                            $additionalHours = $_POST['additional_hours'];
                            $stmt->execute([$editEmployeeId, $date, $additionalHours, $additionalWorkPlace]);
                        }
                    }
                } else {
                    // СТАТУС (отпуск/больничный/выходной)
                    if (!empty($existingRecords)) {
                        // Проверяем тип существующих записей
                        $hasStatusRecord = !empty($existingRecords[0]['status']);
                        
                        if ($hasStatusRecord) {
                            // Если уже есть запись статуса, обновляем первую
                            $stmt = $pdo->prepare("UPDATE time_records SET status = ?, hours_worked = NULL, work_place = NULL WHERE id = ?");
                            $stmt->execute([$status, $existingRecords[0]['id']]);
                            
                            // Удаляем остальные записи
                            if (count($existingRecords) > 1) {
                                $extraIds = array_slice(array_column($existingRecords, 'id'), 1);
                                $placeholders = implode(',', array_fill(0, count($extraIds), '?'));
                                $pdo->prepare("DELETE FROM time_records WHERE id IN ($placeholders)")->execute($extraIds);
                            }
                        } else {
                            // Если это рабочие записи, удаляем все и создаем статус
                            $pdo->prepare("DELETE FROM time_records WHERE employee_id = ? AND date = ?")
                                ->execute([$editEmployeeId, $date]);
                            
                            $stmt = $pdo->prepare("INSERT INTO time_records (employee_id, date, hours_worked, status, work_place) VALUES (?, ?, NULL, ?, NULL)");
                            $stmt->execute([$editEmployeeId, $date, $status]);
                        }
                    } else {
                        // Нет записей - создаем статус
                        $stmt = $pdo->prepare("INSERT INTO time_records (employee_id, date, hours_worked, status, work_place) VALUES (?, ?, NULL, ?, NULL)");
                        $stmt->execute([$editEmployeeId, $date, $status]);
                    }
                }
                
                $pdo->commit();
                $success = "Запись сохранена";
                
            } catch (Exception $e) {
                $pdo->rollBack();
                throw $e;
            }
        }
        elseif (isset($_POST['delete_day'])) {
            // Удаление записи
            $date = $_POST['date'];
            
            $pdo->beginTransaction();
            try {
                if ($_SESSION['user']['role'] === 'admin') {
                    $stmt = $pdo->prepare("DELETE FROM time_records WHERE employee_id = ? AND date = ?");
                    $stmt->execute([$selectedEmployeeId, $date]);
                } else {
                    $stmt = $pdo->prepare("DELETE FROM time_records WHERE employee_id = ? AND date = ?");
                    $stmt->execute([$employeeId, $date]);
                }
                $pdo->commit();
                $success = "Запись удалена";
            } catch (Exception $e) {
                $pdo->rollBack();
                throw $e;
            }
        }
    } catch (PDOException $e) {
        $error = "Ошибка: " . $e->getMessage();
        error_log("Ошибка базы данных: " . $e->getMessage());
    }
}

// Функция для расчета продолжительности
if (!function_exists('calculateDuration')) {
    function calculateDuration($start, $end) {
        try {
            $startObj = new DateTime($start);
            $endObj = new DateTime($end);
            $diff = $startObj->diff($endObj);
            $hours = $diff->h + ($diff->i / 60);
            return round($hours, 2);
        } catch (Exception $e) {
            error_log("Ошибка расчета продолжительности: " . $e->getMessage());
            return 0;
        }
    }
}

// Получаем текущий статус работы
$currentStatus = $pdo->prepare("SELECT * FROM time_records WHERE employee_id = ? AND date = CURDATE() ORDER BY id DESC LIMIT 1");
$currentStatus->execute([$employeeId]);
$currentRecord = $currentStatus->fetch();

// Получаем данные за последние 6 месяцев
for ($i = 0; $i < 6; $i++) {
    $months[] = date('Y-m', strtotime("-$i month"));
}

// Получаем все записи за последние 6 месяцев ДЛЯ ВЫБРАННОГО СОТРУДНИКА
$startDate = date('Y-m-01', strtotime('-5 months'));
$endDate = date('Y-m-t');

$stmt = $pdo->prepare("
    SELECT id, date, hours_worked, status, work_place 
    FROM time_records 
    WHERE employee_id = ? 
    AND date BETWEEN ? AND ?
    ORDER BY date, id
");
$stmt->execute([$selectedEmployeeId, $startDate, $endDate]);
$allRecords = $stmt->fetchAll();

// Группируем записи по дате
$recordsByDate = [];
foreach ($allRecords as $record) {
    $recordsByDate[$record['date']][] = $record;
}

// Получаем статистику за неделю
$weeklyStats = $pdo->prepare("SELECT 
    SUM(hours_worked) as total_hours,
    COUNT(DISTINCT date) as work_days
    FROM time_records 
    WHERE employee_id = ? 
    AND date BETWEEN DATE_SUB(CURDATE(), INTERVAL 7 DAY) AND CURDATE()");
$weeklyStats->execute([$employeeId]);
$stats = $weeklyStats->fetch();

?>

<!-- ... (HTML код остается без изменений, как в предыдущем ответе) -->


<div class="time-tracking-container">
    <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    
    <?php if (!empty($success)): ?>
        <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

    <!-- Таблица рабочих смен по месяцам -->
    <div class="time-tracking-card">
        <h2>График рабочих смен (последние 6 месяцев)</h2>
        
        <!-- Выбор сотрудника для администратора -->
        <?php if (isset($_SESSION['user']['role']) && $_SESSION['user']['role'] === 'admin' && !empty($employees)): ?>
        <div class="employee-selector">
            <form method="GET" class="employee-select-form">
                <div class="form-group">
                    <label for="employee_select">Выберите сотрудника:</label>
                    <select id="employee_select" name="employee_id" class="form-control" onchange="this.form.submit()">
                        <option value="">-- Выберите сотрудника --</option>
                        <?php foreach ($employees as $emp): 
                            $displayName = !empty($emp['full_name']) ? $emp['full_name'] : 'Без имени';
                            $isSelected = $selectedEmployeeId == $emp['id'];
                        ?>
                            <option value="<?= $emp['id'] ?>" <?= $isSelected ? 'selected' : '' ?>>
                                <?= htmlspecialchars($displayName) ?> 
                                <?php if (!empty($emp['email'])): ?>
                                    (<?= htmlspecialchars($emp['email']) ?>)
                                <?php endif; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <?php foreach ($_GET as $key => $value): ?>
                    <?php if ($key !== 'employee_id'): ?>
                        <input type="hidden" name="<?= htmlspecialchars($key) ?>" value="<?= htmlspecialchars($value) ?>">
                    <?php endif; ?>
                <?php endforeach; ?>
            </form>
        </div>
        <?php elseif ($_SESSION['user']['role'] === 'admin' && empty($employees)): ?>
        <div class="alert alert-info">
            Нет доступных сотрудников для отображения
        </div>
        <?php endif; ?>
        
        <p class="help-text">Нажмите на любую ячейку для редактирования. Наведите курсор для подробной информации.</p>
        
 <div class="monthly-table-container">
        <table class="monthly-table">
            <thead>
                <tr>
                    <th>Месяц</th>
                    <?php for ($day = 1; $day <= 31; $day++): ?>
                        <th><?= $day ?></th>
                    <?php endfor; ?>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($months as $month): 
                    $monthName = date('F Y', strtotime($month));
                    $daysInMonth = date('t', strtotime($month));
                ?>
                    <tr>
                        <td class="month-name"><?= $monthName ?></td>
                        <?php for ($day = 1; $day <= 31; $day++): ?>
                            <td>
                                <?php if ($day <= $daysInMonth): 
                                    $currentDate = date('Y-m-d', strtotime($month . '-' . str_pad($day, 2, '0', STR_PAD_LEFT)));
                                    $dateRecords = $recordsByDate[$currentDate] ?? [];
                                    $hasRecord = !empty($dateRecords);
                                    $recordId = $hasRecord ? $dateRecords[0]['id'] : 0;
                                    
                                    $cellClass = 'day-cell editable-day';
                                    $cellStyle = '';
                                    $tooltip = '';
                                    $displayValue = '-';
                                    
                                    if ($hasRecord) {
                                        $hasStatus = !empty($dateRecords[0]['status']);
                                        
                                        if ($hasStatus) {
                                            $status = $dateRecords[0]['status'];
                                            switch($status) {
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
                                                    $displayValue = $status;
                                                    $tooltip = $status;
                                            }
                                        } else {
                                            $totalHours = 0;
                                            $workPlacesInfo = [];
                                            $gradientColors = [];
                                            
                                            foreach ($dateRecords as $record) {
                                                $hours = round($record['hours_worked'], 1);
                                                $totalHours += $hours;
                                                $workPlace = $record['work_place'] ?? 'other';
                                                $placeName = $workPlaces[$workPlace] ?? 'Другое';
                                                $workPlacesInfo[] = $placeName . ' - ' . $hours . 'ч';
                                                
                                                // Собираем цвета для градиента
                                                $color = $workPlaceColors[$workPlace] ?? $workPlaceColors['other'];
                                                $gradientColors[] = $color;
                                            }
                                            
                                            $displayValue = round($totalHours, 1);
                                            
                                            // Создаем градиент если несколько мест работы
                                            if (count($gradientColors) > 1) {
                                                $cellStyle = 'background: ' . createGradient($gradientColors) . ';';
                                            } else {
                                                $cellStyle = 'background-color: ' . $gradientColors[0] . ';';
                                            }
                                            
                                            $tooltip = implode(', ', $workPlacesInfo);
                                            if (count($workPlacesInfo) > 1) {
                                                $tooltip = 'Несколько мест: ' . $tooltip;
                                            }
                                        }
                                    } else {
                                        $tooltip = 'Нет данных';
                                    }
                                    ?>
                                    <div class="<?= $cellClass ?> <?= ($employeeId !== $selectedEmployeeId) ? 'not-editable' : '' ?>" 
                                         data-id="<?= $recordId ?>"
                                         data-date="<?= $currentDate ?>"
                                         data-hours="<?= $hasRecord && !$hasStatus ? $dateRecords[0]['hours_worked'] : '' ?>"
                                         data-status="<?= $hasRecord && $hasStatus ? $dateRecords[0]['status'] : '' ?>"
                                         data-work-place="<?= $hasRecord && !$hasStatus ? $dateRecords[0]['work_place'] : '' ?>"
                                         style="<?= $cellStyle ?>"
                                         title="<?= $tooltip ?>">
                                        <?= $displayValue ?>
                                        <div class="cell-tooltip"><?= $tooltip ?></div>
                                    </div>
                                <?php else: ?>
                                    <div class="day-cell inactive"></div>
                                <?php endif; ?>
                            </td>
                        <?php endfor; ?>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    </div>
    
    <!-- Легенда цветов -->
    <div class="time-tracking-card">
        <h2>Легенда мест работы</h2>
        <div class="color-legend">
            <?php foreach ($workPlaces as $key => $place): ?>
                <div class="legend-item">
                    <span class="color-box" style="background-color: <?= $workPlaceColors[$key] ?? '#f5f5f5' ?>"></span>
                    <span class="legend-text"><?= $place ?></span>
                </div>
            <?php endforeach; ?>
            <div class="legend-item">
                <span class="color-box" style="background-color: <?= $workPlaceColors['vacation'] ?? '#fff8e1' ?>"></span>
                <span class="legend-text">Отпуск (О)</span>
            </div>
            <div class="legend-item">
                <span class="color-box" style="background-color: <?= $workPlaceColors['sick'] ?? '#ffebee' ?>"></span>
                <span class="legend-text">Больничный (Б)</span>
            </div>
            <div class="legend-item">
                <span class="color-box" style="background-color: <?= $workPlaceColors['weekend'] ?? '#f3e5f5' ?>"></span>
                <span class="legend-text">Выходной (В)</span>
            </div>
        </div>
    </div>

    <div class="stats-container">
        <div class="stat-card">
            <h3>Часы за неделю</h3>
            <p class="stat-value"><?= round($stats['total_hours'] ?? 0, 2) ?> ч.</p>
            <p class="stat-meta">из 40 часов</p>
            <div class="progress-bar">
                <div class="progress" style="width: <?= min(100, ($stats['total_hours'] ?? 0)/40*100) ?>%"></div>
            </div>
        </div>
        
        <div class="stat-card">
            <h3>Рабочих дней</h3>
            <p class="stat-value"><?= $stats['work_days'] ?? 0 ?></p>
            <p class="stat-meta">из 5 дней</p>
        </div>
    </div>
</div>

<!-- Модальное окно редактирования дня -->
<div id="editDayModal" class="modal">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Редактирование дня <span id="editDayDate"></span></h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <form method="POST" id="editDayForm">
                <input type="hidden" name="record_id" id="editDayId">
                <input type="hidden" name="date" id="editDayDateField">
                <?php if ($_SESSION['user']['role'] === 'admin'): ?>
                <input type="hidden" name="edit_employee_id" value="<?= $selectedEmployeeId ?>">
                <?php endif; ?>
                <input type="hidden" name="update_day" value="1">
                <div class="modal-body">
                    <div class="form-group">
                        <label>Тип дня:</label>
                        <div class="day-type-selector">
                            <label>
                                <input type="radio" name="status" value="work" checked> Рабочий день
                            </label>
                            <label>
                                <input type="radio" name="status" value="vacation"> Отпуск (О)
                            </label>
                            <label>
                                <input type="radio" name="status" value="sick"> Больничный (Б)
                            </label>
                            <label>
                                <input type="radio" name="status" value="weekend"> Выходной (В)
                            </label>
                        </div>
                    </div>
                    
                    <div class="form-group" id="workDetailsGroup">
                        <div class="form-group">
                            <label for="editWorkPlace">Место работы:</label>
                            <select id="editWorkPlace" name="work_place" class="form-control">
                                <?php foreach ($workPlaces as $key => $place): ?>
                                    <option value="<?= $key ?>"><?= $place ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="form-group" id="hoursInputGroup">
                            <label for="editDayHours">Отработано часов:</label>
                            <input type="number" step="0.1" min="0" max="24" id="editDayHours" name="hours" class="form-control">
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
                                        <option value="<?= $key ?>"><?= $place ?></option>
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
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Отмена</button>
                    <button type="submit" class="btn btn-primary">Сохранить</button>
                    <button type="button" class="btn btn-danger" id="deleteDayBtn">Удалить</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Форма для удаления -->
<form method="POST" id="deleteDayForm" style="display: none;">
    <input type="hidden" name="date" id="deleteDayDate">
    <input type="hidden" name="delete_day" value="1">
</form>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

<script>
    const workPlacesData = <?= json_encode($workPlaces) ?>;
    
    document.addEventListener('DOMContentLoaded', function() {
        const modal = document.getElementById('editDayModal');
        const editButtons = document.querySelectorAll('.editable-day');
        const closeBtn = document.querySelector('#editDayModal .close');
        const statusRadios = document.querySelectorAll('input[name="status"]');
        const workDetailsGroup = document.getElementById('workDetailsGroup');
        const deleteBtn = document.getElementById('deleteDayBtn');
        const deleteForm = document.getElementById('deleteDayForm');
        const deleteDayDate = document.getElementById('deleteDayDate');
        const additionalWorkCheckbox = document.getElementById('additionalWorkCheckbox');
        const additionalWorkGroup = document.getElementById('additionalWorkGroup');
        
        function toggleWorkDetails() {
            const isWorkDay = document.querySelector('input[name="status"]:checked').value === 'work';
            workDetailsGroup.style.display = isWorkDay ? 'block' : 'none';
        }
        
        function toggleAdditionalWork() {
            additionalWorkGroup.style.display = additionalWorkCheckbox.checked ? 'block' : 'none';
        }
        
        statusRadios.forEach(radio => {
            radio.addEventListener('change', toggleWorkDetails);
        });
        
        additionalWorkCheckbox.addEventListener('change', toggleAdditionalWork);
        
        function formatDate(dateString) {
            const date = new Date(dateString);
            const options = { day: 'numeric', month: 'long', year: 'numeric' };
            return date.toLocaleDateString('ru-RU', options);
        }
        
        editButtons.forEach(btn => {
            btn.addEventListener('click', function() {
                const currentEmployeeId = <?= $employeeId ?>;
                const selectedEmployeeId = <?= $selectedEmployeeId ?>;
                
                if (currentEmployeeId !== selectedEmployeeId) {
                    return;
                }
                
                const recordId = this.dataset.id || '0';
                const date = this.dataset.date;
                const hours = this.dataset.hours || '';
                const status = this.dataset.status || '';
                const workPlace = this.dataset.workPlace || 'lenina_wb';
                
                document.getElementById('editDayId').value = recordId;
                document.getElementById('editDayDateField').value = date;
                document.getElementById('editDayDate').textContent = formatDate(date);
                document.getElementById('editWorkPlace').value = workPlace;
                document.getElementById('editDayHours').value = hours;
                deleteDayDate.value = date;
                
                additionalWorkCheckbox.checked = false;
                document.getElementById('additionalWorkPlace').value = 'lenina_wb';
                document.getElementById('additionalHours').value = '';
                toggleAdditionalWork();
                
                if (status) {
                    document.querySelector(`input[name="status"][value="${status}"]`).checked = true;
                } else {
                    document.querySelector('input[name="status"][value="work"]').checked = true;
                }
                
                toggleWorkDetails();
                modal.style.display = 'block';
            });
        });
        
        closeBtn.addEventListener('click', function() {
            modal.style.display = 'none';
        });
        
        window.addEventListener('click', function(event) {
            if (event.target === modal) {
                modal.style.display = 'none';
            }
        });
        
        deleteBtn.addEventListener('click', function() {
            if (confirm('Вы уверены, что хотите удалить запись за этот день?')) {
                deleteForm.submit();
            }
        });
    });
</script>




<style>
.time-tracking-container {
    max-width: 1400px;
    margin: 0 auto;
    padding: 20px;
}

.time-tracking-card {
    background: white;
    border-radius: 10px;
    padding: 20px;
    margin-bottom: 20px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.monthly-table-container {
    overflow-x: auto;
}

.monthly-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 15px;
}

.monthly-table th, .monthly-table td {
    border: 1px solid #ddd;
    padding: 5px;
    text-align: center;
    min-width: 35px;
    height: 35px;
}

.monthly-table th {
    background-color: #f8f9fa;
    font-weight: bold;
}

.month-name {
    font-weight: bold;
    background-color: #f8f9fa;
    min-width: 120px;
}

.day-cell {
    position: relative;
    height: 30px;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    border-radius: 3px;
    transition: all 0.2s;
}

.day-cell:hover {
    transform: scale(1.1);
    z-index: 2;
    box-shadow: 0 0 10px rgba(0,0,0,0.2);
}

.day-cell.inactive {
    background-color: #f8f9fa;
    cursor: default;
}

.day-cell.editable-day.not-editable {
    cursor: not-allowed;
    opacity: 0.7;
}

.day-cell.editable-day.not-editable:hover {
    transform: none;
    box-shadow: none;
}

.cell-tooltip {
    display: none;
    position: absolute;
    bottom: 100%;
    left: 50%;
    transform: translateX(-50%);
    background: #333;
    color: white;
    padding: 5px 10px;
    border-radius: 3px;
    white-space: nowrap;
    z-index: 1000;
    margin-bottom: 5px;
}

.day-cell:hover .cell-tooltip {
    display: block;
}

.color-legend {
    display: flex;
    flex-wrap: wrap;
    gap: 15px;
    margin-top: 15px;
}

.legend-item {
    display: flex;
    align-items: center;
    gap: 8px;
}

.color-box {
    width: 20px;
    height: 20px;
    border-radius: 3px;
    border: 1px solid #ddd;
}

.stats-container {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
    margin-top: 20px;
}

.stat-card {
    background: white;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    text-align: center;
}

.stat-value {
    font-size: 2em;
    font-weight: bold;
    margin: 10px 0;
    color: #007bff;
}

.stat-meta {
    color: #666;
    margin-bottom: 10px;
}

.progress-bar {
    background: #e9ecef;
    border-radius: 10px;
    height: 10px;
    overflow: hidden;
}

.progress {
    background: #007bff;
    height: 100%;
    transition: width 0.3s ease;
}

.help-text {
    color: #666;
    font-size: 0.9em;
    margin-bottom: 15px;
}

/* Исправленное позиционирование модального окна */
.modal {
    display: none;
    position: fixed;
    z-index: 10000;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0,0,0,0.7);
    overflow: auto;
}

.modal-dialog {
    position: relative;
    margin: 50px auto;
    width: 90%;
    max-width: 500px;
    max-height: 90vh;
    overflow-y: auto;
}

.modal-content {
    background-color: white;
    border-radius: 10px;
    box-shadow: 0 5px 25px rgba(0,0,0,0.3);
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

.modal-header {
    padding: 15px 20px;
    background-color: #f8f9fa;
    border-bottom: 1px solid #dee2e6;
    display: flex;
    justify-content: space-between;
    align-items: center;
    position: sticky;
    top: 0;
    z-index: 10;
}

.modal-title {
    margin: 0;
    font-size: 1.2em;
    color: #333;
}

.close {
    background: none;
    border: none;
    font-size: 1.5em;
    cursor: pointer;
    color: #666;
    padding: 0;
    width: 30px;
    height: 30px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.close:hover {
    color: #000;
    background-color: #e9ecef;
    border-radius: 50%;
}

.modal-body {
    padding: 20px;
    max-height: calc(90vh - 150px);
    overflow-y: auto;
}

.modal-footer {
    padding: 15px 20px;
    background-color: #f8f9fa;
    border-top: 1px solid #dee2e6;
    display: flex;
    gap: 10px;
    justify-content: flex-end;
    position: sticky;
    bottom: 0;
}

.form-group {
    margin-bottom: 15px;
}

.form-control {
    width: 100%;
    padding: 10px 12px;
    border: 2px solid #ddd;
    border-radius: 6px;
    font-size: 14px;
    transition: border-color 0.3s;
}

.form-control:focus {
    border-color: #007bff;
    outline: none;
    box-shadow: 0 0 0 3px rgba(0, 123, 255, 0.1);
}

.day-type-selector {
    display: flex;
    flex-direction: column;
    gap: 12px;
    margin-bottom: 20px;
}

.day-type-selector label {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 8px;
    border-radius: 6px;
    cursor: pointer;
    transition: background-color 0.2s;
}

.day-type-selector label:hover {
    background-color: #f8f9fa;
}

.day-type-selector input[type="radio"] {
    width: 18px;
    height: 18px;
}

.btn {
    padding: 10px 20px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    font-size: 14px;
    font-weight: 500;
    transition: all 0.2s;
}

.btn:hover {
    transform: translateY(-1px);
}

.btn-primary {
    background-color: #007bff;
    color: white;
}

.btn-primary:hover {
    background-color: #0056b3;
}

.btn-secondary {
    background-color: #6c757d;
    color: white;
}

.btn-secondary:hover {
    background-color: #545b62;
}

.btn-danger {
    background-color: #dc3545;
    color: white;
}

.btn-danger:hover {
    background-color: #c82333;
}

.alert {
    padding: 12px 15px;
    border-radius: 6px;
    margin-bottom: 15px;
    border: 1px solid transparent;
}

.alert-success {
    background-color: #d4edda;
    color: #155724;
    border-color: #c3e6cb;
}

.alert-danger {
    background-color: #f8d7da;
    color: #721c24;
    border-color: #f5c6cb;
}

.employee-selector {
    margin-bottom: 20px;
    padding: 15px;
    background-color: #f8f9fa;
    border-radius: 6px;
    border: 1px solid #e9ecef;
}

.employee-select-form {
    display: flex;
    align-items: end;
    gap: 15px;
}

.employee-select-form .form-group {
    margin-bottom: 0;
    flex: 1;
}

#additionalWorkGroup {
    border: 1px solid #e9ecef;
    border-radius: 6px;
    background-color: #f8f9fa;
}

@media (max-width: 768px) {
    .monthly-table th, .monthly-table td {
        min-width: 30px;
        font-size: 0.8em;
    }
    
    .stats-container {
        grid-template-columns: 1fr;
    }
    
    .employee-select-form {
        flex-direction: column;
        align-items: stretch;
    }
    
    .modal-dialog {
        margin: 20px auto;
        width: 95%;
        max-width: none;
    }
    
    .modal-body {
        padding: 15px;
        max-height: calc(100vh - 200px);
    }
    
    .modal-footer {
        flex-direction: column;
    }
    
    .modal-footer .btn {
        width: 100%;
        margin-bottom: 5px;
    }
}

@media (max-width: 480px) {
    .time-tracking-container {
        padding: 10px;
    }
    
    .time-tracking-card {
        padding: 15px;
    }
    
    .modal-header,
    .modal-footer {
        padding: 10px 15px;
    }
    
    .day-type-selector {
        gap: 8px;
    }
    
    .day-type-selector label {
        padding: 6px;
        font-size: 0.9em;
    }
}
.time-tracking-container {
    max-width: 1400px;
    margin: 0 auto;
    padding: 20px;
}

.time-tracking-card {
    background: white;
    border-radius: 10px;
    padding: 20px;
    margin-bottom: 20px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.monthly-table-container {
    overflow-x: auto;
}

.monthly-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 15px;
}

.monthly-table th, .monthly-table td {
    border: 1px solid #ddd;
    padding: 5px;
    text-align: center;
    min-width: 35px;
    height: 35px;
}

.monthly-table th {
    background-color: #f8f9fa;
    font-weight: bold;
}

.month-name {
    font-weight: bold;
    background-color: #f8f9fa;
    min-width: 120px;
}

.day-cell {
    position: relative;
    height: 30px;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    border-radius: 3px;
    transition: all 0.2s;
    font-weight: 500;
    color: #333;
    text-shadow: 0 1px 1px rgba(255,255,255,0.8);
    box-shadow: inset 0 0 2px rgba(0,0,0,0.1);
}

.day-cell:hover {
    transform: scale(1.1);
    z-index: 2;
    box-shadow: 0 0 10px rgba(0,0,0,0.2), inset 0 0 2px rgba(0,0,0,0.1);
}

.day-cell.inactive {
    background-color: #f8f9fa;
    cursor: default;
}

.day-cell.editable-day.not-editable {
    cursor: not-allowed;
    opacity: 0.7;
}

.day-cell.editable-day.not-editable:hover {
    transform: none;
    box-shadow: inset 0 0 2px rgba(0,0,0,0.1);
}

.cell-tooltip {
    display: none;
    position: absolute;
    bottom: 100%;
    left: 50%;
    transform: translateX(-50%);
    background: #333;
    color: white;
    padding: 8px 12px;
    border-radius: 4px;
    white-space: nowrap;
    z-index: 1000;
    margin-bottom: 5px;
    font-size: 12px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.3);
}

.cell-tooltip::after {
    content: '';
    position: absolute;
    top: 100%;
    left: 50%;
    transform: translateX(-50%);
    border-width: 5px;
    border-style: solid;
    border-color: #333 transparent transparent transparent;
}

.day-cell:hover .cell-tooltip {
    display: block;
}

/* Стили для градиентов */
.day-cell[style*="gradient"] {
    border: 1px solid rgba(0,0,0,0.1);
}

/* Улучшенная читаемость текста на градиентах */
.day-cell {
    text-shadow: 0 1px 2px rgba(255,255,255,0.9), 
                 0 -1px 2px rgba(0,0,0,0.1);
}

.color-legend {
    display: flex;
    flex-wrap: wrap;
    gap: 15px;
    margin-top: 15px;
}

.legend-item {
    display: flex;
    align-items: center;
    gap: 8px;
}

.color-box {
    width: 20px;
    height: 20px;
    border-radius: 3px;
    border: 1px solid #ddd;
}

.stats-container {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
    margin-top: 20px;
}

.stat-card {
    background: white;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    text-align: center;
}

.stat-value {
    font-size: 2em;
    font-weight: bold;
    margin: 10px 0;
    color: #007bff;
}

.stat-meta {
    color: #666;
    margin-bottom: 10px;
}

.progress-bar {
    background: #e9ecef;
    border-radius: 10px;
    height: 10px;
    overflow: hidden;
}

.progress {
    background: #007bff;
    height: 100%;
    transition: width 0.3s ease;
}

.help-text {
    color: #666;
    font-size: 0.9em;
    margin-bottom: 15px;
}
.day-cell {
    transition: all 0.3s ease, background 0.5s ease;
}
.day-cell:hover {
    transform: scale(1.15);
    box-shadow: 0 0 15px rgba(0,0,0,0.3);
}

</style>