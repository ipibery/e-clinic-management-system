<?php
require_once __DIR__.'/../includes/auth.php'; require_login();
require_once __DIR__.'/../config/db.php';
$id = (int)$_GET['id'];
$apt = $pdo->prepare("SELECT a.*, p.nama AS pasien, d.nama AS dokter FROM appointments a JOIN users p ON p.id=a.pasien_id JOIN users d ON d.id=a.dokter_id WHERE a.id=?");
$apt->execute([$id]); $apt = $apt->fetch();
if(!$apt){ die('Tidak ditemukan'); }
$rm = $pdo->prepare("SELECT * FROM rekam_medis WHERE appointment_id=?"); $rm->execute([$id]); $rm=$rm->fetch();
$resep_items = [];
if($rm){
  $r = $pdo->prepare("SELECT id,status FROM resep WHERE rekam_medis_id=?"); $r->execute([$rm['id']]); $resep=$r->fetch();
  if($resep){
    $q = $pdo->prepare("SELECT ri.qty,ri.aturan_pakai,o.nama,o.satuan FROM resep_item ri JOIN obat o ON o.id=ri.obat_id WHERE ri.resep_id=?");
    $q->execute([$resep['id']]); $resep_items=$q->fetchAll();
  }
}
$tag = $pdo->prepare("SELECT * FROM tagihan WHERE appointment_id=?"); $tag->execute([$id]); $tag=$tag->fetch();
$pageTitle='Detail Appointment'; include __DIR__.'/../includes/header.php'; ?>
<h2>Detail Appointment <?= e($apt['kode_tiket']) ?></h2>
<div class="grid grid-3">
  <div class="card"><h3>Pasien</h3><p><?= e($apt['pasien']) ?></p></div>
  <div class="card"><h3>Dokter</h3><p><?= e($apt['dokter']) ?></p></div>
  <div class="card"><h3>Jadwal</h3><p><?= e($apt['tgl_kunjungan']) ?> · <?= e(substr($apt['jam'],0,5)) ?></p></div>
</div>
<div class="card" style="margin-top:16px">
  <h3>Rekam Medis</h3>
  <?php if($rm): ?>
    <p><b>Anamnesa:</b> <?= e($rm['anamnesa']) ?></p>
    <p><b>Diagnosa:</b> <?= e($rm['diagnosa']) ?></p>
    <p><b>Tindakan:</b> <?= e($rm['tindakan']) ?></p>
  <?php else: ?><p style="color:#888">Belum ada rekam medis.</p><?php endif; ?>
</div>
<div class="card" style="margin-top:16px">
  <h3>Resep</h3>
  <?php if($resep_items): ?>
    <table><thead><tr><th>Obat</th><th>Qty</th><th>Aturan Pakai</th></tr></thead><tbody>
    <?php foreach($resep_items as $i): ?><tr><td><?= e($i['nama']) ?></td><td><?= $i['qty'] ?> <?= e($i['satuan']) ?></td><td><?= e($i['aturan_pakai']) ?></td></tr><?php endforeach; ?>
    </tbody></table>
  <?php else: ?><p style="color:#888">Belum ada resep.</p><?php endif; ?>
</div>
<?php if($tag): ?>
<div class="card" style="margin-top:16px">
  <h3>Tagihan (FR-11, FR-12)</h3>
  <p>Konsultasi: Rp <?= number_format($tag['biaya_konsultasi'],0,',','.') ?></p>
  <p>Obat: Rp <?= number_format($tag['biaya_obat'],0,',','.') ?></p>
  <p><b>Total: Rp <?= number_format($tag['total'],0,',','.') ?></b> — <span class="badge <?= $tag['status']==='lunas'?'ok':'warn' ?>"><?= e($tag['status']) ?></span></p>
</div>
<?php endif; ?>
<?php include __DIR__.'/../includes/footer.php'; ?>
