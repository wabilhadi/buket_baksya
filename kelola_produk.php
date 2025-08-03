<?php
// FILE: kelola_produk.php (Controller - Final Refactored)
require_once 'config/Autoloader.php';
session_start();
if (!User::isLoggedIn() || !User::isAdmin()) { header("Location: login.php"); exit; }

$db = Database::getInstance()->getConnection();
$produk_model = new Produk($db);
$produk_list = $produk_model->findAllForAdmin(); // Menggunakan method khusus admin

$pageTitle = "Kelola Produk";
include 'views/admin/kelola_produk.php';