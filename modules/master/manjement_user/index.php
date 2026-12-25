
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

  <!-- Sidebar -->
  <aside class="app-sidebar" aria-label="Navigasi utama Admin">
    <a href="../../dashboard/index.php" class="app-sidebar__brand">
      <img src="../../../assets/images/logo-koperasi.svg" alt="Logo" class="app-sidebar__logo">
      <div class="sidebar-text">
        <div class="app-sidebar__title">Koperasi Mandiri</div>
        <div class="app-sidebar__subtitle">Admin Back Office</div>
      </div>
    </a>

    <nav class="app-sidebar__nav">
      <p class="sidebar-section-label">Utama</p>

      <a href="../../dashboard/index.php" class="sidebar-link">
        <i class="bi bi-speedometer2"></i>
        <span class="sidebar-text">Dashboard Admin</span>
      </a>

      <p class="sidebar-section-label mt-2">Master Data</p>

      <a class="sidebar-link sidebar-dropdown-toggle"
         data-bs-toggle="collapse"
         href="#adminMasterMenu"
         role="button"
         aria-expanded="true"
         aria-controls="adminMasterMenu">
        <i class="bi bi-database"></i>
        <span class="sidebar-text">Master Data</span>
        <i class="bi bi-chevron-down ms-auto small sidebar-caret"></i>
      </a>

      <div class="collapse show sidebar-collapse-panel" id="adminMasterMenu">
        <a href="../index.php" class="sidebar-link sidebar-link--submenu">
          <i class="bi bi-grid"></i>
          <span>Ringkasan Master</span>
        </a>

        <a href="../manajement_anggota/index.php" class="sidebar-link sidebar-link--submenu">
          <i class="bi bi-people"></i>
          <span>Manajemen Anggota</span>
        </a>

        <a href="../manajement_kategori/index.php" class="sidebar-link sidebar-link--submenu">
          <i class="bi bi-tags"></i>
          <span>Manajemen Kategori</span>
        </a>

        <a href="../manajement_produk/index.php" class="sidebar-link sidebar-link--submenu">
          <i class="bi bi-box-seam"></i>
          <span>Manajemen Produk</span>
        </a>

        <a href="index.php" class="sidebar-link sidebar-link--submenu active" aria-current="page">
          <i class="bi bi-person-gear"></i>
          <span>Manajemen User</span>
        </a>
      </div>

      <p class="sidebar-section-label mt-2">Operasional</p>

      <a href="../../transaksi/index.php" class="sidebar-link">
        <i class="bi bi-receipt"></i>
        <span class="sidebar-text">Riwayat Transaksi</span>
      </a>
    </nav>

    <div class="app-sidebar__footer">
      <div class="sidebar-user-card">
        <span class="avatar-circle">BS</span>
        <div class="sidebar-user-info min-w-0">
          <strong class="d-block small text-truncate">Budi Santoso</strong>
          <small class="text-sage-muted">Admin Koperasi</small>
        </div>
      </div>

      <a href="../../../logout.php" class="btn btn-outline-sage btn-sm w-100 sidebar-logout-btn">
        <i class="bi bi-box-arrow-left"></i>
        <span class="sidebar-text ms-2">Logout</span>
      </a>
    </div>
  </aside>

  <!-- Mobile Sidebar -->
  <div class="offcanvas offcanvas-start" tabindex="-1" id="mobileSidebar">
    <div class="offcanvas-header border-bottom">
      <div class="d-flex align-items-center gap-2">
        <img src="../../../assets/images/logo-koperasi.svg" alt="Logo" width="34" height="34">
        <div>
          <h5 class="offcanvas-title fs-6 fw-bold mb-0">Koperasi Mandiri</h5>
          <small class="text-sage fw-semibold">Admin Back Office</small>
        </div>
      </div>
      <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Tutup"></button>
    </div>

    <div class="offcanvas-body d-flex flex-column justify-content-between p-3">
      <nav>
        <p class="sidebar-section-label">Utama</p>

        <a href="../../dashboard/index.php" class="sidebar-link">
          <i class="bi bi-speedometer2"></i>
          <span>Dashboard Admin</span>
        </a>

        <p class="sidebar-section-label mt-2">Master Data</p>

        <a href="../index.php" class="sidebar-link">
          <i class="bi bi-grid"></i>
          <span>Ringkasan Master Data</span>
        </a>

        <a href="../manajement_anggota/index.php" class="sidebar-link">
          <i class="bi bi-people"></i>
          <span>Manajemen Anggota</span>
        </a>

        <a href="../manajement_kategori/index.php" class="sidebar-link">
          <i class="bi bi-tags"></i>
          <span>Manajemen Kategori</span>
        </a>

        <a href="../manajement_produk/index.php" class="sidebar-link">
          <i class="bi bi-box-seam"></i>
          <span>Manajemen Produk</span>
        </a>

        <a href="index.php" class="sidebar-link active">
          <i class="bi bi-person-gear"></i>
          <span>Manajemen User</span>
        </a>

        <p class="sidebar-section-label mt-2">Operasional</p>

        <a href="../../transaksi/index.php" class="sidebar-link">
          <i class="bi bi-receipt"></i>
          <span>Riwayat Transaksi</span>
        </a>
      </nav>

      <div class="pt-3 border-top">
        <a href="../../../logout.php" class="btn btn-outline-sage btn-sm w-100">
          <i class="bi bi-box-arrow-left me-2"></i>Logout
        </a>
      </div>
    </div>
  </div>

  <!-- Main Area -->
  <div class="app-main">

    <!-- Topbar -->
    <header class="app-topbar d-flex align-items-center justify-content-between gap-2">
      <div class="d-flex align-items-center gap-2 min-w-0">
        <button type="button"
                class="btn btn-sage-soft btn-sm d-none d-lg-inline-flex align-items-center justify-content-center"
                id="sidebarToggleBtn"
                aria-label="Toggle sidebar"
                aria-expanded="true"
                style="width:36px;height:36px;">
          <i class="bi bi-layout-sidebar-inset"></i>
        </button>

        <button type="button"
                class="btn btn-sage-soft btn-sm d-lg-none d-inline-flex align-items-center justify-content-center"
                data-bs-toggle="offcanvas"
                data-bs-target="#mobileSidebar"
                aria-label="Buka menu navigasi"
                style="width:36px;height:36px;">
          <i class="bi bi-list fs-5"></i>
        </button>

        <nav aria-label="Breadcrumb" class="d-none d-sm-block ms-1">
          <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item text-sage-muted">Admin</li>
            <li class="breadcrumb-item text-sage-muted">Master Data</li>
            <li class="breadcrumb-item active" aria-current="page">Manajemen User</li>
          </ol>
        </nav>
      </div>

      <div class="d-flex align-items-center gap-2">
        <span class="badge badge-sage d-none d-md-inline-flex align-items-center gap-1 py-2 px-2">
          <i class="bi bi-calendar3"></i>25 Des 2026
        </span>

        <div class="dropdown">
          <button class="btn btn-light btn-sm border d-flex align-items-center gap-2 py-1 px-2"
                  type="button" data-bs-toggle="dropdown" aria-expanded="false">
            <span class="avatar-circle avatar-circle--sm">BS</span>
            <span class="d-none d-md-inline fw-semibold small">Budi Santoso</span>
            <i class="bi bi-chevron-down small text-sage-muted"></i>
          </button>

          <ul class="dropdown-menu dropdown-menu-end">
            <li><h6 class="dropdown-header">Admin Koperasi</h6></li>
            <li>
              <a class="dropdown-item" href="../../dashboard/index.php">
                <i class="bi bi-speedometer2 me-2"></i>Dashboard
              </a>
            </li>
            <li><hr class="dropdown-divider"></li>
            <li>
              <a class="dropdown-item text-danger" href="../../../logout.php">
                <i class="bi bi-box-arrow-left me-2"></i>Logout
              </a>
            </li>
          </ul>
        </div>
      </div>
    </header>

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
                <p class="stat-card__value" id="totalUsers">4</p>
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
                <p class="stat-card__value" id="totalAdmin">1</p>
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
                <p class="stat-card__value" id="totalKasir">3</p>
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
            <small class="text-sage-muted">Informasi seluruh akun pengguna sistem</small>
          </div>

          <div class="d-flex flex-column flex-sm-row gap-2">
            <div class="input-group input-group-sm" style="min-width:220px;">
              <span class="input-group-text bg-white">
                <i class="bi bi-search"></i>
              </span>
              <input type="search" class="form-control" id="searchUser" placeholder="Cari nama atau username...">
            </div>

            <select class="form-select form-select-sm" id="filterRole" style="min-width:140px;">
              <option value="">Semua Role</option>
              <option value="admin">Admin</option>
              <option value="kasir">Kasir</option>
            </select>
          </div>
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

            <tbody id="userTableBody"></tbody>
          </table>
        </div>

        <div class="card-footer bg-transparent d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2">
          <small class="text-sage-muted" id="userTableInfo">Menampilkan 4 pengguna</small>
          <small class="text-sage-muted">Data dummy untuk preview frontend</small>
        </div>

      </section>

      <p class="small text-sage-muted mt-3 mb-0">
        <i class="bi bi-info-circle me-1"></i>
        Halaman ini masih berupa preview frontend. Pengelolaan akun belum terhubung dengan database.
      </p>

    </main>

    <footer class="app-footer d-flex flex-column flex-sm-row justify-content-between gap-2">
      <span>Koperasi Sekolah Mandiri &mdash; SMA Negeri 1 Harapan</span>
      <span>Panel Admin Back Office (Frontend Preview)</span>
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

      <form id="userForm">
        <div class="modal-body">
          <input type="hidden" id="userId">

          <div class="mb-3">
            <label for="userName" class="form-label fw-semibold small">Nama Lengkap</label>
            <input type="text" class="form-control" id="userName" placeholder="Masukkan nama lengkap" required>
          </div>

          <div class="mb-3">
            <label for="userUsername" class="form-label fw-semibold small">Username</label>
            <input type="text" class="form-control" id="userUsername" placeholder="Masukkan username" required>
          </div>

          <div class="mb-3" id="passwordField">
            <label for="userPassword" class="form-label fw-semibold small">Password</label>
            <input type="password" class="form-control" id="userPassword" placeholder="Masukkan password" minlength="8">
            <small class="text-sage-muted">Minimal 8 karakter untuk akun baru.</small>
          </div>

          <div class="mb-3">
            <label for="userRole" class="form-label fw-semibold small">Role Pengguna</label>
            <select class="form-select" id="userRole" required>
              <option value="">Pilih role</option>
              <option value="admin">Admin</option>
              <option value="kasir">Kasir</option>
            </select>
          </div>

          <div class="alert alert-info small mb-0">
            <i class="bi bi-info-circle me-1"></i>
            Form ini masih berupa simulasi tampilan dan belum menyimpan data ke database.
          </div>
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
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
        <input type="hidden" id="deleteUserId">
        <p class="mb-1">Apakah kamu yakin ingin menghapus akun ini?</p>
        <p class="fw-semibold mb-0" id="deleteUserName"></p>
        <small class="text-danger">Tindakan ini tidak dapat dibatalkan.</small>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
        <button type="button" class="btn btn-danger btn-sm" id="confirmDeleteBtn">Ya, Hapus</button>
      </div>
    </div>
  </div>
