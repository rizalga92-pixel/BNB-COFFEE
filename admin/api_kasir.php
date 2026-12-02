<?php
// Daftar pesanan untuk layar kasir (dipanggil otomatis tiap beberapa detik).
require_once __DIR__ . '/../config.php';
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
if (!user() || user()['role'] !== 'admin') { http_response_code(401); echo json_encode(['error' => 'login']); exit; }
session_write_close();   // supaya halaman lain tidak menunggu

$pdo = db();
$rows = $pdo->query("SELECT id, nama_pemesan, alamat, catatan, metode_bayar, total, status, created_at
    FROM orders
    WHERE status IN ('baru','diproses') OR (status = 'selesai' AND created_at >= CURDATE())
    ORDER BY id DESC LIMIT 100")->fetchAll();
$items = [];
if ($rows) {
    $ids = implode(',', array_map('intval', array_column($rows, 'id')));
    foreach ($pdo->query("SELECT order_id, nama_produk, qty FROM order_items WHERE order_id IN ($ids)") as $r) {
        $items[$r['order_id']][] = ['nama' => $r['nama_produk'], 'qty' => (int)$r['qty']];
    }
}
$out = [];
foreach ($rows as $o) {
    $out[] = [
        'id' => (int)$o['id'],
        'nama' => $o['nama_pemesan'],
        'jenis' => $o['alamat'],
        'catatan' => $o['catatan'],
        'metode' => $o['metode_bayar'],
        'total' => (int)$o['total'],
        'status' => $o['status'],
        'waktu' => substr($o['created_at'], 11, 5),
        'items' => $items[$o['id']] ?? [],
    ];
}
echo json_encode(['orders' => $out]);
