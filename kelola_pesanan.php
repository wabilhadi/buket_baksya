<?php
require_once 'config/Autoloader.php';
session_start();
if (!User::isLoggedIn() || !User::isAdmin()) { header("Location: login.php"); exit; }

$db = Database::getInstance()->getConnection();
$pesanan_model = new Pesanan($db);
$pesanan_list = $pesanan_model->findAll();
$pageTitle = "Kelola Pesanan";

include 'views/admin/kelola_pesanan.php';