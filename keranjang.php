<?php
// FILE: keranjang.php (Controller - Final Refactored)
require_once 'config/Autoloader.php';
session_start();

if (!User::isLoggedIn()) {
    $_SESSION['pesan_redirect'] = "Silakan login untuk melihat keranjang belanja Anda.";
    header('Location: login.php?redirect=keranjang.php');
    exit;
}

$db = Database::getInstance()->getConnection();

// ... (Aksi update, hapus, kosongkan tidak berubah) ...
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update') {
    $produk_id = $_POST['produk_id'];
    $jumlah = (int)$_POST['jumlah'];
    if (isset($_SESSION['keranjang'][$produk_id])) {
        if ($jumlah > 0) { $_SESSION['keranjang'][$produk_id] = $jumlah; } 
        else { unset($_SESSION['keranjang'][$produk_id]); }
    }
    header('Location: keranjang.php');
    exit;
}
if (isset($_GET['action']) && $_GET['action'] === 'hapus' && isset($_GET['id'])) {
    unset($_SESSION['keranjang'][$_GET['id']]);
    header('Location: keranjang.php');
    exit;
}
if (isset($_GET['action']) && $_GET['action'] === 'kosongkan') {
    $_SESSION['keranjang'] = [];
    header('Location: keranjang.php');
    exit;
}

// PERBAIKAN PADA LOGIKA MENYIAPKAN DATA VIEW
$keranjang_detail = [];
$total_harga_keranjang = 0;
if (!empty($_SESSION['keranjang'])) {
    foreach ($_SESSION['keranjang'] as $produk_id => $jumlah) {
        $produk = new Produk($db); // Buat object baru untuk setiap item
        if ($produk->findById($produk_id)) { // findById() sekarang mengisi object
            $subtotal = $produk->harga * $jumlah;
            $keranjang_detail[] = [
                'id' => $produk_id,
                'nama' => $produk->nama, // Akses via properti object ->
                'harga' => $produk->harga, // Akses via properti object ->
                'gambar' => $produk->gambar, // Akses via properti object ->
                'jumlah' => $jumlah,
                'subtotal' => $subtotal
            ];
            $total_harga_keranjang += $subtotal;
        }
    }
}

$pageTitle = "Keranjang Belanja";
include 'views/public/keranjang.php';