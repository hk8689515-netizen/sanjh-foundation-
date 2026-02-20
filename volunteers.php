<?php
require_once __DIR__.'/_header.php';
require_once __DIR__.'/../server/config/db.php';

if (isset($_POST['action'], $_POST['id']) && $_POST['action']==='set_status') {
  $id = (int)$_POST['id'];
  $status = $_POST['status'] ?? 'new';
  $stmt = db()->prepare("UPDATE volunteers SET status=? WHERE id=?");
  $stmt->execute([$status,$id]);
  redirect('/admin/volunteers.php');
}

$rows = db()->query("SELECT * FROM volunteers ORDER BY id DESC LIMIT 200")->fetchAll();
?>
<?php include __DIR__.'/_header.php'; ?>
<div class="card">
  <h2 style="margin:0 0 8px">Volunteers</h2>
  <div class="small">Review and manage volunteer registrations.</div>
</div>

<div class="card">
  <table>
    <thead><tr><th>Date</th><th>Name</th><th>Email</th><th>Phone</th><th>City</th><th>Interest</th><th>Status</th><th>Action</th></tr></thead>
    <tbody>
      <?php foreach($rows as $r): ?>
        <tr>
          <td><?= htmlspecialchars($r['created_at']) ?></td>
          <td><?= htmlspecialchars($r['name']) ?></td>
          <td><?= htmlspecialchars($r['email']) ?></td>
          <td><?= htmlspecialchars($r['phone']) ?></td>
          <td><?= htmlspecialchars($r['city']) ?></td>
          <td><?= htmlspecialchars($r['interest']) ?></td>
          <td><b><?= htmlspecialchars($r['status']) ?></b></td>
          <td>
            <form method="post" style="display:flex;gap:8px;align-items:center">
              <input type="hidden" name="action" value="set_status">
              <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
              <select name="status">
                <option <?= $r['status']==='new'?'selected':'' ?>>new</option>
                <option <?= $r['status']==='contacted'?'selected':'' ?>>contacted</option>
                <option <?= $r['status']==='approved'?'selected':'' ?>>approved</option>
                <option <?= $r['status']==='rejected'?'selected':'' ?>>rejected</option>
              </select>
              <button class="btn" type="submit">Save</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

<?php include __DIR__.'/_footer.php'; ?>
