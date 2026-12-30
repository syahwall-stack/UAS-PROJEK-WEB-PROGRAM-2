<?php
// Memulai session jika belum aktif
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Menentukan URL dasar proyek
$projectRoot = str_replace('\\', '/', realpath(__DIR__ . '/..'));
$documentRoot = str_replace('\\', '/', realpath($_SERVER['DOCUMENT_ROOT']));

$baseUrl = str_replace($documentRoot, '', $projectRoot);
$baseUrl = rtrim($baseUrl, '/');

$loginUrl = $baseUrl . '/login.php';

// Memeriksa apakah pengguna sudah login
function require_login()
{
    global $loginUrl;

    if (!isset($_SESSION['user_id'])) {
        header("Location: $loginUrl");
        exit;
    }
}

// Memeriksa hak akses berdasarkan role
function require_role(string  $role)
{
    global $loginUrl, $baseUrl;

    require_login();

    if ($_SESSION['role'] !== $role) {
        if ($_SESSION['role'] === 'admin') {
            header("Location: $baseUrl/modules/dashboard/index.php");
        } elseif ($_SESSION['role'] === 'kasir') {
            header("Location: $baseUrl/modules/kasir/dashboard/index.php");
        } else {
            header("Location: $loginUrl");
        }

        exit;
    }
}
