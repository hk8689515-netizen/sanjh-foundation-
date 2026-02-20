<?php
declare(strict_types=1);
require_once __DIR__.'/../../config/bootstrap.php';
require_once __DIR__.'/../../config/db.php';

// Stripe requires composer install: (cd server/payments/stripe && composer install)
require_once __DIR__.'/vendor/autoload.php';

\Stripe\Stripe::setApiKey(env('STRIPE_SECRET_KEY'));

$amount = (float)($_GET['amount'] ?? 10);
$currency = strtolower($_GET['currency'] ?? 'usd');

if ($amount <= 0) $amount = 10;

$successUrl = env('APP_BASE_URL')."/donate.php?stripe=success";
$cancelUrl  = env('APP_BASE_URL')."/donate.php?stripe=cancel";

$session = \Stripe\Checkout\Session::create([
  'mode' => 'payment',
  'line_items' => [[
    'quantity' => 1,
    'price_data' => [
      'currency' => $currency,
      'unit_amount' => (int)round($amount * 100),
      'product_data' => ['name' => 'Donation — Sanjh Foundation'],
    ],
  ]],
  'success_url' => $successUrl . "&session_id={CHECKOUT_SESSION_ID}",
  'cancel_url' => $cancelUrl,
  'metadata' => ['purpose' => 'donation'],
]);

header("Location: ".$session->url);
exit;
