<?php
// FILE: update_status_produk.php (Controller - Final)

require_once 'config/Autoloader.php';
session_start();
if (!User::isLoggedIn() || !User::isAdmin()) { header("Location: login.php"); exit; }

if (isset($_GET['id']) && isset($_GET['status'])) {
    $db = Database::getInstance()->getConnection();
    $produk_model = new Produk($db); // Buat object
    
    // Panggil method updateStatus PADA OBJECT
    $produk_model->updateStatus($_GET['id'], $_GET['status']);
}

header("Location: kelola_produk.php");
exit;