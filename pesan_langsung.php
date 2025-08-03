<?php
// FILE: pesan_langsung.php (Controller Baru)

require_once 'config/Autoloader.php';
session_start();

// Proteksi: Pengguna harus login untuk menggunakan fitur ini
if (!User::isLoggedIn()) {
    // Jika belum login, arahkan ke halaman login dan minta untuk kembali
    $_SESSION['pesan_redirect'] = "Anda harus login untuk memesan produk.";
    $redirect_url = 'detail_produk.php?id=' . ($_POST['produk_id'] ?? '');
    header('Location: login.php?redirect=' . urlencode($redirect_url));
    exit;
}

// Pastikan data dikirim dengan metode POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $produk_id = $_POST['produk_id'] ?? null;
    $jumlah = isset($_POST['jumlah']) ? (int)$_POST['jumlah'] : 0;

    // Validasi data
    if ($produk_id && $jumlah > 0) {
        // Simpan informasi pesanan langsung ini ke dalam session khusus.
        // Ini tidak akan mengganggu keranjang belanja yang sudah ada.
        $_SESSION['pesanan_langsung'] = [
            $produk_id => $jumlah
        ];

        // Langsung arahkan pengguna ke halaman checkout
        header('Location: checkout.php');
        exit;
    }
}

// Jika data tidak valid, kembalikan pengguna ke halaman utama
header('Location: index.php');
exit;
