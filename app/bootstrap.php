<?php
// app/bootstrap.php
declare(strict_types=1);

session_start();

$config = require __DIR__ . '/../config/config.php';
require __DIR__ . '/Database.php';

$db = new Database($config['db']);
$pdo = $db->pdo();

require __DIR__ . '/security.php';
require __DIR__ . '/auth.php';
