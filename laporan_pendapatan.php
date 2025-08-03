<?php
// FILE: laporan_pendapatan.php (Controller - Update)

require_once 'config/Autoloader.php';
session_start();

// Proteksi halaman: hanya untuk admin
if (!User::isLoggedIn() || !User::isAdmin()) {
    header("Location: login.php");
    exit;
}

$db = Database::getInstance()->getConnection();
$admin_model = new Admin($db);

// Panggil method baru untuk mendapatkan data laporan rinci
$laporan_list = $admin_model->getLaporanPenjualanDetail();

$pageTitle = "Laporan Pendapatan Rinci";

// Helper untuk nama hari dalam Bahasa Indonesia
$nama_hari = [
    'Sunday' => 'Minggu',
    'Monday' => 'Senin',
    'Tuesday' => 'Selasa',
    'Wednesday' => 'Rabu',
    'Thursday' => 'Kamis',
    'Friday' => 'Jumat',
    'Saturday' => 'Sabtu'
];

// Panggil view untuk menampilkan halaman
include 'views/admin/laporan_pendapatan.php';
