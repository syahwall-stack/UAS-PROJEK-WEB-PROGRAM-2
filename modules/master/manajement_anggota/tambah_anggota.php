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
$nama_anggota = trim($_POST['nama_anggota'] ?? '');
$status_aktif = $_POST['status_aktif'] ?? '1';

// Validasi input
if ($nama_anggota === '') {
    $_SESSION['user_message'] = 'Nama anggota wajib diisi.';
} elseif (strlen($nama_anggota) > 120) {
    $_SESSION['user_message'] = 'Nama anggota maksimal 120 karakter.';
} elseif (!in_array($status_aktif, ['0', '1'], true)) {
    $_SESSION['user_message'] = 'Status anggota tidak valid.';
} else {

    try {
        // Mengunggah foto anggota
        $upload = upload_file($_FILES['foto'] ?? [], 'anggota');

        if (!$upload['success']) {
            $_SESSION['user_message'] = $upload['error'];
        } else {
            $foto = $upload['filename'];

            // Memulai transaksi database
            $pdo->beginTransaction();

            // Nomor sementara
            $nomorSementara = 'TMP' . bin2hex(random_bytes(8));

            // Menyimpan anggota
            $insert = $pdo->prepare("
                INSERT INTO anggota
                (no_anggota, nama_anggota, status_aktif, foto)
                VALUES
                (:no_anggota, :nama_anggota, :status_aktif, :foto)
            ");

            $insert->execute([
                ':no_anggota' => $nomorSementara,
                ':nama_anggota' => $nama_anggota,
                ':status_aktif' => $status_aktif,
                ':foto' => $foto
            ]);

            // Mengambil ID anggota baru
            $idAnggota = (int) $pdo->lastInsertId();

            // Membuat nomor anggota otomatis
            $noAnggota = 'AGT' . str_pad($idAnggota, 4, '0', STR_PAD_LEFT);

            // Memperbarui nomor anggota
            $update = $pdo->prepare("
                UPDATE anggota
                SET no_anggota = :no_anggota
                WHERE id_anggota = :id_anggota
            ");

            $update->execute([
                ':no_anggota' => $noAnggota,
                ':id_anggota' => $idAnggota
            ]);

            // Menyimpan perubahan
            $pdo->commit();

            $_SESSION['user_message'] = 'Anggota berhasil ditambahkan.';
        }

    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        $_SESSION['user_message'] = 'Terjadi kesalahan saat menyimpan data anggota.';
    }
}

// Kembali ke halaman manajemen anggota
header('Location: index.php');
exit;