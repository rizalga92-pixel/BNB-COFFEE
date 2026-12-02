<?php
$title = 'Cara Pesan';
require 'includes/header.php';
?>
<section class="section narrow">
  <h1 class="h1-sm">Cara pesan</h1>
  <p class="muted">Empat langkah, tidak perlu antre di kasir.</p>
  <ol class="steps big">
    <li><strong>Pilih menu</strong><span>Buka halaman <a href="menu.php">Menu</a>, pilih kategori, lalu tekan Tambah pada menu yang kamu mau.</span></li>
    <li><strong>Cek keranjang</strong><span>Di <a href="keranjang.php">Keranjang</a> kamu bisa mengubah jumlah atau menghapus menu.</span></li>
    <li><strong>Checkout: dine in atau take away</strong><span>Isi nama, pilih dine in (lalu isi nomor meja) atau take away, kemudian pilih cara bayar. Tidak perlu daftar atau masuk.</span></li>
    <li><strong>Konfirmasi pesanan</strong><span>Setelah pesanan terkirim, halaman struk muncul. Pesananmu juga bisa dilihat di <a href="akun.php">Pesanan saya</a>.</span></li>
  </ol>
  <a class="btn btn-primary" href="menu.php">Mulai pesan</a>
</section>
<?php require 'includes/footer.php'; ?>
