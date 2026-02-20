<?php $active='home'; ?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Sanjh Foundation — NGO in Muzaffargarh</title>
  <link rel="stylesheet" href="/style.css">
  <link rel="icon" href="/assets/favicon.svg" type="image/svg+xml">
</head>
<body>
<?php include __DIR__.'/_header.php'; ?>

<section class="hero">
  <div class="hero-wrap">
    <h1>Together we can change lives.</h1>
    <p>
      Sanjh Foundation is a community-driven NGO based in Muzaffargarh working on education support, social welfare,
      environmental protection, and humanitarian relief.
    </p>
    <div class="cta">
      <a class="btn primary" href="/donate.php">Donate Now</a>
      <a class="btn secondary" href="/volunteer.php">Become a Volunteer</a>
    </div>
  </div>
</section>

<div class="container">
  <div class="kpis">
    <div class="card kpi"><div class="num">Transparent</div><div class="label">Donation records in admin panel</div></div>
    <div class="card kpi"><div class="num">Local + Global</div><div class="label">Pakistan + International donors</div></div>
    <div class="card kpi"><div class="num">Impact</div><div class="label">Education • Welfare • Environment</div></div>
    <div class="card kpi"><div class="num">Fast</div><div class="label">Online receipts & email confirmations</div></div>
  </div>

  <div class="section-title" style="margin-top:18px">
    <h2>What we do</h2>
    <div class="muted">Programs designed for sustainable, measurable impact.</div>
  </div>

  <div class="grid cols-3">
    <div class="card">
      <h3>📘 Education Support</h3>
      <p class="muted">Books, scholarships, tutoring, and school support for underserved children.</p>
    </div>
    <div class="card">
      <h3>❤️ Community Welfare</h3>
      <p class="muted">Food support, health assistance, and emergency relief for vulnerable families.</p>
    </div>
    <div class="card">
      <h3>🌿 Environment</h3>
      <p class="muted">Tree plantation, cleanliness drives, and awareness for a safer environment.</p>
    </div>
  </div>

  <div class="card" style="margin-top:16px">
    <h3>How your donation helps</h3>
    <p class="muted">
      Your contribution is used directly for program delivery. You can donate using Pakistani wallets (JazzCash / easypaisa),
      bank transfer, or international payments (Stripe / PayPal).
    </p>
    <a class="btn primary" href="/donate.php">Go to Donation Page</a>
  </div>
</div>

<?php include __DIR__.'/_footer.php'; ?>
</body>
</html>
