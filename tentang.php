<?php
$title = 'Tentang';
require 'includes/header.php';
?>
<section class="section split about">
  <div class="reveal">
    <h1 class="h1-sm">Tentang <?= e(SITE_NAME) ?></h1>
    <p><?= e(SITE_NAME) ?> (BnB) adalah kedai di <?= e(SITE_ALAMAT) ?> yang berdiri tahun 2025. Semboyan kami: <?= e(SITE_TAGLINE) ?>.</p>
    <p>Kami percaya makanan dan minuman yang enak lahir dari takaran yang konsisten dan penyajian yang ramah. Ganti paragraf ini dengan cerita asli usaha temanmu: siapa pendirinya dan apa yang membuat kedai ini berbeda.</p>
  </div>
  <div class="reveal about-list">
    <div><strong>Takaran sama setiap hari</strong><span>Rasa yang kamu suka hari ini sama dengan besok.</span></div>
    <div><strong>Dibuat saat dipesan</strong><span>Tidak ada menu yang disiapkan jauh sebelumnya.</span></div>
    <div><strong>Pesan tanpa antre</strong><span>Cukup dari meja lewat ponsel.</span></div>
  </div>
</section>
<?php require 'includes/footer.php'; ?>
