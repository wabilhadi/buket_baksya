<?php
require_once 'config/Autoloader.php';
session_start();
$db = Database::getInstance()->getConnection();
$user = new User($db);

$pageTitle = "Registrasi";
$message = ''; $error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $result = $user->register($_POST['nama'], $_POST['email'], $_POST['password']);
    if ($result === true) {
        $message = "Registrasi berhasil! Silakan <a href='login.php'>login</a>.";
    } else {
        $error = $result;
    }
}

include 'views/auth/register.php';