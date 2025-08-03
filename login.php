<?php

require_once 'config/Autoloader.php';
session_start();
$db = Database::getInstance()->getConnection();
$user = new User($db);

// LOGIKA BARU: Simpan halaman asal jika ada
if (isset($_GET['redirect'])) {
    $_SESSION['redirect_url'] = $_GET['redirect'];
}

if (User::isLoggedIn()) {
    $user->findById($_SESSION['user_id']);
    header("Location: " . (User::isAdmin() ? 'admin_dashboard.php' : 'user_dashboard.php'));
    exit;
}

$pageTitle = "Login";
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($user->login($_POST['email'], $_POST['password'])) {
        // JIKA BERHASIL: Lakukan redirect seperti biasa
        if (isset($_SESSION['redirect_url'])) {
            $redirect_url = $_SESSION['redirect_url'];
            unset($_SESSION['redirect_url']);
            header("Location: " . $redirect_url);
        } else {
            header("Location: " . ($user->role === 'admin' ? 'admin_dashboard.php' : 'user_dashboard.php'));
        }
        exit;
    } else {
        $error = "Akun atau password yang Anda masukkan salah.";
    }
}

include 'views/auth/login.php';