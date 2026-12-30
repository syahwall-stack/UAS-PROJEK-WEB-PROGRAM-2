<?php
require_once '../../../includes/auth_check.php';
require_role('admin');

require_once '../../../config/database.php';

require_once '../../../includes/csrf.php';

// Mengambil pesan notifikasi dari session
$userMessage = $_SESSION['user_message'] ?? '';
unset($_SESSION['user_message']);

// Mengambil kata kunci pencarian dan filter role
$keyword = trim($_GET['search'] ?? '');
$filterRole = $_GET['role'] ?? '';

// Pengaturan pagination
$limit = 5;
$page = max(1, (int) ($_GET['page'] ?? 1));
$offset = ($page - 1) * $limit;

// Menyiapkan query dasar
$sql = "
    SELECT id, nama_lengkap, username, role, created_at
    FROM users
    WHERE 1 = 1
";

$params = [];

// Filter berdasarkan nama lengkap atau username
if ($keyword !== '') {
  $sql .= " AND (nama_lengkap LIKE :keyword OR username LIKE :keyword)";
  $params[':keyword'] = '%' . $keyword . '%';
}

// Filter berdasarkan role
if (in_array($filterRole, ['admin', 'kasir'], true)) {
  $sql .= " AND role = :role";
  $params[':role'] = $filterRole;
}

// Menghitung total data sesuai pencarian dan filter
$countSql = "
    SELECT COUNT(*) 
    FROM users
    WHERE 1 = 1
";

if ($keyword !== '') {
  $countSql .= " AND (nama_lengkap LIKE :keyword OR username LIKE :keyword)";
}

if (in_array($filterRole, ['admin', 'kasir'], true)) {
  $countSql .= " AND role = :role";
}

$countStmt = $pdo->prepare($countSql);
$countStmt->execute($params);

$totalData = (int) $countStmt->fetchColumn();

// Menghitung jumlah halaman
$totalPages = (int) ceil($totalData / $limit);

// Memastikan halaman tidak melebihi jumlah halaman
if ($totalPages > 0 && $page > $totalPages) {
  $page = $totalPages;
  $offset = ($page - 1) * $limit;
}

// Mengurutkan dan membatasi data pengguna
$sql .= " ORDER BY id ASC LIMIT :limit OFFSET :offset";

// Menjalankan query
$stmt = $pdo->prepare($sql);

foreach ($params as $key => $value) {
  $stmt->bindValue($key, $value);
}

$stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

$stmt->execute();

$users = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Menghitung statistik seluruh pengguna
$statsSql = "
    SELECT
        COUNT(*) AS total_users,
        SUM(role = 'admin') AS total_admin,
        SUM(role = 'kasir') AS total_kasir
    FROM users
";

$statsStmt = $pdo->query($statsSql);
$stats = $statsStmt->fetch(PDO::FETCH_ASSOC);

$totalUsers = (int) $stats['total_users'];
$totalAdmin = (int) $stats['total_admin'];
$totalKasir = (int) $stats['total_kasir'];
?>

