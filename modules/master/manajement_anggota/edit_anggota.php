
<?php

require_once '../../../includes/auth_check.php';
require_role('admin');

require_once '../../../config/database.php';
require_once '../../../includes/csrf.php';
require_once '../../../includes/upload.php';

// Mengambil ID anggota
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    $_SESSION['user_message'] = 'ID anggota tidak valid.';
    header('Location: index.php');
    exit;
}

// Mengambil data anggota
$stmt = $pdo->prepare("
    SELECT * FROM anggota
    WHERE id_anggota = :id
");

$stmt->execute([':id' => $id]);

$anggota = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$anggota) {
    $_SESSION['user_message'] = 'Data anggota tidak ditemukan.';
    header('Location: index.php');
    exit;
}

// Proses update data
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $token = $_POST['csrf_token'] ?? '';

    if (!verify_csrf_token($token)) {
        $_SESSION['user_message'] = 'Permintaan tidak valid.';
        header('Location: index.php');
        exit;
    }

    $no_anggota = trim($_POST['no_anggota'] ?? '');
    $nama_anggota = trim($_POST['nama_anggota'] ?? '');
    $status_aktif = $_POST['status_aktif'] ?? '';

    if (
        $no_anggota === '' ||
        $nama_anggota === '' ||
        !in_array($status_aktif, ['0', '1'], true) ||
        strlen($no_anggota) > 30 ||
        strlen($nama_anggota) > 120
    ) {
        $_SESSION['user_message'] = 'Data anggota tidak valid.';

    } else {

        try {

            // Memeriksa nomor anggota duplikat
            $check = $pdo->prepare("
                SELECT id_anggota FROM anggota
                WHERE no_anggota = :no
                AND id_anggota != :id
            ");

            $check->execute([
                ':no' => $no_anggota,
                ':id' => $id
            ]);

            if ($check->fetch()) {

                $_SESSION['user_message'] = 'Nomor anggota sudah digunakan.';

            } else {

                // Mengunggah foto baru jika dipilih
                $upload = upload_file($_FILES['foto'] ?? [], 'anggota');

                if (!$upload['success']) {

                    $_SESSION['user_message'] = $upload['error'];

                } else {

                    $fotoLama = $anggota['foto'] ?? null;
                    $fotoBaru = $upload['filename'];

                    // Jika tidak memilih foto baru, gunakan foto lama
                    $foto = $fotoBaru ?? $fotoLama;

                    // Memperbarui data anggota
                    $update = $pdo->prepare("
                        UPDATE anggota
                        SET no_anggota = :no,
                            nama_anggota = :nama,
                            status_aktif = :status,
                            foto = :foto
                        WHERE id_anggota = :id
                    ");

                    $update->execute([
                        ':no' => $no_anggota,
                        ':nama' => $nama_anggota,
                        ':status' => $status_aktif,
                        ':foto' => $foto,
                        ':id' => $id
                    ]);

                    // Menghapus foto lama setelah foto baru berhasil disimpan
                    if ($fotoBaru !== null && !empty($fotoLama)) {
                        delete_uploaded_file($fotoLama, 'anggota');
                    }

                    $_SESSION['user_message'] = 'Data anggota berhasil diperbarui.';

                    header('Location: index.php');
                    exit;
                }
            }

        } catch (PDOException $e) {

            $_SESSION['user_message'] = 'Terjadi kesalahan saat memperbarui data anggota.';

        }
    }

    // Mempertahankan input jika validasi gagal
    $anggota['no_anggota'] = $no_anggota;
    $anggota['nama_anggota'] = $nama_anggota;
    $anggota['status_aktif'] = $status_aktif;
}

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Anggota - Koperasi Sekolah</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../../../assets/css/css.css" rel="stylesheet">
</head>

<body class="role-admin">

<div class="app-wrapper">

    <?php include '../../../includes/sidebar.php'; ?>

    <div class="app-main">

        <?php
        $breadcrumbParent = 'Master Data';
        $pageTitle = 'Edit Anggota';
        include '../../../includes/header.php';
        ?>

        <main class="app-content">

            <div class="card sage-card">

                <div class="card-header">
                    <h5 class="fw-bold mb-0">Form Edit Anggota</h5>
                </div>

                <div class="card-body">

                    <?php if (!empty($_SESSION['user_message'])): ?>

                        <div class="alert alert-warning">
                            <?= htmlspecialchars($_SESSION['user_message']); ?>
                        </div>

                        <?php unset($_SESSION['user_message']); ?>

                    <?php endif; ?>

                    <form method="POST" enctype="multipart/form-data">

                        <input type="hidden"
                            name="csrf_token"
                            value="<?= htmlspecialchars(generate_csrf_token()); ?>">

                        <div class="mb-3">

                            <label class="form-label">Nomor Anggota</label>

                            <input type="text"
                                name="no_anggota"
                                class="form-control"
                                maxlength="30"
                                required
                                value="<?= htmlspecialchars($anggota['no_anggota']); ?>">

                        </div>

                        <div class="mb-3">

                            <label class="form-label">Nama Anggota</label>

                            <input type="text"
                                name="nama_anggota"
                                class="form-control"
                                maxlength="120"
                                required
                                value="<?= htmlspecialchars($anggota['nama_anggota']); ?>">

                        </div>

                        <!-- Foto Anggota -->
                        <div class="mb-3">

                            <label class="form-label">Foto Anggota Saat Ini</label>

                            <div class="mb-2">

                                <?php if (!empty($anggota['foto'])): ?>

                                    <img src="../../../uploads/anggota/<?= htmlspecialchars(rawurlencode($anggota['foto'])); ?>"
                                        alt="Foto anggota"
                                        width="100"
                                        height="100"
                                        style="object-fit: cover; border-radius: 10px;">

                                <?php else: ?>

                                    <p class="text-muted small mb-0">
                                        Belum ada foto anggota.
                                    </p>

                                <?php endif; ?>

                            </div>

                            <label for="foto" class="form-label">
                                Ganti Foto Anggota
                            </label>

                            <input type="file"
                                name="foto"
                                id="foto"
                                class="form-control"
                                accept=".jpg,.jpeg,.png,.gif">

                            <small class="text-muted">
                                Format JPG, PNG, atau GIF. Maksimal 2 MB.
                                Kosongkan jika tidak ingin mengganti foto.
                            </small>

                        </div>

                        <div class="mb-3">

                            <label class="form-label">Status Anggota</label>

                            <select name="status_aktif"
                                class="form-select"
                                required>

                                <option value="1"
                                    <?= $anggota['status_aktif'] == 1 ? 'selected' : ''; ?>>
                                    Aktif
                                </option>

                                <option value="0"
                                    <?= $anggota['status_aktif'] == 0 ? 'selected' : ''; ?>>
                                    Nonaktif
                                </option>

                            </select>

                        </div>

                        <div class="d-flex gap-2">

                            <button type="submit" class="btn btn-sage btn-sm">
                                Simpan Perubahan
                            </button>

                            <a href="index.php"
                                class="btn btn-outline-secondary btn-sm">
                                Kembali
                            </a>

                        </div>

                    </form>

                </div>

            </div>

        </main>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
