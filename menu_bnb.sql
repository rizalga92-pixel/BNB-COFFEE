-- Mengganti seluruh menu dengan menu Brew&Bloom (lengkap dengan foto).
-- Riwayat pesanan tetap aman (nama & harga sudah tersimpan di order_items).
USE kedai_db;
DELETE FROM products;
ALTER TABLE products AUTO_INCREMENT = 1;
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
