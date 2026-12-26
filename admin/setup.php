<?php
require '../config.php';
$count=(int)$pdo->query("SELECT COUNT(*) FROM admin")->fetchColumn(); $msg='';
if($count>0){$msg='Akun admin sudah tersedia. Hapus setup.php dari folder admin demi keamanan.';}
elseif($_SERVER['REQUEST_METHOD']==='POST'){
 $u=trim($_POST['username']??'');$n=trim($_POST['nama_admin']??'');$pw=$_POST['password']??'';
 if(!$u||!$n||strlen($pw)<8){$msg='Lengkapi data. Password minimal 8 karakter.';}
 else{$q=$pdo->prepare("INSERT INTO admin(username,password,nama_admin) VALUES(?,?,?)");$q->execute([$u,password_hash($pw,PASSWORD_DEFAULT),$n]);$msg='Admin berhasil dibuat. Hapus setup.php, lalu login.';}
}
?><!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Setup Admin</title><link rel="stylesheet" href="admin.css"></head><body class="auth"><form method="post" class="login"><h1>UBP MERCHANDISE</h1><h2>Buat Admin Pertama</h2><?php if($msg): ?><p class="notice"><?= e($msg) ?></p><?php endif; ?><?php if(!$count): ?><label>Nama admin</label><input name="nama_admin" value="Administrator UBP" required><label>Username</label><input name="username" value="admin" required><label>Password (min. 8 karakter)</label><input type="password" name="password" minlength="8" required><button>Buat akun admin</button><?php endif; ?><a href="login.php">Ke login admin</a></form></body></html>