<?php
require 'config.php';
// Tanpa akun: daftar ini berisi pesanan yang dibuat dari browser ini.
$ids = array_values(array_unique(array_map('intval', $_SESSION['my_orders'] ?? [])));
$orders = [];
if ($ids) {
    $in = implode(',', array_fill(0, count($ids), '?'));
    $st = db()->prepare("SELECT * FROM orders WHERE id IN ($in) ORDER BY id DESC");
    $st->execute($ids);
    $orders = $st->fetchAll();
}
$title = 'Pesanan saya';
require 'includes/header.php';
?>
<section class="section">
  <div class="section-head"><h1 class="h1-sm">Pesanan saya</h1></div>
  <?php if (!$orders): ?>
    <p class="empty">Belum ada pesanan. <a href="menu.php">Pilih menu</a></p>
  <?php else: ?>
  <div class="table-wrap">
  <table class="table">
    <thead><tr><th>No</th><th>Tanggal</th><th>Jenis</th><th>Total</th><th>Status</th><th></th></tr></thead>
    <tbody>
    <?php foreach ($orders as $o): ?>
      <tr><td>#<?= (int)$o['id'] ?></td><td><?= e($o['created_at']) ?></td><td><?= e($o['alamat']) ?></td><td><?= rupiah($o['total']) ?></td>
      <td><span class="badge b-<?= e($o['status']) ?>" data-order-status="<?= (int)$o['id'] ?>"><?= e(status_label($o['status'])) ?></span></td>
      <td><a href="sukses.php?id=<?= (int)$o['id'] ?>">Detail</a></td></tr>
    <?php endforeach; ?>
    </tbody>
  </table>
  </div>
  <p class="muted">Daftar ini tersimpan di browser ini selama belum ditutup.</p>
  <?php endif; ?>
</section>
<?php require 'includes/footer.php'; ?>
