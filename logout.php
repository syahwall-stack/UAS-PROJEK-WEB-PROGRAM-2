<?php
require_once __DIR__ . '/csrf.php';
session_start();

require_once 'includes/csrf.php';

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
?>