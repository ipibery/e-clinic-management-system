<?php
require_once __DIR__.'/../includes/auth.php'; require_role('resepsionis');
require_once __DIR__.'/../config/db.php';
$today = date('Y-m-d');
$kunjungan = $pdo->prepare("SELECT COUNT(*) FROM appointments WHERE tgl_kunjungan=?"); $kunjungan->execute([$today]); $kunjungan=$kunjungan->fetchColumn();
$pendapatan = $pdo->prepare("SELECT COALESCE(SUM(total),0) FROM tagihan WHERE DATE(paid_at)=? AND status='lunas'"); $pendapatan->execute([$today]); $pendapatan=$pendapatan->fetchColumn();
$stok_rendah = $pdo->query("SELECT COUNT(*) FROM obat WHERE stok <= stok_min")->fetchColumn();
$pending_resep = $pdo->query("SELECT COUNT(*) FROM resep WHERE status IN ('baru','disiapkan')")->fetchColumn();
$pageTitle='Dashboard'; include __DIR__.'/../includes/header.php'; ?>
<h2>Dashboard Harian (FR-14) — <?= e($today) ?></h2>
<div class="grid grid-4">
  <div class="card"><p>Kunjungan</p><div class="stat"><?= $kunjungan ?></div></div>
  <div class="card"><p>Pendapatan</p><div class="stat">Rp <?= number_format($pendapatan,0,',','.') ?></div></div>
  <div class="card"><p>Stok Obat Rendah</p><div class="stat" style="color:#dc2626"><?= $stok_rendah ?></div></div>
  <div class="card"><p>Resep Pending</p><div class="stat"><?= $pending_resep ?></div></div>
</div>
<?php include __DIR__.'/../includes/footer.php'; ?>
