<?php
// FILE: terima_pesanan.php (Controller - Baru)
require_once 'config/Autoloader.php';
session_start();
if (!User::isLoggedIn()) { header("Location: login.php"); exit; }

$db = Database::getInstance()->getConnection();
$pesanan_model = new Pesanan($db);

if (isset($_GET['id'])) {
    $pesanan_id = $_GET['id'];
    $user_id = $_SESSION['user_id'];
    
    // Validasi tambahan: Pastikan pesanan milik user ini sebelum diupdate
    $data = $pesanan_model->findByIdWithDetails($pesanan_id);
    if ($data && $data['pesanan']['user_id'] == $user_id) {
        // Update status menjadi 'selesai'
        $pesanan_model->updateStatus($pesanan_id, 'selesai');
    }
}

// Kembali ke dashboard
header("Location: user_dashboard.php");
exit;