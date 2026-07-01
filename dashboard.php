<?php
require_once __DIR__.'/../includes/auth.php';
require_role('resepsionis');
require_once __DIR__.'/../config/db.php';

$today = date('Y-m-d');

// Kunjungan Hari Ini
$kunjungan = $pdo->prepare("
SELECT COUNT(*)
FROM appointments
WHERE tgl_kunjungan=?
");
$kunjungan->execute([$today]);
$kunjungan = $kunjungan->fetchColumn();

// Pendapatan Hari Ini
$pendapatan = $pdo->prepare("
SELECT COALESCE(SUM(total),0)
FROM tagihan
WHERE DATE(paid_at)=?
AND status='lunas'
");
$pendapatan->execute([$today]);
$pendapatan = $pendapatan->fetchColumn();

// Obat Stok Rendah
$stok_rendah = $pdo->query("
SELECT COUNT(*)
FROM obat
WHERE stok <= stok_min
")->fetchColumn();

// Resep Pending
$pending_resep = $pdo->query("
SELECT COUNT(*)
FROM resep
WHERE status IN ('baru','disiapkan')
")->fetchColumn();

// Total Pasien
$total_pasien = $pdo->query("
SELECT COUNT(*)
FROM users
WHERE role='pasien'
")->fetchColumn();

// Total Dokter
$total_dokter = $pdo->query("
SELECT COUNT(*)
FROM users
WHERE role='dokter'
")->fetchColumn();


$appointments = $pdo->query("
SELECT
a.tgl_kunjungan,
a.status,
u.nama AS pasien
FROM appointments a
JOIN users u ON u.id = a.pasien_id
ORDER BY a.id DESC
LIMIT 5
")->fetchAll();

$pageTitle='Dashboard';
include __DIR__.'/../includes/header.php';
?>

<h2>Dashboard Resepsionis</h2>

<p style="color:#666;margin-bottom:20px;">
<?= e($today) ?>
</p>

<div class="grid grid-3">

<div class="card">
<p>Total Pasien</p>
<div class="stat"><?= $total_pasien ?></div>
</div>

<div class="card">
<p>Total Dokter</p>
<div class="stat"><?= $total_dokter ?></div>
</div>

<div class="card">
<p>Kunjungan Hari Ini</p>
<div class="stat"><?= $kunjungan ?></div>
</div>

<div class="card">
<p>Pendapatan Hari Ini</p>
<div class="stat">
Rp <?= number_format($pendapatan,0,',','.') ?>
</div>
</div>

<div class="card">
<p>Resep Pending</p>
<div class="stat">
<?= $pending_resep ?>
</div>
</div>

<div class="card">
<p>Obat Stok Rendah</p>
<div class="stat" style="color:#dc2626">
<?= $stok_rendah ?>
</div>
</div>

</div>

<br>

<div class="card">

<h3>Appointment Terbaru</h3>

<table width="100%" cellpadding="8">

<tr style="background:#f5f5f5;">
<th align="left">Pasien</th>
<th align="left">Tanggal</th>
<th align="left">Status</th>
</tr>

<?php foreach($appointments as $a): ?>

<tr>

<td><?= e($a['pasien']) ?></td>

<td><?= e($a['tgl_kunjungan']) ?></td>

<td><?= e($a['status']) ?></td>

</tr>

<?php endforeach; ?>

</table>

</div>

<br>

<div class="grid grid-2">

<div class="card">

<h3>Informasi</h3>

<p>Selamat datang di Dashboard Resepsionis.</p>

<p>
Gunakan menu di samping untuk mengelola
booking pasien, kasir, dan data pasien.
</p>

</div>

</div>

<?php include __DIR__.'/../includes/footer.php'; ?>