<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Manajemen akun pengguna Koperasi Sekolah Mandiri.">
  <title>Manajemen User — Koperasi Sekolah Mandiri</title>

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

    <!-- Main Area -->
    <div class="app-main">

      <!-- Topbar -->
      <?php
      $breadcrumbParent = 'Master Data';
      $pageTitle = 'Manajemen User';
      include '../../../includes/header.php';
      ?>

      <!-- Content -->
      <main class="app-content">

        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
          <div>
            <h1 class="h3 fw-bold mb-1">Manajemen User</h1>
            <p class="text-sage-muted small mb-0">
              Kelola akun Admin dan Kasir yang memiliki akses ke sistem koperasi.
            </p>
          </div>

          <button type="button" class="btn btn-sage px-3 py-2" data-bs-toggle="modal" data-bs-target="#userModal" id="addUserBtn">
            <i class="bi bi-plus-lg me-1"></i>Tambah User
          </button>
        </div>

        <!-- Statistics -->
        <section class="row g-3 mb-4" aria-label="Ringkasan akun pengguna">

          <div class="col-sm-6 col-xl-4">
            <article class="stat-card">
              <div class="d-flex justify-content-between align-items-start gap-2">
                <div>
                  <p class="stat-card__label">Total Pengguna</p>
                  <p class="stat-card__value"><?= $totalUsers; ?></p>
                  <p class="stat-card__meta mb-0">Seluruh akun terdaftar</p>
                </div>
                <span class="stat-card__icon"><i class="bi bi-people"></i></span>
              </div>
            </article>
          </div>

          <div class="col-sm-6 col-xl-4">
            <article class="stat-card">
              <div class="d-flex justify-content-between align-items-start gap-2">
                <div>
                  <p class="stat-card__label">Administrator</p>
                  <p class="stat-card__value"><?= $totalAdmin ?></p>
                  <p class="stat-card__meta mb-0">Akun dengan role Admin</p>
                </div>
                <span class="stat-card__icon"><i class="bi bi-shield-check"></i></span>
              </div>
            </article>
          </div>

          <div class="col-sm-6 col-xl-4">
            <article class="stat-card">
              <div class="d-flex justify-content-between align-items-start gap-2">
                <div>
                  <p class="stat-card__label">Petugas Kasir</p>
                  <p class="stat-card__value"><?= $totalKasir ?></p>
                  <p class="stat-card__meta mb-0">Akun dengan role Kasir</p>
                </div>
                <span class="stat-card__icon"><i class="bi bi-person-badge"></i></span>
              </div>
            </article>
          </div>

        </section>

        <!-- User Table -->
        <section class="card sage-card">

          <div class="card-header d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
            <div>
              <h2 class="h6 fw-bold mb-0">Daftar Pengguna</h2>
              <small class="text-sage-muted">
                Informasi seluruh akun pengguna sistem
              </small>
            </div>

            <form method="GET" class="d-flex flex-column flex-sm-row gap-2">

              <div class="input-group input-group-sm" style="min-width:220px;">
                <span class="input-group-text bg-white">
                  <i class="bi bi-search"></i>
                </span>

                <input
                  type="search"
                  class="form-control"
                  id="searchUser"
                  name="search"
                  placeholder="Cari nama atau username..."
                  value="<?= htmlspecialchars($keyword); ?>">
              </div>

              <select
                class="form-select form-select-sm"
                id="filterRole"
                name="role"
                style="min-width:140px;"
                onchange="this.form.submit()">
                <option value="">Semua Role</option>

                <option value="admin" <?= $filterRole === 'admin' ? 'selected' : ''; ?>>
                  Admin
                </option>

                <option value="kasir" <?= $filterRole === 'kasir' ? 'selected' : ''; ?>>
                  Kasir
                </option>
              </select>

              <button type="submit" class="btn btn-primary btn-sm">
                Cari
              </button>

            </form>
          </div>

          <div class="table-responsive">
            <table class="table table-sage align-middle mb-0">
              <thead>
                <tr>
                  <th style="min-width:55px;">No.</th>
                  <th style="min-width:180px;">Nama Lengkap</th>
                  <th style="min-width:150px;">Username</th>
                  <th style="min-width:110px;">Role</th>
                  <th style="min-width:140px;">Tanggal Dibuat</th>
                  <th class="text-end" style="min-width:130px;">Aksi</th>
                </tr>
              </thead>

              <tbody id="userTableBody">
                <?php if (count($users) > 0): ?>
                  <?php foreach ($users as $index => $user): ?>
                    <tr>
                      <td><?= $offset + $index + 1; ?></td>

                      <td class="fw-semibold">
                        <?= htmlspecialchars($user['nama_lengkap']); ?>
                      </td>

                      <td>
                        <?= htmlspecialchars($user['username']); ?>
                      </td>

                      <td>
                        <?php if ($user['role'] === 'admin'): ?>
                          <span class="badge bg-primary-subtle text-primary">
                            Admin
                          </span>
                        <?php else: ?>
                          <span class="badge bg-success-subtle text-success">
                            Kasir
                          </span>
                        <?php endif; ?>
                      </td>

                      <td>
                        <?= date('d M Y', strtotime($user['created_at'])); ?>
                      </td>

                      <td class="text-end">
                        <button type="button" class="btn btn-outline-sage btn-sm" title="Edit" data-action="edit" data-id="<?= (int) $user['id']; ?>" data-name="<?= htmlspecialchars($user['nama_lengkap'], ENT_QUOTES, 'UTF-8'); ?>" data-username="<?= htmlspecialchars($user['username'], ENT_QUOTES, 'UTF-8'); ?>" data-role="<?= htmlspecialchars($user['role'], ENT_QUOTES, 'UTF-8'); ?>">
                          <i class="bi bi-pencil-square"></i>
                        </button>

                        <button type="button" class="btn btn-outline-danger btn-sm" title="Hapus" data-action="delete" data-id="<?= (int) $user['id']; ?>" data-name="<?= htmlspecialchars($user['nama_lengkap'], ENT_QUOTES, 'UTF-8'); ?>" data-username="<?= htmlspecialchars($user['username'], ENT_QUOTES, 'UTF-8'); ?>">
                          <i class="bi bi-trash"></i>
                        </button>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                <?php else: ?>
                  <tr>
                    <td colspan="6" class="text-center py-4 text-sage-muted">
                      Belum ada pengguna terdaftar.
                    </td>
                  </tr>
                <?php endif; ?>
              </tbody>
            </table>
          </div>

          <div class="card-footer bg-transparent d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2">
            <small class="text-sage-muted" id="userTableInfo">Menampilkan 5 pengguna</small>
          </div>
          <?php if ($totalPages > 1): ?>
            <div class="card-footer bg-transparent">
              <nav aria-label="Navigasi halaman pengguna">
                <ul class="pagination pagination-sm justify-content-end mb-0">

                  <li class="page-item <?= $page <= 1 ? 'disabled' : ''; ?>">
                    <a class="page-link"
                      href="?page=<?= $page - 1; ?>&search=<?= urlencode($keyword); ?>&role=<?= urlencode($filterRole); ?>">
                      Previous
                    </a>
                  </li>

                  <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <li class="page-item <?= $page === $i ? 'active' : ''; ?>">
                      <a class="page-link"
                        href="?page=<?= $i; ?>&search=<?= urlencode($keyword); ?>&role=<?= urlencode($filterRole); ?>">
                        <?= $i; ?>
                      </a>
                    </li>
                  <?php endfor; ?>

                  <li class="page-item <?= $page >= $totalPages ? 'disabled' : ''; ?>">
                    <a class="page-link"
                      href="?page=<?= $page + 1; ?>&search=<?= urlencode($keyword); ?>&role=<?= urlencode($filterRole); ?>">
                      Next
                    </a>
                  </li>

                </ul>
              </nav>
            </div>
          <?php endif; ?>

        </section>

      </main>

      <footer class="app-footer d-flex flex-column flex-sm-row justify-content-between gap-2">
        <span>Koperasi Sekolah Mandiri &mdash; SMA Negeri 1 Harapan</span>
        <span>Panel Admin Back Office</span>
      </footer>

    </div>
  </div>

  <!-- Modal Tambah/Edit User -->
  <div class="modal fade" id="userModal" tabindex="-1" aria-labelledby="userModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">

        <div class="modal-header">
          <h5 class="modal-title fw-bold" id="userModalLabel">
            <i class="bi bi-person-plus me-2 text-sage"></i>Tambah Pengguna
          </h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
        </div>

        <form id="userForm" method="POST" action="tambah_user.php" data-create-action="tambah_user.php" data-edit-action="edit_user.php">
          <div class="modal-body">
            <input type="hidden" id="userId" name="user_id">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(generate_csrf_token()); ?>">

            <div class="mb-3">
              <label for="userName" class="form-label fw-semibold small">Nama Lengkap</label>
              <input type="text" class="form-control" id="userName" name="nama_lengkap" placeholder="Masukkan nama lengkap" required>
            </div>

            <div class="mb-3">
              <label for="userUsername" class="form-label fw-semibold small">Username</label>
              <input type="text" class="form-control" id="userUsername" name="username" placeholder="Masukkan username" required>
            </div>

            <div class="mb-3" id="passwordField">
              <label for="userPassword" class="form-label fw-semibold small">Password</label>
              <input type="password" class="form-control" id="userPassword" name="password" placeholder="Masukkan password" minlength="8">
              <small class="text-sage-muted">Minimal 8 karakter untuk akun baru.</small>
            </div>

            <div class="mb-3">
              <label for="userRole" class="form-label fw-semibold small">Role Pengguna</label>
              <select class="form-select" id="userRole" name="role" required>
                <option value="">Pilih role</option>
                <option value="admin">Admin</option>
                <option value="kasir">Kasir</option>
              </select>
            </div>

          </div>

          <div class="modal-footer">
            <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">
              Batal
            </button>

            <button type="submit" class="btn btn-sage btn-sm">
              <i class="bi bi-check-lg me-1"></i>Simpan Pengguna
            </button>
          </div>
        </form>

      </div>
    </div>
  </div>

  <!-- Modal Reset Password -->
  <div class="modal fade" id="resetPasswordModal" tabindex="-1" aria-labelledby="resetPasswordLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title fw-bold" id="resetPasswordLabel">
            <i class="bi bi-key me-2 text-sage"></i>Reset Password
          </h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
        </div>

        <form id="resetPasswordForm">
          <div class="modal-body">
            <input type="hidden" id="resetUserId">

            <p class="small text-sage-muted" id="resetUserInfo"></p>

            <label for="newPassword" class="form-label fw-semibold small">Password Baru</label>
            <input type="password" class="form-control" id="newPassword" minlength="8" required placeholder="Masukkan password baru">
            <small class="text-sage-muted">Minimal 8 karakter.</small>
          </div>

          <div class="modal-footer">
            <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
            <button type="submit" class="btn btn-sage btn-sm">Reset Password</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- Modal Konfirmasi Hapus -->
  <div class="modal fade" id="deleteUserModal" tabindex="-1" aria-labelledby="deleteUserLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title fw-bold" id="deleteUserLabel">
            <i class="bi bi-trash me-2 text-danger"></i>Hapus Pengguna
          </h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
        </div>

        <div class="modal-body">
          <form id="deleteUserForm" method="POST" action="hapus_user.php">

            <input type="hidden" id="deleteUserId" name="user_id">

            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(generate_csrf_token()); ?>">

            <p class="mb-1">Apakah kamu yakin ingin menghapus akun ini?</p>
            <p class="fw-semibold mb-0" id="deleteUserName"></p>
            <small class="text-danger">Tindakan ini tidak dapat dibatalkan.</small>

          </form>
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">
            Batal
          </button>

          <button
            type="submit"
            form="deleteUserForm"
            class="btn btn-danger btn-sm"
            id="confirmDeleteBtn">
            <i class="bi bi-trash me-1"></i>Ya, Hapus
          </button>
        </div>
      </div>
    </div>
  </div>

  <!-- Toast Notification -->
  <div class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 1090;">
    <div class="toast" id="userToast" role="alert" aria-live="assertive" aria-atomic="true">
      <div class="toast-header">
        <i class="bi bi-info-circle text-sage me-2"></i>
        <strong class="me-auto">Manajemen User</strong>
        <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Tutup"></button>
      </div>
      <div class="toast-body" id="userToastMessage"></div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="../../../assets/js/app.js"></script>

  
