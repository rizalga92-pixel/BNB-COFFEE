<?php
// Mengubah status pesanan dari layar kasir.
require_once __DIR__ . '/../config.php';
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
if (!user() || user()['role'] !== 'admin') { http_response_code(401); echo json_encode(['error' => 'login']); exit; }
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); echo json_encode(['error' => 'method']); exit; }
csrf_check();
$st = $_POST['status'] ?? '';
if (!in_array($st, ['baru', 'diproses', 'selesai', 'batal'], true)) { http_response_code(400); echo json_encode(['error' => 'status']); exit; }
db()->prepare('UPDATE orders SET status=? WHERE id=?')->execute([$st, (int)($_POST['id'] ?? 0)]);
echo json_encode(['ok' => true]);
