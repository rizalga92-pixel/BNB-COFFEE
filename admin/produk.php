<?php
$title = 'Produk';
require '_top.php';
$pdo = db();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $aksi = $_POST['aksi'] ?? '';
    if ($aksi === 'tambah' && trim($_POST['nama'] ?? '') !== '') {
        $pdo->prepare('INSERT INTO products (nama,kategori,deskripsi,harga,emoji,gambar) VALUES (?,?,?,?,?,?)')->execute([
            trim($_POST['nama']), trim($_POST['kategori'] ?: 'Menu'), trim($_POST['deskripsi'] ?? ''), max(0, (int)$_POST['harga']),
            trim($_POST['emoji'] ?: '☕'), basename(trim($_POST['gambar'] ?? '')) ?: null,
        ]);
    } elseif ($aksi === 'toggle') {
        $pdo->prepare('UPDATE products SET tersedia=1-tersedia WHERE id=?')->execute([(int)$_POST['id']]);
    } elseif ($aksi === 'hapus') {
        $pdo->prepare('DELETE FROM products WHERE id=?')->execute([(int)$_POST['id']]);
    }
    header('Location: produk.php'); exit;
}
$rows = $pdo->query('SELECT * FROM products ORDER BY kategori, nama')->fetchAll();
?>
<h1 class="h1-sm">Produk</h1>
<form method="post" class="panel form-row"><?= csrf_field() ?><input type="hidden" name="aksi" value="tambah">
  <label>Nama<input name="nama" required></label>
  <label>Kategori<input name="kategori" placeholder="Coffee"></label>
  <label>Harga (Rp)<input type="number" name="harga" min="0" required></label>
  <label>Emoji<input name="emoji" maxlength="4" placeholder="☕"></label>
  <label>Nama file foto<input name="gambar" placeholder="kopi.jpg (di assets/img)"></label>
  <label>Deskripsi<input name="deskripsi"></label>
  <button class="btn btn-primary" type="submit">Tambah produk</button>
</form>
<div class="table-wrap">
<table class="table">
  <thead><tr><th>Nama</th><th>Kategori</th><th>Harga</th><th>Status</th><th></th></tr></thead>
  <tbody>
  <?php foreach ($rows as $p): ?>
    <tr><td><?= e($p['emoji']) ?> <?= e($p['nama']) ?></td><td><?= e($p['kategori']) ?></td><td><?= rupiah($p['harga']) ?></td>
    <td><span class="badge <?= $p['tersedia'] ? 'b-selesai' : 'b-batal' ?>"><?= $p['tersedia'] ? 'Tersedia' : 'Habis' ?></span></td>
    <td>
      <form method="post" class="inline-form"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$p['id'] ?>"><input type="hidden" name="aksi" value="toggle"><button class="btn btn-ghost btn-sm" type="submit"><?= $p['tersedia'] ? 'Tandai habis' : 'Tandai tersedia' ?></button></form>
      <form method="post" class="inline-form" onsubmit="return confirm('Hapus produk ini? Riwayat pesanan tetap tersimpan.')"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$p['id'] ?>"><input type="hidden" name="aksi" value="hapus"><button class="btn btn-danger btn-sm" type="submit">Hapus</button></form>
    </td></tr>
  <?php endforeach; ?>
  </tbody>
</table>
</div>
<?php require '_bottom.php'; ?>
