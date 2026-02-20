<?php
declare(strict_types=1);
require_once __DIR__.'/../config/db.php';
require_once __DIR__.'/../lib/mailer.php';

$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$city = trim($_POST['city'] ?? '');
$interest = trim($_POST['interest'] ?? '');
$message = trim($_POST['message'] ?? '');

if ($name==='' || $email==='' || $phone==='' || $city==='' || $interest==='') {
  http_response_code(400);
  echo "Missing required fields.";
  exit;
}

$stmt = db()->prepare("INSERT INTO volunteers (name,email,phone,city,interest,message,status) VALUES (?,?,?,?,?,?,?)");
$stmt->execute([$name,$email,$phone,$city,$interest,$message,'new']);

send_email($email, "Volunteer registration — Sanjh Foundation", "Thank you for registering as a volunteer. We will contact you soon.\n\nSanjh Foundation");

header("Location: /volunteer.php?submitted=1");
