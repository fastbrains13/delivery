<?php
declare(strict_types=1);
namespace App\Delivery;

use App\Core\DB;
use PDO;

final class DriverManager
{
    public static function setStatus(int $driverId, string $status): void
    {
        $pdo = DB::connect(\App\Core\Config::db());
        $pdo->prepare('UPDATE drivers SET status=?, last_seen=NOW() WHERE id=?')->execute([$status, $driverId]);
    }

    public static function updateLocation(int $driverId, float $lat, float $lng): void
    {
        $pdo = DB::connect(\App\Core\Config::db());
        // store as POINT via function, but use WKT for portability
        $pdo->prepare('UPDATE drivers SET location_point=POINT(?,?), last_seen=NOW() WHERE id=?')->execute([$lat, $lng, $driverId]);
    }

    public static function findAvailableByZone(int $zoneId, int $limit = 5): array
    {
        $pdo = DB::connect(\App\Core\Config::db());
        // simple logic: available drivers ordered by last_seen desc
        $stmt = $pdo->prepare('SELECT * FROM drivers WHERE status = "available" ORDER BY last_seen DESC LIMIT ?');
        $stmt->bindValue(1, $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
