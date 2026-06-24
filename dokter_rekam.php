<?php
require_once __DIR__.'/../includes/auth.php'; require_role('dokter');
require_once __DIR__.'/../config/db.php';
$aid = (int)$_GET['aid'];
$apt = $pdo->prepare("SELECT a.*, p.nama AS pasien FROM appointments a JOIN users p ON p.id=a.pasien_id WHERE a.id=? AND a.dokter_id=?");
$apt->execute([$aid,$_SESSION['user']['id']]); $apt=$apt->fetch();
if(!$apt) die('Akses ditolak');

if ($_SERVER['REQUEST_METHOD']==='POST') {
    $pdo->beginTransaction();
    try {
        // upsert rekam medis
        $r = $pdo->prepare("SELECT id FROM rekam_medis WHERE appointment_id=?"); $r->execute([$aid]); $rm=$r->fetch();
        if($rm){
            $pdo->prepare("UPDATE rekam_medis SET anamnesa=?,diagnosa=?,tindakan=? WHERE id=?")
                ->execute([$_POST['anamnesa'],$_POST['diagnosa'],$_POST['tindakan'],$rm['id']]);
            $rm_id=$rm['id'];
        } else {
            $pdo->prepare("INSERT INTO rekam_medis(appointment_id,pasien_id,dokter_id,anamnesa,diagnosa,tindakan) VALUES(?,?,?,?,?,?)")
                ->execute([$aid,$apt['pasien_id'],$_SESSION['user']['id'],$_POST['anamnesa'],$_POST['diagnosa'],$_POST['tindakan']]);
            $rm_id=$pdo->lastInsertId();
        }
        // resep (replace)
        $pdo->prepare("DELETE FROM resep WHERE rekam_medis_id=?")->execute([$rm_id]);
        $obat_ids = $_POST['obat_id'] ?? []; $qtys=$_POST['qty']??[]; $aturans=$_POST['aturan']??[];
        if (array_filter($obat_ids)) {
            $pdo->prepare("INSERT INTO resep(rekam_medis_id) VALUES(?)")->execute([$rm_id]);
            $rid=$pdo->lastInsertId();
            $ins=$pdo->prepare("INSERT INTO resep_item(resep_id,obat_id,qty,aturan_pakai) VALUES(?,?,?,?)");
            foreach($obat_ids as $i=>$oid){ if($oid) $ins->execute([$rid,$oid,(int)$qtys[$i],$aturans[$i]]); }
        }
        $pdo->prepare("UPDATE appointments SET status='in_consult' WHERE id=?")->execute([$aid]);
        $pdo->commit();
        flash('ok','Rekam medis & resep tersimpan. Dikirim ke antrian apoteker.');
        header('Location: dokter_pasien.php'); exit;
    } catch(Exception $e){ $pdo->rollBack(); flash('err',$e->getMessage()); }
}

$rm = $pdo->prepare("SELECT * FROM rekam_medis WHERE appointment_id=?"); $rm->execute([$aid]); $rm=$rm->fetch();
$obats = $pdo->query("SELECT id,kode,nama,stok FROM obat ORDER BY nama")->fetchAll();
$existing_items=[]; if($rm){
  $q=$pdo->prepare("SELECT ri.* FROM resep r JOIN resep_item ri ON ri.resep_id=r.id WHERE r.rekam_medis_id=?");
  $q->execute([$rm['id']]); $existing_items=$q->fetchAll();
}
$pageTitle='Rekam Medis'; include __DIR__.'/../includes/header.php'; ?>
<h2>Rekam Medis — <?= e($apt['pasien']) ?> (<?= e($apt['kode_tiket']) ?>)</h2>
<form method="post" class="card">
  <div class="field"><label>Anamnesa</label><textarea name="anamnesa"><?= e($rm['anamnesa']??'') ?></textarea></div>
  <div class="field"><label>Diagnosa</label><textarea name="diagnosa"><?= e($rm['diagnosa']??'') ?></textarea></div>
  <div class="field"><label>Tindakan</label><textarea name="tindakan"><?= e($rm['tindakan']??'') ?></textarea></div>
  <h3>Resep Digital (FR-08)</h3>
  <div id="items">
    <?php $count = max(count($existing_items),1); for($i=0;$i<$count;$i++): $it=$existing_items[$i]??null; ?>
    <div class="row" style="margin-bottom:8px">
      <select name="obat_id[]" style="flex:2">
        <option value="">— Pilih obat —</option>
        <?php foreach($obats as $o): ?><option value="<?= $o['id'] ?>" <?= ($it && $it['obat_id']==$o['id'])?'selected':'' ?>><?= e($o['nama']) ?> (stok <?= $o['stok'] ?>)</option><?php endforeach; ?>
      </select>
      <input type="number" name="qty[]" min="1" value="<?= $it['qty']??1 ?>" style="width:80px">
      <input name="aturan[]" placeholder="3x1 sesudah makan" value="<?= e($it['aturan_pakai']??'') ?>" style="flex:2">
    </div>
    <?php endfor; ?>
  </div>
  <button type="button" class="btn-ghost" onclick="document.getElementById('items').insertAdjacentHTML('beforeend', document.querySelector('#items .row').outerHTML.replace(/selected/g,''))">+ Tambah obat</button>
  <div style="margin-top:14px"><button class="btn">Simpan & Kirim ke Apoteker</button></div>
</form>
<?php include __DIR__.'/../includes/footer.php'; ?>
