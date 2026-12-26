CREATE DATABASE IF NOT EXISTS buana_supply_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE buana_supply_db;
CREATE TABLE kategori (id_kategori INT AUTO_INCREMENT PRIMARY KEY,nama_kategori VARCHAR(80) NOT NULL);
CREATE TABLE pelanggan (id_pelanggan INT AUTO_INCREMENT PRIMARY KEY,nama VARCHAR(120) NOT NULL,email VARCHAR(150) NOT NULL UNIQUE,password VARCHAR(255) NOT NULL,no_hp VARCHAR(30) DEFAULT '',alamat TEXT);
CREATE TABLE produk (id_produk INT AUTO_INCREMENT PRIMARY KEY,id_kategori INT NULL,nama_produk VARCHAR(150) NOT NULL,deskripsi TEXT,harga DECIMAL(12,2) NOT NULL DEFAULT 0,stok INT NOT NULL DEFAULT 0,jenis_produk ENUM('Ready Stock','Pre-Order') NOT NULL DEFAULT 'Ready Stock',gambar VARCHAR(255) DEFAULT NULL,aktif TINYINT(1) NOT NULL DEFAULT 1,FOREIGN KEY(id_kategori) REFERENCES kategori(id_kategori) ON DELETE SET NULL);
CREATE TABLE pesanan (id_pesanan INT AUTO_INCREMENT PRIMARY KEY,id_pelanggan INT NOT NULL,tanggal_pesanan DATETIME NOT NULL,total_harga DECIMAL(12,2) NOT NULL,status_pesanan ENUM('Pending','Diproses','Selesai','Dibatalkan') DEFAULT 'Pending',metode_pembayaran VARCHAR(40) NOT NULL,FOREIGN KEY(id_pelanggan) REFERENCES pelanggan(id_pelanggan));
CREATE TABLE detail_pesanan (id_detail INT AUTO_INCREMENT PRIMARY KEY,id_pesanan INT NOT NULL,id_produk INT NOT NULL,jumlah INT NOT NULL,harga_satuan DECIMAL(12,2) NOT NULL,subtotal DECIMAL(12,2) NOT NULL,FOREIGN KEY(id_pesanan) REFERENCES pesanan(id_pesanan) ON DELETE CASCADE,FOREIGN KEY(id_produk) REFERENCES produk(id_produk));
CREATE TABLE admin (id_admin INT AUTO_INCREMENT PRIMARY KEY,username VARCHAR(60) NOT NULL UNIQUE,password VARCHAR(255) NOT NULL,nama_admin VARCHAR(120) NOT NULL,dibuat_pada TIMESTAMP DEFAULT CURRENT_TIMESTAMP);
INSERT INTO kategori(nama_kategori) VALUES('Apparel'),('Aksesori'),('Tas & Koleksi');
INSERT INTO produk(id_kategori,nama_produk,deskripsi,harga,stok,jenis_produk) VALUES
(1,'Kaos UBP','Kaos casual dengan tulisan UBP minimalis, tanpa logo.',85000,40,'Ready Stock'),
(1,'Hoodie UBP','Hoodie nyaman dengan tulisan UBP sederhana.',185000,25,'Ready Stock'),
(1,'Jaket Varsity UBP','Jaket varsity bergaya kampus dengan tulisan UBP.',225000,15,'Pre-Order'),
(2,'Topi UBP','Topi kasual dengan tulisan UBP sederhana.',65000,30,'Ready Stock'),
(2,'Lanyard UBP','Lanyard identitas dengan tulisan UBP.',25000,60,'Ready Stock'),
(3,'Tote Bag UBP','Tote bag kain dengan tipografi UBP minimalis.',45000,35,'Ready Stock'),
(3,'Sticker Pack UBP','Paket stiker tipografi UBP tanpa lambang kampus.',15000,100,'Ready Stock'),
(2,'Gantungan Kunci UBP','Gantungan kunci dengan tulisan UBP.',20000,50,'Ready Stock');
