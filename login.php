<?php
require 'config.php';
$error='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $email=trim($_POST['email']??''); $password=$_POST['password']??'';
    $stmt=$pdo->prepare("SELECT * FROM pelanggan WHERE email=?"); $stmt->execute([$email]); $customer=$stmt->fetch();
    if($customer && password_verify($password,$customer['password'])) {
        $_SESSION['customer_id']=$customer['id_pelanggan']; $_SESSION['customer_name']=$customer['nama'];
        header('Location: index.php'); exit;
    } else $error='Email atau password tidak sesuai.';
}
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Masuk · UBP Merchandise</title><link rel="stylesheet" href="assets/css/style.css"></head><body class="auth-body"><main class="auth-shell"><section class="auth-visual"><a class="brand brand-white" href="index.php"><span class="brand-mark">UBP</span><span>UBP Merchandise<small>Official Campus Merchandise</small></span></a><div class="auth-copy"><span class="eyebrow">UBP CAMPUS MERCHANDISE</span><h1>Tampil Kompak dengan Merchandise UBP</h1><p>Pilih koleksi merchandise UBP untuk aktivitas kampusmu.</p></div><div class="auth-illustration"><span>📄</span><span>✏️</span><span>📚</span></div></section><section class="auth-form-wrap"><form class="auth-form" method="post"><span class="eyebrow blue">SELAMAT DATANG KEMBALI</span><h2>Masuk ke akun Anda</h2><p>Masukkan email dan password untuk melanjutkan.</p><?php if($error): ?><div class="alert"><?= e($error) ?></div><?php endif; ?><label>Email</label><input type="email" name="email" placeholder="Masukkan email" required><label>Password</label><div class="password-field"><input id="password" type="password" name="password" placeholder="Masukkan password" required><button type="button" onclick="togglePassword()">◉</button></div><div class="form-options"><label class="check"><input type="checkbox" name="remember"> Ingat saya</label><a href="#">Lupa password?</a></div><button class="btn btn-primary full">Masuk</button><div class="auth-bottom">Belum memiliki akun? <a href="register.php">Daftar sekarang</a></div></form></section></main><script src="assets/js/app.js"></script></body></html>
