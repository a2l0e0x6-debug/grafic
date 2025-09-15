<?php
// pages/legend-points-manager.php
$pageTitle = "Управление легендой и баллами";
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/points-manager.php';
require_once __DIR__ . '/../includes/functions.php';

// Базовые настройки по умолчанию
$defaultWorkPlaces = [
    'lenina_wb' => 'Ленина WB',
    'lenina_ozon' => 'Ленина Ozon', 
    'marksa' => 'Маркса',
    'shmidta' => 'Шмидта',
    'ispatova' => 'Исполатова',
    'other' => 'Другое',
    'vacation' => 'Отпуск',
    'sick' => 'Больничный',
    'weekend' => 'Выходной'
];

$defaultWorkPlaceColors = [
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
$legendSettings = [];
try {
    $stmt = $pdo->prepare("SELECT setting_value FROM settings WHERE setting_key = 'legend_settings'");
    $stmt->execute();
    $settings = $stmt->fetch();
    
    if ($settings && !empty($settings['setting_value'])) {
        $legendSettings = json_decode($settings['setting_value'], true);
    }
} catch (Exception $e) {
    error_log("Ошибка загрузки настроек легенды: " . $e->getMessage());
}

// Объединяем с настройками из базы
$workPlaces = array_merge($defaultWorkPlaces, $legendSettings['work_place_names'] ?? [], $legendSettings['system_status_names'] ?? []);
$workPlaceColors = array_merge($defaultWorkPlaceColors, $legendSettings['work_place_colors'] ?? [], $legendSettings['system_status_colors'] ?? []);

// Проверка прав доступа
if ($_SESSION['user']['role'] !== 'admin') {
    header('Location: /dashboard.php');
    exit;
}

$success = '';
$error = '';

// ... остальной код файла
// Обработка формы обновления баллов
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update_points'])) {
        $updates = $_POST['points'];
        
        foreach ($updates as $workPlace => $points) {
            if (!PointsManager::updatePoints($workPlace, $points)) {
                $error = "Ошибка при обновлении баллов для $workPlace";
                break;
            }
        }
        
        if (!$error) {
            $success = "Баллы успешно обновлены!";
            // Пересчитываем баллы для всех записей
            $updated = PointsManager::recalculateAllPoints();
            $success .= " Пересчитано $updated записей.";
        }
    }
    
    // Обработка формы легенды
    if (isset($_POST['save_legend'])) {
        $input = [
            'colors' => $_POST['colors'] ?? [],
            'names' => $_POST['names'] ?? [],
            'delete' => $_POST['delete'] ?? [],
            'new_keys' => $_POST['new_keys'] ?? []
        ];
        
        try {
            // Сохраняем настройки легенды
            $legendSettings = [
                'work_place_colors' => $input['colors'],
                'work_place_names' => $input['names'],
                'system_status_colors' => [],
                'system_status_names' => []
            ];
            
            // Сохраняем системные статусы отдельно
            foreach (['vacation', 'sick', 'weekend'] as $status) {
                if (isset($input['colors'][$status])) {
                    $legendSettings['system_status_colors'][$status] = $input['colors'][$status];
                    $legendSettings['system_status_names'][$status] = $input['names'][$status];
                }
            }
            
            $stmt = $pdo->prepare("
                INSERT INTO settings (setting_key, setting_value) 
                VALUES ('legend_settings', ?)
                ON DUPLICATE KEY UPDATE setting_value = ?
            ");
            $stmt->execute([json_encode($legendSettings), json_encode($legendSettings)]);
            
            $success = $success ? $success . " Легенда также обновлена!" : "Легенда успешно сохранена!";
            
        } catch (Exception $e) {
            $error = $error ? $error . " Ошибка легенды: " . $e->getMessage() : "Ошибка при сохранении легенды: " . $e->getMessage();
        }
    }
}

// Получаем текущие данные
$currentPoints = PointsManager::getAllPoints();
$legendSettings = [];

try {
    $stmt = $pdo->prepare("SELECT setting_value FROM settings WHERE setting_key = 'legend_settings'");
    $stmt->execute();
    $settings = $stmt->fetch();
    
    if ($settings && !empty($settings['setting_value'])) {
        $legendSettings = json_decode($settings['setting_value'], true);
    }
} catch (Exception $e) {
    error_log("Ошибка загрузки настроек легенды: " . $e->getMessage());
}

