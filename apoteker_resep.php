<?php
require_once __DIR__.'/../includes/auth.php'; require_role('apoteker');
require_once __DIR__.'/../config/db.php';
$id=(int)$_GET['id'];
$items = $pdo->prepare("SELECT ri.qty,ri.aturan_pakai,o.nama,o.satuan,o.stok FROM resep_item ri JOIN obat o ON o.id=ri.obat_id WHERE ri.resep_id=?");
$items->execute([$id]); $items=$items->fetchAll();
$pageTitle='Detail Resep'; include __DIR__.'/../includes/header.php'; ?>
<h2>Detail Resep #<?= $id ?></h2>
<table><thead><tr><th>Obat</th><th>Qty</th><th>Stok</th><th>Aturan Pakai</th></tr></thead><tbody>
<?php foreach($items as $i): ?><tr><td><?= e($i['nama']) ?></td><td><?= $i['qty'] ?> <?= e($i['satuan']) ?></td><td><?= $i['stok'] ?></td><td><?= e($i['aturan_pakai']) ?></td></tr><?php endforeach; ?>
</tbody></table>
<p><a href="apoteker_antrian.php">← Kembali</a></p>
<?php include __DIR__.'/../includes/footer.php'; ?>
