<?php
require_once 'config/Autoloader.php';
session_start();
if (!User::isLoggedIn() || !User::isAdmin()) { header("Location: login.php"); exit; }

$db = Database::getInstance()->getConnection();
$pesanan_model = new Pesanan($db);
$pesanan_id = $_GET['id'] ?? 0;

// Proses update status jika form disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['status'])) {
    $pesanan_model->updateStatus($pesanan_id, $_POST['status']);
    header("Location: detail_pesanan.php?id=" . $pesanan_id);
    exit;
}

$data = $pesanan_model->findByIdWithDetails($pesanan_id);
if (!$data) die("Pesanan tidak ditemukan.");

$pageTitle = "Detail Pesanan #" . $data['pesanan']['id'];

include 'views/admin/detail_pesanan.php';