// Объединяем данные для отображения
$workPlacesData = [];
$systemStatuses = ['vacation', 'sick', 'weekend'];

// Добавляем обычные места работы
foreach ($workPlaces as $key => $name) {
    if (!in_array($key, $systemStatuses)) {
        $workPlacesData[$key] = [
            'name' => $legendSettings['work_place_names'][$key] ?? $name,
            'color' => $legendSettings['work_place_colors'][$key] ?? ($workPlaceColors[$key] ?? '#f5f5f5'),
            'points' => $currentPoints[$key] ?? 1.00
        ];
    }
}

// Добавляем системные статусы
foreach ($systemStatuses as $status) {
    $statusName = '';
    switch ($status) {
        case 'vacation': $statusName = 'Отпуск'; break;
        case 'sick': $statusName = 'Больничный'; break;
        case 'weekend': $statusName = 'Выходной'; break;
    }
    
    $workPlacesData[$status] = [
        'name' => $legendSettings['system_status_names'][$status] ?? $statusName,
        'color' => $legendSettings['system_status_colors'][$status] ?? ($workPlaceColors[$status] ?? '#f5f5f5'),
        'points' => $currentPoints[$status] ?? 0.00
    ];
}

?>

<div class="content">
    <h1>Управление легендой и баллами</h1>
    
    <?php if ($success): ?>
        <div class="alert alert-success"><?= $success ?></div>
    <?php endif; ?>
    
    <?php if ($error): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>
    
    <div class="card">
        <div class="card-header">
            <h2>Настройки мест работы и баллов</h2>
        </div>
        <div class="card-body">
            <form method="POST" id="legendPointsForm">
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th width="50">Цвет</th>
                                <th>Ключ</th>
                                <th>Название</th>
                                <th>Баллов/час</th>
                                <th>Тип</th>
                                <th width="100">Действия</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($workPlacesData as $key => $data): ?>
                            <tr>
                                <td>
                                    <input type="color" 
                                           name="colors[<?= $key ?>]" 
                                           value="<?= htmlspecialchars($data['color']) ?>"
                                           class="form-control form-control-color">
                                </td>
                                <td>
                                    <code><?= $key ?></code>
                                    <?php if (in_array($key, $systemStatuses)): ?>
                                        <br><small class="text-muted">системный</small>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <input type="text" 
                                           name="names[<?= $key ?>]" 
                                           value="<?= htmlspecialchars($data['name']) ?>"
                                           class="form-control" 
                                           placeholder="Название места"
                                           <?= in_array($key, $systemStatuses) ? '' : 'required' ?>>
                                </td>
                                <td>
                                    <input type="number" 
       step="0.01" 
       min="0" 
       max="100000" 
       name="points[<?= $key ?>]" 
       value="<?= htmlspecialchars($data['points']) ?>"
       class="form-control"
       <?= in_array($key, $systemStatuses) ? 'readonly' : '' ?>
       title="<?= in_array($key, $systemStatuses) ? 'Для системных статусов баллы не начисляются' : '' ?>">
                                </td>
                                <td>
                                    <?php if (in_array($key, $systemStatuses)): ?>
                                        <span class="badge bg-info">Системный</span>
                                    <?php else: ?>
                                        <span class="badge bg-success">Место работы</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if (!in_array($key, $systemStatuses)): ?>
                                        <button type="button" class="btn btn-sm btn-danger" 
                                                onclick="removeItem(this, '<?= $key ?>')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    <?php else: ?>
                                        <span class="text-muted">—</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            
                            <!-- Поля для новых записей -->
                            <tr id="newItemsContainer"></tr>
                        </tbody>
                    </table>
                </div>
                
                <div class="d-flex gap-2 mt-3">
                    <button type="button" class="btn btn-success" onclick="addNewItem()">
                        <i class="fas fa-plus"></i> Добавить место работы
                    </button>
                    
                    <button type="submit" name="update_points" class="btn btn-primary">
                        <i class="fas fa-save"></i> Сохранить все изменения
                    </button>
                    
                    <button type="button" class="btn btn-info" onclick="recalculatePoints()">
                        <i class="fas fa-calculator"></i> Пересчитать баллы
                    </button>
                </div>
                
                <!-- Скрытые поля для удаления -->
                <div id="deleteFields"></div>
            </form>
        </div>
    </div>
    
    <!-- Предпросмотр легенды -->
    <div class="card mt-4">
        <div class="card-header">
            <h2>Предпросмотр легенды</h2>
        </div>
        <div class="card-body">
            <div class="color-legend">
                <h4>Места работы:</h4>
                <div class="legend-grid">
                    <?php foreach ($workPlacesData as $key => $data): ?>
                        <?php if (!in_array($key, $systemStatuses)): ?>
                            <div class="legend-item">
                                <span class="color-box" style="background-color: <?= $data['color'] ?>"></span>
                                <span class="legend-text"><?= $data['name'] ?></span>
                                <small class="text-muted">(<?= $data['points'] ?>б/ч)</small>
                            </div>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
                
                <h4>Системные статусы:</h4>
                <div class="legend-grid">
                    <?php foreach ($systemStatuses as $status): ?>
                        <?php if (isset($workPlacesData[$status])): ?>
                            <div class="legend-item">
                                <span class="color-box" style="background-color: <?= $workPlacesData[$status]['color'] ?>"></span>
                                <span class="legend-text"><?= $workPlacesData[$status]['name'] ?></span>
                            </div>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
