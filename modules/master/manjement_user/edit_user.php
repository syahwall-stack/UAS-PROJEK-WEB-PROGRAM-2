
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
$id = filter_input(INPUT_POST, 'user_id', FILTER_VALIDATE_INT);
$nama = trim($_POST['nama_lengkap'] ?? '');
$username = trim($_POST['username'] ?? '');
$role = $_POST['role'] ?? '';

// Validasi input
if (
    !$id ||
    $nama === '' ||
    $username === '' ||
    !in_array($role, ['admin', 'kasir'], true)
) {
    $_SESSION['user_message'] = 'Data pengguna tidak valid.';

} else {

    // Memastikan pengguna yang akan diedit tersedia
    $checkUser = $pdo->prepare(
        "SELECT id FROM users WHERE id = :id"
    );

    $checkUser->execute([
        ':id' => $id
    ]);

    if (!$checkUser->fetch()) {
        $_SESSION['user_message'] = 'Pengguna tidak ditemukan.';

    } else {

        // Memeriksa username milik pengguna lain
        $checkUsername = $pdo->prepare("
            SELECT id FROM users
            WHERE username = :username AND id != :id
        ");

        $checkUsername->execute([
            ':username' => $username,
            ':id' => $id
        ]);

        if ($checkUsername->fetch()) {
            $_SESSION['user_message'] = 'Username sudah digunakan pengguna lain.';

        } else {

            // Memperbarui data pengguna
            $update = $pdo->prepare("
                UPDATE users
                SET nama_lengkap = :nama,
                    username = :username,
                    role = :role
                WHERE id = :id
            ");

            $update->execute([
                ':nama' => $nama,
                ':username' => $username,
                ':role' => $role,
                ':id' => $id
            ]);

            $_SESSION['user_message'] = 'Data pengguna berhasil diperbarui.';
        }
    }
}

// Kembali ke halaman Manajemen User
header('Location: index.php');
exit;
