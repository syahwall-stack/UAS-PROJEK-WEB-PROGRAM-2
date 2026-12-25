
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Riwayat transaksi penjualan Koperasi Sekolah Mandiri.">
  <title>Riwayat Transaksi — Koperasi Sekolah Mandiri</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="../../assets/css/css.css" rel="stylesheet">
</head>

<body class="role-admin">
<div class="app-wrapper">

  <!-- SIDEBAR -->
  <aside class="app-sidebar" aria-label="Navigasi utama Admin">
    <a href="../dashboard/index.php" class="app-sidebar__brand">
      <img src="../../assets/images/logo-koperasi.svg" alt="Logo Koperasi" class="app-sidebar__logo">
      <div class="sidebar-text">
        <div class="app-sidebar__title">Koperasi Mandiri</div>
        <div class="app-sidebar__subtitle">Admin Back Office</div>
      </div>
    </a>

    <nav class="app-sidebar__nav">
      <p class="sidebar-section-label">Utama</p>

      <a href="../dashboard/index.php" class="sidebar-link">
        <i class="bi bi-grid"></i>
        <span>Dashboard</span>
      </a>

      <p class="sidebar-section-label mt-2">Master Data</p>

      <a class="sidebar-link sidebar-dropdown-toggle"
         data-bs-toggle="collapse"
         href="#adminMasterMenu"
         role="button"
         aria-expanded="false">
        <i class="bi bi-database"></i>
        <span>Master Data</span>
        <i class="bi bi-chevron-down ms-auto"></i>
      </a>

      <div class="collapse sidebar-collapse-panel" id="adminMasterMenu">
        <a href="../master/index.php" class="sidebar-link sidebar-link--submenu">
          Ringkasan Master
        </a>

        <a href="../master/manajement_anggota/index.php" class="sidebar-link sidebar-link--submenu">
          Manajemen Anggota
        </a>

        <a href="../master/manajement_kategori/index.php" class="sidebar-link sidebar-link--submenu">
          Manajemen Kategori
        </a>

        <a href="../master/manajement_produk/index.php" class="sidebar-link sidebar-link--submenu">
          Manajemen Produk
        </a>
      </div>

      <p class="sidebar-section-label mt-2">Operasional</p>

      <a href="index.php" class="sidebar-link active">
        <i class="bi bi-receipt"></i>
        <span>Riwayat Transaksi</span>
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

      <a href="../../login.php" class="btn btn-outline-sage btn-sm w-100 sidebar-logout-btn">
        <i class="bi bi-box-arrow-left me-2"></i>Keluar
      </a>
    </div>
  </aside>

  <!-- MOBILE SIDEBAR -->
  <div class="offcanvas offcanvas-start" tabindex="-1" id="mobileSidebar" aria-label="Navigasi mobile">
    <div class="offcanvas-header">
      <h5 class="offcanvas-title">Menu Admin</h5>
      <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Tutup"></button>
    </div>

    <div class="offcanvas-body">
      <nav class="app-sidebar__nav">
        <a href="../dashboard/index.php" class="sidebar-link">
          <i class="bi bi-grid"></i>
          <span>Dashboard</span>
        </a>

        <p class="sidebar-section-label mt-2">Master Data</p>

        <a href="../master/index.php" class="sidebar-link">
          <i class="bi bi-database"></i>
          <span>Ringkasan Master</span>
        </a>

        <a href="../master/manajement_anggota/index.php" class="sidebar-link">
          <i class="bi bi-people"></i>
          <span>Manajemen Anggota</span>
        </a>

        <a href="../master/manajement_kategori/index.php" class="sidebar-link">
          <i class="bi bi-tags"></i>
          <span>Manajemen Kategori</span>
        </a>

        <a href="../master/manajement_produk/index.php" class="sidebar-link">
          <i class="bi bi-box-seam"></i>
          <span>Manajemen Produk</span>
        </a>

        <p class="sidebar-section-label mt-2">Operasional</p>

        <a href="index.php" class="sidebar-link active">
          <i class="bi bi-receipt"></i>
          <span>Riwayat Transaksi</span>
        </a>
      </nav>
    </div>
  </div>

  <!-- MAIN CONTENT -->
  <div class="app-main">

    <!-- TOPBAR -->
    <header class="app-topbar d-flex align-items-center justify-content-between gap-2">
      <div class="d-flex align-items-center gap-3">
        <button type="button" class="btn btn-action-icon" id="sidebarToggleBtn" aria-label="Toggle sidebar">
          <i class="bi bi-list"></i>
        </button>

        <button type="button"
                class="btn btn-action-icon d-lg-none"
                data-bs-toggle="offcanvas"
                data-bs-target="#mobileSidebar"
                aria-label="Buka menu">
          <i class="bi bi-list"></i>
        </button>

        <div>
          <div class="breadcrumb mb-0">
            <a href="../dashboard/index.php">Dashboard</a>
            <span class="mx-2">/</span>
            <span>Riwayat Transaksi</span>
          </div>
        </div>
      </div>

      <div class="d-flex align-items-center gap-3">
        <span class="badge badge-sage">
          <i class="bi bi-calendar3 me-1"></i>25 Des 2026
        </span>

        <div class="dropdown">
          <button class="btn btn-light border dropdown-toggle" type="button" data-bs-toggle="dropdown">
            <span class="avatar-circle avatar-circle--sm me-1">BS</span>
            Budi Santoso
          </button>

          <ul class="dropdown-menu dropdown-menu-end">
            <li>
              <a class="dropdown-item" href="../../login.php">
                <i class="bi bi-box-arrow-left me-2"></i>Keluar
              </a>
            </li>
          </ul>
        </div>
      </div>
    </header>

    <!-- PAGE CONTENT -->
    <main class="app-content">

      <div class="mb-4">
        <h4 class="fw-bold mb-1">Riwayat Transaksi</h4>
        <p class="text-secondary mb-0">
          Pantau dan kelola seluruh transaksi penjualan koperasi.
        </p>
      </div>

      <!-- SUMMARY -->
      <div class="row g-3 mb-4">

        <div class="col-md-4">
          <div class="stat-card">
            <div class="stat-card__label">Total Transaksi</div>
            <div class="stat-card__value" id="totalTransaksi">0</div>
            <div class="stat-card__meta">Seluruh transaksi tercatat</div>
            <div class="stat-card__icon">
              <i class="bi bi-receipt"></i>
            </div>
          </div>
        </div>

        <div class="col-md-4">
          <div class="stat-card">
            <div class="stat-card__label">Transaksi Selesai</div>
            <div class="stat-card__value" id="transaksiSelesai">0</div>
            <div class="stat-card__meta">Transaksi berhasil</div>
            <div class="stat-card__icon">
              <i class="bi bi-check-circle"></i>
            </div>
          </div>
        </div>

        <div class="col-md-4">
          <div class="stat-card stat-card--accent">
            <div class="stat-card__label">Penjualan Hari Ini</div>
            <div class="stat-card__value" id="penjualanHariIni">Rp0</div>
            <div class="stat-card__meta">Total penjualan hari ini</div>
            <div class="stat-card__icon">
              <i class="bi bi-wallet2"></i>
            </div>
          </div>
        </div>

      </div>

      <!-- TRANSACTION TABLE CARD -->
      <div class="card sage-card">

        <div class="card-header d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
          <div>
            <h5 class="fw-bold mb-1">Daftar Transaksi</h5>
            <p class="text-secondary small mb-0">
              Cari, filter, dan lihat detail transaksi.
            </p>
          </div>

          <button type="button" class="btn btn-sage" id="btnExportTransaksi">
            <i class="bi bi-download me-2"></i>Export Data
          </button>
        </div>

        <div class="card-body">

          <!-- FILTER -->
          <div class="row g-3 mb-4">

            <div class="col-lg-4 col-md-6">
              <label for="adminSearchRiwayat" class="form-label">Cari Transaksi</label>
              <div class="input-group">
                <span class="input-group-text">
                  <i class="bi bi-search"></i>
                </span>
                <input type="search"
                       class="form-control"
                       id="adminSearchRiwayat"
                       placeholder="Cari kode atau nama pembeli...">
              </div>
            </div>

            <div class="col-lg-2 col-md-6">
              <label for="adminFilterTanggal" class="form-label">Tanggal</label>
              <input type="date" class="form-control" id="adminFilterTanggal">
            </div>

            <div class="col-lg-2 col-md-6">
              <label for="adminFilterKasir" class="form-label">Kasir</label>
              <select class="form-select" id="adminFilterKasir">
                <option value="">Semua Kasir</option>
                <option value="Siti Rahmawati">Siti Rahmawati</option>
                <option value="Andi Pratama">Andi Pratama</option>
                <option value="Dewi Lestari">Dewi Lestari</option>
              </select>
            </div>

            <div class="col-lg-2 col-md-6">
              <label for="adminFilterMetode" class="form-label">Metode</label>
              <select class="form-select" id="adminFilterMetode">
                <option value="">Semua Metode</option>
                <option value="Tunai">Tunai</option>
                <option value="Non-tunai">Non-tunai</option>
              </select>
            </div>

            <div class="col-lg-2 col-md-6">
              <label for="adminFilterStatus" class="form-label">Status</label>
              <select class="form-select" id="adminFilterStatus">
                <option value="">Semua Status</option>
                <option value="Selesai">Selesai</option>
                <option value="Menunggu">Menunggu</option>
                <option value="Dibatalkan">Dibatalkan</option>
              </select>
            </div>

            <div class="col-12 d-flex justify-content-end">
              <button type="button" class="btn btn-outline-sage btn-sm" id="resetFilterBtn">
                <i class="bi bi-arrow-counterclockwise me-1"></i>Reset Filter
              </button>
            </div>

          </div>

          <!-- TABLE -->
          <div class="table-responsive">
            <table class="table table-sage align-middle">
              <thead>
                <tr>
                  <th>No. Transaksi</th>
                  <th>Tanggal & Waktu</th>
                  <th>Pembeli</th>
                  <th>Kasir</th>
                  <th>Metode</th>
                  <th>Bukti</th>
                  <th>Total</th>
                  <th>Status</th>
                  <th class="text-end">Aksi</th>
                </tr>
              </thead>

              <tbody id="adminRiwayatBody">
                <tr>
                  <td colspan="9" class="text-center py-4 text-secondary">
                    Memuat data transaksi...
                  </td>
                </tr>
              </tbody>
            </table>
          </div>

          <!-- PAGINATION -->
          <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-3 mt-3">
            <small class="text-secondary" id="paginationInfo">
              Menampilkan 0 transaksi
            </small>

            <nav aria-label="Navigasi halaman transaksi">
              <ul class="pagination pagination-sm mb-0" id="paginationList"></ul>
            </nav>
          </div>

        </div>
      </div>

    </main>

    <!-- FOOTER -->
    <footer class="app-footer d-flex flex-column flex-sm-row justify-content-between gap-2">
      <span>Koperasi Sekolah Mandiri — SMA Negeri 1 Harapan</span>
      <span>Panel Admin Back Office (Frontend Preview)</span>
    </footer>

  </div>
