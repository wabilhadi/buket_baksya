<?php

require_once 'config/Autoloader.php'; 
session_start();

if (!User::isLoggedIn()) { 
    header("Location: login.php"); 
    exit; 
}

$db = Database::getInstance()->getConnection();
$pesanan_model = new Pesanan($db);

$order_id = $_GET['order_id'] ?? '';
$error = '';
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pesanan_id = $_POST['pesanan_id'];
    $bank_tujuan = $_POST['bank_tujuan'];
    $nama_pengirim = $_POST['nama_pengirim'];
    $gambar_bukti = null;

    if (isset($_FILES['bukti_pembayaran']) && $_FILES['bukti_pembayaran']['error'] == 0) {
        $target_dir = "uploads/bukti/";
        if (!is_dir($target_dir)) mkdir($target_dir, 0755, true);
        
        $gambar_bukti = time() . '_' . basename($_FILES["bukti_pembayaran"]["name"]);
        $target_file = $target_dir . $gambar_bukti;

        if (!move_uploaded_file($_FILES["bukti_pembayaran"]["tmp_name"], $target_file)) {
            $error = "Gagal mengupload file bukti pembayaran.";
        }
    } else {
        $error = "Anda wajib mengupload bukti pembayaran.";
    }

    if (empty($error)) {
        if ($pesanan_model->konfirmasiPembayaran($pesanan_id, $bank_tujuan, $nama_pengirim, $gambar_bukti)) {
            $message = "Konfirmasi pembayaran berhasil dikirim. Pesanan Anda akan segera kami proses setelah verifikasi.";
        } else {
            $error = "Gagal menyimpan data konfirmasi.";
        }
    }
}

$pageTitle = "Konfirmasi Pembayaran";
include 'views/public/konfirmasi_pembayaran.php';