<?php
declare(strict_types=1);
namespace App\Admin;

use App\Core\DB;
use App\Core\View;
use App\Delivery\Dispatcher;

final class DispatchController
{
    public function index(): void
    {
        $pdo = DB::connect(\App\Core\Config::db());
        // show recent new orders
        $stmt = $pdo->prepare('SELECT * FROM orders WHERE status IN ("new","processing") ORDER BY id DESC LIMIT 50');
        $stmt->execute();
        View::render('dispatch/index', ['orders' => $stmt->fetchAll()]);
    }

    public function assign(): void
    {
        $orderId = (int)($_POST['order_id'] ?? 0);
        $driverId = (int)($_POST['driver_id'] ?? 0);
        if ($orderId && $driverId) {
            Dispatcher::assignDriver($orderId, $driverId);
        }
        header('Location: /admin/dispatch');
    }

    public function poll(): void
    {
        // returns JSON for polling in dispatch UI
        header('Content-Type: application/json');
        $pdo = DB::connect(\App\Core\Config::db());
        $stmt = $pdo->prepare('SELECT o.*, oa.driver_id FROM orders o LEFT JOIN (SELECT * FROM order_assignments WHERE status IN ("assigned","accepted") ORDER BY assigned_at DESC) oa ON oa.order_id=o.id WHERE o.status IN ("new","processing") ORDER BY o.id DESC LIMIT 50');
        $stmt->execute();
        echo json_encode($stmt->fetchAll());
    }
}
