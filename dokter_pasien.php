<?php
require_once __DIR__.'/../includes/auth.php'; require_role('dokter');
require_once __DIR__.'/../config/db.php';
$today = $_GET['tgl'] ?? date('Y-m-d');
$s = $pdo->prepare("SELECT a.*, p.nama AS pasien, p.nik FROM appointments a JOIN users p ON p.id=a.pasien_id WHERE a.dokter_id=? AND a.tgl_kunjungan=? ORDER BY a.jam");
$s->execute([$_SESSION['user']['id'],$today]); $rows=$s->fetchAll();
$pageTitle='Pasien Hari Ini'; include __DIR__.'/../includes/header.php'; ?>
<h2>Pasien — <?= e($today) ?></h2>
<form class="row" style="margin-bottom:12px"><label>Tanggal</label><input type="date" name="tgl" value="<?= e($today) ?>"><button class="btn">Tampilkan</button></form>
<table><thead><tr><th>Jam</th><th>Tiket</th><th>Pasien</th><th>NIK</th><th>Keluhan</th><th>Status</th><th></th></tr></thead><tbody>
<?php foreach($rows as $r): ?>
<tr><td><?= e(substr($r['jam'],0,5)) ?></td><td><?= e($r['kode_tiket']) ?></td><td><?= e($r['pasien']) ?></td><td><?= e($r['nik']) ?></td><td><?= e($r['keluhan']) ?></td>
<td><span class="badge"><?= e($r['status']) ?></span></td>
<td class="actions"><a href="dokter_rekam.php?aid=<?= $r['id'] ?>">Rekam Medis</a></td></tr>
<?php endforeach; if(!$rows): ?><tr><td colspan=7 style="text-align:center;color:#888">Tidak ada pasien</td></tr><?php endif; ?>
</tbody></table>
<?php include __DIR__.'/../includes/footer.php'; ?>
