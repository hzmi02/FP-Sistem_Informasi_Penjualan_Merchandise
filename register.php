<?php
require 'config.php'; $error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 $nama=trim($_POST['nama']??''); $email=trim($_POST['email']??''); $password=$_POST['password']??'';
 if(strlen($password)<6) $error='Password minimal 6 karakter.';
 else {
  try{$s=$pdo->prepare("INSERT INTO pelanggan(nama,email,password,no_hp,alamat) VALUES(?,?,?,'','')");$s->execute([$nama,$email,password_hash($password,PASSWORD_DEFAULT)]);$_SESSION['customer_id']=$pdo->lastInsertId();$_SESSION['customer_name']=$nama;header('Location:index.php');exit;}
  catch(PDOException $e){$error='Email sudah terdaftar atau data tidak valid.';}
 }
}
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Daftar · UBP Merchandise</title><link rel="stylesheet" href="assets/css/style.css"></head><body class="auth-body"><main class="auth-shell"><section class="auth-visual"><a class="brand brand-white" href="index.php"><span class="brand-mark">UBP</span><span>UBP Merchandise<small>Official Campus Merchandise</small></span></a><div class="auth-copy"><span class="eyebrow">MULAI BELANJA</span><h1>Mulai Koleksi Merchandise UBP</h1><p>Buat akun dan nikmati pengalaman belanja yang praktis.</p></div><div class="auth-illustration"><span>📄</span><span>✏️</span><span>📚</span></div></section><section class="auth-form-wrap"><form class="auth-form" method="post"><span class="eyebrow blue">BUAT AKUN BARU</span><h2>Daftar akun</h2><p>Lengkapi data berikut untuk memulai.</p><?php if($error): ?><div class="alert"><?= e($error) ?></div><?php endif; ?><label>Nama lengkap</label><input name="nama" placeholder="Nama lengkap" required><label>Email</label><input type="email" name="email" placeholder="nama@email.com" required><label>Password</label><input type="password" name="password" placeholder="Minimal 6 karakter" required><button class="btn btn-primary full">Daftar sekarang</button><div class="auth-bottom">Sudah memiliki akun? <a href="login.php">Masuk</a></div></form></section></main></body></html>
