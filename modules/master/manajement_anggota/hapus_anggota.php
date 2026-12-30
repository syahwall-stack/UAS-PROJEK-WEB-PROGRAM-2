
<?php

require_once '../../../includes/auth_check.php';
require_role('admin');

require_once '../../../config/database.php';
require_once '../../../includes/csrf.php';

// Hanya menerima request POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

// Validasi CSRF Token
$token = $_POST['csrf_token'] ?? '';

if (!verify_csrf_token($token)) {
    $_SESSION['user_message'] = 'Permintaan tidak valid.';
    header('Location: index.php');
    exit;
}

// Mengambil ID anggota
$id = filter_input(INPUT_POST, 'id_anggota', FILTER_VALIDATE_INT);

if (!$id) {
    $_SESSION['user_message'] = 'ID anggota tidak valid.';
    header('Location: index.php');
    exit;
}

try {

    // Memeriksa keberadaan anggota
    $check = $pdo->prepare("
        SELECT id_anggota
        FROM anggota
        WHERE id_anggota = :id
    ");

    $check->execute([':id' => $id]);

    if (!$check->fetch()) {

        $_SESSION['user_message'] = 'Data anggota tidak ditemukan.';

    } else {

        // Menghapus data anggota
        $delete = $pdo->prepare("
            DELETE FROM anggota
            WHERE id_anggota = :id
        ");

        $delete->execute([':id' => $id]);

        $_SESSION['user_message'] = 'Data anggota berhasil dihapus.';
    }

} catch (PDOException $e) {

    $_SESSION['user_message'] =
        'Data anggota gagal dihapus. Periksa apakah data masih digunakan transaksi lain.';

}

// Kembali ke halaman utama
header('Location: index.php');
exit;
