<?php
$title = 'Pesanan';
require '_top.php';
$pdo = db();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $st = $_POST['status'] ?? '';
    if (in_array($st, ['baru', 'diproses', 'selesai', 'batal'], true)) {
        $pdo->prepare('UPDATE orders SET status=? WHERE id=?')->execute([$st, (int)$_POST['id']]);
    }
    header('Location: pesanan.php' . (!empty($_GET['s']) ? '?s=' . urlencode($_GET['s']) : ''));
    exit;
}
$f = $_GET['s'] ?? '';
$sql = 'SELECT o.*, u.email FROM orders o LEFT JOIN users u ON u.id=o.user_id';
$args = [];
if (in_array($f, ['baru', 'diproses', 'selesai', 'batal'], true)) { $sql .= ' WHERE o.status=?'; $args[] = $f; }
$q = $pdo->prepare($sql . ' ORDER BY o.id DESC LIMIT 200');
$q->execute($args);
$orders = $q->fetchAll();
$items = [];
if ($orders) {
    $ids = implode(',', array_map('intval', array_column($orders, 'id')));
    foreach ($pdo->query("SELECT * FROM order_items WHERE order_id IN ($ids)") as $r) $items[$r['order_id']][] = $r;
}
?>
<h1 class="h1-sm">Pesanan</h1>
<div class="chips">
  <?php foreach (['' => 'Semua', 'baru' => 'Baru', 'diproses' => 'Diproses', 'selesai' => 'Selesai', 'batal' => 'Batal'] as $k => $l): ?>
    <a class="chip<?= $f === (string)$k ? ' on' : '' ?>" style="text-decoration:none;color:inherit" href="pesanan.php<?= $k ? '?s=' . $k : '' ?>"><?= $l ?></a>
  <?php endforeach; ?>
</div>
<div class="table-wrap">
<table class="table">
  <thead><tr><th>No</th><th>Waktu</th><th>Pemesan</th><th>Menu</th><th>Total</th><th>Status</th></tr></thead>
  <tbody>
  <?php foreach ($orders as $o): ?>
    <tr>
      <td>#<?= (int)$o['id'] ?></td>
      <td><?= e($o['created_at']) ?></td>
      <td><strong><?= e($o['nama_pemesan']) ?></strong><br><?= e((strpos($o['alamat'], 'Dine in') === 0 || $o['alamat'] === 'Take away') ? $o['alamat'] : 'Meja ' . $o['alamat']) ?><?= $o['catatan'] ? '<br><em>' . e($o['catatan']) . '</em>' : '' ?></td>
      <td><?php foreach ($items[$o['id']] ?? [] as $x) echo (int)$x['qty'] . ' x ' . e($x['nama_produk']) . '<br>'; ?></td>
      <td><?= rupiah($o['total']) ?><br><span class="muted"><?= e($o['metode_bayar']) ?></span></td>
      <td>
        <form method="post" class="inline-form"><?= csrf_field() ?>
          <input type="hidden" name="id" value="<?= (int)$o['id'] ?>">
          <select name="status" onchange="this.form.submit()" aria-label="Ubah status">
            <?php foreach (['baru', 'diproses', 'selesai', 'batal'] as $s): ?><option<?= $o['status'] === $s ? ' selected' : '' ?>><?= $s ?></option><?php endforeach; ?>
          </select>
        </form>
      </td>
    </tr>
  <?php endforeach; ?>
  <?php if (!$orders): ?><tr><td colspan="6" class="empty">Belum ada pesanan.</td></tr><?php endif; ?>
  </tbody>
</table>
</div>
<?php require '_bottom.php'; ?>
