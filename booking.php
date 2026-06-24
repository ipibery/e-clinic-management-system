<?php
require_once __DIR__.'/../includes/auth.php'; require_role('pasien');
require_once __DIR__.'/../config/db.php';

if ($_SERVER['REQUEST_METHOD']==='POST') {
    $dokter_id = (int)$_POST['dokter_id'];
    $tgl = $_POST['tgl_kunjungan']; $jam = $_POST['jam'];
    $keluhan = trim($_POST['keluhan']);
    $kode = 'TKT'.strtoupper(bin2hex(random_bytes(3)));
    $stmt = $pdo->prepare('INSERT INTO appointments(kode_tiket,pasien_id,dokter_id,tgl_kunjungan,jam,keluhan) VALUES(?,?,?,?,?,?)');
    $stmt->execute([$kode,$_SESSION['user']['id'],$dokter_id,$tgl,$jam,$keluhan]);
    flash('ok',"Booking berhasil! Kode tiket: $kode (notifikasi terkirim via WA/Email - simulasi)");
    header('Location: riwayat.php'); exit;
}

$dokters = $pdo->query("SELECT u.id,u.nama,u.spesialis,
  GROUP_CONCAT(CONCAT(j.hari,' ',TIME_FORMAT(j.jam_mulai,'%H:%i'),'-',TIME_FORMAT(j.jam_selesai,'%H:%i')) SEPARATOR ' · ') AS jadwal
  FROM users u LEFT JOIN jadwal_dokter j ON j.dokter_id=u.id
  WHERE u.role='dokter' GROUP BY u.id")->fetchAll();
$pageTitle='Booking'; include __DIR__.'/../includes/header.php'; ?>
<h2>Booking Dokter (FR-03, FR-04)</h2>
<div class="card">
  <form method="post" class="grid grid-3" style="align-items:end">
    <div class="field"><label>Dokter</label>
      <select name="dokter_id" required>
        <?php foreach($dokters as $d): ?>
          <option value="<?= $d['id'] ?>"><?= e($d['nama']) ?> — <?= e($d['spesialis']) ?> (<?= e($d['jadwal'] ?: 'belum ada jadwal') ?>)</option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="field"><label>Tanggal</label><input type="date" name="tgl_kunjungan" required min="<?= date('Y-m-d') ?>"></div>
    <div class="field"><label>Jam</label><input type="time" name="jam" required></div>
    <div class="field" style="grid-column:1/-1"><label>Keluhan</label><textarea name="keluhan" placeholder="Ceritakan keluhan singkat..."></textarea></div>
    <div><button class="btn">Booking Sekarang</button></div>
  </form>
</div>
<?php include __DIR__.'/../includes/footer.php'; ?>
