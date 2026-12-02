<?php
require 'config.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: keranjang.php'); exit; }
csrf_check();

$items = json_decode($_POST['items'] ?? '{}', true);
$nama = trim($_POST['nama'] ?? '');
$catatan = trim($_POST['catatan'] ?? '');
$jenis = ($_POST['jenis'] ?? '') === 'Take away' ? 'Take away' : 'Dine in';
$meja = mb_substr(trim($_POST['meja'] ?? ''), 0, 20);
$metodePilih = $_POST['metode_bayar'] ?? 'Tunai';
$bank = $_POST['bank'] ?? '';
if ($metodePilih === 'QRIS') {
    $metode = 'QRIS';
} elseif ($metodePilih === 'Transfer') {
    if (!isset(BANKS[$bank])) { $_SESSION['flash'] = 'Pilih bank tujuan transfer.'; header('Location: keranjang.php'); exit; }
    $metode = 'Transfer ' . $bank;
} else {
    $metode = 'Tunai';
}

if ($jenis === 'Dine in' && $meja === '') {
    $_SESSION['flash'] = 'Isi nomor meja untuk pesanan dine in.';
    header('Location: keranjang.php'); exit;
}
$alamat = $jenis === 'Take away' ? 'Take away' : 'Dine in - Meja ' . $meja;

if (!is_array($items) || !$items || $nama === '') {
    $_SESSION['flash'] = 'Lengkapi nama dan pilih minimal satu menu.';
    header('Location: keranjang.php'); exit;
}

$qtyById = [];
foreach ($items as $id => $qty) {
    $id = (int)$id; $qty = (int)$qty;
    if ($id > 0 && $qty >= 1 && $qty <= 50) $qtyById[$id] = $qty;
}
if (!$qtyById) { $_SESSION['flash'] = 'Keranjang tidak valid.'; header('Location: keranjang.php'); exit; }

// Harga selalu diambil dari database, bukan dari browser.
$in = implode(',', array_fill(0, count($qtyById), '?'));
$st = db()->prepare("SELECT id,nama,harga FROM products WHERE tersedia=1 AND id IN ($in)");
$st->execute(array_keys($qtyById));
$produk = $st->fetchAll();
if (!$produk) { $_SESSION['flash'] = 'Menu yang dipilih sudah tidak tersedia.'; header('Location: keranjang.php'); exit; }

$total = 0;
foreach ($produk as $p) $total += $p['harga'] * $qtyById[$p['id']];

$pdo = db();
try {
    $pdo->beginTransaction();
    $o = $pdo->prepare('INSERT INTO orders (user_id,nama_pemesan,telepon,alamat,catatan,metode_bayar,total) VALUES (?,?,?,?,?,?,?)');
    $o->execute([user()['id'] ?? null, $nama, '', $alamat, $catatan, $metode, $total]);
    $orderId = (int)$pdo->lastInsertId();
    $i = $pdo->prepare('INSERT INTO order_items (order_id,product_id,nama_produk,harga,qty) VALUES (?,?,?,?,?)');
    foreach ($produk as $p) $i->execute([$orderId, $p['id'], $p['nama'], $p['harga'], $qtyById[$p['id']]]);
    $pdo->commit();
    $_SESSION['my_orders'][] = $orderId;   // pelanggan tanpa akun: pesanan diingat di browser ini
} catch (Throwable $ex) {
    $pdo->rollBack();
    $_SESSION['flash'] = 'Pesanan gagal disimpan. Coba kirim lagi.';
    header('Location: keranjang.php'); exit;
}
header('Location: sukses.php?id=' . $orderId);
