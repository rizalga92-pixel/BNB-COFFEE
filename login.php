<?php
require 'config.php';
// Halaman ini khusus ADMIN. Pelanggan tidak perlu masuk.
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $email = strtolower(trim($_POST['email'] ?? ''));
    $pass = $_POST['password'] ?? '';
    $st = db()->prepare('SELECT * FROM users WHERE email=?');
    $st->execute([$email]);
    $u = $st->fetch();
    $ok = $u && $u['role'] === 'admin' && password_verify($pass, $u['password_hash']);
    log_login($u['id'] ?? null, $email, (bool)$ok);
    if ($ok) {
        session_regenerate_id(true);
        $_SESSION['user'] = ['id' => $u['id'], 'nama' => $u['nama'], 'email' => $u['email'], 'role' => $u['role']];
        header('Location: admin/index.php');
        exit;
    }
    $error = 'Email atau kata sandi salah. Periksa lagi lalu coba masuk kembali.';
}
$title = 'Masuk Admin';
require 'includes/header.php';
?>
<section class="auth">
  <form class="auth-card" method="post" novalidate>
    <h1>Masuk Admin</h1>
    <?php if ($error): ?><p class="alert" role="alert"><?= e($error) ?></p><?php endif; ?>
    <?= csrf_field() ?>
    <label>Email<input type="email" name="email" required autocomplete="email" value="<?= e($_POST['email'] ?? '') ?>"></label>
    <label>Kata sandi<input type="password" name="password" required autocomplete="current-password"></label>
    <button class="btn btn-primary" type="submit">Masuk</button>
    <p class="muted"><a href="index.php">Kembali ke beranda</a></p>
  </form>
</section>
<?php require 'includes/footer.php'; ?>
