<?php
// FILE: detail_produk.php (Controller - Versi Refactored)

require_once 'config/Autoloader.php';
session_start();

$db = Database::getInstance()->getConnection();
$produk = new Produk($db); // Buat object Produk kosong
$ulasan_model = new Ulasan($db);

$produk_id = $_GET['id'] ?? 0;

// Panggil findById untuk MENGISI properti object $produk.
// Method ini akan mengembalikan true jika berhasil, atau false jika gagal.
if ($produk->findById($produk_id)) {

    // JIKA PRODUK DITEMUKAN:
    // Object $produk sekarang sudah terisi data (misal: $produk->nama, $produk->harga)

    // Ambil juga data ulasannya
    $ulasan_list = $ulasan_model->findByProdukId($produk_id);

    // Siapkan judul halaman dan panggil view
    $pageTitle = htmlspecialchars($produk->nama);
    include 'views/public/detail_produk.php';

} else {
    // JIKA PRODUK TIDAK DITEMUKAN:
    // Hentikan eksekusi dan tampilkan pesan error 404
    http_response_code(404);
    die("<h1>404 Not Found</h1><p>Maaf, produk yang Anda cari tidak ditemukan.</p><a href='index.php'>Kembali ke Katalog</a>");
}