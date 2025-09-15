<?php
// includes/points-manager.php

class PointsManager {
    private static $pointsCache = [];
    
    /**
     * Получить текущие баллы для места работы
     */
    public static function getPointsForWorkPlace($workPlaceKey) {
        global $pdo;
        
        if (isset(self::$pointsCache[$workPlaceKey])) {
            return self::$pointsCache[$workPlaceKey];
        }
        
        try {
            $stmt = $pdo->prepare("SELECT points_per_hour FROM work_place_points WHERE work_place_key = ?");
            $stmt->execute([$workPlaceKey]);
            $result = $stmt->fetch();
            
            $points = $result ? (float)$result['points_per_hour'] : 1.00;
            self::$pointsCache[$workPlaceKey] = $points;
            
            return $points;
        } catch (PDOException $e) {
            error_log("PointsManager error: " . $e->getMessage());
            return 1.00;
        }
    }
    
    /**
     * Обновить баллы для места работы
     */
    public static function updatePoints($workPlaceKey, $points) {
        global $pdo;
        
        try {
            $stmt = $pdo->prepare("
                INSERT INTO work_place_points (work_place_key, points_per_hour) 
                VALUES (?, ?)
                ON DUPLICATE KEY UPDATE points_per_hour = ?
            ");
            $stmt->execute([$workPlaceKey, $points, $points]);
            
            // Обновляем кэш
            self::$pointsCache[$workPlaceKey] = (float)$points;
            
            return true;
        } catch (PDOException $e) {
            error_log("PointsManager update error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Получить все текущие баллы
     */
    public static function getAllPoints() {
        global $pdo;
        
        try {
            $stmt = $pdo->query("SELECT work_place_key, points_per_hour FROM work_place_points");
            $points = [];
            
            while ($row = $stmt->fetch()) {
                $points[$row['work_place_key']] = (float)$row['points_per_hour'];
            }
            
            return $points;
        } catch (PDOException $e) {
            error_log("PointsManager getAll error: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Рассчитать баллы для записи
     */
    public static function calculatePoints($hours, $workPlace) {
        if (empty($workPlace) || $hours <= 0) {
            return 0;
        }
        
        $pointsPerHour = self::getPointsForWorkPlace($workPlace);
        return round($hours * $pointsPerHour, 2);
    }
    
    /**
     * Пересчитать баллы для всех записей
     */
    public static function recalculateAllPoints() {
        global $pdo;
        
        try {
            // Получаем все записи с часами работы
            $stmt = $pdo->query("
                SELECT id, hours_worked, work_place 
                FROM time_records 
                WHERE hours_worked > 0 AND work_place IS NOT NULL
            ");
            
            $updated = 0;
            while ($record = $stmt->fetch()) {
                $points = self::calculatePoints($record['hours_worked'], $record['work_place']);
                
                $updateStmt = $pdo->prepare("
                    UPDATE time_records SET earned_points = ? WHERE id = ?
                ");
                $updateStmt->execute([$points, $record['id']]);
                $updated++;
            }
            
            return $updated;
        } catch (PDOException $e) {
            error_log("PointsManager recalculate error: " . $e->getMessage());
            return 0;
        }
    }
}
?>