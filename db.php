<?php
// server/config/db.php
declare(strict_types=1);
require_once __DIR__.'/bootstrap.php';

function db(): PDO {
  static $pdo = null;
  if ($pdo) return $pdo;

  $host = env('DB_HOST','localhost');
  $name = env('DB_NAME','sanjh_foundation');
  $user = env('DB_USER','root');
  $pass = env('DB_PASS','');

  $dsn = "mysql:host={$host};dbname={$name};charset=utf8mb4";
  $pdo = new PDO($dsn, $user, $pass, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
  ]);
  return $pdo;
}
