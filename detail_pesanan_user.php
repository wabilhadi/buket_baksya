<?php

require_once 'config/Autoloader.php';
session_start();
if (!User::isLoggedIn()) { header("Location: login.php"); exit; }

$db = Database::getInstance()->getConnection();
$pesanan_model = new Pesanan($db);
$pesanan_id = $_GET['id'] ?? 0;
$user_id = $_SESSION['user_id'];

$data = $pesanan_model->findByIdWithDetails($pesanan_id);

if (!$data || $data['pesanan']['user_id'] != $user_id) {
    die("Pesanan tidak ditemukan atau Anda tidak memiliki akses.");
}

$pageTitle = "Detail Pesanan #" . $data['pesanan']['id'];
include 'views/user/detail_pesanan.php';