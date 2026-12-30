
<?php

require_once '../../../includes/auth_check.php';
require_role('admin');

require_once '../../../config/database.php';
require_once '../../../includes/csrf.php';
require_once '../../../includes/upload.php';

// Memastikan hanya menerima POST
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
$no_anggota = trim($_POST['no_anggota'] ?? '');
$nama_anggota = trim($_POST['nama_anggota'] ?? '');
$status_aktif = $_POST['status_aktif'] ?? '1';

// Validasi input
if ($no_anggota === '' || $nama_anggota === '') {
    $_SESSION['user_message'] = 'Nomor dan nama anggota wajib diisi.';
} elseif (strlen($no_anggota) > 30) {
    $_SESSION['user_message'] = 'Nomor anggota maksimal 30 karakter.';
} elseif (strlen($nama_anggota) > 120) {
    $_SESSION['user_message'] = 'Nama anggota maksimal 120 karakter.';
} elseif (!in_array($status_aktif, ['0', '1'], true)) {
    $_SESSION['user_message'] = 'Status anggota tidak valid.';
} else {

    try {
        // Memeriksa nomor anggota
        $check = $pdo->prepare(
            "SELECT id_anggota FROM anggota WHERE no_anggota = :no_anggota"
        );

        $check->execute([
            ':no_anggota' => $no_anggota
        ]);

        if ($check->fetch()) {
            $_SESSION['user_message'] = 'Nomor anggota sudah digunakan.';
        } else {

            // Mengunggah foto anggota
            $upload = upload_file($_FILES['foto'] ?? [], 'anggota');

            if (!$upload['success']) {
                $_SESSION['user_message'] = $upload['error'];
            } else {

                $foto = $upload['filename'];

                // Menyimpan data anggota
                $insert = $pdo->prepare("
                    INSERT INTO anggota
                    (no_anggota, nama_anggota, status_aktif, foto)
                    VALUES
                    (:no_anggota, :nama_anggota, :status_aktif, :foto)
                ");

                $insert->execute([
                    ':no_anggota' => $no_anggota,
                    ':nama_anggota' => $nama_anggota,
                    ':status_aktif' => $status_aktif,
                    ':foto' => $foto
                ]);

                $_SESSION['user_message'] = 'Anggota berhasil ditambahkan.';
            }
        }

    } catch (PDOException $e) {
        $_SESSION['user_message'] = 'Terjadi kesalahan saat menyimpan data anggota.';
    }
}

// Kembali ke halaman manajemen anggota
header('Location: index.php');
exit;
