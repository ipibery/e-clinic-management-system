<?php
require_once __DIR__.'/../includes/auth.php'; require_role('resepsionis');
require_once __DIR__.'/../config/db.php';
$rows = $pdo->query("SELECT id,nik,nama,email,no_hp,tgl_lahir FROM users WHERE role='pasien' ORDER BY nama")->fetchAll();
$pageTitle='Master Pasien'; include __DIR__.'/../includes/header.php'; ?>
<h2>Master Data Pasien</h2>
<table><thead><tr><th>NIK</th><th>Nama</th><th>Email</th><th>No HP</th><th>Tgl Lahir</th></tr></thead><tbody>
<?php foreach($rows as $r): ?><tr><td><?= e($r['nik']) ?></td><td><?= e($r['nama']) ?></td><td><?= e($r['email']) ?></td><td><?= e($r['no_hp']) ?></td><td><?= e($r['tgl_lahir']) ?></td></tr><?php endforeach; ?>
</tbody></table>
<?php include __DIR__.'/../includes/footer.php'; ?>
