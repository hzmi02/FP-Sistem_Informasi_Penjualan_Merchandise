<?php
require 'config.php';
$id=(int)($_POST['id_produk']??($_GET['remove']??0)); $action=$_POST['action']??(isset($_GET['remove'])?'remove':'');
if($action==='add' && $id>0){$s=$pdo->prepare("SELECT stok,jenis_produk FROM produk WHERE id_produk=? AND aktif=1");$s->execute([$id]);$p=$s->fetch();if($p && ($p['jenis_produk']==='Pre-Order'||$p['stok']>0)){$_SESSION['cart'][$id]=($_SESSION['cart'][$id]??0)+1;}}
if($action==='remove' && $id>0){unset($_SESSION['cart'][$id]);}
if($action==='update' && $id>0){$qty=max(1,(int)($_POST['qty']??1));$_SESSION['cart'][$id]=$qty;}
header('Location: checkout.php'); exit;
