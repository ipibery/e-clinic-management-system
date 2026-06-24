<?php
require_once __DIR__.'/../includes/auth.php';
require_once __DIR__.'/../config/db.php';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $email = trim($_POST['email'] ?? '');
    $pass = $_POST['password'] ?? '';
    $stmt = $pdo->prepare('SELECT * FROM users WHERE email=?');
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    if ($user && password_verify($pass, $user['password'])) {
        unset($user['password']);
        $_SESSION['user'] = $user;
        flash('ok','Selamat datang, '.$user['nama']);
        $r = $user['role'];
        $dest = $r==='pasien' ? '/eclinic/index.php'
              : ($r==='dokter' ? '/eclinic/pages/dokter_pasien.php'
              : ($r==='apoteker' ? '/eclinic/pages/apoteker_antrian.php'
              : '/eclinic/pages/dashboard.php'));
        header('Location: '.$dest); exit;
    }
    flash('err','Email atau password salah.');
}
$pageTitle='Login'; include __DIR__.'/../includes/header.php'; ?>
<div class="auth card">
  <h2>Masuk</h2>
  <form method="post">
    <div class="field"><label>Email</label><input type="email" name="email" required></div>
    <div class="field"><label>Password</label><input type="password" name="password" required></div>
    <button class="btn" type="submit">Masuk</button>
  </form>
  <p style="margin-top:14px;font-size:13px;color:var(--muted)">Belum punya akun? <a href="register.php">Daftar pasien</a>.</p>
  <details style="margin-top:10px;font-size:12px;color:var(--muted)">
    <summary>Akun demo (password: <b>password</b>)</summary>
    pasien@eclinic.test · dokter@eclinic.test · admin@eclinic.test · apoteker@eclinic.test
  </details>
</div>
<?php include __DIR__.'/../includes/footer.php'; ?>
