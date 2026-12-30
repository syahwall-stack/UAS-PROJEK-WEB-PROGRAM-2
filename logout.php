<?php

// Memulai session terlebih dahulu
session_start();

// Memanggil fungsi CSRF
require_once __DIR__ . '/includes/csrf.php';

// Memastikan logout hanya melalui POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.php');
    exit;
}

// Memvalidasi token CSRF
$token = $_POST['csrf_token'] ?? '';

if (!verify_csrf_token($token)) {
    die('Token CSRF tidak valid.');
}

// Menghapus seluruh data session
$_SESSION = [];

// Menghapus session
session_destroy();

// Kembali ke halaman login
header('Location: login.php');
exit;
