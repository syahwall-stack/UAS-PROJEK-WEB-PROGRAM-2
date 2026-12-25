
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Dashboard Kasir Point of Sale Sistem Informasi Koperasi Sekolah Mandiri.">

  <title>Dashboard Kasir — Koperasi Sekolah Mandiri</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

  <!-- CSS utama -->
  <link href="../../../assets/css/css.css" rel="stylesheet">
</head>

<body class="role-kasir">

  <div class="app-wrapper">

    <!-- Desktop Sidebar (Kasir) -->
    <aside class="app-sidebar" aria-label="Navigasi utama Kasir">

      <a href="index.php" class="app-sidebar__brand">
        <img src="../../../assets/images/logo-koperasi.svg" alt="Logo" class="app-sidebar__logo">

        <div class="sidebar-text">
          <div class="app-sidebar__title">Koperasi Mandiri</div>
          <div class="app-sidebar__subtitle">Kasir &mdash; POS</div>
        </div>
      </a>

      <nav class="app-sidebar__nav">
        <p class="sidebar-section-label">Menu Kasir</p>

        <a href="index.php" class="sidebar-link active" aria-current="page" title="Dashboard Kasir">
          <i class="bi bi-shop"></i>
          <span class="sidebar-text">Dashboard Kasir</span>
        </a>

        <a href="../transaksi/index.php" class="sidebar-link" title="Transaksi Penjualan">
          <i class="bi bi-cart-plus"></i>
          <span class="sidebar-text">Transaksi Penjualan</span>
        </a>

        <a href="../transaksi/riwayat.php" class="sidebar-link" title="Riwayat Transaksi">
          <i class="bi bi-clock-history"></i>
          <span class="sidebar-text">Riwayat Transaksi</span>
        </a>
      </nav>

      <div class="app-sidebar__footer">

        <div class="sidebar-user-card">
          <span class="avatar-circle">SR</span>

          <div class="sidebar-user-info min-w-0">
            <strong class="d-block small text-truncate">Siti Rahmawati</strong>
            <small class="text-sage-muted">Kasir &bull; Shift Pagi</small>
          </div>
        </div>

        <a href="../../../logout.php" class="btn btn-outline-sage btn-sm w-100 sidebar-logout-btn" title="Logout">
          <i class="bi bi-box-arrow-left"></i>
          <span class="sidebar-text ms-2">Logout</span>
        </a>

      </div>
    </aside>


    <!-- Mobile Offcanvas -->
    <div class="offcanvas offcanvas-start" tabindex="-1" id="mobileSidebar" aria-labelledby="mobileSidebarLabel">

      <div class="offcanvas-header border-bottom">

        <div class="d-flex align-items-center gap-2">
          <img src="../../../assets/images/logo-koperasi.svg" alt="Logo" width="34" height="34">

          <div>
            <h5 class="offcanvas-title fs-6 fw-bold mb-0" id="mobileSidebarLabel">
              Koperasi Mandiri
            </h5>

            <small class="text-sage fw-semibold">Kasir &mdash; POS</small>
          </div>
        </div>

        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Tutup"></button>
      </div>

      <div class="offcanvas-body d-flex flex-column justify-content-between p-3">

        <nav>
          <a href="index.php" class="sidebar-link active">
            <i class="bi bi-shop"></i>
            <span>Dashboard Kasir</span>
          </a>

          <a href="../transaksi/index.php" class="sidebar-link">
            <i class="bi bi-cart-plus"></i>
            <span>Transaksi Penjualan</span>
          </a>

          <a href="../transaksi/riwayat.php" class="sidebar-link">
            <i class="bi bi-clock-history"></i>
            <span>Riwayat Transaksi</span>
          </a>
        </nav>

        <a href="../../../logout.php" class="btn btn-outline-sage btn-sm w-100">
          <i class="bi bi-box-arrow-left me-2"></i>
          Logout
        </a>

      </div>
    </div>


    <!-- Main Content -->
    <div class="app-main">

      <!-- Topbar -->
      <header class="app-topbar d-flex align-items-center justify-content-between gap-2">

        <div class="d-flex align-items-center gap-2">

          <button
            type="button"
            class="btn btn-sage-soft btn-sm d-none d-lg-inline-flex align-items-center justify-content-center"
            id="sidebarToggleBtn"
            aria-label="Toggle sidebar"
            aria-expanded="true"
            style="width:36px;height:36px;"
          >
            <i class="bi bi-layout-sidebar-inset"></i>
          </button>

          <button
            type="button"
            class="btn btn-sage-soft btn-sm d-lg-none d-inline-flex align-items-center justify-content-center"
            data-bs-toggle="offcanvas"
            data-bs-target="#mobileSidebar"
            style="width:36px;height:36px;"
          >
            <i class="bi bi-list fs-5"></i>
          </button>

          <nav aria-label="Breadcrumb" class="d-none d-sm-block ms-1">
            <ol class="breadcrumb mb-0">
              <li class="breadcrumb-item text-sage-muted">Kasir</li>
              <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
            </ol>
          </nav>

        </div>


        <div class="d-flex align-items-center gap-2">

          <span class="badge badge-soft-success d-none d-md-inline-flex align-items-center gap-1 py-2 px-2">
            <i class="bi bi-circle-fill" style="font-size:0.45rem;"></i>
            Shift Pagi Aktif
          </span>

          <div class="dropdown">

            <button
              class="btn btn-light btn-sm border d-flex align-items-center gap-2 py-1 px-2"
              type="button"
              data-bs-toggle="dropdown"
              aria-expanded="false"
            >
              <span class="avatar-circle avatar-circle--sm">SR</span>
              <span class="d-none d-md-inline fw-semibold small">Siti Rahmawati</span>
              <i class="bi bi-chevron-down small text-sage-muted"></i>
            </button>

            <ul class="dropdown-menu dropdown-menu-end">

              <li>
                <h6 class="dropdown-header">Kasir Shift Pagi</h6>
              </li>

              <li>
                <a class="dropdown-item" href="../transaksi/index.php">
                  <i class="bi bi-cart-plus me-2"></i>
                  Transaksi Baru
                </a>
              </li>

              <li>
                <a class="dropdown-item" href="../transaksi/riwayat.php">
                  <i class="bi bi-clock-history me-2"></i>
                  Riwayat Saya
                </a>
              </li>

              <li><hr class="dropdown-divider"></li>

              <li>
                <a class="dropdown-item text-danger" href="../../../logout.php">
                  <i class="bi bi-box-arrow-left me-2"></i>
                  Logout
                </a>
              </li>

            </ul>
          </div>

        </div>
      </header>


      <!-- Dashboard Content -->
      <main class="app-content">

        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">

          <div>
            <h1 class="h3 fw-bold mb-1">Dashboard Kasir</h1>

            <p class="text-sage-muted small mb-0">
              Ringkasan operasional shift pagi &mdash; 25 Desember 2026.
            </p>
          </div>

          <a href="../transaksi/index.php" class="btn btn-sage px-4 py-2">
            <i class="bi bi-cart-plus me-2"></i>
            Mulai Transaksi Baru
          </a>

        </div>


        <!-- Kasir KPI Cards -->
        <section class="row g-3 mb-4" aria-label="Ringkasan penjualan hari ini">

          <div class="col-md-4">
            <article class="stat-card">

              <div class="d-flex justify-content-between align-items-start gap-2">

                <div>
                  <p class="stat-card__label">Transaksi Hari Ini</p>
                  <p class="stat-card__value" id="kasirTodayCount">4</p>
                  <p class="stat-card__meta mb-0">Seluruhnya berstatus selesai</p>
                </div>

                <span class="stat-card__icon">
                  <i class="bi bi-bag-check"></i>
                </span>

              </div>

              <a href="../transaksi/riwayat.php" class="stat-card__link">
                Lihat riwayat <i class="bi bi-arrow-right"></i>
              </a>

            </article>
          </div>


          <div class="col-md-4">
            <article class="stat-card stat-card--accent">

              <div class="d-flex justify-content-between align-items-start gap-2">

                <div>
                  <p class="stat-card__label">Total Penjualan Hari Ini</p>
                  <p class="stat-card__value" id="kasirTodaySales">Rp 129.500</p>

                  <p class="stat-card__meta mb-0" id="kasirPaymentSplit">
                    Tunai: Rp 105.000 | QRIS: Rp 24.500
                  </p>
                </div>

                <span class="stat-card__icon">
                  <i class="bi bi-cash-coin"></i>
                </span>

              </div>

              <a href="../transaksi/riwayat.php" class="stat-card__link">
                Rincian pembayaran <i class="bi bi-arrow-right"></i>
              </a>

            </article>
          </div>


          <div class="col-md-4">
            <article class="stat-card justify-content-between">

              <div>
                <p class="stat-card__label">Aksi Cepat Point of Sale</p>

                <p class="small text-sage-muted mb-3">
                  Siap melayani pembelian siswa, guru, staf, maupun tamu umum.
                </p>
              </div>

              <a href="../transaksi/index.php" class="btn btn-sage w-100 py-2">
                <i class="bi bi-plus-circle me-2"></i>
                Mulai Transaksi
              </a>

            </article>
          </div>

        </section>


        <!-- Recent Transactions & Hourly Chart -->
        <div class="row g-3">

          <!-- Recent Transactions -->
          <div class="col-lg-8">

            <section class="card sage-card h-100">

              <div class="card-header d-flex justify-content-between align-items-center">

                <div>
                  <h2 class="h6 fw-bold mb-0">Transaksi Terbaru</h2>
                  <small class="text-sage-muted">Shift pagi &mdash; 25 Desember 2026</small>
                </div>

                <a href="../transaksi/riwayat.php" class="btn btn-sage-soft btn-sm">
                  Semua Riwayat
                </a>

              </div>

              <div class="table-responsive">

                <table class="table table-sage">

                  <thead>
                    <tr>
                      <th>No. Transaksi</th>
                      <th>Waktu</th>
                      <th>Pembeli</th>
                      <th>Metode</th>
                      <th>Total</th>
                      <th>Status</th>
                      <th class="text-end">Aksi</th>
                    </tr>
                  </thead>

                  <tbody id="kasirRecentTrxBody"></tbody>

                </table>

              </div>

            </section>
          </div>


          <!-- Mini Hourly Chart -->
          <div class="col-lg-4">

            <section class="card sage-card h-100">

              <div class="card-header">
                <h2 class="h6 fw-bold mb-0">Penjualan per Jam</h2>
                <small class="text-sage-muted">Aktivitas shift pagi (dummy)</small>
              </div>

              <div class="card-body d-flex flex-column justify-content-center">
                <div class="chart-container chart-container--sm" id="kasirHourlyChartWrap"></div>
              </div>

            </section>

          </div>

        </div>

      </main>


      <!-- Footer -->
      <footer class="app-footer d-flex flex-column flex-sm-row justify-content-between gap-2">
        <span>Koperasi Sekolah Mandiri &mdash; SMA Negeri 1 Harapan</span>
        <span>Panel Kasir Point of Sale (Frontend Preview)</span>
      </footer>

    </div>
  </div>


  <!-- Modal Struk -->
  <div class="modal fade" id="receiptModal" tabindex="-1" aria-labelledby="receiptModalLabel" aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">

      <div class="modal-content">

        <div class="modal-header">
          <h5 class="modal-title fw-bold" id="receiptModalLabel">
            <i class="bi bi-receipt me-2 text-sage"></i>
            Struk Transaksi
          </h5>

          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
        </div>

        <div class="modal-body" id="receiptModalBody"></div>

        <div class="modal-footer no-print">

          <button type="button" class="btn btn-outline-sage btn-sm" data-bs-dismiss="modal">
            Tutup
          </button>

          <button type="button" class="btn btn-sage btn-sm" id="btnPrintReceipt">
            <i class="bi bi-printer me-1"></i>
            Cetak Struk
          </button>

        </div>

      </div>
    </div>
  </div>


  <!-- JavaScript -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>

  <script src="../../../assets/js/data.js"></script>
  <script src="../../../assets/js/app.js"></script>
  <script src="../../../assets/js/kasir-dashboard.js"></script>

</body>
</html>