<?php
require_once __DIR__.'/_header.php';
require_once __DIR__.'/../server/config/db.php';

$donors = db()->query("SELECT COUNT(*) c FROM donors")->fetch()['c'] ?? 0;
$confirmed = db()->query("SELECT COUNT(*) c FROM donors WHERE status='confirmed'")->fetch()['c'] ?? 0;
$vols = db()->query("SELECT COUNT(*) c FROM volunteers")->fetch()['c'] ?? 0;
$contacts = db()->query("SELECT COUNT(*) c FROM contacts")->fetch()['c'] ?? 0;

$recent = db()->query("SELECT * FROM donors ORDER BY id DESC LIMIT 10")->fetchAll();
?>
<?php include __DIR__.'/_header.php'; ?>
<div class="card">
  <h2 style="margin:0 0 8px">Dashboard</h2>
  <div class="small">Quick overview</div>
</div>

<div class="card">
  <div style="display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:12px">
    <div><div style="font-weight:900;font-size:22px"><?= (int)$donors ?></div><div class="small">Total donations</div></div>
    <div><div style="font-weight:900;font-size:22px"><?= (int)$confirmed ?></div><div class="small">Confirmed payments</div></div>
    <div><div style="font-weight:900;font-size:22px"><?= (int)$vols ?></div><div class="small">Volunteers</div></div>
    <div><div style="font-weight:900;font-size:22px"><?= (int)$contacts ?></div><div class="small">Messages</div></div>
  </div>
</div>

<div class="card">
  <h3 style="margin:0 0 10px">Recent donations</h3>
  <table>
    <thead><tr><th>Date</th><th>Name</th><th>Amount</th><th>Method</th><th>Status</th></tr></thead>
    <tbody>
      <?php foreach($recent as $d): ?>
        <tr>
          <td><?= htmlspecialchars($d['created_at']) ?></td>
          <td><?= htmlspecialchars($d['name']) ?></td>
          <td><?= htmlspecialchars($d['amount'].' '.$d['currency']) ?></td>
          <td><?= htmlspecialchars($d['method']) ?></td>
          <td><b><?= htmlspecialchars($d['status']) ?></b></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

<?php include __DIR__.'/_footer.php'; ?>