</div>

<!-- Toast Notification -->
<div class="toast-container position-fixed bottom-0 end-0 p-3">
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

  let users = [
    { id: 1, name: 'Budi Santoso', username: 'admin01', role: 'admin', date: '01 Des 2026' },
    { id: 2, name: 'Andi Pratama', username: 'kasir01', role: 'kasir', date: '02 Des 2026' },
    { id: 3, name: 'Siti Rahmawati', username: 'kasir02', role: 'kasir', date: '03 Des 2026' },
    { id: 4, name: 'Dewi Lestari', username: 'kasir03', role: 'kasir', date: '04 Des 2026' }
  ];

  let nextId = 5;

  const tableBody = document.getElementById('userTableBody');
  const searchInput = document.getElementById('searchUser');
  const roleFilter = document.getElementById('filterRole');

  const userModal = bootstrap.Modal.getOrCreateInstance(document.getElementById('userModal'));
  const resetModal = bootstrap.Modal.getOrCreateInstance(document.getElementById('resetPasswordModal'));
  const deleteModal = bootstrap.Modal.getOrCreateInstance(document.getElementById('deleteUserModal'));

  function showMessage(message) {
    document.getElementById('userToastMessage').textContent = message;
    bootstrap.Toast.getOrCreateInstance(document.getElementById('userToast')).show();
  }

  function updateStatistics() {
    document.getElementById('totalUsers').textContent = users.length;
    document.getElementById('totalAdmin').textContent = users.filter(user => user.role === 'admin').length;
    document.getElementById('totalKasir').textContent = users.filter(user => user.role === 'kasir').length;
  }

  function renderUsers() {
    const keyword = searchInput.value.toLowerCase().trim();
    const selectedRole = roleFilter.value;

    const filteredUsers = users.filter(user => {
      const matchesKeyword =
        user.name.toLowerCase().includes(keyword) ||
        user.username.toLowerCase().includes(keyword);

      const matchesRole = !selectedRole || user.role === selectedRole;

      return matchesKeyword && matchesRole;
    });

    tableBody.innerHTML = '';

    if (filteredUsers.length === 0) {
      tableBody.innerHTML = `
        <tr>
          <td colspan="6" class="text-center py-4 text-sage-muted">
            <i class="bi bi-search fs-4 d-block mb-2"></i>
            Tidak ada pengguna yang ditemukan.
          </td>
        </tr>
      `;
    } else {
      filteredUsers.forEach((user, index) => {
        const roleBadge = user.role === 'admin'
          ? '<span class="badge bg-primary-subtle text-primary">Admin</span>'
          : '<span class="badge bg-success-subtle text-success">Kasir</span>';

        const row = document.createElement('tr');

        row.innerHTML = `
          <td>${index + 1}</td>
          <td class="fw-semibold">${escapeHTML(user.name)}</td>
          <td>${escapeHTML(user.username)}</td>
          <td>${roleBadge}</td>
          <td>${escapeHTML(user.date)}</td>
          <td class="text-end">
            <div class="d-inline-flex gap-1">
              <button class="btn btn-outline-sage btn-sm" title="Edit"
                data-action="edit" data-id="${user.id}">
                <i class="bi bi-pencil-square"></i>
              </button>
              <button class="btn btn-outline-sage btn-sm" title="Reset Password"
                data-action="reset" data-id="${user.id}">
                <i class="bi bi-key"></i>
              </button>
              <button class="btn btn-outline-danger btn-sm" title="Hapus"
                data-action="delete" data-id="${user.id}">
                <i class="bi bi-trash"></i>
              </button>
            </div>
          </td>
        `;

        tableBody.appendChild(row);
      });
    }

    document.getElementById('userTableInfo').textContent =
      `Menampilkan ${filteredUsers.length} dari ${users.length} pengguna`;

    updateStatistics();
  }

  function escapeHTML(value) {
    return String(value).replace(/[&<>"']/g, char => ({
      '&': '&amp;',
      '<': '&lt;',
      '>': '&gt;',
      '"': '&quot;',
      "'": '&#039;'
    })[char]);
  }

  function resetUserForm() {
    document.getElementById('userForm').reset();
    document.getElementById('userId').value = '';
    document.getElementById('userModalLabel').innerHTML =
      '<i class="bi bi-person-plus me-2 text-sage"></i>Tambah Pengguna';
    document.getElementById('passwordField').classList.remove('d-none');
    document.getElementById('userPassword').required = true;
  }

  document.getElementById('addUserBtn').addEventListener('click', resetUserForm);

  tableBody.addEventListener('click', function (event) {
    const button = event.target.closest('button[data-action]');
    if (!button) return;

    const id = Number(button.dataset.id);
    const user = users.find(item => item.id === id);
    if (!user) return;

    const action = button.dataset.action;

    if (action === 'edit') {
      resetUserForm();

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

    if (action === 'reset') {
      document.getElementById('resetUserId').value = user.id;
      document.getElementById('resetUserInfo').textContent =
        `Reset password untuk ${user.name} (@${user.username}).`;

      document.getElementById('resetPasswordForm').reset();
      resetModal.show();
    }

    if (action === 'delete') {
      document.getElementById('deleteUserId').value = user.id;
      document.getElementById('deleteUserName').textContent =
        `${user.name} (@${user.username})`;

      deleteModal.show();
    }
  });

  document.getElementById('userForm').addEventListener('submit', function (event) {
    event.preventDefault();

    if (!this.checkValidity()) {
      this.reportValidity();
      return;
    }

    const id = Number(document.getElementById('userId').value);
    const name = document.getElementById('userName').value.trim();
    const username = document.getElementById('userUsername').value.trim();
    const role = document.getElementById('userRole').value;

    const duplicate = users.some(user =>
      user.username.toLowerCase() === username.toLowerCase() && user.id !== id
    );

    if (duplicate) {
      showMessage('Username sudah digunakan. Silakan pilih username lain.');
      return;
    }

    if (id) {
      const user = users.find(item => item.id === id);
      if (!user) return;

      user.name = name;
      user.username = username;
      user.role = role;

      showMessage('Data pengguna berhasil diperbarui (simulasi).');
    } else {
      users.push({
        id: nextId++,
        name,
        username,
        role,
        date: new Date().toLocaleDateString('id-ID', {
          day: '2-digit',
          month: 'short',
          year: 'numeric'
        })
      });

      showMessage('Pengguna berhasil ditambahkan (simulasi).');
    }

    userModal.hide();
    resetUserForm();
    renderUsers();
  });

  document.getElementById('resetPasswordForm').addEventListener('submit', function (event) {
    event.preventDefault();

    if (!this.checkValidity()) {
      this.reportValidity();
      return;
    }

    resetModal.hide();
    this.reset();

    showMessage('Simulasi reset password berhasil. Belum ada perubahan database.');
  });

  document.getElementById('confirmDeleteBtn').addEventListener('click', function () {
    const id = Number(document.getElementById('deleteUserId').value);
    const user = users.find(item => item.id === id);

    if (!user) return;

    if (user.role === 'admin' && users.filter(item => item.role === 'admin').length === 1) {
      showMessage('Tidak dapat menghapus satu-satunya akun Admin.');
      deleteModal.hide();
      return;
    }

    users = users.filter(item => item.id !== id);

    deleteModal.hide();
    renderUsers();

    showMessage('Pengguna berhasil dihapus (simulasi).');
  });

  searchInput.addEventListener('input', renderUsers);
  roleFilter.addEventListener('change', renderUsers);

  renderUsers();
})();
</script>

</body>
</html>
