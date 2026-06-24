<?php require_once __DIR__.'/auth.php'; $u = current_user(); ?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= isset($pageTitle) ? e($pageTitle).' · ' : '' ?>E-Clinic</title>
<link rel="stylesheet" href="<?= base_url() ?>/assets/css/style.css">
</head>
<body>
<header class="topbar">
  <div class="container nav">
    <a class="brand" href="<?= base_url() ?>/index.php">⚕ E-Clinic</a>
    <nav>
      <?php if ($u): ?>
        <?php if ($u['role']==='pasien'): ?>
          <a href="<?= base_url() ?>/pages/booking.php">Booking</a>
          <a href="<?= base_url() ?>/pages/riwayat.php">Riwayat</a>
          <a href="<?= base_url() ?>/pages/tagihan.php">Tagihan</a>
        <?php elseif ($u['role']==='dokter'): ?>
          <a href="<?= base_url() ?>/pages/dokter_jadwal.php">Jadwal Saya</a>
          <a href="<?= base_url() ?>/pages/dokter_pasien.php">Pasien Hari Ini</a>
        <?php elseif ($u['role']==='resepsionis'): ?>
          <a href="<?= base_url() ?>/pages/dashboard.php">Dashboard</a>
          <a href="<?= base_url() ?>/pages/resepsionis_kunjungan.php">Kunjungan</a>
          <a href="<?= base_url() ?>/pages/resepsionis_pasien.php">Pasien</a>
          <a href="<?= base_url() ?>/pages/resepsionis_kasir.php">Kasir</a>
        <?php elseif ($u['role']==='apoteker'): ?>
          <a href="<?= base_url() ?>/pages/apoteker_antrian.php">Antrian Resep</a>
          <a href="<?= base_url() ?>/pages/apoteker_stok.php">Stok Obat</a>
        <?php endif; ?>
        <span class="user"><?= e($u['nama']) ?> · <small><?= e($u['role']) ?></small></span>
        <a class="btn-ghost" href="<?= base_url() ?>/pages/logout.php">Keluar</a>
      <?php else: ?>
        <a href="<?= base_url() ?>/pages/login.php">Login</a>
        <a class="btn" href="<?= base_url() ?>/pages/register.php">Daftar</a>
      <?php endif; ?>
    </nav>
  </div>
</header>
<main class="container">
<?php if ($msg = flash('ok')): ?><div class="alert ok"><?= e($msg) ?></div><?php endif; ?>
<?php if ($msg = flash('err')): ?><div class="alert err"><?= e($msg) ?></div><?php endif; ?>
