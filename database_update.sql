CREATE TABLE IF NOT EXISTS admin (id_admin INT AUTO_INCREMENT PRIMARY KEY,username VARCHAR(60) NOT NULL UNIQUE,password VARCHAR(255) NOT NULL,nama_admin VARCHAR(120) NOT NULL,dibuat_pada TIMESTAMP DEFAULT CURRENT_TIMESTAMP);
INSERT INTO kategori(nama_kategori) SELECT 'Apparel' WHERE NOT EXISTS(SELECT 1 FROM kategori WHERE nama_kategori='Apparel');
INSERT INTO kategori(nama_kategori) SELECT 'Aksesori' WHERE NOT EXISTS(SELECT 1 FROM kategori WHERE nama_kategori='Aksesori');
INSERT INTO kategori(nama_kategori) SELECT 'Tas & Koleksi' WHERE NOT EXISTS(SELECT 1 FROM kategori WHERE nama_kategori='Tas & Koleksi');
UPDATE produk SET id_kategori=(SELECT id_kategori FROM kategori WHERE nama_kategori='Apparel' LIMIT 1),nama_produk='Kaos UBP',deskripsi='Kaos casual dengan tulisan UBP minimalis, tanpa logo.',harga=85000,stok=40,jenis_produk='Ready Stock',aktif=1 WHERE id_produk=1;
UPDATE produk SET id_kategori=(SELECT id_kategori FROM kategori WHERE nama_kategori='Aksesori' LIMIT 1),nama_produk='Topi UBP',deskripsi='Topi kasual dengan tulisan UBP sederhana.',harga=65000,stok=30,jenis_produk='Ready Stock',aktif=1 WHERE id_produk=2;
UPDATE produk SET id_kategori=(SELECT id_kategori FROM kategori WHERE nama_kategori='Apparel' LIMIT 1),nama_produk='Hoodie UBP',deskripsi='Hoodie nyaman dengan tulisan UBP sederhana.',harga=185000,stok=25,jenis_produk='Ready Stock',aktif=1 WHERE id_produk=3;
UPDATE produk SET id_kategori=(SELECT id_kategori FROM kategori WHERE nama_kategori='Apparel' LIMIT 1),nama_produk='Jaket Varsity UBP',deskripsi='Jaket varsity bergaya kampus dengan tulisan UBP.',harga=225000,stok=15,jenis_produk='Pre-Order',aktif=1 WHERE id_produk=4;
UPDATE produk SET id_kategori=(SELECT id_kategori FROM kategori WHERE nama_kategori='Tas & Koleksi' LIMIT 1),nama_produk='Tote Bag UBP',deskripsi='Tote bag kain dengan tipografi UBP minimalis.',harga=45000,stok=35,jenis_produk='Ready Stock',aktif=1 WHERE id_produk=5;
INSERT INTO produk(id_kategori,nama_produk,deskripsi,harga,stok,jenis_produk) VALUES
((SELECT id_kategori FROM kategori WHERE nama_kategori='Aksesori' LIMIT 1),'Lanyard UBP','Lanyard dengan tulisan UBP.',25000,60,'Ready Stock'),
((SELECT id_kategori FROM kategori WHERE nama_kategori='Tas & Koleksi' LIMIT 1),'Sticker Pack UBP','Paket stiker tipografi UBP.',15000,100,'Ready Stock'),
((SELECT id_kategori FROM kategori WHERE nama_kategori='Aksesori' LIMIT 1),'Gantungan Kunci UBP','Gantungan kunci dengan tulisan UBP.',20000,50,'Ready Stock');
