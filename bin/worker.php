#!/usr/bin/env php
<?php
declare(strict_types=1);
require __DIR__ . '/../vendor/autoload.php';

use App\Delivery\QueueWorker;
use App\Core\Config;

if ($argc < 2) {
    echo "Usage: php bin/worker.php topic\n";
    exit(1);
}
$topic = $argv[1];
$cfg = require __DIR__ . '/../config/app.php';
// ensure DB config is reachable via Config::db();
// run worker
$w = new QueueWorker();
$w->run($topic);
