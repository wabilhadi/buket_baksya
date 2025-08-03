<?php
// FILE: hapus_produk.php (Controller Baru)

require_once 'config/Autoloader.php';
session_start();
if (!User::isLoggedIn() || !User::isAdmin()) { header("Location: login.php"); exit; }

if (isset($_GET['id'])) {
    $db = Database::getInstance()->getConnection();
    $produk_model = new Produk($db);
    $produk_id = $_GET['id'];
    
    // Ambil dulu nama file gambar sebelum dihapus dari DB
    $produk_data = $produk_model->findById($produk_id);
    $nama_gambar = $produk_data['gambar'] ?? null;

    // Panggil method deletePermanen
    if ($produk_model->deletePermanen($produk_id)) {
        // Jika berhasil, hapus juga file gambarnya dari server
        if ($nama_gambar && $nama_gambar !== 'default.jpg' && file_exists('uploads/' . $nama_gambar)) {
            unlink('uploads/' . $nama_gambar);
        }
        $_SESSION['pesan_sukses'] = "Produk berhasil dihapus secara permanen.";
    } else {
        // Jika gagal (karena produk sudah pernah dipesan)
        $_SESSION['pesan_error'] = "Gagal menghapus! Produk ini sudah ada dalam riwayat pesanan dan tidak bisa dihapus.";
    }
}

header("Location: kelola_produk.php");
exit;
