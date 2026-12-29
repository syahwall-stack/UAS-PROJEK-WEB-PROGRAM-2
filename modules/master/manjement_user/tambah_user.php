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

// Mengambil data dari form
$nama = trim($_POST['nama_lengkap'] ?? '');
$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';
$role = $_POST['role'] ?? '';

// Validasi input
if (
    $nama === '' ||
    $username === '' ||
    $password === '' ||
    !in_array($role, ['admin', 'kasir'], true)
) {
    $_SESSION['user_message'] = 'Semua data wajib diisi dengan benar.';

} elseif (strlen($password) < 8) {
    $_SESSION['user_message'] = 'Password minimal 8 karakter.';

} else {

    // Memeriksa username yang sudah digunakan
    $check = $pdo->prepare(
        "SELECT id FROM users WHERE username = :username"
    );

    $check->execute([
        ':username' => $username
    ]);

    if ($check->fetch()) {
        $_SESSION['user_message'] = 'Username sudah digunakan.';

    } else {

        // Mengamankan password
        $hashedPassword = password_hash(
            $password,
            PASSWORD_DEFAULT
        );

        // Menyimpan pengguna baru
        $insert = $pdo->prepare("
            INSERT INTO users
            (nama_lengkap, username, password, role)
            VALUES
            (:nama, :username, :password, :role)
        ");

        $insert->execute([
            ':nama' => $nama,
            ':username' => $username,
            ':password' => $hashedPassword,
            ':role' => $role
        ]);

        $_SESSION['user_message'] = 'Pengguna berhasil ditambahkan.';
    }
}

// Kembali ke halaman manajemen user
header('Location: index.php');
exit;
