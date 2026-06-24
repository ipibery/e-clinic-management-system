<?php
require_once __DIR__.'/../includes/auth.php'; require_role('dokter');
require_once __DIR__.'/../config/db.php';
$s = $pdo->prepare("SELECT * FROM jadwal_dokter WHERE dokter_id=? ORDER BY FIELD(hari,'Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu')");
$s->execute([$_SESSION['user']['id']]); $rows=$s->fetchAll();
$pageTitle='Jadwal Praktik'; include __DIR__.'/../includes/header.php'; ?>
<h2>Jadwal Praktik Saya</h2>
<table><thead><tr><th>Hari</th><th>Mulai</th><th>Selesai</th><th>Kuota</th></tr></thead><tbody>
<?php foreach($rows as $r): ?><tr><td><?= e($r['hari']) ?></td><td><?= e(substr($r['jam_mulai'],0,5)) ?></td><td><?= e(substr($r['jam_selesai'],0,5)) ?></td><td><?= $r['kuota'] ?></td></tr><?php endforeach; ?>
</tbody></table>
<?php include __DIR__.'/../includes/footer.php'; ?>
