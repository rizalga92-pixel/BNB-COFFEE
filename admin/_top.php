<?php
require_once __DIR__ . '/../config.php';
require_admin();
$cur = basename($_SERVER['PHP_SELF']);
$menu = [
  'kasir.php' => 'Kasir (live)',
  'index.php' => 'Dashboard',
  'pesanan.php' => 'Pesanan',
  'login_log.php' => 'Riwayat login',
  'produk.php' => 'Produk',
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title ?? 'Admin') ?> - Admin <?= e(SITE_NAME) ?></title>
<link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,500;12..96,800&family=DM+Sans:wght@400;500;700&display=swap" rel="stylesheet">
<link rel="icon" type="image/png" href="../assets/img/favicon.png">
<link rel="stylesheet" href="../assets/style.css?v=<?= @filemtime(__DIR__ . '/../assets/style.css') ?>">
</head>
<body>
<div class="adm">
  <aside class="adm-side">
    <div class="brand"><span class="brand-mark"><img src="../assets/img/logo-mark.png" alt=""></span>Admin</div>
    <?php foreach ($menu as $f => $label): ?>
      <a class="item<?= $cur === $f ? ' on' : '' ?>" href="<?= $f ?>"><?= $label ?></a>
    <?php endforeach; ?>
    <hr style="border-color:rgba(255,255,255,.15)">
    <a class="item" href="../index.php">Lihat situs</a>
    <a class="item" href="../logout.php">Keluar</a>
  </aside>
  <div class="adm-main">
