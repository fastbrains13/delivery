<?php
declare(strict_types=1);
namespace App\Delivery;

use App\Core\DB;

final class QueueWorker
{
    public function run(string $topic, int $limit = 5): void
    {
        $pdo = DB::connect(\App\Core\Config::db());
        while (true) {
            // reserve job
            $pdo->beginTransaction();
            $stmt = $pdo->prepare('SELECT * FROM queue_jobs WHERE topic=? AND reserved_at IS NULL AND available_at<=NOW() ORDER BY id LIMIT ? FOR UPDATE');
            $stmt->execute([$topic, $limit]);
            $jobs = $stmt->fetchAll();
            if (!$jobs) { $pdo->commit(); break; }
            foreach ($jobs as $job) {
                $pdo->prepare('UPDATE queue_jobs SET reserved_at=NOW() WHERE id=?')->execute([$job['id']]);
            }
            $pdo->commit();

            foreach ($jobs as $job) {
                try {
                    $this->handle($job);
                    $pdo->prepare('DELETE FROM queue_jobs WHERE id=?')->execute([$job['id']]);
                } catch (\Throwable $e) {
                    $pdo->prepare('UPDATE queue_jobs SET attempts=attempts+1, available_at=DATE_ADD(NOW(), INTERVAL 30 SECOND), reserved_at=NULL WHERE id=?')
                        ->execute([$job['id']]);
                }
            }
        }
    }

    private function handle(array $job): void
    {
        $payload = json_decode($job['payload'], true) ?: [];
        // simple dispatcher: topic 'assignments' -> try auto assigning an order
        if ($job['topic'] === 'assignments') {
            $orderId = (int)($payload['order_id'] ?? 0);
            if ($orderId) {
                Dispatcher::autoAssign($orderId);
            }
        }

        // other topics can be added as needed
    }
}
