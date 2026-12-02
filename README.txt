WEB PEMESANAN BREW&BLOOM (PHP + MySQL)

CARA PASANG (XAMPP)
1. Ekstrak folder ini ke C:\xampp\htdocs\coffe-shop-bnb
2. Nyalakan Apache dan MySQL di XAMPP.
3. Buka http://localhost/phpmyadmin > Import > pilih database.sql > Go.
   (Kalau database sudah pernah dibuat, cukup import menu_bnb.sql untuk mengganti menu.)
4. Buka http://localhost/coffe-shop-bnb/buat_admin.php SEKALI, lalu HAPUS file itu.
5. Buka http://localhost/coffe-shop-bnb/ lalu tekan Ctrl+F5.
   Admin: admin@kedai.local / admin123 (segera ganti).

ISI SENDIRI
- config.php : alamat, nomor WhatsApp, nomor rekening bank (BANKS), koneksi database.
- assets/img/qris.jpg : gambar QRIS toko (sudah terpasang).
- Foto menu: assets/img/nama-menu.jpg (contoh: red-bloom-americano.jpg), tampil otomatis.

TAMPILAN
- Satu situs, dua tampilan: layar lebar = tampilan web, layar HP = tampilan HP (menu bar bawah).
- Semua warna ada di :root pada assets/style.css. Aturan tampilan HP ada di blok @media (max-width:860px).
- Pelanggan TIDAK perlu login: situs langsung terbuka di beranda. Login hanya untuk admin (tautan "Admin" di footer).
- Checkout: pilih Dine in (isi nomor meja) atau Take away. Nomor telepon tidak diminta (privasi).

KASIR & NOTIFIKASI
- Layar kasir: Admin > Kasir (live) (admin/kasir.php). Pesanan baru muncul otomatis (cek tiap 4 detik),
  disertai bunyi "ting", suara "Pesanan baru, meja 5", notifikasi browser, dan getar di HP.
  Bunyi diulang tiap 15 detik selama masih ada pesanan baru. Klik "Aktifkan suara & notifikasi" sekali tiap membuka halaman.
- Pelanggan: saat status pesanan berubah (diproses / selesai / batal) muncul notifikasi di halaman situs,
  disertai bunyi dan notifikasi browser (jika diizinkan). Halaman situs harus masih terbuka.

DATA YANG TERSIMPAN
- orders + order_items : semua pesanan beserta pemesannya
- users                : akun pelanggan
- login_logs           : setiap percobaan masuk (berhasil/gagal, IP, perangkat)

CATATAN
- Chart di dashboard memakai Chart.js dari CDN, jadi butuh internet.
- Untuk hosting: ubah DB_* di config.php sesuai data hosting.
