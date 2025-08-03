<?php
// FILE: checkout.php (Controller - Final Refactored)
require_once 'config/Autoloader.php';
session_start();
$db = Database::getInstance()->getConnection();

if (!User::isLoggedIn()) {
    $_SESSION['pesan_redirect'] = "Anda harus login untuk melanjutkan ke checkout.";
    header('Location: login.php?redirect=checkout.php');
    exit;
}

$sumber_data = null;
$is_pesanan_langsung = false;

if (isset($_SESSION['pesanan_langsung']) && !empty($_SESSION['pesanan_langsung'])) {
    $sumber_data = $_SESSION['pesanan_langsung'];
    $is_pesanan_langsung = true;
} elseif (isset($_SESSION['keranjang']) && !empty($_SESSION['keranjang'])) {
    $sumber_data = $_SESSION['keranjang'];
} else {
    header('Location: index.php');
    exit;
}

// PERBAIKAN UTAMA ADA DI SINI
$item_detail = [];
$total_harga_pesanan = 0;
foreach ($sumber_data as $produk_id => $jumlah) {
    $produk = new Produk($db); // Buat object baru untuk setiap item
    if ($produk->findById($produk_id)) { // findById() sekarang mengisi object
        $item_detail[] = [
            'id' => $produk_id,
            'nama' => $produk->nama, // Akses via properti object ->
            'harga' => $produk->harga, // Akses via properti object ->
            'jumlah' => $jumlah
        ];
        $total_harga_pesanan += $produk->harga * $jumlah;
    }
}

// Proses form checkout
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data_pengiriman = [
        'nama' => $_POST['nama_penerima'],
        'alamat' => $_POST['alamat_pengiriman'],
        'telepon' => $_POST['telepon_penerima'],
    ];
    $pesanan_model = new Pesanan($db);
    $pesanan_id = $pesanan_model->create($_SESSION['user_id'], $data_pengiriman, $item_detail, $total_harga_pesanan);
    if ($pesanan_id) {
        if ($is_pesanan_langsung) {
            unset($_SESSION['pesanan_langsung']);
        } else {
            unset($_SESSION['keranjang']);
        }
        header("Location: pesanan_sukses.php?id=" . $pesanan_id);
        exit;
    } else {
        $error = "Terjadi kesalahan saat memproses pesanan Anda.";
    }
}

$pageTitle = "Checkout";
// Ganti nama variabel agar view lebih mudah dibaca
$keranjang_detail = $item_detail;
$total_harga_keranjang = $total_harga_pesanan;
include 'views/public/checkout.php';