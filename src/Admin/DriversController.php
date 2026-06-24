<?php
declare(strict_types=1);
namespace App\Admin;

use App\Core\DB;
use App\Core\View;

final class DriversController
{
    public function index(): void
    {
        $pdo = DB::connect(\App\Core\Config::db());
        $stmt = $pdo->query('SELECT * FROM drivers ORDER BY id DESC');
        View::render('drivers/index', ['items' => $stmt->fetchAll()]);
    }

    public function create(): void
    {
        View::render('drivers/form', ['item' => null]);
    }

    public function store(): void
    {
        $pdo = DB::connect(\App\Core\Config::db());
        $pdo->prepare('INSERT INTO drivers(name,phone,vehicle_type_id,status) VALUES(?,?,?,?)')
            ->execute([$_POST['name'], $_POST['phone'], $_POST['vehicle_type_id'] ?: null, $_POST['status'] ?? 'available']);
        header('Location: /admin/drivers');
    }

    public function edit(string $id): void
    {
        $pdo = DB::connect(\App\Core\Config::db());
        $stmt = $pdo->prepare('SELECT * FROM drivers WHERE id=?'); $stmt->execute([$id]);
        View::render('drivers/form', ['item' => $stmt->fetch()]);
    }

    public function update(string $id): void
    {
        $pdo = DB::connect(\App\Core\Config::db());
        $pdo->prepare('UPDATE drivers SET name=?,phone=?,vehicle_type_id=?,status=? WHERE id=?')
            ->execute([$_POST['name'], $_POST['phone'], $_POST['vehicle_type_id'] ?: null, $_POST['status'] ?? 'available', $id]);
        header('Location: /admin/drivers');
    }

    public function delete(string $id): void
    {
        $pdo = DB::connect(\App\Core\Config::db());
        $pdo->prepare('DELETE FROM drivers WHERE id=?')->execute([$id]);
        header('Location: /admin/drivers');
    }
}
