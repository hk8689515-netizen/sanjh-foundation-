<?php
declare(strict_types=1);
require_once __DIR__.'/../../config/bootstrap.php';

/**
 * JazzCash hosted checkout (Redirect) — stub
 * You must provide merchant credentials in server/config/.env and use official JazzCash docs.
 */
$amount = (float)($_GET['amount'] ?? 500);
$currency = 'PKR';
$txnRefNo = 'T'.date('YmdHis').rand(100,999);

$pp_MerchantID = env('JAZZCASH_MERCHANT_ID');
$pp_Password   = env('JAZZCASH_PASSWORD');
$pp_SecureHashKey = env('JAZZCASH_INTEGRITY_SALT');
$returnURL     = env('JAZZCASH_RETURN_URL');

if (!$pp_MerchantID || !$pp_Password || !$pp_SecureHashKey) {
  echo "Set JAZZCASH_MERCHANT_ID, JAZZCASH_PASSWORD, JAZZCASH_INTEGRITY_SALT in server/config/.env";
  exit;
}

$pp_TxnDateTime = date('YmdHis');
$pp_TxnExpiryDateTime = date('YmdHis', time()+60*30);
$pp_Amount = (string)intval(round($amount*100)); // in paisa
$pp_TxnType = 'MWALLET';
$pp_BillReference = 'billRef';
$pp_Description = 'Donation — Sanjh Foundation';
$pp_Language = 'EN';

$fields = [
  'pp_Version' => '1.1',
  'pp_TxnType' => $pp_TxnType,
  'pp_Language' => $pp_Language,
  'pp_MerchantID' => $pp_MerchantID,
  'pp_Password' => $pp_Password,
  'pp_TxnRefNo' => $txnRefNo,
  'pp_Amount' => $pp_Amount,
  'pp_TxnCurrency' => $currency,
  'pp_TxnDateTime' => $pp_TxnDateTime,
  'pp_TxnExpiryDateTime' => $pp_TxnExpiryDateTime,
  'pp_BillReference' => $pp_BillReference,
  'pp_Description' => $pp_Description,
  'pp_ReturnURL' => $returnURL,
];

// Create secure hash (HMAC-SHA256). Order matters: follow official JazzCash instructions.
// Here we concatenate values with '&' in key order.
ksort($fields);
$sortedValues = array_map(fn($k,$v)=>$k.'='.$v, array_keys($fields), $fields);
$hashString = $pp_SecureHashKey.'&'.implode('&', $sortedValues);
$secureHash = hash_hmac('sha256', $hashString, $pp_SecureHashKey);

$fields['pp_SecureHash'] = $secureHash;

// Sandbox endpoint (replace with production when going live)
$endpoint = "https://sandbox.jazzcash.com.pk/CustomerPortal/transactionmanagement/merchantform/";

?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Redirecting to JazzCash...</title></head>
<body onload="document.forms[0].submit()">
  <p>Redirecting to JazzCash...</p>
  <form method="post" action="<?= htmlspecialchars($endpoint) ?>">
    <?php foreach ($fields as $k=>$v): ?>
      <input type="hidden" name="<?= htmlspecialchars($k) ?>" value="<?= htmlspecialchars((string)$v) ?>">
    <?php endforeach; ?>
  </form>
</body>
</html>
