<?php
// Jalankan SEKALI lewat browser: http://localhost/kedai/buat_admin.php
// Setelah berhasil, HAPUS file ini.
require 'config.php';
$email = 'admin@kedai.local';
$st = db()->prepare('SELECT id FROM users WHERE email=?');
$st->execute([$email]);
if ($st->fetch()) { echo 'Akun admin sudah ada. Hapus file buat_admin.php.'; exit; }
$ins = db()->prepare("INSERT INTO users (nama,email,password_hash,role) VALUES ('Admin',?,?, 'admin')");
$ins->execute([$email, password_hash('admin123', PASSWORD_DEFAULT)]);
echo 'Admin dibuat. Email: admin@kedai.local, kata sandi: admin123. Ganti kata sandi dan hapus file ini.';
