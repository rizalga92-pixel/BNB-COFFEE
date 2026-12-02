<?php
$title = 'Kontak';
require 'includes/header.php';
?>
<section class="section narrow">
  <h1 class="h1-sm">Kontak</h1>
  <div class="contact">
    <div class="panel"><h3>Alamat</h3><p><?= e(SITE_ALAMAT) ?></p></div>
    <div class="panel"><h3>Jam buka</h3><p><?= e(SITE_JAM) ?></p></div>
    <div class="panel"><h3>WhatsApp</h3><p>Tanya menu atau reservasi.</p>
      <a class="btn btn-primary" href="https://wa.me/<?= e(SITE_WA) ?>" target="_blank" rel="noopener">Chat WhatsApp</a></div>
  </div>
</section>
<?php require 'includes/footer.php'; ?>
