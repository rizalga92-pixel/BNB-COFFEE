</main>
<footer class="footer<?= empty($authPage) ? ' has-tabbar' : '' ?>">
  <?php if (empty($authPage)): ?>
  <div class="footer-grid">
    <div>
      <div class="brand"><span class="brand-mark"><img src="assets/img/logo-mark.png" alt=""></span><?= e(SITE_NAME) ?></div>
      <p><?= e(SITE_TAGLINE) ?></p>
      <p><a href="tentang.php">Tentang kami</a> &nbsp; <a href="cara-pesan.php">Cara pesan</a> &nbsp; <a href="kontak.php">Kontak</a></p>
    </div>
    <div>
      <h4>Kunjungi kami</h4>
      <p><?= e(SITE_ALAMAT) ?><br><?= e(SITE_JAM) ?></p>
    </div>
    <div>
      <h4>Pesan lewat WhatsApp</h4>
      <p><a href="https://wa.me/<?= e(SITE_WA) ?>" target="_blank" rel="noopener">Chat sekarang</a></p>
    </div>
  </div>
  <?php endif; ?>
  <p class="copy">&copy; <?= date('Y') ?> <?= e(SITE_NAME) ?><?php if (empty($authPage)): ?> &middot; <a href="login.php">Admin</a><?php endif; ?></p>
</footer>
<?php if (empty($authPage)): ?>
<nav class="tabbar" aria-label="Navigasi bawah">
  <a href="index.php"<?= $cur('index.php') ?>><span class="ti">🏠</span><span>Beranda</span></a>
  <a href="menu.php"<?= $cur('menu.php') ?>><span class="ti">☕</span><span>Menu</span></a>
  <a href="keranjang.php"<?= $cur('keranjang.php') ?>><span class="ti">🛒<b class="cart-count">0</b></span><span>Keranjang</span></a>
  <a href="akun.php"<?= $cur('akun.php') ?>><span class="ti">🧾</span><span>Pesanan</span></a>
</nav>
<?php endif; ?>
<script src="assets/app.js?v=<?= @filemtime(__DIR__ . '/../assets/app.js') ?>"></script>
<script src="assets/notif.js?v=<?= @filemtime(__DIR__ . '/../assets/notif.js') ?>"></script>
</body>
</html>