<?php
require_once __DIR__.'/../includes/auth.php'; require_role('pasien','dokter');
require_once __DIR__.'/../config/db.php';
$u = current_user();
if ($u['role']==='pasien') {
  $stmt = $pdo->prepare("SELECT a.*, d.nama AS dokter FROM appointments a JOIN users d ON d.id=a.dokter_id WHERE a.pasien_id=? ORDER BY a.tgl_kunjungan DESC, a.jam DESC");
  $stmt->execute([$u['id']]);
} else {
  $stmt = $pdo->prepare("SELECT a.*, p.nama AS pasien FROM appointments a JOIN users p ON p.id=a.pasien_id WHERE a.dokter_id=? ORDER BY a.tgl_kunjungan DESC");
  $stmt->execute([$u['id']]);
}
$rows = $stmt->fetchAll();
$pageTitle='Riwayat'; include __DIR__.'/../includes/header.php'; ?>
<h2>Riwayat Konsultasi (FR-13)</h2>
<table>
<thead><tr><th>Kode</th><th>Tanggal</th><th>Jam</th><th><?= $u['role']==='pasien'?'Dokter':'Pasien' ?></th><th>Keluhan</th><th>Status</th><th></th></tr></thead>
<tbody>
<?php foreach($rows as $r): ?>
<tr>
  <td><?= e($r['kode_tiket']) ?></td>
  <td><?= e($r['tgl_kunjungan']) ?></td>
  <td><?= e(substr($r['jam'],0,5)) ?></td>
  <td><?= e($u['role']==='pasien'?$r['dokter']:$r['pasien']) ?></td>
  <td><?= e($r['keluhan']) ?></td>
  <td><span class="badge"><?= e($r['status']) ?></span></td>
  <td class="actions"><a href="appointment_detail.php?id=<?= $r['id'] ?>">Detail</a></td>
</tr>
<?php endforeach; if(!$rows): ?><tr><td colspan="7" style="text-align:center;color:#888">Belum ada data</td></tr><?php endif; ?>
</tbody></table>
<?php include __DIR__.'/../includes/footer.php'; ?>
