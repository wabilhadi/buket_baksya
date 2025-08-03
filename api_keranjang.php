<?php
require_once 'config/Autoloader.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['status' => 'error', 'message' => 'Metode tidak diizinkan.']);
    exit;
}

if (!isset($_SESSION['keranjang'])) {
    $_SESSION['keranjang'] = [];
}

$produk_id = $_POST['produk_id'] ?? null;
$jumlah = isset($_POST['jumlah']) ? (int)$_POST['jumlah'] : 0;

if ($produk_id && $jumlah > 0) {
    if (isset($_SESSION['keranjang'][$produk_id])) {
        $_SESSION['keranjang'][$produk_id] += $jumlah;
    } else {
        $_SESSION['keranjang'][$produk_id] = $jumlah;
    }
    
    $response = [
        'status' => 'success',
        'message' => 'Produk berhasil ditambahkan!',
        'cartItemCount' => count($_SESSION['keranjang'])
    ];
    
} else {
    $response = ['status' => 'error', 'message' => 'Data produk tidak valid.'];
}

header('Content-Type: application/json');
echo json_encode($response);
exit;