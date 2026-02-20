<?php
declare(strict_types=1);
require_once __DIR__.'/../server/config/db.php';
require_once __DIR__.'/../server/config/bootstrap.php';

session_start();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $email = trim($_POST['email'] ?? '');
  $password = (string)($_POST['password'] ?? '');

  $stmt = db()->prepare("SELECT * FROM admins WHERE email=? LIMIT 1");
  $stmt->execute([$email]);
  $admin = $stmt->fetch();

  if ($admin && password_verify($password, $admin['password_hash'])) {
    $_SESSION['admin_id'] = $admin['id'];
    redirect('/admin/dashboard.php');
  } else {
    $error = 'Invalid email or password.';
  }
}

?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Admin Login — Sanjh Foundation</title>
  <link rel="stylesheet" href="/admin/admin.css">
</head>
<body>
<div class="topbar"><div class="wrap" style="font-weight:900">Sanjh Foundation — Admin Login</div></div>
<div class="wrap">
  <div class="card" style="max-width:520px;margin:24px auto">
    <h2 style="margin:0 0 10px">Login</h2>
    <p class="small">First-time setup: run <code>server/scripts/init_admin.php</code> once.</p>
    <?php if ($error): ?><p style="color:#b00020;font-weight:800"><?= htmlspecialchars($error) ?></p><?php endif; ?>
    <form method="post">
      <label><b>Email</b></label>
      <input name="email" type="email" required>
      <br><br>
      <label><b>Password</b></label>
      <input name="password" type="password" required>
      <br><br>
      <button class="btn" type="submit">Login</button>
    </form>
  </div>
</div>
</body>
</html>
