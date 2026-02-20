<?php
declare(strict_types=1);
require_once __DIR__.'/../config/db.php';
require_once __DIR__.'/../lib/mailer.php';

$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$amount = (float)($_POST['amount'] ?? 0);
$currency = strtoupper(trim($_POST['currency'] ?? 'PKR'));
$method = trim($_POST['method'] ?? '');
$tx_ref = trim($_POST['tx_ref'] ?? '');
$message = trim($_POST['message'] ?? '');

if ($name==='' || $email==='' || $phone==='' || $amount<=0 || $method==='' || $tx_ref==='') {
  http_response_code(400);
  echo "Missing required fields.";
  exit;
}

$stmt = db()->prepare("INSERT INTO donors (name,email,phone,amount,currency,method,tx_ref,message,status) VALUES (?,?,?,?,?,?,?,?,?)");
$stmt->execute([$name,$email,$phone,$amount,$currency,$method,$tx_ref,$message,'pending']);

$receipt = "Thank you for your donation to Sanjh Foundation.\n\n".
           "Name: {$name}\nAmount: {$amount} {$currency}\nMethod: {$method}\nReference: {$tx_ref}\n\n".
           "We will confirm and issue an official receipt shortly.\n".
           "Contact: +92 329 2891698 | orgsanjh.foundation@gmail.com\n";
send_email($email, "Donation received — Sanjh Foundation", $receipt);

header("Location: /donate.php?submitted=1");
