<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Dashboard Admin Back Office Sistem Informasi Koperasi Sekolah Mandiri.">
  <title>Dashboard Admin — Koperasi Sekolah Mandiri</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="../../assets/css/css.css" rel="stylesheet">
</head>
<body class="role-admin">
  <div class="app-wrapper">
    <!-- Desktop Sidebar (Admin) -->
    <aside class="app-sidebar" aria-label="Navigasi utama Admin">
      <a href="index.php" class="app-sidebar__brand">
        <img src="../../assets/images/logo-koperasi.svg" alt="Logo" class="app-sidebar__logo">
        <div class="sidebar-text">
          <div class="app-sidebar__title">Koperasi Mandiri</div>
          <div class="app-sidebar__subtitle">Admin Back Office</div>
        </div>
      </a>

      <nav class="app-sidebar__nav">
        <p class="sidebar-section-label">Utama</p>
        <a href="index.php" class="sidebar-link active" aria-current="page" title="Dashboard Admin">
          <i class="bi bi-speedometer2"></i><span class="sidebar-text">Dashboard Admin</span>
        </a>

        <p class="sidebar-section-label mt-2">Master Data</p>
        <a class="sidebar-link sidebar-dropdown-toggle" data-bs-toggle="collapse" href="#adminMasterMenu" role="button" aria-expanded="true" aria-controls="adminMasterMenu" title="Master Data">
          <i class="bi bi-database"></i><span class="sidebar-text">Master Data</span>
          <i class="bi bi-chevron-down ms-auto small sidebar-caret"></i>
        </a>
        <div class="collapse show sidebar-collapse-panel" id="adminMasterMenu">
          <a href="../master/index.php" class="sidebar-link sidebar-link--submenu">
            <i class="bi bi-grid"></i><span>Ringkasan Master</span>
          </a>
          <a href="../master/manajemen-anggota/index.php" class="sidebar-link sidebar-link--submenu">
            <i class="bi bi-people"></i><span>Manajemen Anggota</span>
          </a>
          <a href="../master/manajemen-kategori/index.php" class="sidebar-link sidebar-link--submenu">
            <i class="bi bi-tags"></i><span>Manajemen Kategori</span>
          </a>
          <a href="../master/manajemen-produk/index.php" class="sidebar-link sidebar-link--submenu">
            <i class="bi bi-box-seam"></i><span>Manajemen Produk</span>
          </a>
          <a href="../master/manjement_user/index.php" class="sidebar-link sidebar-link--submenu">
            <i class="bi bi-person-gear"></i><span>Manajemen User</span>
          </a>
        </div>

        <p class="sidebar-section-label mt-2">Operasional</p>
        <a href="../transaksi/index.php" class="sidebar-link" title="Riwayat Transaksi">
          <i class="bi bi-receipt"></i><span class="sidebar-text">Riwayat Transaksi</span>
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
        <a href="../../logout.php" class="btn btn-outline-sage btn-sm w-100 sidebar-logout-btn" title="Logout">
          <i class="bi bi-box-arrow-left"></i><span class="sidebar-text ms-2">Logout</span>
        </a>
      </div>
    </aside>

    <!-- Mobile Offcanvas Sidebar -->
    <div class="offcanvas offcanvas-start" tabindex="-1" id="mobileSidebar" aria-labelledby="mobileSidebarLabel">
      <div class="offcanvas-header border-bottom">
        <div class="d-flex align-items-center gap-2">
          <img src="../../assets/images/logo-koperasi.svg" alt="Logo" width="34" height="34">
          <div>
            <h5 class="offcanvas-title fs-6 fw-bold mb-0" id="mobileSidebarLabel">Koperasi Mandiri</h5>
            <small class="text-sage fw-semibold">Admin Back Office</small>
          </div>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Tutup"></button>
      </div>
      <div class="offcanvas-body d-flex flex-column justify-content-between p-3">
        <nav>
          <p class="sidebar-section-label">Utama</p>
          <a href="index.php" class="sidebar-link active"><i class="bi bi-speedometer2"></i><span>Dashboard Admin</span></a>
          <p class="sidebar-section-label mt-2">Master Data</p>
          <a href="../master/index.php" class="sidebar-link"><i class="bi bi-grid"></i><span>Ringkasan Master Data</span></a>
          <a href="../master/manajement_anggota/index.php" class="sidebar-link"><i class="bi bi-people"></i><span>Manajemen Anggota</span></a>
          <a href="../master/manajement_kategori/index.php" class="sidebar-link"><i class="bi bi-tags"></i><span>Manajemen Kategori</span></a>
          <a href="../master/manajement_produk/index.php" class="sidebar-link"><i class="bi bi-box-seam"></i><span>Manajemen Produk</span></a>
          <p class="sidebar-section-label mt-2">Operasional</p>
          <a href="../transaksi/index.php" class="sidebar-link"><i class="bi bi-receipt"></i><span>Riwayat Transaksi</span></a>
        </nav>
        <div class="pt-3 border-top">
          <a href="../../logout.php" class="btn btn-outline-sage btn-sm w-100"><i class="bi bi-box-arrow-left me-2"></i>Logout</a>
        </div>
      </div>
    </div>

    <!-- Main Area -->
    <div class="app-main">
      <!-- Topbar Navbar -->
      <header class="app-topbar d-flex align-items-center justify-content-between gap-2">
        <div class="d-flex align-items-center gap-2 min-w-0">
          <button type="button" class="btn btn-sage-soft btn-sm d-none d-lg-inline-flex align-items-center justify-content-center" id="sidebarToggleBtn" aria-label="Toggle sidebar" aria-expanded="true" style="width:36px;height:36px;">
            <i class="bi bi-layout-sidebar-inset"></i>
          </button>
          <button type="button" class="btn btn-sage-soft btn-sm d-lg-none d-inline-flex align-items-center justify-content-center" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar" aria-label="Buka menu navigasi" style="width:36px;height:36px;">
            <i class="bi bi-list fs-5"></i>
          </button>
          <nav aria-label="Breadcrumb" class="d-none d-sm-block ms-1">
            <ol class="breadcrumb mb-0">
              <li class="breadcrumb-item text-sage-muted">Admin</li>
              <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
            </ol>
          </nav>
        </div>

        <div class="d-flex align-items-center gap-2 gap-md-3">
          <span class="badge badge-sage d-none d-md-inline-flex align-items-center gap-1 py-2 px-2">
            <i class="bi bi-calendar3"></i>25 Des 2026
          </span>

          <!-- Notification Dropdown -->
          <div class="dropdown">
            <button class="btn btn-light btn-sm border position-relative" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Notifikasi">
              <i class="bi bi-bell"></i>
              <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size:0.65rem;">4</span>
            </button>
            <div class="dropdown-menu dropdown-menu-end" style="width:280px;">
              <h6 class="dropdown-header fw-bold">Peringatan Stok</h6>
              <a class="dropdown-item small" href="../master/manajemen-produk/index.php">
                <i class="bi bi-exclamation-circle text-danger me-2"></i>Penghapus Karet Putih habis (0 pcs)
              </a>
              <a class="dropdown-item small" href="../master/manajemen-produk/index.php">
                <i class="bi bi-exclamation-triangle text-warning me-2"></i>Dasi Sekolah SMA kritis (2 pcs)
              </a>
              <div class="dropdown-divider"></div>
              <a class="dropdown-item small text-center text-sage fw-semibold" href="../master/manajemen-produk/index.php">Kelola Semua Produk</a>
            </div>
          </div>

          <!-- User Profile Dropdown -->
          <div class="dropdown">
            <button class="btn btn-light btn-sm border d-flex align-items-center gap-2 py-1 px-2" type="button" data-bs-toggle="dropdown" aria-expanded="false">
              <span class="avatar-circle avatar-circle--sm">BS</span>
              <span class="d-none d-md-inline fw-semibold small">Budi Santoso</span>
              <i class="bi bi-chevron-down small text-sage-muted"></i>
            </button>
            <ul class="dropdown-menu dropdown-menu-end">
              <li><h6 class="dropdown-header">Admin Koperasi</h6></li>
              <li><a class="dropdown-item" href="../master/index.php"><i class="bi bi-database me-2"></i>Master Data</a></li>
              <li><a class="dropdown-item" href="../transaksi/riwayat.php"><i class="bi bi-receipt me-2"></i>Riwayat Transaksi</a></li>
              <li><hr class="dropdown-divider"></li>
              <li><a class="dropdown-item text-danger" href="../../logout.php"><i class="bi bi-box-arrow-left me-2"></i>Logout</a></li>
            </ul>
          </div>
        </div>
      </header>

      <!-- Main Content -->
      <main class="app-content">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
          <div>
            <h1 class="h3 fw-bold mb-1">Dashboard Admin</h1>
            <p class="text-sage-muted small mb-0">Ringkasan performa koperasi, arus transaksi terbaru, dan peringatan persediaan barang.</p>
          </div>
          <div class="d-flex flex-wrap gap-2">
            <a href="../master/manajemen-produk/index.php" class="btn btn-sage-soft btn-sm px-3 py-2">
              <i class="bi bi-box-seam me-1"></i>Kelola Produk
            </a>
            <a href="../transaksi/riwayat.php" class="btn btn-sage btn-sm px-3 py-2">
              <i class="bi bi-receipt me-1"></i>Semua Transaksi
            </a>
          </div>
        </div>

        <!-- KPI Summary Cards -->
        <section class="row g-3 mb-4" aria-label="Statistik utama koperasi">
          <div class="col-sm-6 col-xl-3">
            <article class="stat-card">
              <div class="d-flex justify-content-between align-items-start gap-2">
                <div>
                  <p class="stat-card__label">Total Produk</p>
                  <p class="stat-card__value" id="kpiTotalProduk">14</p>
                  <p class="stat-card__meta mb-0">Dalam 7 kategori dummy</p>
                </div>
                <span class="stat-card__icon"><i class="bi bi-box-seam"></i></span>
              </div>
              <a href="../master/manajemen-produk/index.php" class="stat-card__link">Kelola produk <i class="bi bi-arrow-right"></i></a>
            </article>
          </div>

          <div class="col-sm-6 col-xl-3">
            <article class="stat-card">
              <div class="d-flex justify-content-between align-items-start gap-2">
                <div>
                  <p class="stat-card__label">Total Anggota</p>
                  <p class="stat-card__value" id="kpiTotalAnggota">12</p>
                  <p class="stat-card__meta mb-0" id="kpiAnggotaMeta">10 anggota aktif</p>
                </div>
                <span class="stat-card__icon"><i class="bi bi-people"></i></span>
              </div>
              <a href="../master/manajemen-anggota/index.php" class="stat-card__link">Data anggota <i class="bi bi-arrow-right"></i></a>
            </article>
          </div>

          <div class="col-sm-6 col-xl-3">
            <article class="stat-card">
              <div class="d-flex justify-content-between align-items-start gap-2">
                <div>
                  <p class="stat-card__label">Total Transaksi</p>
                  <p class="stat-card__value" id="kpiTotalTransaksi">11</p>
                  <p class="stat-card__meta mb-0" id="kpiTransaksiMeta">4 selesai hari ini</p>
                </div>
                <span class="stat-card__icon"><i class="bi bi-receipt-cutoff"></i></span>
              </div>
              <a href="../transaksi/riwayat.php" class="stat-card__link">Riwayat transaksi <i class="bi bi-arrow-right"></i></a>
            </article>
          </div>

          <div class="col-sm-6 col-xl-3">
            <article class="stat-card stat-card--accent">
              <div class="d-flex justify-content-between align-items-start gap-2">
                <div>
                  <p class="stat-card__label">Total Pendapatan</p>
                  <p class="stat-card__value" id="kpiTotalPendapatan">Rp 18.450.000</p>
                  <p class="stat-card__meta mb-0">Akumulasi 6 bulan terakhir</p>
                </div>
                <span class="stat-card__icon"><i class="bi bi-wallet2"></i></span>
              </div>
              <a href="#chartSection" class="stat-card__link">Tinjau grafik <i class="bi bi-arrow-down"></i></a>
            </article>
          </div>
        </section>

        <!-- Chart & Low Stock -->
        <div class="row g-3 mb-4">
          <div class="col-lg-8">
            <section id="chartSection" class="card sage-card h-100">
              <div class="card-header d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2">
                <div>
                  <h2 class="h6 fw-bold mb-0">Grafik Pendapatan</h2>
                  <small class="text-sage-muted" id="chartSubtitle">Pendapatan 6 Bulan Terakhir (Juli — Desember 2026)</small>
                </div>
                <div>
                  <label for="chartPeriodSelect" class="visually-hidden">Pilih periode grafik</label>
                  <select id="chartPeriodSelect" class="form-select form-select-sm">
                    <option value="6-bulan" selected>6 Bulan Terakhir</option>
                    <option value="30-hari">4 Pekan Terakhir</option>
                    <option value="7-hari">7 Hari Terakhir</option>
                  </select>
                </div>
              </div>
              <div class="card-body">
                <div class="chart-container" id="revenueChartWrap">
                  <!-- Dirender interaktif oleh Chart.js (atau fallback bar chart) -->
                </div>
              </div>
            </section>
          </div>

          <div class="col-lg-4">
            <section class="card sage-card h-100">
              <div class="card-header d-flex justify-content-between align-items-center">
                <div>
                  <h2 class="h6 fw-bold mb-0">Stok Menipis</h2>
                  <small class="text-sage-muted">Perlu pengadaan ulang</small>
                </div>
                <span class="badge badge-soft-warning" id="lowStockCountBadge">5 Produk</span>
              </div>
              <div class="card-body" id="lowStockList">
                <!-- Dirender oleh admin-dashboard.js -->
              </div>
              <div class="card-footer bg-transparent border-top">
                <a href="../master/manajemen-produk/index.php" class="btn btn-outline-sage btn-sm w-100">
                  <i class="bi bi-box-arrow-up-right me-1"></i>Kelola Persediaan
                </a>
              </div>
            </section>
          </div>
        </div>

        <!-- Recent Transactions -->
        <section class="card sage-card">
          <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div>
              <h2 class="h6 fw-bold mb-0">Transaksi Terbaru</h2>
              <small class="text-sage-muted">5 aktivitas penjualan terakhir dari seluruh petugas kasir</small>
            </div>
            <a href="../transaksi/riwayat.php" class="btn btn-sage-soft btn-sm">Lihat Semua</a>
          </div>
          <div class="table-responsive">
            <table class="table table-sage">
              <thead>
                <tr>
                  <th>No. Transaksi</th>
                  <th>Tanggal &amp; Waktu</th>
                  <th>Pembeli</th>
                  <th>Kasir</th>
                  <th>Metode</th>
                  <th>Total</th>
                  <th>Status</th>
                  <th class="text-end">Aksi</th>
                </tr>
              </thead>
              <tbody id="dashboardRecentTrxBody">
                <!-- Dirender oleh admin-dashboard.js -->
              </tbody>
            </table>
          </div>
        </section>

        <p class="small text-sage-muted mt-3 mb-0">
          <i class="bi bi-info-circle me-1"></i>Seluruh metrik, grafik, dan data tabel merupakan dummy data untuk kebutuhan preview frontend.
        </p>
      </main>

      <footer class="app-footer d-flex flex-column flex-sm-row justify-content-between gap-2">
        <span>Koperasi Sekolah Mandiri &mdash; SMA Negeri 1 Harapan</span>
        <span>Panel Admin Back Office (Frontend Preview)</span>
      </footer>
    </div>
  </div>

  <!-- Modal Detail Transaksi -->
  <div class="modal fade" id="trxDetailModal" tabindex="-1" aria-labelledby="trxDetailModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title fw-bold" id="trxDetailModalLabel"><i class="bi bi-receipt me-2 text-sage"></i>Detail Transaksi</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
        </div>
        <div class="modal-body" id="trxDetailModalBody"></div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-sage btn-sm" data-bs-dismiss="modal">Tutup</button>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
  <script src="../../assets/js/data.js"></script>
  <script src="../../assets/js/app.js"></script>
  <script src="../../assets/js/admin-dashboard.js"></script>
</body>
</html>