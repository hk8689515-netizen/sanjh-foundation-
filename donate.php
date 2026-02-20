<?php $active='donate'; ?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Donate — Sanjh Foundation</title>
  <link rel="stylesheet" href="/style.css">
  <link rel="icon" href="/assets/favicon.svg" type="image/svg+xml">
</head>
<body>
<?php include __DIR__.'/_header.php'; ?>

<div class="container">
  <div class="section-title"><h2>Donate</h2><div class="muted">Choose Pakistan wallets, bank, or international cards.</div></div>

  <div class="grid cols-3">
    <div class="card">
      <h3>JazzCash</h3>
      <p class="muted"><b>Number:</b> +92 329 2891698<br>Send donation and share screenshot on WhatsApp/email for receipt.</p>
      <a class="btn primary" href="#donation-form">Submit donation details</a>
    </div>

    <div class="card">
      <h3>easypaisa</h3>
      <p class="muted"><b>Number:</b> +92 329 2891698<br>Send donation and share screenshot for confirmation.</p>
      <a class="btn primary" href="#donation-form">Submit donation details</a>
    </div>

    <div class="card">
      <h3>International</h3>
      <p class="muted">Use cards via Stripe or PayPal (admin tracks all donations).</p>
      <a class="btn primary" href="#international">Pay by Card / PayPal</a>
    </div>
  </div>

  <div class="card" id="international">
    <h3>International Donations (Stripe / PayPal)</h3>
    <p class="muted">
      This website includes ready server-side endpoints for Stripe Checkout and a PayPal donate button placeholder.
      Add your live keys in <code>/server/config/.env</code>.
    </p>
    <div class="cta">
      <a class="btn primary" href="/server/payments/stripe/create-checkout-session.php?amount=10&currency=usd">Donate $10 (Stripe)</a>
      <a class="btn secondary" href="/server/payments/paypal/paypal-donate-link.php?amount=10&currency=USD">Donate $10 (PayPal)</a>
    </div>
    <p class="muted" style="margin-top:12px">
      Note: Stripe/PayPal links will work after you set keys and deploy on HTTPS hosting.
    </p>
  </div>

  <div class="card" id="donation-form">
    <h3>Donation Confirmation Form</h3>
    <p class="muted">For JazzCash/easypaisa/bank transfers: submit details to record your donation and issue a receipt.</p>

    <form method="post" action="/server/forms/submit_donation.php">
      <div class="form-row">
        <div>
          <label><b>Full Name</b></label>
          <input name="name" required placeholder="Your name">
        </div>
        <div>
          <label><b>Email</b></label>
          <input name="email" type="email" required placeholder="your@email.com">
        </div>
      </div>
      <div class="form-row">
        <div>
          <label><b>Phone</b></label>
          <input name="phone" required placeholder="+92...">
        </div>
        <div>
          <label><b>Amount</b></label>
          <input name="amount" type="number" step="0.01" required placeholder="e.g., 5000">
        </div>
      </div>
      <div class="form-row">
        <div>
          <label><b>Currency</b></label>
          <select name="currency" required>
            <option value="PKR">PKR</option>
            <option value="USD">USD</option>
            <option value="GBP">GBP</option>
            <option value="EUR">EUR</option>
          </select>
        </div>
        <div>
          <label><b>Method</b></label>
          <select name="method" required>
            <option>JazzCash</option>
            <option>easypaisa</option>
            <option>Bank Transfer</option>
          </select>
        </div>
      </div>

      <label><b>Transaction ID / Reference</b></label>
      <input name="tx_ref" required placeholder="Enter transaction/reference id">

      <label><b>Message (optional)</b></label>
      <textarea name="message" placeholder="Any note..."></textarea>

      <button class="btn primary" type="submit">Submit</button>
    </form>
  </div>
</div>

<?php include __DIR__.'/_footer.php'; ?>
</body>
</html>
