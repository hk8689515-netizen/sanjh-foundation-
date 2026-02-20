<?php
declare(strict_types=1);
require_once __DIR__.'/../../config/bootstrap.php';
require_once __DIR__.'/../../config/db.php';
require_once __DIR__.'/vendor/autoload.php';

\Stripe\Stripe::setApiKey(env('STRIPE_SECRET_KEY'));

$payload = @file_get_contents('php://input');
$sigHeader = $_SERVER['HTTP_STRIPE_SIGNATURE'] ?? '';
$endpointSecret = env('STRIPE_WEBHOOK_SECRET');

try {
  $event = \Stripe\Webhook::constructEvent($payload, $sigHeader, $endpointSecret);
} catch (Exception $e) {
  http_response_code(400);
  echo "Webhook Error: ".$e->getMessage();
  exit;
}

if ($event->type === 'checkout.session.completed') {
  $session = $event->data->object;
  $amountTotal = ((int)$session->amount_total) / 100.0;
  $currency = strtoupper((string)$session->currency);
  $payerEmail = $session->customer_details->email ?? 'unknown';
  $paymentId = $session->payment_intent ?? $session->id;

  // Record as donor (auto-confirmed)
  $stmt = db()->prepare("INSERT INTO donors (name,email,phone,amount,currency,method,tx_ref,message,status,provider,provider_payment_id)
                         VALUES (?,?,?,?,?,?,?,?,?,?,?)");
  $stmt->execute([
    'Online Donor', (string)$payerEmail, '-', $amountTotal, $currency,
    'Card (Stripe)', (string)$session->id, 'Stripe checkout donation', 'confirmed',
    'stripe', (string)$paymentId
  ]);
}

http_response_code(200);
echo "ok";
