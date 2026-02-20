<?php
// server/lib/mailer.php
declare(strict_types=1);
require_once __DIR__.'/../config/bootstrap.php';

/**
 * Lightweight email sender.
 * For production, configure SMTP using a library (PHPMailer) or transactional email (SendGrid/Mailgun).
 */
function send_email(string $to, string $subject, string $body): bool {
  $from = env('SMTP_FROM','orgsanjh.foundation@gmail.com');
  $headers = "From: {$from}\r\nContent-Type: text/plain; charset=utf-8\r\n";
  return @mail($to, $subject, $body, $headers);
}
