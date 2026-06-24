<?php
require_once __DIR__.'/../includes/auth.php'; require_role('apoteker');
require_once __DIR__.'/../config/db.php';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $pdo->prepare("UPDATE obat SET stok=?,harga=?,stok_min=? WHERE id=?")
        ->execute([(int)$_POST['stok'],(float)$_POST['harga'],(int)$_POST['stok_min'],(int)$_POST['id']]);
    flash('ok','Stok obat diperbarui.'); header('Location: apoteker_stok.php'); exit;
}
$rows = $pdo->query("SELECT * FROM obat ORDER BY nama")->fetchAll();
$pageTitle='Stok Obat'; include __DIR__.'/../includes/header.php'; ?>
<h2>Stok Obat</h2>
<table><thead><tr><th>Kode</th><th>Nama</th><th>Harga</th><th>Stok</th><th>Stok Min</th><th>Status</th><th></th></tr></thead><tbody>
<?php foreach($rows as $r): ?>
<tr>
<form method="post">
  <td><?= e($r['kode']) ?><input type="hidden" name="id" value="<?= $r['id'] ?>"></td>
  <td><?= e($r['nama']) ?></td>
  <td><input name="harga" value="<?= $r['harga'] ?>" style="width:100px"></td>
  <td><input name="stok" type="number" value="<?= $r['stok'] ?>" style="width:80px"></td>
  <td><input name="stok_min" type="number" value="<?= $r['stok_min'] ?>" style="width:70px"></td>
  <td><?php if($r['stok']<=$r['stok_min']): ?><span class="badge err">Rendah</span><?php else: ?><span class="badge ok">Aman</span><?php endif; ?></td>
  <td><button class="btn">Update</button></td>
</form>
</tr>
<?php endforeach; ?>
</tbody></table>
<?php include __DIR__.'/../includes/footer.php'; ?>
