<?php
session_start();
$host = 'sql303.infinityfree.com';
$db   = 'if0_43739975_buana_supply_db';
$user = 'if0_43739975';
$pass = 'ubpterbaik1';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];
try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    die("Koneksi database gagal. Pastikan database buana_supply_db sudah diimpor melalui phpMyAdmin.");
}
function e($value) { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
function rupiah($value) { return 'Rp ' . number_format((float)$value, 0, ',', '.'); }
function logged_in() { return isset($_SESSION['customer_id']); }

function admin_logged_in() { return isset($_SESSION['admin_id']); }
