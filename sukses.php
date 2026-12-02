<?php
require 'config.php';
$id = (int)($_GET['id'] ?? 0);
$st = db()->prepare('SELECT * FROM orders WHERE id=?');
$st->execute([$id]);
$o = $st->fetch();
$mine = in_array($id, array_map('intval', $_SESSION['my_orders'] ?? []), true);
$isAdmin = user() && user()['role'] === 'admin';
if (!$o || (!$mine && !$isAdmin)) { header('Location: akun.php'); exit; }
$it = db()->prepare('SELECT * FROM order_items WHERE order_id=?');
$it->execute([$id]);
$items = $it->fetchAll();

$metode = $o['metode_bayar'];
$bankNama = strpos($metode, 'Transfer ') === 0 ? substr($metode, 9) : '';
$bankData = $bankNama !== '' ? (BANKS[$bankNama] ?? null) : null;
$qrisAda = is_file(__DIR__ . '/' . QRIS_IMG);

$title = 'Pesanan diterima';
$clearCart = true;
require 'includes/header.php';
?>
<section class="auth">
  <div class="auth-card receipt">
    <div class="check" aria-hidden="true"><svg viewBox="0 0 52 52"><path d="M14 27l8 8 16-18" fill="none" stroke="#fff" stroke-width="5" stroke-linecap="round" stroke-linejoin="round"/></svg></div>
    <h1>Pesanan diterima</h1>
    <p class="muted">Nomor pesanan #<?= (int)$o['id'] ?> untuk <?= e($o['nama_pemesan']) ?><br><strong><?= e($o['alamat']) ?></strong></p>
    <p>Status: <span class="badge b-<?= e($o['status']) ?>" data-order-status="<?= (int)$o['id'] ?>"><?= e(status_label($o['status'])) ?></span></p>
    <ul class="receipt-list">
      <?php foreach ($items as $x): ?>
        <li><span><?= (int)$x['qty'] ?> x <?= e($x['nama_produk']) ?></span><span><?= rupiah($x['harga'] * $x['qty']) ?></span></li>
      <?php endforeach; ?>
    </ul>
    <div class="total-row"><span>Total (<?= e($metode) ?>)</span><strong><?= rupiah($o['total']) ?></strong></div>

    <?php if ($metode === 'QRIS'): ?>
      <div class="pay-box">
        <?php if ($qrisAda): ?>
          <a href="<?= e(QRIS_IMG) ?>" target="_blank" rel="noopener"><img src="<?= e(QRIS_IMG) ?>" alt="QRIS <?= e(SITE_NAME) ?>"></a>
          <p class="muted">Scan QRIS ini lalu bayar <?= rupiah($o['total']) ?>. Ketuk gambar untuk memperbesar.</p>
          <a class="btn btn-ghost btn-sm" href="<?= e(QRIS_IMG) ?>" download="QRIS-<?= e(SITE_NAME) ?>.jpg">Simpan QRIS</a>
        <?php else: ?>
          <p class="muted">Silakan minta QRIS ke kasir untuk membayar <?= rupiah($o['total']) ?>.</p>
        <?php endif; ?>
      </div>
    <?php elseif ($bankData): ?>
      <div class="pay-box">
        <p class="muted">Transfer <?= rupiah($o['total']) ?> ke</p>
        <p class="bank-info"><?= e($bankNama) ?> <?= e($bankData['no']) ?></p>
        <p class="muted">a.n. <?= e($bankData['an']) ?></p>
      </div>
    <?php elseif ($metode === 'Tunai'): ?>
      <p class="muted">Bayar tunai di kasir sebesar <?= rupiah($o['total']) ?>.</p>
    <?php endif; ?>

    <p class="muted">Status pesanan berubah otomatis di halaman ini. Biarkan halaman tetap terbuka, kamu akan diberi tahu saat pesanan diproses dan saat sudah siap.</p>
    <p><button type="button" class="btn btn-ghost btn-sm" id="notifBtn" hidden>🔔 Aktifkan notifikasi pesanan</button></p>
    <a class="btn btn-primary" href="akun.php">Lihat pesanan saya</a>
  </div>
</section>
<?php require 'includes/footer.php'; ?>