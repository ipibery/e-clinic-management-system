<?php
require_once __DIR__.'/../includes/auth.php'; require_role('apoteker');
require_once __DIR__.'/../config/db.php';

if (isset($_GET['siapkan'])) {
    $pdo->prepare("UPDATE resep SET status='disiapkan' WHERE id=?")->execute([(int)$_GET['siapkan']]);
    header('Location: apoteker_antrian.php'); exit;
}
if (isset($_GET['siap'])) {
    $rid = (int)$_GET['siap'];
    $pdo->beginTransaction();
    try {
        // kurangi stok (FR-10)
        $items = $pdo->prepare("SELECT obat_id,qty FROM resep_item WHERE resep_id=?"); $items->execute([$rid]);
        foreach($items as $it){
            $pdo->prepare("UPDATE obat SET stok = GREATEST(stok-?,0) WHERE id=?")->execute([$it['qty'],$it['obat_id']]);
        }
        $pdo->prepare("UPDATE resep SET status='siap' WHERE id=?")->execute([$rid]);
        $pdo->commit();
        flash('ok','Resep ditandai siap, stok obat dikurangi otomatis.');
    } catch(Exception $e){ $pdo->rollBack(); flash('err',$e->getMessage()); }
    header('Location: apoteker_antrian.php'); exit;
}
if (isset($_GET['serah'])) {
    $pdo->prepare("UPDATE resep SET status='diserahkan' WHERE id=?")->execute([(int)$_GET['serah']]);
    $rmid = $pdo->prepare("SELECT rekam_medis_id FROM resep WHERE id=?"); $rmid->execute([(int)$_GET['serah']]); $rmid=$rmid->fetchColumn();
    $aid = $pdo->prepare("SELECT appointment_id FROM rekam_medis WHERE id=?"); $aid->execute([$rmid]); $aid=$aid->fetchColumn();
    if($aid) $pdo->prepare("UPDATE appointments SET status='done' WHERE id=?")->execute([$aid]);
    header('Location: apoteker_antrian.php'); exit;
}

$rows = $pdo->query("SELECT r.id,r.status,r.created_at, p.nama AS pasien, d.nama AS dokter, a.kode_tiket
  FROM resep r
  JOIN rekam_medis rm ON rm.id=r.rekam_medis_id
  JOIN appointments a ON a.id=rm.appointment_id
  JOIN users p ON p.id=a.pasien_id
  JOIN users d ON d.id=a.dokter_id
  WHERE r.status!='diserahkan'
  ORDER BY r.created_at")->fetchAll();
$pageTitle='Antrian Resep'; include __DIR__.'/../includes/header.php'; ?>
<h2>Antrian Resep (FR-09)</h2>
<table><thead><tr><th>Waktu</th><th>Tiket</th><th>Pasien</th><th>Dokter</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
<?php foreach($rows as $r): ?>
<tr><td><?= e($r['created_at']) ?></td><td><?= e($r['kode_tiket']) ?></td><td><?= e($r['pasien']) ?></td><td><?= e($r['dokter']) ?></td>
<td><span class="badge"><?= e($r['status']) ?></span></td>
<td class="actions">
  <a href="apoteker_resep.php?id=<?= $r['id'] ?>">Lihat</a>
  <?php if($r['status']==='baru'): ?><a href="?siapkan=<?= $r['id'] ?>">Siapkan</a><?php endif; ?>
  <?php if($r['status']==='disiapkan'): ?><a href="?siap=<?= $r['id'] ?>">Tandai Siap</a><?php endif; ?>
  <?php if($r['status']==='siap'): ?><a href="?serah=<?= $r['id'] ?>">Serahkan</a><?php endif; ?>
</td></tr>
<?php endforeach; if(!$rows): ?><tr><td colspan=6 style="text-align:center;color:#888">Tidak ada antrian</td></tr><?php endif; ?>
</tbody></table>
<?php include __DIR__.'/../includes/footer.php'; ?>
