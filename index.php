<?php
require 'config.php';
$categories = $pdo->query("SELECT * FROM kategori ORDER BY nama_kategori")->fetchAll();
$category = (int)($_GET['kategori'] ?? 0);
$search = trim($_GET['q'] ?? '');
$sql = "SELECT p.*, k.nama_kategori FROM produk p LEFT JOIN kategori k ON k.id_kategori=p.id_kategori WHERE p.aktif=1";
$params = [];
if ($category) { $sql .= " AND p.id_kategori=?"; $params[] = $category; }
if ($search !== '') { $sql .= " AND (p.nama_produk LIKE ? OR p.deskripsi LIKE ?)"; $params[]="%$search%"; $params[]="%$search%"; }
$sql .= " ORDER BY p.id_produk DESC";
$stmt = $pdo->prepare($sql); $stmt->execute($params); $products = $stmt->fetchAll();
$cartCount = array_sum($_SESSION['cart'] ?? []);
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>UBP Merchandise</title><link rel="stylesheet" href="assets/css/style.css"></head><body>
<header class="topbar"><a class="brand" href="index.php"><span class="brand-mark">UBP</span><span>UBP MERCHANDISE<small>Official Campus Merchandise</small></span></a><nav><a class="active" href="index.php">Beranda</a><a href="#katalog">Katalog</a><a href="checkout.php">Keranjang (<?= $cartCount ?>)</a><?php if(logged_in()): ?><a href="logout.php">Keluar</a><?php else: ?><a href="login.php">Masuk</a><?php endif; ?></nav></header>
<section class="hero"><div><span class="eyebrow">UBP CAMPUS MERCHANDISE</span><h1>Tunjukkan Identitasmu,<br><em>Dengan Gaya UBP.</em></h1><p>Temukan apparel dan merchandise UBP dengan desain minimalis.</p><a class="btn btn-light" href="#katalog">Jelajahi Katalog <span>→</span></a></div><div class="hero-art"><div class="orbit"></div><div class="stationery">✏️<br>📒<br>📐</div><div class="hero-note">UBP<br><b>MERCH</b></div></div></section>
<main class="container" id="katalog"><div class="section-heading"><div><span class="eyebrow blue">PILIHAN UNTUKMU</span><h2>Katalog Produk</h2><p>Pilihan apparel dan aksesori untuk aktivitas kampusmu.</p></div><form class="search" method="get"><input name="q" placeholder="Cari produk..." value="<?= e($search) ?>"><button aria-label="Cari">⌕</button></form></div>
<div class="category-row"><a class="chip <?= !$category?'selected':'' ?>" href="index.php">Semua</a><?php foreach($categories as $c): ?><a class="chip <?= $category==(int)$c['id_kategori']?'selected':'' ?>" href="?kategori=<?= (int)$c['id_kategori'] ?>"><?= e($c['nama_kategori']) ?></a><?php endforeach; ?></div>
<div class="product-grid"><?php foreach($products as $p): ?><article class="product-card"><div class="product-image"><?php if($p['gambar']): ?><img src="assets/images/<?= e($p['gambar']) ?>" alt="<?= e($p['nama_produk']) ?>"><?php else: ?><div class="image-placeholder"><span>✦</span><small>UBP MERCHANDISE</small></div><?php endif; ?><span class="type-tag"><?= e($p['jenis_produk']) ?></span></div><div class="product-info"><small><?= e($p['nama_kategori'] ?? 'Produk') ?></small><h3><?= e($p['nama_produk']) ?></h3><strong><?= rupiah($p['harga']) ?></strong><p>Stok: <?= (int)$p['stok'] ?></p><form action="cart.php" method="post"><input type="hidden" name="id_produk" value="<?= (int)$p['id_produk'] ?>"><input type="hidden" name="action" value="add"><button class="btn btn-primary" <?= $p['stok']<1 && $p['jenis_produk']==='Ready Stock'?'disabled':'' ?>>Beli</button></form></div></article><?php endforeach; ?></div>
<?php if(!$products): ?><div class="empty">Produk tidak ditemukan.</div><?php endif; ?></main><footer>© <?= date('Y') ?> UBP Merchandise · Campus Merchandise Store · <a href="admin/login.php">Admin</a></footer></body></html>
