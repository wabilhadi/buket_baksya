<?php

require_once 'config/Autoloader.php';
session_start();

// Proteksi halaman: hanya untuk admin
if (!User::isLoggedIn() || !User::isAdmin()) {
    header("Location: login.php");
    exit;
}

// Panggil model dan ambil data statistik
$db = Database::getInstance()->getConnection();
$admin_model = new Admin($db);
$stats = $admin_model->getDashboardStats();

$pageTitle = "Dashboard Admin";

include 'views/admin/dashboard.php';