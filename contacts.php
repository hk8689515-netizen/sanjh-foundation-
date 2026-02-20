<?php
require_once __DIR__.'/_header.php';
require_once __DIR__.'/../server/config/db.php';

$rows = db()->query("SELECT * FROM contacts ORDER BY id DESC LIMIT 200")->fetchAll();
?>
<?php include __DIR__.'/_header.php'; ?>
<div class="card">
  <h2 style="margin:0 0 8px">Contact Messages</h2>
  <div class="small">Messages submitted from the contact page.</div>
</div>

<div class="card">
  <table>
    <thead><tr><th>Date</th><th>Name</th><th>Email</th><th>Message</th></tr></thead>
    <tbody>
      <?php foreach($rows as $r): ?>
        <tr>
          <td><?= htmlspecialchars($r['created_at']) ?></td>
          <td><?= htmlspecialchars($r['name']) ?></td>
          <td><?= htmlspecialchars($r['email']) ?></td>
          <td><?= nl2br(htmlspecialchars($r['message'])) ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

<?php include __DIR__.'/_footer.php'; ?>
