<?php

require_once 'config/Autoloader.php';
session_start();
if (!User::isLoggedIn()) { header("Location: login.php"); exit; }
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { die("Akses ditolak."); }

$db = Database::getInstance()->getConnection();
$ulasan_model = new Ulasan($db);

$pesanan_id = $_POST['pesanan_id'];
$produk_id = $_POST['produk_id'];
$user_id = $_SESSION['user_id'];
$rating = $_POST['rating'];
$komentar = $_POST['komentar'];

if ($ulasan_model->create($pesanan_id, $produk_id, $user_id, $rating, $komentar)) {
    header("Location: user_dashboard.php?ulasan=sukses");
} else {
    // Jika gagal, kembali ke form ulasan
    header("Location: beri_ulasan.php?pesanan_id=" . $pesanan_id . "&status=gagal");
}
exit;