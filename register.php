<?php
require_once __DIR__.'/../includes/auth.php';
require_once __DIR__.'/../config/db.php';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $data = [
      'nik' => trim($_POST['nik']), 'nama'=>trim($_POST['nama']),
      'email'=>trim($_POST['email']), 'no_hp'=>trim($_POST['no_hp']),
      'tgl_lahir'=>$_POST['tgl_lahir'] ?: null,
      'pwd'=>password_hash($_POST['password'], PASSWORD_BCRYPT)
    ];
    try {
        $stmt = $pdo->prepare('INSERT INTO users(nik,nama,email,no_hp,tgl_lahir,password,role) VALUES(?,?,?,?,?,?,"pasien")');
        $stmt->execute([$data['nik'],$data['nama'],$data['email'],$data['no_hp'],$data['tgl_lahir'],$data['pwd']]);
        flash('ok','Registrasi berhasil. Silakan login.');
        header('Location: login.php'); exit;
    } catch (PDOException $e) { flash('err','Gagal daftar: '.$e->getMessage()); }
}
$pageTitle='Daftar'; include __DIR__.'/../includes/header.php'; ?>
<div class="auth card">
  <h2>Daftar Pasien (FR-01)</h2>
  <form method="post">
    <div class="field"><label>NIK</label><input name="nik" required></div>
    <div class="field"><label>Nama Lengkap</label><input name="nama" required></div>
    <div class="field"><label>Email</label><input type="email" name="email" required></div>
    <div class="field"><label>No. HP</label><input name="no_hp" required></div>
    <div class="field"><label>Tanggal Lahir</label><input type="date" name="tgl_lahir"></div>
    <div class="field"><label>Password</label><input type="password" name="password" required minlength="6"></div>
    <button class="btn" type="submit">Daftar</button>
  </form>
</div>
<?php include __DIR__.'/../includes/footer.php'; ?>
