<?php
require_once __DIR__.'/_header.php';
require_once __DIR__.'/../server/config/db.php';

$uploadDir = __DIR__.'/../public/uploads';
if (!is_dir($uploadDir)) mkdir($uploadDir, 0775, true);

if ($_SERVER['REQUEST_METHOD']==='POST' && ($_POST['action'] ?? '')==='upload') {
  $title = trim($_POST['title'] ?? 'Gallery item');
  if (!empty($_FILES['image']['name'])) {
    $tmp = $_FILES['image']['tmp_name'];
    $name = basename($_FILES['image']['name']);
    $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
    if (in_array($ext, ['jpg','jpeg','png','webp'])) {
      $safe = 'img_'.date('YmdHis').rand(100,999).'.'.$ext;
      move_uploaded_file($tmp, $uploadDir.'/'.$safe);
      $stmt = db()->prepare("INSERT INTO gallery_items (title,image_path) VALUES (?,?)");
      $stmt->execute([$title, '/uploads/'.$safe]);
    }
  }
  redirect('/admin/gallery.php');
}

$rows = db()->query("SELECT * FROM gallery_items ORDER BY id DESC LIMIT 200")->fetchAll();
?>
<?php include __DIR__.'/_header.php'; ?>
<div class="card">
  <h2 style="margin:0 0 8px">Gallery</h2>
  <div class="small">Upload photos (stored in /public/uploads).</div>
</div>

<div class="card">
  <h3 style="margin:0 0 10px">Upload Image</h3>
  <form method="post" enctype="multipart/form-data">
    <input type="hidden" name="action" value="upload">
    <label><b>Title</b></label>
    <input name="title" required>
    <label><b>Image</b></label>
    <input name="image" type="file" accept=".jpg,.jpeg,.png,.webp" required>
    <br><br>
    <button class="btn" type="submit">Upload</button>
  </form>
</div>

<div class="card">
  <h3 style="margin:0 0 10px">Items</h3>
  <table>
    <thead><tr><th>Preview</th><th>Title</th><th>Path</th><th>Date</th></tr></thead>
    <tbody>
      <?php foreach($rows as $r): ?>
        <tr>
          <td><img src="<?= htmlspecialchars($r['image_path']) ?>" style="width:90px;border-radius:10px"></td>
          <td><?= htmlspecialchars($r['title']) ?></td>
          <td class="small"><?= htmlspecialchars($r['image_path']) ?></td>
          <td class="small"><?= htmlspecialchars($r['created_at']) ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

<?php include __DIR__.'/_footer.php'; ?>
