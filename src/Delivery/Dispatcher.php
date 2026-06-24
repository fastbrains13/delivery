<?php
declare(strict_types=1);
namespace App\Delivery;

use App\Core\DB;

final class Dispatcher
{
    public static function assignDriver(int $orderId, int $driverId): bool
    {
        $pdo = DB::connect(\App\Core\Config::db());
        try {
            $pdo->beginTransaction();
            $pdo->prepare('INSERT INTO order_assignments(order_id,driver_id,assigned_at,status) VALUES(?,?,NOW(),"assigned")')
                ->execute([$orderId, $driverId]);
            $pdo->prepare('UPDATE drivers SET status="busy" WHERE id=?')->execute([$driverId]);
            $pdo->prepare('INSERT INTO order_events(order_id,event,payload) VALUES(?,?,?)')
                ->execute([$orderId, 'assigned_driver', json_encode(['driver_id' => $driverId])]);
            $pdo->commit();
            return true;
        } catch (\Throwable $e) {
            $pdo->rollBack();
            return false;
        }
    }

    public static function autoAssign(int $orderId): ?int
    {
        // naive auto assign: pick first available driver
        $drivers = DriverManager::findAvailableByZone(0, 1);
        if (!$drivers) return null;
        $d = $drivers[0];
        return self::assignDriver($orderId, (int)$d['id']) ? (int)$d['id'] : null;
    }
}
