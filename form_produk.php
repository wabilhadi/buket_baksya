<?php
// FILE: form_produk.php (Controller - Final Refactored)
require_once 'config/Autoloader.php';
session_start();
if (!User::isLoggedIn() || !User::isAdmin()) { header("Location: login.php"); exit; }

$db = Database::getInstance()->getConnection();
$produk = new Produk($db);

$pageTitle = "Tambah Produk Baru";
$error = '';

if (isset($_GET['id'])) {
    if ($produk->findById($_GET['id'])) {
        $pageTitle = "Edit Produk: " . htmlspecialchars($produk->nama);
    } else {
        die("Produk tidak ditemukan.");
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $produk->id = !empty($_POST['id']) ? $_POST['id'] : null;
    $produk->nama = $_POST['nama'];
    $produk->deskripsi = $_POST['deskripsi'];
    $produk->kategori = $_POST['kategori'];
    $produk->harga = $_POST['harga'];
    $produk->stok = $_POST['stok'];
    $produk->gambar = $_POST['gambar_lama'] ?? 'default.jpg';

    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0) {
        $target_dir = "uploads/";
        $nama_file_baru = time() . '_' . basename($_FILES["gambar"]["name"]);
        $target_file = $target_dir . $nama_file_baru;
        if (move_uploaded_file($_FILES["gambar"]["tmp_name"], $target_file)) {
            $produk->gambar = $nama_file_baru;
        } else {
            $error = "Gagal mengupload file.";
        }
    }

    if (empty($error) && $produk->save()) {
        header("Location: kelola_produk.php");
        exit;
    } else {
        if (empty($error)) { $error = "Gagal menyimpan produk."; }
    }
}

include 'views/admin/form_produk.php';