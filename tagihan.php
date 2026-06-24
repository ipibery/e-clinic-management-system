<?php
require_once __DIR__.'/../includes/auth.php'; require_role('pasien');
require_once __DIR__.'/../config/db.php';
$s = $pdo->prepare("SELECT t.*, a.kode_tiket, a.tgl_kunjungan FROM tagihan t JOIN appointments a ON a.id=t.appointment_id WHERE a.pasien_id=? ORDER BY t.id DESC");
$s->execute([$_SESSION['user']['id']]); $rows=$s->fetchAll();
$pageTitle='Tagihan'; include __DIR__.'/../includes/header.php'; ?>
<h2>Tagihan Saya</h2>
<table><thead><tr><th>Tiket</th><th>Tanggal</th><th>Total</th><th>Metode</th><th>Status</th></tr></thead><tbody>
<?php foreach($rows as $r): ?>
<tr><td><?= e($r['kode_tiket']) ?></td><td><?= e($r['tgl_kunjungan']) ?></td>
<td>Rp <?= number_format($r['total'],0,',','.') ?></td>
<td><?= e($r['metode']) ?></td>
<td><span class="badge <?= $r['status']==='lunas'?'ok':'warn' ?>"><?= e($r['status']) ?></span></td></tr>
<?php endforeach; if(!$rows): ?><tr><td colspan=5 style="text-align:center;color:#888">Belum ada tagihan</td></tr><?php endif; ?>
</tbody></table>
<?php include __DIR__.'/../includes/footer.php'; ?>
