<?php
require_once __DIR__.'/../includes/auth.php'; require_role('resepsionis');
require_once __DIR__.'/../config/db.php';
if (isset($_GET['arrive'])) {
    $pdo->prepare("UPDATE appointments SET status='arrived' WHERE id=?")->execute([(int)$_GET['arrive']]);
    flash('ok','Status diubah menjadi arrived.'); header('Location: resepsionis_kunjungan.php'); exit;
}
$today = $_GET['tgl'] ?? date('Y-m-d');
$s = $pdo->prepare("SELECT a.*, p.nama AS pasien, d.nama AS dokter FROM appointments a JOIN users p ON p.id=a.pasien_id JOIN users d ON d.id=a.dokter_id WHERE a.tgl_kunjungan=? ORDER BY a.jam");
$s->execute([$today]); $rows=$s->fetchAll();
$pageTitle='Kunjungan'; include __DIR__.'/../includes/header.php'; ?>
<h2>Kunjungan (FR-06)</h2>
<form class="row" style="margin-bottom:12px"><label>Tanggal</label><input type="date" name="tgl" value="<?= e($today) ?>"><button class="btn">Tampilkan</button></form>
<table><thead><tr><th>Jam</th><th>Tiket</th><th>Pasien</th><th>Dokter</th><th>Status</th><th></th></tr></thead><tbody>
<?php foreach($rows as $r): ?>
<tr><td><?= e(substr($r['jam'],0,5)) ?></td><td><?= e($r['kode_tiket']) ?></td><td><?= e($r['pasien']) ?></td><td><?= e($r['dokter']) ?></td>
<td><span class="badge"><?= e($r['status']) ?></span></td>
<td class="actions">
  <?php if($r['status']==='booked'): ?><a href="?arrive=<?= $r['id'] ?>">Tandai Hadir</a><?php endif; ?>
  <a href="appointment_detail.php?id=<?= $r['id'] ?>">Detail</a>
</td></tr>
<?php endforeach; ?>
</tbody></table>
<?php include __DIR__.'/../includes/footer.php'; ?>