<script>
(function () {
    'use strict';

    const tableBody = document.getElementById('userTableBody');

    const userModal = bootstrap.Modal.getOrCreateInstance(
        document.getElementById('userModal')
    );

    const deleteModal = bootstrap.Modal.getOrCreateInstance(
        document.getElementById('deleteUserModal')
    );

    // Menampilkan notifikasi
    function showMessage(message) {
        document.getElementById('userToastMessage').textContent = message;

        bootstrap.Toast.getOrCreateInstance(
            document.getElementById('userToast')
        ).show();
    }

    // Mengosongkan form tambah pengguna
    function resetUserForm() {
        const form = document.getElementById('userForm');

        form.reset();
        form.action = form.dataset.createAction;

        document.getElementById('userId').value = '';

        document.getElementById('userModalLabel').innerHTML =
            '<i class="bi bi-person-plus me-2 text-sage"></i>Tambah Pengguna';

        document.getElementById('passwordField').classList.remove('d-none');
        document.getElementById('userPassword').required = true;
    }

    // Tombol tambah pengguna
    document.getElementById('addUserBtn').addEventListener(
        'click',
        resetUserForm
    );

    // Tombol edit dan hapus pengguna
    tableBody.addEventListener('click', function (event) {
        const button = event.target.closest('button[data-action]');

        if (!button) return;

        const user = {
            id: button.dataset.id,
            name: button.dataset.name,
            username: button.dataset.username,
            role: button.dataset.role
        };

        const action = button.dataset.action;

        // Edit pengguna
        if (action === 'edit') {
            resetUserForm();

            const form = document.getElementById('userForm');
            form.action = form.dataset.editAction;

            document.getElementById('userId').value = user.id;
            document.getElementById('userName').value = user.name;
            document.getElementById('userUsername').value = user.username;
            document.getElementById('userRole').value = user.role;

            document.getElementById('userPassword').required = false;
            document.getElementById('passwordField').classList.add('d-none');

            document.getElementById('userModalLabel').innerHTML =
                '<i class="bi bi-pencil-square me-2 text-sage"></i>Edit Pengguna';

            userModal.show();
        }

        // Hapus pengguna
        if (action === 'delete') {
            document.getElementById('deleteUserId').value = user.id;

            document.getElementById('deleteUserName').textContent =
                `${user.name} (@${user.username})`;

            deleteModal.show();
        }
    });

    // Menampilkan notifikasi dari PHP
    <?php if ($userMessage !== ''): ?>
        showMessage(<?= json_encode(
            $userMessage,
            JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP
        ); ?>);
    <?php endif; ?>

})();
</script>

</body>

</html>