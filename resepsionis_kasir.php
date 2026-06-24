<?php
require_once __DIR__.'/../includes/auth.php'; require_role('resepsionis');
require_once __DIR__.'/../config/db.php';

// Generate / update tagihan when consult done
if (isset($_GET['gen'])) {
    $aid = (int)$_GET['gen'];
    $apt = $pdo->prepare("SELECT * FROM appointments WHERE id=?"); $apt->execute([$aid]); $apt=$apt->fetch();
    $biaya_konsul = 75000;
    $q = $pdo->prepare("SELECT COALESCE(SUM(o.harga*ri.qty),0) AS total FROM rekam_medis rm JOIN resep r ON r.rekam_medis_id=rm.id JOIN resep_item ri ON ri.resep_id=r.id JOIN obat o ON o.id=ri.obat_id WHERE rm.appointment_id=?");
    $q->execute([$aid]); $biaya_obat = (float)$q->fetchColumn();
    $total = $biaya_konsul + $biaya_obat;
    $exist = $pdo->prepare("SELECT id FROM tagihan WHERE appointment_id=?"); $exist->execute([$aid]); $t=$exist->fetch();
    if($t){
        $pdo->prepare("UPDATE tagihan SET biaya_konsultasi=?,biaya_obat=?,total=? WHERE id=?")->execute([$biaya_konsul,$biaya_obat,$total,$t['id']]);
    } else {
        $pdo->prepare("INSERT INTO tagihan(appointment_id,biaya_konsultasi,biaya_obat,total) VALUES(?,?,?,?)")->execute([$aid,$biaya_konsul,$biaya_obat,$total]);
    }
    flash('ok','Tagihan dibuat: Rp '.number_format($total,0,',','.'));
    header('Location: resepsionis_kasir.php'); exit;
}
if (isset($_GET['pay'])) {
    $tid = (int)$_GET['pay']; $metode = $_GET['m'] ?? 'tunai';
    $pdo->prepare("UPDATE tagihan SET status='lunas',metode=?,paid_at=NOW() WHERE id=?")->execute([$metode,$tid]);
    flash('ok','Pembayaran berhasil. Struk digital diterbitkan.');
    header('Location: resepsionis_kasir.php'); exit;
}

$rows = $pdo->query("SELECT t.*, a.kode_tiket, p.nama AS pasien FROM tagihan t JOIN appointments a ON a.id=t.appointment_id JOIN users p ON p.id=a.pasien_id ORDER BY t.id DESC")->fetchAll();
$pending = $pdo->query("SELECT a.id,a.kode_tiket,p.nama AS pasien FROM appointments a JOIN users p ON p.id=a.pasien_id LEFT JOIN tagihan t ON t.appointment_id=a.id WHERE a.status IN ('in_consult','done','arrived') AND t.id IS NULL")->fetchAll();
$pageTitle='Kasir'; include __DIR__.'/../includes/header.php'; ?>
<h2>Kasir (FR-11, FR-12)</h2>
<div class="card">
  <h3>Generate Tagihan</h3>
  <table><thead><tr><th>Tiket</th><th>Pasien</th><th></th></tr></thead><tbody>
  <?php foreach($pending as $p): ?><tr><td><?= e($p['kode_tiket']) ?></td><td><?= e($p['pasien']) ?></td><td><a class="btn" href="?gen=<?= $p['id'] ?>">Buat Tagihan</a></td></tr><?php endforeach; if(!$pending):?><tr><td colspan=3 style="color:#888;text-align:center">Tidak ada appointment menunggu tagihan</td></tr><?php endif; ?>
  </tbody></table>
</div>
<h3 style="margin-top:20px">Tagihan</h3>
<table><thead><tr><th>Tiket</th><th>Pasien</th><th>Total</th><th>Status</th><th>Metode</th><th></th></tr></thead><tbody>
<?php foreach($rows as $r): ?>
<tr><td><?= e($r['kode_tiket']) ?></td><td><?= e($r['pasien']) ?></td><td>Rp <?= number_format($r['total'],0,',','.') ?></td>
<td><span class="badge <?= $r['status']==='lunas'?'ok':'warn' ?>"><?= e($r['status']) ?></span></td><td><?= e($r['metode']) ?></td>
<td class="actions">
  <?php if($r['status']!=='lunas'): ?>
    <a href="?pay=<?= $r['id'] ?>&m=tunai">Bayar Tunai</a>
    <a href="?pay=<?= $r['id'] ?>&m=non_tunai">Non-Tunai</a>
  <?php else: ?>—<?php endif; ?>
</td></tr>
<?php endforeach; ?>
</tbody></table>
<?php include __DIR__.'/../includes/footer.php'; ?>
