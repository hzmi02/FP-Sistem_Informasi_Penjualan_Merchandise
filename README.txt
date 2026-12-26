UBP MERCHANDISE - XAMPP

INSTALASI BARU:
1. Ekstrak folder buana_supply ke C:\xampp\htdocs\
2. Jalankan Apache dan MySQL.
3. Buka http://localhost/phpmyadmin
4. Import database.sql.
5. Buka http://localhost/buana_supply/

JIKA DATABASE LAMA SUDAH ADA:
1. Backup database buana_supply_db lewat Export di phpMyAdmin.
2. Pilih database buana_supply_db, lalu Import database_update.sql.
   File update mempertahankan pelanggan dan pesanan lama serta mengubah katalog produk.

SETUP ADMIN:
1. Buka http://localhost/buana_supply/admin/setup.php
2. Buat nama admin, username, dan password (minimal 8 karakter).
3. Setelah berhasil, hapus file admin/setup.php dari folder proyek.
4. Login di http://localhost/buana_supply/admin/login.php

Produk: Kaos UBP, Hoodie UBP, Jaket Varsity UBP, Topi UBP, Lanyard UBP, Tote Bag UBP, Sticker Pack UBP, Gantungan Kunci UBP.
Desain: navy, putih, aksen emas; tulisan UBP saja tanpa logo/lambang.
Database: buana_supply_db (config.php).
Pembayaran masih berupa pencatatan metode pembayaran, belum terhubung payment gateway.
