<?php
declare(strict_types=1);
require_once __DIR__.'/../../config/db.php';
require_once __DIR__.'/../../config/bootstrap.php';

// JazzCash will redirect back here. Validate response per official docs.
$txnRef = $_POST['pp_TxnRefNo'] ?? '';
$responseCode = $_POST['pp_ResponseCode'] ?? '';
$responseMsg = $_POST['pp_ResponseMessage'] ?? '';
$amount = isset($_POST['pp_Amount']) ? ((int)$_POST['pp_Amount'])/100.0 : 0.0;

$status = ($responseCode === '000') ? 'confirmed' : 'failed';

if ($txnRef) {
  $stmt = db()->prepare("INSERT INTO donors (name,email,phone,amount,currency,method,tx_ref,message,status,provider,provider_payment_id)
                         VALUES (?,?,?,?,?,?,?,?,?,?,?)");
  $stmt->execute([
    'Online Donor', 'unknown', '-', $amount, 'PKR',
    'JazzCash', (string)$txnRef, (string)$responseMsg, $status, 'jazzcash', (string)$txnRef
  ]);
}

redirect('/donate.php?jazzcash='.$status);
