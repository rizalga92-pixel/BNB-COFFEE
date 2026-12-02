<?php
$title = 'Menu';
require 'includes/header.php';
$produk = db()->query("SELECT * FROM products WHERE tersedia=1 ORDER BY FIELD(kategori,'Signature Series','Coffee','Non Coffee','Food','Snack','Add-ons'), id")->fetchAll();
$kategori = array_values(array_unique(array_column($produk, 'kategori')));
?>
<section class="section">
  <div class="section-head"><h1 class="h1-sm">Menu</h1></div>
  <div class="chips" role="group" aria-label="Filter kategori">
    <button type="button" class="chip on" data-kat="*">Semua</button>
    <?php foreach ($kategori as $k): ?><button type="button" class="chip" data-kat="<?= e($k) ?>"><?= e($k) ?></button><?php endforeach; ?>
  </div>
  <?php if (!$produk): ?>
    <p class="empty">Belum ada menu. Tambahkan lewat Admin &gt; Produk.</p>
  <?php endif; ?>
  <div class="grid" id="menuGrid">
    <?php foreach ($produk as $p) echo product_card($p); ?>
  </div>
</section>
<?php require 'includes/footer.php'; ?>