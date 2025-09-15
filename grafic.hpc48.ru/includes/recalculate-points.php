<?php
// includes/recalculate-points.php
require_once 'config.php';
require_once 'db.php';
require_once 'points-manager.php';

header('Content-Type: application/json');

if ($_SESSION['user']['role'] !== 'admin') {
    echo json_encode(['success' => false, 'message' => 'Доступ запрещен']);
    exit;
}

try {
    $updated = PointsManager::recalculateAllPoints();
    echo json_encode(['success' => true, 'updated' => $updated, 'message' => "Пересчитано $updated записей"]);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}