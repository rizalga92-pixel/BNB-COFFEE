<?php
// Status pesanan milik browser ini (dipakai untuk notifikasi pelanggan).
require 'config.php';
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
$ids = array_slice(array_values(array_unique(array_map('intval', $_SESSION['my_orders'] ?? []))), -10);
session_write_close();
$out = [];
if ($ids) {
    $in = implode(',', array_fill(0, count($ids), '?'));
    $st = db()->prepare("SELECT id, status, alamat FROM orders WHERE id IN ($in)");
    $st->execute($ids);
    foreach ($st->fetchAll() as $o) $out[] = ['id' => (int)$o['id'], 'status' => $o['status'], 'jenis' => $o['alamat']];
}
echo json_encode(['orders' => $out]);
