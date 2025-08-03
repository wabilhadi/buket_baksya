<?php

require_once 'config/Autoloader.php';
session_start();
if (!User::isLoggedIn()) { header("Location: login.php"); exit; }

$db = Database::getInstance()->getConnection();
$user_id = $_SESSION['user_id'];

$user_model = new User($db);
$user_model->findById($user_id);

$pesanan_model = new Pesanan($db);
$pesanan_list = $pesanan_model->findByUserId($user_id);

// LOGIKA BARU: Hitung pesanan yang menunggu pembayaran untuk notifikasi
$pesanan_menunggu_pembayaran = 0;
$result_menunggu = $pesanan_model->countByStatusForUser($user_id, 'menunggu_pembayaran');
if ($result_menunggu) {
    $pesanan_menunggu_pembayaran = $result_menunggu['total'];
}

$pageTitle = "Dashboard Pelanggan";
include 'views/user/dashboard.php';