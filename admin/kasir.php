<?php
$title = 'Kasir';
require '_top.php';
?>
<div class="kasir-head">
  <h1 class="h1-sm">Kasir</h1>
  <div class="kasir-tools">
    <button type="button" class="btn btn-primary btn-sm" id="btnAktif">🔔 Aktifkan suara &amp; notifikasi</button>
    <button type="button" class="btn btn-ghost btn-sm" id="btnSuara">🔊 Suara: nyala</button>
    <span class="badge" id="koneksi">Menyambung...</span>
  </div>
</div>
<p class="muted" id="infoSuara">Klik <strong>Aktifkan suara &amp; notifikasi</strong> sekali setiap membuka halaman ini, supaya browser mengizinkan bunyi. Biarkan halaman ini tetap terbuka selama kedai buka.</p>

<div class="board">
  <section class="kcol"><h2><span>🆕 Baru</span><span class="badge" id="nBaru">0</span></h2><div id="colBaru"></div></section>
  <section class="kcol"><h2><span>👨‍🍳 Diproses</span><span class="badge" id="nProses">0</span></h2><div id="colProses"></div></section>
  <section class="kcol"><h2><span>✅ Selesai hari ini</span><span class="badge" id="nSelesai">0</span></h2><div id="colSelesai"></div></section>
</div>
<script>window.KASIR = { csrf: <?= json_encode(csrf_token()) ?> };</script>
<script src="../assets/kasir.js?v=<?= @filemtime(__DIR__ . '/../assets/kasir.js') ?>"></script>
<?php require '_bottom.php'; ?>
