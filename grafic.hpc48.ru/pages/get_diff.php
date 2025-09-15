
<?php
header('Content-Type: application/json; charset=utf-8');

require_once '../includes/db.php';// подключение к PDO
$month = $_GET['month'] ?? date('Y-m');

list($year, $mon) = explode('-', $month);
$startDate = "$year-$mon-01";
$endDate   = date("Y-m-t", strtotime($startDate));

// time_records
$sql1 = "SELECT employee_id, date, hours, status, work_place
         FROM time_records
         WHERE date BETWEEN ? AND ?";
$stmt1 = $pdo->prepare($sql1);
$stmt1->execute([$startDate, $endDate]);
$timeRecords = [];
while ($row = $stmt1->fetch(PDO::FETCH_ASSOC)) {
    $key = $row['employee_id'] . '_' . $row['date'];
    $timeRecords[$key] = $row;
}

// time_records_dashboard
$sql2 = "SELECT employee_id, date, hours, status, work_place
         FROM time_records_dashboard
         WHERE date BETWEEN ? AND ?";
$stmt2 = $pdo->prepare($sql2);
$stmt2->execute([$startDate, $endDate]);
$dashboardRecords = [];
while ($row = $stmt2->fetch(PDO::FETCH_ASSOC)) {
    $key = $row['employee_id'] . '_' . $row['date'];
    $dashboardRecords[$key] = $row;
}

$diffs = [];
$allKeys = array_unique(array_merge(array_keys($timeRecords), array_keys($dashboardRecords)));

foreach ($allKeys as $key) {
    $real = $timeRecords[$key] ?? null;
    $dash = $dashboardRecords[$key] ?? null;

    if (!$real || !$dash) {
        $diffs[$key] = ["real" => $real, "dashboard" => $dash];
    } else {
        if ($real['status'] != $dash['status'] ||
            $real['hours'] != $dash['hours'] ||
            $real['work_place'] != $dash['work_place']) {

            $diffs[$key] = ["real" => $real, "dashboard" => $dash];
        }
    }
}

echo json_encode($diffs, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
