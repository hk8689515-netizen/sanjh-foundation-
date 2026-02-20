<?php
// server/config/bootstrap.php
declare(strict_types=1);

function env(string $key, ?string $default=null): ?string {
  static $vars = null;
  if ($vars === null) {
    $vars = [];
    $envPath = __DIR__.'/.env';
    if (!file_exists($envPath)) {
      $envPath = __DIR__.'/.env.example';
    }
    $lines = file($envPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
      if (str_starts_with(trim($line), '#')) continue;
      if (!str_contains($line, '=')) continue;
      [$k,$v] = explode('=', $line, 2);
      $vars[trim($k)] = trim($v);
    }
  }
  return $vars[$key] ?? $default;
}

function json_response(array $data, int $status=200): void {
  http_response_code($status);
  header('Content-Type: application/json');
  echo json_encode($data, JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE);
  exit;
}

function redirect(string $url): void {
  header("Location: $url");
  exit;
}
