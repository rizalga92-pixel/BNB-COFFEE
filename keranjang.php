<?php
$title = 'Keranjang';
require 'includes/header.php';
$flash = $_SESSION['flash'] ?? '';
unset($_SESSION['flash']);
$qrisAda = is_file(__DIR__ . '/' . QRIS_IMG);
?>
<section class="section">
  <div class="section-head"><h1 class="h1-sm">Keranjang</h1></div>
  <?php if ($flash): ?><p class="alert" role="alert"><?= e($flash) ?></p><?php endif; ?>
  <div class="cart-layout">
    <div>
      <div id="cartList" class="cart-list"></div>
      <p id="cartEmpty" class="empty" hidden>Keranjang masih kosong. <a href="menu.php">Pilih menu</a></p>
    </div>
    <form class="panel" method="post" action="checkout.php" id="checkoutForm">
      <h2>Data pesanan</h2>
      <?= csrf_field() ?>
      <input type="hidden" name="items" id="itemsInput" value="{}">
      <label>Nama<input type="text" name="nama" required maxlength="100" autocomplete="name" placeholder="Nama untuk dipanggil"></label>
      <p class="lbl">Pesan untuk</p>
      <div class="opsi" role="radiogroup" aria-label="Dine in atau take away">
        <label><input type="radio" name="jenis" value="Dine in" checked><span>🍽️ Dine in</span></label>
        <label><input type="radio" name="jenis" value="Take away"><span>🥡 Take away</span></label>
      </div>
      <label id="mejaWrap">Nomor meja<input type="text" name="meja" id="meja" maxlength="20" required placeholder="Contoh: 5"></label>
      <label>Catatan<input type="text" name="catatan" maxlength="200" placeholder="Contoh: es sedikit"></label>
      <label>Pembayaran
        <select name="metode_bayar" id="metode">
          <option value="Tunai">Tunai</option>
          <option value="QRIS">QRIS</option>
          <option value="Transfer">Transfer Bank</option>
        </select>
      </label>

      <div class="pay-box" id="payQris" hidden>
        <?php if ($qrisAda): ?>
          <a href="<?= e(QRIS_IMG) ?>" target="_blank" rel="noopener"><img src="<?= e(QRIS_IMG) ?>" alt="QRIS <?= e(SITE_NAME) ?>"></a>
          <p class="muted">Scan QRIS ini dengan aplikasi bank atau e-wallet, bayar sesuai total, lalu kirim pesanan. Ketuk gambar untuk memperbesar.</p>
          <a class="btn btn-ghost btn-sm" href="<?= e(QRIS_IMG) ?>" download="QRIS-<?= e(SITE_NAME) ?>.jpg">Simpan QRIS</a>
        <?php else: ?>
          <p class="muted">Gambar QRIS belum dipasang. Taruh file QRIS di <strong><?= e(QRIS_IMG) ?></strong>.</p>
        <?php endif; ?>
      </div>

      <div class="pay-box" id="payTransfer" hidden>
        <label>Pilih bank
          <select name="bank" id="bank">
            <?php foreach (BANKS as $nama => $b): ?>
              <option value="<?= e($nama) ?>" data-no="<?= e($b['no']) ?>" data-an="<?= e($b['an']) ?>"><?= e($nama) ?></option>
            <?php endforeach; ?>
          </select>
        </label>
        <p class="bank-info" id="bankInfo"></p>
        <p class="muted">Transfer sesuai total, lalu kirim pesanan.</p>
      </div>

      <div class="total-row"><span>Total</span><strong id="cartTotal">Rp 0</strong></div>
      <button class="btn btn-primary" type="submit" id="submitBtn" disabled>Kirim pesanan</button>
    </form>
  </div>
</section>
<script>
(function () {
  var metode = document.getElementById('metode'),
      qris = document.getElementById('payQris'),
      tf = document.getElementById('payTransfer'),
      bank = document.getElementById('bank'),
      info = document.getElementById('bankInfo');
  function tampil() {
    qris.hidden = metode.value !== 'QRIS';
    tf.hidden = metode.value !== 'Transfer';
    var o = bank.options[bank.selectedIndex];
    if (o) info.textContent = o.value + ' ' + o.dataset.no + ' a.n. ' + o.dataset.an;
  }
  metode.addEventListener('change', tampil);
  bank.addEventListener('change', tampil);
  tampil();

  // Dine in: isi nomor meja. Take away: nomor meja disembunyikan.
  var meja = document.getElementById('meja'), mejaWrap = document.getElementById('mejaWrap'),
      jenis = document.querySelectorAll('input[name=jenis]');
  function ganti() {
    var take = document.querySelector('input[name=jenis]:checked').value === 'Take away';
    mejaWrap.hidden = take;
    meja.required = !take;
  }
  jenis.forEach(function (r) { r.addEventListener('change', ganti); });
  ganti();
})();
</script>
<?php require 'includes/footer.php'; ?>