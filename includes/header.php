<?php
require_once __DIR__ . '/../config.php';
$u = user();
$page = basename($_SERVER['PHP_SELF']);
$cur = fn($f) => $page === $f ? ' aria-current="page"' : '';

// Pelanggan TIDAK perlu masuk: situs langsung terbuka di beranda.
// Halaman login hanya dipakai admin ($u hanya terisi jika admin sudah masuk).
$authPage = ($page === 'login.php');
if ($u && $authPage) {
    header('Location: ' . ($u['role'] === 'admin' ? 'admin/index.php' : 'index.php'));
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title><?= e($title ?? 'Beranda') ?> - <?= e(SITE_NAME) ?></title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,500;12..96,800&family=DM+Sans:wght@400;500;700&display=swap" rel="stylesheet">
<meta name="theme-color" content="#6e4027">
<link rel="icon" type="image/png" href="assets/img/favicon.png">
<link rel="stylesheet" href="assets/style.css?v=<?= @filemtime(__DIR__ . '/../assets/style.css') ?>">
</head>
<body<?= !empty($clearCart) ? ' data-clear-cart="1"' : '' ?><?= (!empty($_SESSION['my_orders']) && !$authPage) ? ' data-orders="1"' : '' ?>>
<?php if ($authPage): ?>
<header class="nav nav-auth">
  <img class="auth-logo" src="assets/img/logo-bnb.png" alt="<?= e(SITE_NAME) ?> - <?= e(SITE_TAGLINE) ?>">
</header>
<?php else: ?>
<header class="nav" id="nav">
  <a class="brand" href="index.php"><span class="brand-mark"><img src="assets/img/logo-mark.png" alt=""></span><?= e(SITE_NAME) ?></a>
  <button class="nav-toggle" id="navToggle" aria-label="Buka menu" aria-expanded="false"><span></span><span></span></button>
  <nav class="nav-links" id="navLinks" aria-label="Navigasi utama">
    <a href="index.php"<?= $cur('index.php') ?>>Beranda</a>
    <a href="menu.php"<?= $cur('menu.php') ?>>Menu</a>
    <a href="cara-pesan.php"<?= $cur('cara-pesan.php') ?>>Cara Pesan</a>
    <a href="tentang.php"<?= $cur('tentang.php') ?>>Tentang</a>
    <a href="kontak.php"<?= $cur('kontak.php') ?>>Kontak</a>
    <a href="akun.php"<?= $cur('akun.php') ?>>Pesanan saya</a>
    <?php if ($u && $u['role'] === 'admin'): ?><a href="admin/index.php">Admin</a><?php endif; ?>
    <?php if ($u): ?><a class="only-mobile" href="logout.php">Keluar</a><?php endif; ?>
  </nav>
  <div class="nav-actions">
    <a class="cart-link" href="keranjang.php">Keranjang <span class="cart-count" id="cartCount">0</span></a>
    <?php if ($u): ?><a class="btn btn-ghost" href="logout.php">Keluar</a><?php endif; ?>
  </div>
</header>
<?php endif; ?>
<main>