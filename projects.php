<?php
require_once __DIR__.'/_header.php';
require_once __DIR__.'/../server/config/db.php';

if ($_SERVER['REQUEST_METHOD']==='POST' && ($_POST['action'] ?? '')==='create') {
  $title = trim($_POST['title'] ?? '');
  $cat = trim($_POST['category'] ?? '');
  $short = trim($_POST['short_desc'] ?? '');
  $body = trim($_POST['body'] ?? '');
  if ($title && $cat && $short) {
    $stmt = db()->prepare("INSERT INTO projects (title,category,short_desc,body,is_active) VALUES (?,?,?,?,1)");
    $stmt->execute([$title,$cat,$short,$body]);
  }
  redirect('/admin/projects.php');
}

if (isset($_POST['action'], $_POST['id']) && $_POST['action']==='toggle') {
  $id = (int)$_POST['id'];
  db()->prepare("UPDATE projects SET is_active = 1 - is_active WHERE id=?")->execute([$id]);
  redirect('/admin/projects.php');
}

$rows = db()->query("SELECT * FROM projects ORDER BY id DESC LIMIT 200")->fetchAll();
?>
<?php include __DIR__.'/_header.php'; ?>
<div class="card">
  <h2 style="margin:0 0 8px">Projects</h2>
  <div class="small">Add/edit projects (this is the CMS part).</div>
</div>

<div class="card">
  <h3 style="margin:0 0 10px">Add New Project</h3>
  <form method="post">
    <input type="hidden" name="action" value="create">
    <div style="display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px">
      <div>
        <label><b>Title</b></label>
        <input name="title" required>
      </div>
      <div>
        <label><b>Category</b></label>
        <select name="category" required>
          <option>Education</option>
          <option>Welfare</option>
          <option>Environment</option>
          <option>Relief</option>
        </select>
      </div>
    </div>
    <label><b>Short description</b></label>
    <input name="short_desc" required>
    <label><b>Details (optional)</b></label>
    <textarea name="body"></textarea>
    <button class="btn" type="submit">Create</button>
  </form>
</div>

<div class="card">
  <h3 style="margin:0 0 10px">All Projects</h3>
  <table>
    <thead><tr><th>Title</th><th>Category</th><th>Status</th><th>Action</th></tr></thead>
    <tbody>
      <?php foreach($rows as $r): ?>
        <tr>
          <td><?= htmlspecialchars($r['title']) ?></td>
          <td><?= htmlspecialchars($r['category']) ?></td>
          <td><b><?= $r['is_active'] ? 'active' : 'hidden' ?></b></td>
          <td>
            <form method="post">
              <input type="hidden" name="action" value="toggle">
              <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
              <button class="btn secondary" type="submit"><?= $r['is_active'] ? 'Hide' : 'Show' ?></button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

<?php include __DIR__.'/_footer.php'; ?>
