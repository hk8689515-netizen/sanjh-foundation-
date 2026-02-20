<?php $active='volunteer'; ?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Volunteer — Sanjh Foundation</title>
  <link rel="stylesheet" href="/style.css">
  <link rel="icon" href="/assets/favicon.svg" type="image/svg+xml">
</head>
<body>
<?php include __DIR__.'/_header.php'; ?>

<div class="container">
  <div class="section-title"><h2>Become a Volunteer</h2><div class="muted">Join our field activities and community programs.</div></div>

  <div class="card">
    <form method="post" action="/server/forms/submit_volunteer.php">
      <div class="form-row">
        <div>
          <label><b>Full Name</b></label>
          <input name="name" required placeholder="Full name">
        </div>
        <div>
          <label><b>Email</b></label>
          <input name="email" type="email" required placeholder="email">
        </div>
      </div>
      <div class="form-row">
        <div>
          <label><b>Phone</b></label>
          <input name="phone" required placeholder="+92...">
        </div>
        <div>
          <label><b>City</b></label>
          <input name="city" required placeholder="Muzaffargarh">
        </div>
      </div>
      <label><b>Area of Interest</b></label>
      <select name="interest" required>
        <option value="">Select</option>
        <option>Education</option>
        <option>Welfare</option>
        <option>Environment</option>
        <option>Relief Work</option>
        <option>Fundraising</option>
        <option>Media & Outreach</option>
      </select>

      <label><b>Message (optional)</b></label>
      <textarea name="message" placeholder="How would you like to help?"></textarea>

      <button class="btn primary" type="submit">Submit</button>
    </form>
  </div>
</div>

<?php include __DIR__.'/_footer.php'; ?>
</body>
</html>
