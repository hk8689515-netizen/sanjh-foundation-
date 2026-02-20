<?php $active='contact'; ?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Contact — Sanjh Foundation</title>
  <link rel="stylesheet" href="/style.css">
  <link rel="icon" href="/assets/favicon.svg" type="image/svg+xml">
</head>
<body>
<?php include __DIR__.'/_header.php'; ?>

<div class="container">
  <div class="section-title"><h2>Contact</h2><div class="muted">We will respond as soon as possible.</div></div>

  <div class="grid cols-3">
    <div class="card">
      <h3>Phone</h3>
      <p class="muted">+92 329 2891698</p>
    </div>
    <div class="card">
      <h3>Email</h3>
      <p class="muted">orgsanjh.foundation@gmail.com</p>
    </div>
    <div class="card">
      <h3>City</h3>
      <p class="muted">Muzaffargarh, Pakistan</p>
    </div>
  </div>

  <div class="card" style="margin-top:16px">
    <h3>Send a message</h3>
    <form method="post" action="/server/forms/submit_contact.php">
      <div class="form-row">
        <div>
          <label><b>Name</b></label>
          <input name="name" required>
        </div>
        <div>
          <label><b>Email</b></label>
          <input name="email" type="email" required>
        </div>
      </div>
      <label><b>Message</b></label>
      <textarea name="message" required></textarea>
      <button class="btn primary" type="submit">Send</button>
    </form>
  </div>
</div>

<?php include __DIR__.'/_footer.php'; ?>
</body>
</html>
