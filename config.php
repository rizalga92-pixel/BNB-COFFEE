<?php
// ====== PENGATURAN (ubah di sini) ======
const DB_HOST = 'localhost';
const DB_NAME = 'kedai_db';
const DB_USER = 'root';   // XAMPP default
const DB_PASS = '';       // XAMPP default kosong
const SITE_NAME = 'Brew&Bloom';
const SITE_TAGLINE = 'Brewed to Be the Best';
const SITE_ALAMAT = 'Girimarto, Wonogiri';
const SITE_WA = '6281234567890';   // nomor WhatsApp format 62...
const SITE_JAM = 'Setiap hari, 10.00 - 22.00';

// Gambar QRIS toko (taruh file-nya di folder assets/img/ dengan nama ini)
const QRIS_IMG = 'assets/img/qris.jpg';

// Daftar bank untuk transfer. Ganti 'no' dan 'an' dengan data rekeningmu.
// Hapus baris bank yang tidak kamu punya.
const BANKS = [
    'BCA'        => ['no' => '1234567890',    'an' => 'Brew&Bloom'],
    'BRI'        => ['no' => '123456789012345', 'an' => 'Brew&Bloom'],
    'BNI'        => ['no' => '1234567890',    'an' => 'Brew&Bloom'],
    'Mandiri'    => ['no' => '1234567890123', 'an' => 'Brew&Bloom'],
    'BSI'        => ['no' => '1234567890',    'an' => 'Brew&Bloom'],
    'CIMB Niaga' => ['no' => '123456789012',  'an' => 'Brew&Bloom'],
    'Permata'    => ['no' => '1234567890',    'an' => 'Brew&Bloom'],
    'BTN'        => ['no' => '1234567890123456', 'an' => 'Brew&Bloom'],
    'Bank Jago'  => ['no' => '123456789012',  'an' => 'Brew&Bloom'],
    'SeaBank'    => ['no' => '901234567890',  'an' => 'Brew&Bloom'],
];
// =======================================

date_default_timezone_set('Asia/Jakarta');
if (session_status() === PHP_SESSION_NONE) session_start();

function db(): PDO {
    static $pdo = null;
    if (!$pdo) {
        $pdo = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4', DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
    }
    return $pdo;
}
function e($s): string { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function rupiah($n): string { return 'Rp ' . number_format((int)$n, 0, ',', '.'); }
function user() { return $_SESSION['user'] ?? null; }
function require_login(): void {
    if (!user()) { header('Location: login.php?next=' . urlencode(basename($_SERVER['PHP_SELF']))); exit; }
}
function require_admin(): void {
    if (!user() || user()['role'] !== 'admin') { header('Location: ../login.php'); exit; }
}
function csrf_token(): string {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(16));
    return $_SESSION['csrf'];
}
function csrf_field(): string { return '<input type="hidden" name="csrf" value="' . csrf_token() . '">'; }
function csrf_check(): void {
    if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) { http_response_code(400); exit('Sesi formulir kedaluwarsa. Muat ulang halaman lalu coba lagi.'); }
}
function log_login($uid, string $email, bool $ok): void {
    $st = db()->prepare('INSERT INTO login_logs (user_id,email,status,ip,user_agent) VALUES (?,?,?,?,?)');
    $st->execute([$uid, $email, $ok ? 'berhasil' : 'gagal', $_SERVER['REMOTE_ADDR'] ?? '', substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 255)]);
}
// Cari foto menu: utamakan file bernama sesuai menu (contoh: red-bloom-americano.jpg),
// kalau tidak ada baru pakai nama file dari kolom "gambar".
function product_img(array $p): string {
    $slug = trim(preg_replace('/[^a-z0-9]+/', '-', strtolower($p['nama'])), '-');
    foreach (['jpg', 'jpeg', 'png', 'webp'] as $ext) {
        if (is_file(__DIR__ . "/assets/img/$slug.$ext")) return "$slug.$ext";
    }
    $f = basename(trim((string)($p['gambar'] ?? '')));
    if ($f !== '' && is_file(__DIR__ . '/assets/img/' . $f)) return $f;
    return '';
}

function product_card(array $p): string {
    $img = product_img($p);
    if ($img !== '') {
        $url = 'assets/img/' . rawurlencode($img) . '?v=' . filemtime(__DIR__ . '/assets/img/' . $img);
        $art = '<div class="card-art" style="aspect-ratio:1/1;height:auto;overflow:hidden;background:#f6ebdc">'
             . '<img src="' . e($url) . '" alt="' . e($p['nama']) . '" loading="lazy" '
             . 'style="width:100%;height:100%;object-fit:contain;display:block"></div>';
    } else {
        $art = '<div class="card-art" style="aspect-ratio:1/1;height:auto"><span class="emoji" aria-hidden="true">' . e($p['emoji']) . '</span></div>';
    }
    return '<article class="card" data-kat="' . e($p['kategori']) . '">' . $art
        . '<div class="card-body"><h3>' . e($p['nama']) . '</h3><p>' . e($p['deskripsi']) . '</p>'
        . '<div class="card-foot"><strong>' . rupiah($p['harga']) . '</strong>'
        . '<button type="button" class="btn btn-add" data-id="' . (int)$p['id'] . '" data-nama="' . e($p['nama']) . '" data-harga="' . (int)$p['harga'] . '" data-emoji="' . e($p['emoji']) . '">Tambah</button>'
        . '</div></div></article>';
}

// Teks status yang mudah dipahami pelanggan
function status_label(string $s): string {
    return ['baru' => 'Menunggu kasir', 'diproses' => 'Sedang dibuat', 'selesai' => 'Selesai', 'batal' => 'Dibatalkan'][$s] ?? $s;
}
