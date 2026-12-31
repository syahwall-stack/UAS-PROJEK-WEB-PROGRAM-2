<?php
require_once '../../../includes/auth_check.php';
require_role('admin');

require_once '../../../config/database.php';
require_once '../../../includes/csrf.php';

// Mengambil pesan notifikasi
$userMessage = $_SESSION['user_message'] ?? '';
unset($_SESSION['user_message']);

// Mengambil keyword pencarian
$keyword = trim($_GET['search'] ?? '');
$status = $_GET['status'] ?? '';


// Query data anggota
$sql = "SELECT * FROM anggota WHERE 1=1";
$params = [];

if ($keyword !== '') {
    $sql .= " AND (no_anggota LIKE :keyword OR nama_anggota LIKE :keyword)";
    $params[':keyword'] = "%$keyword%";
}

if ($status !== '' && in_array($status, ['0', '1'], true)) {
    $sql .= " AND status_aktif = :status";
    $params[':status'] = $status;
}

// Menghitung total data anggota
$countSql = str_replace('SELECT *', 'SELECT COUNT(*)', $sql);
$countStmt = $pdo->prepare($countSql);
$countStmt->execute($params);
$totalData = (int) $countStmt->fetchColumn();

// Pengaturan pagination
$limit = 5;
$totalPages = max(1, (int) ceil($totalData / $limit));

$page = max(1, (int) ($_GET['page'] ?? 1));
$page = min($page, $totalPages);

$offset = ($page - 1) * $limit;

// Mengambil data sesuai halaman
$sql .= " ORDER BY id_anggota DESC LIMIT :limit OFFSET :offset";

$stmt = $pdo->prepare($sql);

foreach ($params as $key => $value) {
    $stmt->bindValue($key, $value);
}

$stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

