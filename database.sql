-- Jalankan di phpMyAdmin (tab Import / SQL). Akan membuat database kedai_db.
CREATE DATABASE IF NOT EXISTS kedai_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE kedai_db;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  email VARCHAR(120) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  role ENUM('pelanggan','admin') NOT NULL DEFAULT 'pelanggan',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS products (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(120) NOT NULL,
  kategori VARCHAR(50) NOT NULL,
  deskripsi VARCHAR(255) DEFAULT '',
  harga INT NOT NULL,
  emoji VARCHAR(8) DEFAULT '☕',
  gambar VARCHAR(255) NULL,           -- nama file di folder assets/img/ (opsional)
  tersedia TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS orders (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NULL,
  nama_pemesan VARCHAR(100) NOT NULL,
  telepon VARCHAR(30) NOT NULL DEFAULT '',   -- tidak dipakai lagi (privasi)
  alamat VARCHAR(255) DEFAULT '',
  catatan VARCHAR(255) DEFAULT '',
  metode_bayar VARCHAR(30) NOT NULL DEFAULT 'Tunai',
  total INT NOT NULL,
  status ENUM('baru','diproses','selesai','batal') NOT NULL DEFAULT 'baru',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS order_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_id INT NOT NULL,
  product_id INT NULL,
  nama_produk VARCHAR(120) NOT NULL,   -- salinan nama saat dipesan
  harga INT NOT NULL,                  -- salinan harga saat dipesan
  qty INT NOT NULL,
  FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
  FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS login_logs (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NULL,
  email VARCHAR(120) NOT NULL,
  status ENUM('berhasil','gagal') NOT NULL,
  ip VARCHAR(45) DEFAULT '',
  user_agent VARCHAR(255) DEFAULT '',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- Menu Brew&Bloom (kategori: Signature Series, Coffee, Non Coffee, Food, Snack, Add-ons).
INSERT INTO products (nama,kategori,deskripsi,harga,emoji,gambar) VALUES
-- SIGNATURE SERIES
('Red Bloom Americano','Signature Series','Americano segar dengan sentuhan fruity yang ringan dan refreshing. Rasa pahitnya halus, cocok buat yang suka kopi clean tapi tetap standout.',16000,'🍒','red-bloom-americano.jpg'),
('Peach Bloom Americano','Signature Series','Bold americano with a hint of peach sweetness. Crisp, refreshing, and perfectly balanced.',15000,'🍑','peach-bloom-americano.jpg'),
('Bloomy Tea','Signature Series','Rasa strawberry yang manis dan lembut sebagai dominan, berpadu dengan teh segar dan sentuhan asam ringan dari lemon serta orange juice. Fresh, ringan, dan menenangkan.',14000,'🍓','bloomy-tea.jpg'),
-- COFFEE
('Espresso Shoot','Coffee','Single shot espresso dengan rasa bold dan aromatic.',10000,'☕','espresso-shoot.jpg'),
('Americano Chill','Coffee','Kopi hitam ringan dengan aroma smooth. Cocok buat ngopi tanpa ribet.',11000,'🧊','americano-chill.jpg'),
('Coffee Latte','Coffee','Kopi susu klasik yang smooth dan easy to drink.',16000,'🥛','coffee-latte.jpg'),
('Butterscotch Breeze','Coffee','Latte dengan rasa butterscotch manis-gurih, lembut, creamy, dan mood booster.',17000,'🍮','butterscotch-breeze.jpg'),
('Aren Vibes Coffee','Coffee','Kopi dengan gula aren smoky yang rich, manisnya pas, vibes lokal modern.',14000,'🌴','aren-vibes-coffee.jpg'),
('Caramel Flow','Coffee','Latte creamy dengan caramel yang smooth dan wangi.',16000,'🍯','caramel-flow.jpg'),
('Banana Cheese Cream','Coffee','Kopi latte dengan sentuhan pisang manis dan gurih keju yang ringan. Unik, creamy, dan easy to drink.',16000,'🍌','banana-cheese-cream.jpg'),
('Hazelnut Coffee','Coffee','Hazelnut coffee dengan aroma kacang yang lembut, dipadu kopi yang smooth dan manis pas. Cozy di setiap tegukan.',16000,'🌰','hazelnut-coffee.jpg'),
('Moccacino','Coffee','Perpaduan kopi, coklat, dan susu yang lembut dan manis pas.',16000,'🍫','moccacino.jpg'),
-- NON COFFEE
('Choco Smooth','Non Coffee','',13000,'🍫','choco-smooth.jpg'),
('Matcha','Non Coffee','',15000,'🍵','matcha.jpg'),
('Apple Fresh Tea','Non Coffee','',12000,'🍎','apple-fresh-tea.jpg'),
('Lychee Cool Tea','Non Coffee','',12000,'🧋','lychee-cool-tea.jpg'),
('Peach Tea','Non Coffee','',12000,'🍑','peach-tea.jpg'),
('Banana Milk','Non Coffee','',12000,'🍌','banana-milk.jpg'),
('Strawberry Milk','Non Coffee','',12000,'🍓','strawberry-milk.jpg'),
-- FOOD
('Telur Penyet','Food','',10000,'🍳','telur-penyet.jpg'),
('Ayam Penyet','Food','',13000,'🍗','ayam-penyet.jpg'),
('Chicken Katsu','Food','',15000,'🍛','chicken-katsu.jpg'),
('Beef Teriyaki','Food','',16000,'🥩','beef-teriyaki.jpg'),
('Chicken Teriyaki','Food','',13000,'🍱','chicken-teriyaki.jpg'),
-- SNACK
('Crispy Fries','Snack','',10000,'🍟','crispy-fries.jpg'),
('Mix Platter','Snack','',15000,'🍤','mix-platter.jpg'),
('Churros','Snack','',13000,'🥖','churros.jpg'),
('Chicken Rissole','Snack','',10000,'🥟','chicken-rissole.jpg'),
-- ADD-ONS
('Oat Milk','Add-ons','Tambahan oat milk untuk minumanmu.',5000,'🌾',NULL);
