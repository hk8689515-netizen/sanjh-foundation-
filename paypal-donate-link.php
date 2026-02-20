<?php
declare(strict_types=1);
require_once __DIR__.'/../../config/bootstrap.php';

$amount = (float)($_GET['amount'] ?? 10);
$currency = strtoupper($_GET['currency'] ?? 'USD');
$business = env('PAYPAL_BUSINESS_EMAIL');

if (!$business || str_contains($business,'example.com')) {
  echo "Set PAYPAL_BUSINESS_EMAIL in server/config/.env";
  exit;
}

/**
 * Simple PayPal Donate link (hosted by PayPal).
 * This is a quick start. For advanced server-side capture, integrate PayPal REST API.
 */
$query = http_build_query([
  'cmd' => '_donations',
  'business' => $business,
  'item_name' => 'Donation — Sanjh Foundation',
  'currency_code' => $currency,
  'amount' => number_format($amount, 2, '.', ''),
  'no_note' => '0',
  'cn' => 'Message',
  'return' => env('APP_BASE_URL').'/donate.php?paypal=success',
  'cancel_return' => env('APP_BASE_URL').'/donate.php?paypal=cancel',
]);

header("Location: https://www.paypal.com/donate?".$query);
exit;
