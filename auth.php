<?php
// server/lib/auth.php
declare(strict_types=1);
require_once __DIR__.'/../config/bootstrap.php';
session_start();

function require_admin(): void {
  if (empty($_SESSION['admin_id'])) {
    redirect('/admin/login.php');
  }
}

function logout_admin(): void {
  $_SESSION = [];
  if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000, $params["path"], $params["domain"], $params["secure"], $params["httponly"]);
  }
  session_destroy();
}
