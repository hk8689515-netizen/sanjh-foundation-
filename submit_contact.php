<?php
declare(strict_types=1);
require_once __DIR__.'/../config/db.php';

$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$message = trim($_POST['message'] ?? '');

if ($name==='' || $email==='' || $message==='') {
  http_response_code(400);
  echo "Missing required fields.";
  exit;
}

$stmt = db()->prepare("INSERT INTO contacts (name,email,message) VALUES (?,?,?)");
$stmt->execute([$name,$email,$message]);

header("Location: /contact.php?sent=1");