let newItemIndex = 0;

function addNewItem() {
    const container = document.getElementById('newItemsContainer');
    const newItem = document.createElement('tr');
    newItem.innerHTML = `
        <td>
            <input type="color" name="colors[new_${newItemIndex}]" value="#f5f5f5" 
                   class="form-control form-control-color">
        </td>
        <td>
            <input type="text" name="keys[new_${newItemIndex}]" 
                   class="form-control" placeholder="Ключ (латинские буквы)"
                   pattern="[a-z0-9_]+" required>
        </td>
        <td>
            <input type="text" name="names[new_${newItemIndex}]" 
                   class="form-control" placeholder="Название места" required>
        </td>
        <td>
            <input type="number" step="0.01" min="0" max="10" 
                   name="points[new_${newItemIndex}]" value="1.00" 
                   class="form-control">
        </td>
        <td>
            <span class="badge bg-success">Новое</span>
        </td>
        <td>
            <button type="button" class="btn btn-sm btn-danger" onclick="this.closest('tr').remove()">
                <i class="fas fa-times"></i>
            </button>
        </td>
    `;
    container.parentNode.insertBefore(newItem, container);
    newItemIndex++;
}

function removeItem(button, key) {
    if (confirm('Удалить это место работы? Все связанные записи будут сохранены, но отображение изменится.')) {
        const deleteFields = document.getElementById('deleteFields');
        const deleteInput = document.createElement('input');
        deleteInput.type = 'hidden';
        deleteInput.name = `delete[${key}]`;
        deleteInput.value = '1';
        deleteFields.appendChild(deleteInput);
        
        button.closest('tr').style.opacity = '0.3';
        button.disabled = true;
    }
}

function recalculatePoints() {
    if (confirm('Пересчитать баллы для всех исторических записей? Это может занять некоторое время.')) {
        fetch('../includes/recalculate-points.php')
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert(`Пересчитано ${data.updated} записей!`);
                    location.reload();
                } else {
                    alert('Ошибка при пересчете баллов: ' + data.message);
                }
            })
            .catch(error => {
                alert('Ошибка сети: ' + error.message);
            });
    }
}

// Валидация формы
document.getElementById('legendPointsForm').addEventListener('submit', function(e) {
    const inputs = this.querySelectorAll('input[name^="keys["]');
    const keys = new Set();
    let isValid = true;
    
// Обновляем валидацию для больших значений
inputs.forEach(input => {
    if (input.name.includes('points[')) {
        const value = parseFloat(input.value);
        if (value > 100000) {
            alert('Значение баллов не может превышать 100000!');
            input.focus();
            isValid = false;
            return false;
        }
    }
});
    
    if (!isValid) {
        e.preventDefault();
    }
});
</script>

<style>
.form-control-color {
    width: 40px;
    height: 38px;
    padding: 3px;
}

.legend-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 10px;
    margin-top: 10px;
}

.legend-item {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 8px;
    background: #f8f9fa;
    border-radius: 6px;
}

.color-box {
    width: 20px;
    height: 20px;
    border-radius: 3px;
    border: 1px solid #ddd;
}

.table td {
    vertical-align: middle;
}

.badge {
    font-size: 0.8em;
}
</style>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>