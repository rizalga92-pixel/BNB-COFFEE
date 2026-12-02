<?php
$title = 'Beranda';
require 'includes/header.php';
$unggulan = db()->query("SELECT * FROM products WHERE tersedia=1 ORDER BY id LIMIT 4")->fetchAll();
?>
<section class="hero">
  <div class="hero-text">
    <h1>Seduh pelan.<br>Nikmati yang mekar.</h1>
    <p>Makanan, minuman, dan camilan yang dibuat satu per satu. Pilih menu dari ponselmu, pilih dine in atau take away, pesanan langsung masuk ke dapur.</p>
    <div class="hero-cta">
      <a class="btn btn-primary" href="menu.php">Lihat menu</a>
      <a class="btn btn-ghost" href="cara-pesan.php">Cara pesan</a>
    </div>
  </div>
  <div class="hero-art" aria-hidden="true">
    <div class="hero-logo"><img src="assets/img/logo-bnb.png" alt="Logo <?= e(SITE_NAME) ?>"></div>
    <span class="petal p1"></span><span class="petal p2"></span><span class="petal p3"></span><span class="petal p4"></span>
  </div>
</section>

<section class="section">
  <div class="section-head"><h2>Pilih dari mana?</h2></div>
  <div class="tiles reveal">
    <a class="tile" href="menu.php"><span class="emoji">☕</span><strong>Coffee</strong><small>Seduhan andalan kami</small></a>
    <a class="tile" href="menu.php"><span class="emoji">🧋</span><strong>Non Coffee</strong><small>Segar dan manis</small></a>
    <a class="tile" href="menu.php"><span class="emoji">🍛</span><strong>Food</strong><small>Yang mengenyangkan</small></a>
    <a class="tile" href="menu.php"><span class="emoji">🍟</span><strong>Snack</strong><small>Teman ngobrol</small></a>
  </div>
</section>

<section class="section" style="padding-top:0">
  <div class="section-head">
    <h2>Menu andalan</h2>
    <a class="link" href="menu.php">Semua menu</a>
  </div>
  <div class="grid reveal">
    <?php foreach ($unggulan as $p) echo product_card($p); ?>
  </div>
</section>

<section class="section split">
  <div class="reveal">
    <h2>Baru pertama kali ke sini?</h2>
    <p>Pesan dari meja lewat ponsel, tanpa antre. Lihat langkahnya di halaman Cara Pesan.</p>
    <a class="btn btn-primary" href="cara-pesan.php">Cara pesan</a>
  </div>
  <div class="reveal">
    <h2>Kenali Brew&amp;Bloom</h2>
    <p>Cerita di balik kedai kami dan alasan kami menyeduh dengan pelan.</p>
    <a class="btn btn-ghost" href="tentang.php">Tentang kami</a>
  </div>
</section>
<?php require 'includes/footer.php'; ?>