$stmt->execute();
$anggota = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Menentukan nomor anggota berikutnya
$stmtNomor = $pdo->query("
    SELECT COALESCE(MAX(id_anggota), 0) + 1
    FROM anggota
");

$nextId = (int) $stmtNomor->fetchColumn();

$nomorBerikutnya = 'AGT' . str_pad($nextId, 4, '0', STR_PAD_LEFT);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Manajemen data anggota koperasi sekolah.">

    <title>Manajemen Anggota — Koperasi Sekolah Mandiri</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <link href="../../../assets/css/css.css" rel="stylesheet">
</head>

<body class="role-admin">

    <div class="app-wrapper">

        <?php include '../../../includes/sidebar.php'; ?>

        <div class="app-main">

            <?php
            $breadcrumbParent = 'Master Data';
            $pageTitle = 'Manajemen Anggota';
            include '../../../includes/header.php';
            ?>

            <main class="app-content">

                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">

                    <div>
                        <h1 class="h3 fw-bold mb-1">Manajemen Anggota</h1>

                        <p class="text-sage-muted small mb-0">
                            Daftar seluruh anggota koperasi sekolah.
                        </p>
                    </div>

                    <button type="button"
                        class="btn btn-sage btn-sm px-3 py-2"
                        data-bs-toggle="modal"
                        data-bs-target="#anggotaFormModal">

                        <i class="bi bi-plus-lg me-1"></i>
                        Tambah Anggota

                    </button>

                </div>

                <!-- Notifikasi -->
                <?php if ($userMessage !== ''): ?>

                    <div class="alert alert-info alert-dismissible fade show" role="alert">

                        <?= htmlspecialchars($userMessage); ?>

                        <button type="button"
                            class="btn-close"
                            data-bs-dismiss="alert">
                        </button>

                    </div>

                <?php endif; ?>

                <!-- Tabel Anggota -->
                <section class="card sage-card">

                    <div class="card-header">

                        <form method="GET" class="row g-2 align-items-center">

                            <div class="col-md-6">

                                <div class="input-group input-group-sm">

                                    <span class="input-group-text">
                                        <i class="bi bi-search"></i>
                                    </span>

                                    <input type="search"
                                        name="search"
                                        class="form-control"
                                        placeholder="Cari nomor atau nama anggota..."
                                        value="<?= htmlspecialchars($keyword); ?>">

                                </div>

                            </div>

                            <div class="col-md-3">

                                <select name="status" class="form-select form-select-sm">

                                    <option value="">Semua Status</option>

                                    <option value="1" <?= $status === '1' ? 'selected' : ''; ?>>
                                        Aktif
                                    </option>

                                    <option value="0" <?= $status === '0' ? 'selected' : ''; ?>>
                                        Nonaktif
                                    </option>

                                </select>

                            </div>

                            <div class="col-md-3">

                                <div class="d-flex gap-2">

                                    <button type="submit"
                                        class="btn btn-sage btn-sm w-100">
                                        Cari
                                    </button>

                                    <a href="index.php"
                                        class="btn btn-outline-sage btn-sm w-100">
                                        Reset
                                    </a>

                                </div>

                            </div>

                        </form>

                    </div>

                    <div class="table-responsive">

                        <table class="table table-sage">

                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Foto</th>
                                    <th>No. Anggota</th>
                                    <th>Nama Anggota</th>
                                    <th>Status</th>
                                    <th>Tanggal Dibuat</th>
                                    <th class="text-end">Aksi</th>
                                </tr>
                            </thead>

                            <tbody>

                                <?php if (count($anggota) > 0): ?>

                                    <?php foreach ($anggota as $row): ?>

                                        <tr>

                                            <td>
                                                <?= htmlspecialchars($row['id_anggota']); ?>
                                            </td>

                                            <td>
                                                <?php if (!empty($row['foto'])): ?>

                                                    <img src="../../../uploads/anggota/<?= htmlspecialchars(rawurlencode($row['foto'])); ?>"
                                                        alt="Foto <?= htmlspecialchars($row['nama_anggota']); ?>"
                                                        width="45"
                                                        height="45"
                                                        style="object-fit: cover; border-radius: 50%;">

                                                <?php else: ?>

                                                    <i class="bi bi-person-circle fs-3 text-secondary"></i>

                                                <?php endif; ?>
                                            </td>

                                            <td class="fw-semibold">
                                                <?= htmlspecialchars($row['no_anggota']); ?>
                                            </td>

                                            <td>
                                                <?= htmlspecialchars($row['nama_anggota']); ?>
                                            </td>

                                            <td>

                                                <?php if ($row['status_aktif'] == 1): ?>

                                                    <span class="badge bg-success-subtle text-success">
                                                        Aktif
                                                    </span>

                                                <?php else: ?>

                                                    <span class="badge bg-danger-subtle text-danger">
                                                        Nonaktif
                                                    </span>

                                                <?php endif; ?>

                                            </td>

                                            <td>
                                                <?= htmlspecialchars($row['created_at'] ?? '-'); ?>
                                            </td>

                                            <td class="text-end">

                                                <div class="d-inline-flex gap-1">

                                                    <a href="edit_anggota.php?id=<?= urlencode($row['id_anggota']); ?>"
                                                        class="btn btn-outline-sage btn-sm"
                                                        title="Edit">

                                                        <i class="bi bi-pencil-square"></i>

                                                    </a>

                                                    <form method="POST"
                                                        action="hapus_anggota.php"
                                                        onsubmit="return confirm('Yakin ingin menghapus anggota ini?');">

                                                        <input type="hidden"
                                                            name="id_anggota"
                                                            value="<?= htmlspecialchars($row['id_anggota']); ?>">

                                                        <input type="hidden"
                                                            name="csrf_token"
                                                            value="<?= htmlspecialchars(generate_csrf_token()); ?>">

                                                        <button type="submit"
                                                            class="btn btn-outline-danger btn-sm"
                                                            title="Hapus">

                                                            <i class="bi bi-trash"></i>

                                                        </button>

                                                    </form>

                                                </div>

                                            </td>

                                        </tr>

                                    <?php endforeach; ?>

                                <?php else: ?>

                                    <tr>

                                        <td colspan="7" class="text-center py-4 text-sage-muted">

                                            <i class="bi bi-inbox fs-3 d-block mb-2"></i>

                                            Belum ada data anggota.

                                        </td>

                                    </tr>

                                <?php endif; ?>

                            </tbody>

                        </table>

                    </div>

                    
                    <div class="card-footer bg-transparent border-top py-3">

                        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">

                            <small class="text-sage-muted">
                                Menampilkan <?= count($anggota); ?> dari <?= $totalData; ?> data anggota.
                                Halaman <?= $page; ?> dari <?= $totalPages; ?>.
                            </small>

                            <?php if ($totalPages > 1): ?>
                                <nav aria-label="Navigasi halaman anggota">
                                    <ul class="pagination pagination-sm mb-0">

                                        <?php
                                        $queryParams = [
                                            'search' => $keyword,
                                            'status' => $status
                                        ];
                                        ?>

                                        <li class="page-item <?= $page <= 1 ? 'disabled' : ''; ?>">
                                            <a class="page-link"
                                                href="?<?= http_build_query(array_merge($queryParams, ['page' => $page - 1])); ?>">
                                                Sebelumnya
                                            </a>
                                        </li>

                                        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                                            <li class="page-item <?= $page === $i ? 'active' : ''; ?>">
                                                <a class="page-link"
                                                    href="?<?= http_build_query(array_merge($queryParams, ['page' => $i])); ?>">
                                                    <?= $i; ?>
                                                </a>
                                            </li>
                                        <?php endfor; ?>

                                        <li class="page-item <?= $page >= $totalPages ? 'disabled' : ''; ?>">
                                            <a class="page-link"
                                                href="?<?= http_build_query(array_merge($queryParams, ['page' => $page + 1])); ?>">
                                                Berikutnya
                                            </a>
                                        </li>

                                    </ul>
                                </nav>
                            <?php endif; ?>

                        </div>

                    </div>


                </section>

            </main>

            <footer class="app-footer d-flex flex-column flex-sm-row justify-content-between gap-2">

                <span>Koperasi Sekolah Mandiri &mdash; SMA Negeri 1 Harapan</span>

                <span>Panel Admin Back Office</span>

            </footer>

        </div>

    </div>

    <!-- Modal Tambah Anggota -->
    <div class="modal fade"
        id="anggotaFormModal"
        tabindex="-1"
        aria-labelledby="anggotaFormModalLabel"
        aria-hidden="true">

        <div class="modal-dialog modal-dialog-centered">

            <div class="modal-content">

                <form action="tambah_anggota.php"
                    method="POST"
                    enctype="multipart/form-data">

                    <div class="modal-header">

                        <h5 class="modal-title fw-bold" id="anggotaFormModalLabel">

                            <i class="bi bi-person-plus me-2 text-sage"></i>
                            Tambah Anggota Baru

                        </h5>

                        <button type="button"
                            class="btn-close"
                            data-bs-dismiss="modal">
                        </button>

                    </div>

                    <div class="modal-body">

                        <!-- CSRF Token -->
                        <input type="hidden"
                            name="csrf_token"
                            value="<?= htmlspecialchars(generate_csrf_token()); ?>">

                    <div class="mb-3">
                        <label class="form-label">Nomor Anggota</label>
                        <input type="text"
                            class="form-control"
                            value="<?= htmlspecialchars($nomorBerikutnya); ?>"
                            readonly>
                        <small class="text-muted">
                            Nomor ini akan digunakan saat anggota disimpan.
                        </small>
                    </div>

                        <div class="mb-3">

                            <label for="nama_anggota" class="form-label">
                                Nama Lengkap
                            </label>

                            <input type="text"
                                class="form-control"
                                id="nama_anggota"
                                name="nama_anggota"
                                maxlength="120"
                                required
                                placeholder="Masukkan nama anggota">

                        </div>

                        <!-- Input Foto Anggota -->
                        <div class="mb-3">

                            <label for="foto" class="form-label">
                                Foto Anggota
                            </label>

                            <input type="file"
                                class="form-control"
                                id="foto"
                                name="foto"
                                accept=".jpg,.jpeg,.png,.gif">

                            <small class="text-muted">
                                Format JPG, PNG, atau GIF. Maksimal 2 MB.
                            </small>

                        </div>

                        <div class="mb-3">

                            <label for="status_aktif" class="form-label">
                                Status Anggota
                            </label>

                            <select class="form-select"
                                id="status_aktif"
                                name="status_aktif"
                                required>

                                <option value="1">Aktif</option>
                                <option value="0">Nonaktif</option>

                            </select>

                        </div>

                    </div>

                    <div class="modal-footer">

                        <button type="button"
                            class="btn btn-outline-sage btn-sm"
                            data-bs-dismiss="modal">

                            Batal

                        </button>

                        <button type="submit"
                            class="btn btn-sage btn-sm">

                            <i class="bi bi-check2 me-1"></i>
                            Simpan Data

                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script src="../../../assets/js/app.js"></script>

</body>

</html>
