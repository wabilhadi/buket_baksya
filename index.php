<?php
// FILE: index.php (Controller - Versi Final dengan Filter Lengkap)

require_once 'config/Autoloader.php';
session_start();

$db = Database::getInstance()->getConnection();
$produk_model = new Produk($db);

// Ambil semua parameter dari URL
$keyword = $_GET['keyword'] ?? '';
$kategori = $_GET['kategori'] ?? '';
$sort = $_GET['sort'] ?? 'terbaru';

// Siapkan array parameter untuk dikirim ke model
$params = [
    'keyword' => $keyword,
    'kategori' => $kategori,
    'sort' => $sort,
];

// Kirim parameter pencarian ke method findAll
$produk_list = $produk_model->findAll($params);

// Kirim semua variabel filter ke view agar bisa digunakan
$pageTitle = "Katalog Produk";
include 'views/public/katalog.php';