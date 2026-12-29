<?php

require_once '../../../includes/auth_check.php';
require_role('admin');

require_once '../../../config/database.php';
require_once '../../../includes/csrf.php';

// Memastikan proses hanya menerima POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

// Memeriksa token CSRF
$token = $_POST['csrf_token'] ?? '';

if (!verify_csrf_token($token)) {
    $_SESSION['user_message'] = 'Permintaan tidak valid. Silakan coba lagi.';
    header('Location: index.php');
    exit;
}

// Mengambil ID pengguna
$id = filter_input(INPUT_POST, 'user_id', FILTER_VALIDATE_INT);

// Validasi ID
if (!$id) {
    $_SESSION['user_message'] = 'ID pengguna tidak valid.';
    header('Location: index.php');
    exit;
}

// Memastikan pengguna tersedia
$checkUser = $pdo->prepare(
    "SELECT id FROM users WHERE id = :id"
);

$checkUser->execute([
    ':id' => $id
]);

if (!$checkUser->fetch()) {
    $_SESSION['user_message'] = 'Pengguna tidak ditemukan.';
    header('Location: index.php');
    exit;
}

// Mencegah admin menghapus akunnya sendiri
if ($id == $_SESSION['user_id']) {
    $_SESSION['user_message'] = 'Anda tidak dapat menghapus akun sendiri.';
    header('Location: index.php');
    exit;
}

// Menghapus pengguna
$delete = $pdo->prepare(
    "DELETE FROM users WHERE id = :id"
);

$delete->execute([
    ':id' => $id
]);

$_SESSION['user_message'] = 'Pengguna berhasil dihapus.';

header('Location: index.php');
exit;
