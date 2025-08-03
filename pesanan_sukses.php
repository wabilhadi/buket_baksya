<?php

require_once 'config/Autoloader.php';
session_start();

if (!User::isLoggedIn() || !isset($_GET['id'])) {
    header('Location: index.php');
    exit;
}

$db = Database::getInstance()->getConnection();
$pesanan_model = new Pesanan($db);
$pesanan_id = $_GET['id'];

// Ambil detail pesanan untuk mendapatkan total harga
$data = $pesanan_model->findByIdWithDetails($pesanan_id);
if (!$data) die('Pesanan tidak ditemukan');
$pesanan = $data['pesanan'];

$pageTitle = "Pesanan Berhasil";
include 'views/public/pesanan_sukses.php';