</div>

<!-- MODAL BUKTI PEMBAYARAN -->
<div class="modal fade" id="paymentProofModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <div>
          <h5 class="modal-title fw-bold">Bukti Pembayaran</h5>
          <p class="small text-secondary mb-0" id="paymentProofModalSubtitle"></p>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body" id="paymentProofModalBody"></div>
    </div>
  </div>
</div>

<!-- MODAL DETAIL TRANSAKSI -->
<div class="modal fade" id="transactionDetailModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title fw-bold">Detail Transaksi</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body" id="transactionDetailModalBody"></div>
    </div>
  </div>
</div>

<!-- MODAL EDIT STATUS -->
<div class="modal fade" id="editStatusModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <form id="editStatusForm">
        <div class="modal-header">
          <h5 class="modal-title fw-bold">Ubah Status Transaksi</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body">
          <p class="text-secondary small">
            Transaksi: <strong id="editTrxKodeLabel"></strong>
          </p>

          <label for="editTrxStatus" class="form-label">Status Transaksi</label>
          <select class="form-select" id="editTrxStatus" required>
            <option value="Selesai">Selesai</option>
            <option value="Menunggu">Menunggu</option>
            <option value="Dibatalkan">Dibatalkan</option>
          </select>
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-sage">Simpan Perubahan</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- MODAL HAPUS -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title fw-bold">Hapus Transaksi</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        Apakah kamu yakin ingin menghapus transaksi
        <strong id="deleteItemName"></strong>?
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
        <button type="button" class="btn btn-danger" id="confirmDeleteBtn">
          Ya, Hapus
        </button>
      </div>
    </div>
  </div>
</div>

<!-- JAVASCRIPT -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="../../assets/js/data.js"></script>
<script src="../../assets/js/app.js"></script>
<script src="../../assets/js/admin-riwayat.js"></script>

</body>
</html>
