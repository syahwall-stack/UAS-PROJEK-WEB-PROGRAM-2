<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Riwayat seluruh transaksi penjualan Koperasi Sekolah Mandiri.">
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
      <img src="../../assets/images/logo-koperasi.svg" alt="Logo" class="app-sidebar__logo">
      <div class="sidebar-text">
        <div class="app-sidebar__title">Koperasi Mandiri</div>
        <div class="app-sidebar__subtitle">Admin Back Office</div>
      </div>
    </a>

    <nav class="app-sidebar__nav">
      <p class="sidebar-section-label">Utama</p>

      <a href="../dashboard/index.php" class="sidebar-link">
        <i class="bi bi-speedometer2"></i>
        <span class="sidebar-text">Dashboard Admin</span>
      </a>

      <p class="sidebar-section-label mt-2">Master Data</p>

      <a class="sidebar-link sidebar-dropdown-toggle" data-bs-toggle="collapse"
         href="#adminMasterMenu" role="button" aria-expanded="true">
        <i class="bi bi-database"></i>
        <span class="sidebar-text">Master Data</span>
        <i class="bi bi-chevron-down ms-auto small sidebar-caret"></i>
      </a>

      <div class="collapse show sidebar-collapse-panel" id="adminMasterMenu">
        <a href="../master/index.php" class="sidebar-link sidebar-link--submenu">
          <i class="bi bi-grid"></i><span>Ringkasan Master</span>
        </a>
        <a href="../master/manajement_anggota/index.php" class="sidebar-link sidebar-link--submenu">
          <i class="bi bi-people"></i><span>Manajemen Anggota</span>
        </a>
        <a href="../master/manajement_kategori/index.php" class="sidebar-link sidebar-link--submenu">
          <i class="bi bi-tags"></i><span>Manajemen Kategori</span>
        </a>
        <a href="../master/manajement_produk/index.php" class="sidebar-link sidebar-link--submenu">
          <i class="bi bi-box-seam"></i><span>Manajemen Produk</span>
        </a>
      </div>

      <p class="sidebar-section-label mt-2">Operasional</p>

      <a href="index.php" class="sidebar-link active" aria-current="page">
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

      <a href="../../login.php" class="btn btn-outline-sage btn-sm w-100 sidebar-logout-btn">
        <i class="bi bi-box-arrow-left"></i>
        <span class="sidebar-text ms-2">Keluar</span>
      </a>
    </div>
  </aside>

  <!-- MOBILE SIDEBAR -->
  <div class="offcanvas offcanvas-start" tabindex="-1" id="mobileSidebar">
    <div class="offcanvas-header border-bottom">
      <div class="d-flex align-items-center gap-2">
        <img src="../../assets/images/logo-koperasi.svg" alt="Logo" width="34" height="34">
        <div>
          <h5 class="offcanvas-title fs-6 fw-bold mb-0">Koperasi Mandiri</h5>
          <small class="text-sage fw-semibold">Admin Back Office</small>
        </div>
      </div>
      <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
    </div>

    <div class="offcanvas-body d-flex flex-column justify-content-between p-3">
      <nav>
        <a href="../dashboard/index.php" class="sidebar-link">
          <i class="bi bi-speedometer2"></i><span>Dashboard Admin</span>
        </a>
        <a href="../master/index.php" class="sidebar-link">
          <i class="bi bi-database"></i><span>Master Data</span>
        </a>
        <a href="index.php" class="sidebar-link active">
          <i class="bi bi-receipt"></i><span>Riwayat Transaksi</span>
        </a>
      </nav>

      <a href="../../login.php" class="btn btn-outline-sage btn-sm w-100">
        <i class="bi bi-box-arrow-left me-2"></i>Keluar
      </a>
    </div>
  </div>

  <!-- MAIN -->
  <div class="app-main">

    <!-- TOPBAR -->
    <header class="app-topbar d-flex align-items-center justify-content-between gap-2">
      <div class="d-flex align-items-center gap-2">
        <button type="button"
          class="btn btn-sage-soft btn-sm d-none d-lg-inline-flex align-items-center justify-content-center"
          id="sidebarToggleBtn" aria-label="Toggle sidebar"
          style="width:36px;height:36px;">
          <i class="bi bi-layout-sidebar-inset"></i>
        </button>

        <button type="button"
          class="btn btn-sage-soft btn-sm d-lg-none d-inline-flex align-items-center justify-content-center"
          data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar"
          style="width:36px;height:36px;">
          <i class="bi bi-list fs-5"></i>
        </button>

        <nav aria-label="Breadcrumb" class="d-none d-sm-block ms-1">
          <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item">
              <a href="../dashboard/index.php">Dashboard</a>
            </li>
            <li class="breadcrumb-item active">Riwayat Transaksi</li>
          </ol>
        </nav>
      </div>

      <div class="d-flex align-items-center gap-2">
        <span class="badge badge-sage d-none d-md-inline-flex align-items-center gap-1 py-2 px-2">
          <i class="bi bi-calendar3"></i>25 Des 2026
        </span>

        <div class="dropdown">
          <button class="btn btn-light btn-sm border d-flex align-items-center gap-2 py-1 px-2"
            type="button" data-bs-toggle="dropdown">
            <span class="avatar-circle avatar-circle--sm">BS</span>
            <span class="d-none d-md-inline fw-semibold small">Budi Santoso</span>
            <i class="bi bi-chevron-down small text-sage-muted"></i>
          </button>

          <ul class="dropdown-menu dropdown-menu-end">
            <li><h6 class="dropdown-header">Admin Koperasi</h6></li>
            <li>
              <a class="dropdown-item" href="../dashboard/index.php">
                <i class="bi bi-speedometer2 me-2"></i>Dashboard
              </a>
            </li>
            <li><hr class="dropdown-divider"></li>
            <li>
              <a class="dropdown-item text-danger" href="../../login.php">
                <i class="bi bi-box-arrow-left me-2"></i>Keluar
              </a>
            </li>
          </ul>
        </div>
      </div>
    </header>

    <main class="app-content">

      <!-- PAGE TITLE -->
      <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
          <h1 class="h3 fw-bold mb-1">Riwayat Transaksi</h1>
          <p class="text-sage-muted small mb-0">
            Pantau dan kelola seluruh transaksi penjualan koperasi dari semua kasir.
          </p>
        </div>
        <a href="../dashboard/index.php" class="btn btn-outline-sage btn-sm px-3 py-2">
          <i class="bi bi-arrow-left me-1"></i>Kembali ke Dashboard
        </a>
      </div>

      <!-- SUMMARY -->
      <section class="row g-3 mb-4" aria-label="Ringkasan transaksi">
        <div class="col-md-4">
          <article class="card sage-card h-100">
            <div class="card-body">
              <div class="d-flex justify-content-between align-items-start">
                <div>
                  <p class="text-sage-muted small mb-1">Total Transaksi</p>
                  <h3 class="h4 fw-bold mb-1" id="totalTransaksi">128</h3>
                  <small class="text-sage-muted">Seluruh transaksi tercatat</small>
                </div>
                <span class="module-icon"><i class="bi bi-receipt"></i></span>
              </div>
            </div>
          </article>
        </div>

        <div class="col-md-4">
          <article class="card sage-card h-100">
            <div class="card-body">
              <div class="d-flex justify-content-between align-items-start">
                <div>
                  <p class="text-sage-muted small mb-1">Selesai Hari Ini</p>
                  <h3 class="h4 fw-bold mb-1" id="transaksiSelesai">24</h3>
                  <small class="text-sage-muted">Transaksi berhasil</small>
                </div>
                <span class="module-icon"><i class="bi bi-check-circle"></i></span>
              </div>
            </div>
          </article>
        </div>

        <div class="col-md-4">
          <article class="card sage-card h-100">
            <div class="card-body">
              <div class="d-flex justify-content-between align-items-start">
                <div>
                  <p class="text-sage-muted small mb-1">Penjualan Hari Ini</p>
                  <h3 class="h4 fw-bold mb-1" id="penjualanHariIni">Rp 1.250.000</h3>
                  <small class="text-sage-muted">Total transaksi selesai</small>
                </div>
                <span class="module-icon"><i class="bi bi-wallet2"></i></span>
              </div>
            </div>
          </article>
        </div>
      </section>

      <!-- TRANSACTION TABLE -->
      <section class="card sage-card">
        <div class="card-header">
          <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-2 mb-3">
            <div>
              <h2 class="h6 fw-bold mb-1">Daftar Transaksi Penjualan</h2>
              <small class="text-sage-muted">Data transaksi seluruh kasir koperasi.</small>
            </div>
            <button type="button" class="btn btn-outline-sage btn-sm" id="btnExportTransaksi">
              <i class="bi bi-download me-1"></i>Export Data
            </button>
          </div>

          <div class="row g-2 align-items-center">
            <div class="col-lg-3">
              <div class="input-group input-group-sm">
                <span class="input-group-text"><i class="bi bi-search"></i></span>
                <input type="search" class="form-control" id="adminSearchRiwayat"
                  placeholder="Cari nomor transaksi atau pembeli...">
              </div>
            </div>

            <div class="col-6 col-lg-2">
              <input type="date" class="form-control form-control-sm"
                id="adminFilterTanggal" aria-label="Filter tanggal">
            </div>

            <div class="col-6 col-lg-2">
              <select class="form-select form-select-sm" id="adminFilterKasir">
                <option value="">Semua Kasir</option>
                <option value="Siti Rahmawati">Siti Rahmawati</option>
                <option value="Andi Pratama">Andi Pratama</option>
                <option value="Dewi Lestari">Dewi Lestari</option>
              </select>
            </div>

            <div class="col-6 col-lg-2">
              <select class="form-select form-select-sm" id="adminFilterMetode">
                <option value="">Semua Metode</option>
                <option value="Tunai">Tunai</option>
                <option value="Non-tunai">Non-tunai</option>
              </select>
            </div>

            <div class="col-6 col-lg-2">
              <select class="form-select form-select-sm" id="adminFilterStatus">
                <option value="">Semua Status</option>
                <option value="Selesai">Selesai</option>
                <option value="Dibatalkan">Dibatalkan</option>
              </select>
            </div>

            <div class="col-12 col-lg-1">
              <button type="button" class="btn btn-outline-sage btn-sm w-100" id="resetFilterBtn">
                <i class="bi bi-arrow-counterclockwise"></i>
                <span class="d-lg-none ms-1">Reset Filter</span>
              </button>
            </div>
          </div>
        </div>

        <div class="table-responsive">
          <table class="table table-sage">
            <thead>
              <tr>
                <th>No. Transaksi</th>
                <th>Tanggal &amp; Waktu</th>
                <th>Pembeli</th>
                <th>Kasir</th>
                <th>Metode Pembayaran</th>
                <th>Bukti Pembayaran</th>
                <th>Total</th>
                <th>Status</th>
                <th class="text-end">Aksi</th>
              </tr>
            </thead>
            <tbody id="adminRiwayatBody"></tbody>
          </table>
        </div>

        <div class="card-footer bg-transparent border-top d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2 py-3">
          <small class="text-sage-muted" id="paginationInfo">Menampilkan data...</small>
          <nav aria-label="Pagination riwayat transaksi">
            <ul class="pagination pagination-sm mb-0" id="paginationList"></ul>
          </nav>
        </div>
      </section>

      <div class="preview-banner mt-3">
        <i class="bi bi-info-circle-fill text-sage me-1"></i>
        <strong>Mode Preview Frontend:</strong>
        Data transaksi dan fitur pengelolaan masih menggunakan simulasi browser.
        Pada sistem produksi, seluruh transaksi akan diambil dari database dan
        perubahan status hanya dapat dilakukan oleh Admin.
      </div>

    </main>

    <footer class="app-footer d-flex flex-column flex-sm-row justify-content-between gap-2">
      <span>Koperasi Sekolah Mandiri &mdash; SMA Negeri 1 Harapan</span>
      <span>Panel Admin Back Office (Frontend Preview)</span>
    </footer>
  </div>
