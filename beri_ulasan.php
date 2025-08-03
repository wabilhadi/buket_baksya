<?php

require_once 'config/Autoloader.php';
session_start();
if (!User::isLoggedIn()) { header("Location: login.php"); exit; }

$db = Database::getInstance()->getConnection();
$pesanan_model = new Pesanan($db);
$ulasan_model = new Ulasan($db); 

$pesanan_id = $_GET['pesanan_id'] ?? 0;
$user_id = $_SESSION['user_id'];
$data = $pesanan_model->findByIdWithDetails($pesanan_id);

if (!$data || $data['pesanan']['user_id'] != $user_id) {
    die("Error: Pesanan tidak ditemukan atau Anda tidak memiliki akses.");
}

$reviewed_produk_ids = $ulasan_model->getReviewedProdukIds($pesanan_id, $user_id);

$pageTitle = "Beri Ulasan untuk Pesanan #" . $pesanan_id;
include 'views/public/beri_ulasan.php';