</div>

<!-- MODAL BUKTI PEMBAYARAN -->
<div class="modal fade" id="paymentProofModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <div>
          <h5 class="modal-title fw-bold">
            <i class="bi bi-image me-2 text-sage"></i>Bukti Pembayaran
          </h5>
          <small class="text-sage-muted" id="paymentProofModalSubtitle">-</small>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body" id="paymentProofModalBody"></div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline-sage btn-sm" data-bs-dismiss="modal">Tutup</button>
      </div>
    </div>
  </div>
</div>

<!-- MODAL DETAIL TRANSAKSI -->
<div class="modal fade" id="transactionDetailModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title fw-bold">
          <i class="bi bi-receipt me-2 text-sage"></i>Detail Transaksi
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body" id="transactionDetailModalBody"></div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline-sage btn-sm" data-bs-dismiss="modal">Tutup</button>
      </div>
    </div>
  </div>
</div>

<!-- MODAL EDIT STATUS -->
<div class="modal fade" id="editStatusModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered modal-sm">
    <div class="modal-content">
      <form id="editStatusForm">
        <div class="modal-header">
          <h5 class="modal-title fw-bold">Edit Status Transaksi</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <p class="small text-sage-muted mb-2">
            Transaksi: <strong id="editTrxKodeLabel">-</strong>
          </p>
          <label for="editTrxStatus" class="form-label">Status Transaksi</label>
          <select class="form-select form-select-sm" id="editTrxStatus" required>
            <option value="Selesai">Selesai</option>
            <option value="Dibatalkan">Dibatalkan</option>
          </select>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-sage btn-sm" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-sage btn-sm">Simpan</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- MODAL HAPUS -->
<div class="modal fade" id="deleteModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered modal-sm">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title fw-bold text-danger">
          <i class="bi bi-exclamation-triangle me-2"></i>Hapus Transaksi
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body small">
        Hapus <strong id="deleteItemName">transaksi ini</strong> dari tampilan preview?
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-light btn-sm border" data-bs-dismiss="modal">Batal</button>
        <button type="button" class="btn btn-danger btn-sm" id="confirmDeleteBtn">Hapus</button>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="../../assets/js/data.js"></script>
<script src="../../assets/js/app.js"></script>
<script src="../../assets/js/admin-riwayat.js"></script>

</body>
</html>