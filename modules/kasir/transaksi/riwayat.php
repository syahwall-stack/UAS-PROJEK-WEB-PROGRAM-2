<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Riwayat transaksi penjualan untuk peran Kasir Koperasi Sekolah Mandiri.">
  <title>Riwayat Transaksi Kasir — Koperasi Sekolah Mandiri</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="../../../assets/css/css.css" rel="stylesheet">
</head>

<body class="role-kasir">
  <div class="app-wrapper">
    <aside class="app-sidebar" aria-label="Navigasi utama Kasir">
      <a href="../dashboard/index.php" class="app-sidebar__brand">
        <img src="../../../assets/images/logo-koperasi.svg" alt="Logo" class="app-sidebar__logo">
        <div class="sidebar-text">
          <div class="app-sidebar__title">Koperasi Mandiri</div>
          <div class="app-sidebar__subtitle">Kasir &mdash; POS</div>
        </div>
      </a>

      <nav class="app-sidebar__nav">
        <p class="sidebar-section-label">Menu Kasir</p>

        <a href="../dashboard/index.php" class="sidebar-link" title="Dashboard Kasir">
          <i class="bi bi-shop"></i><span class="sidebar-text">Dashboard Kasir</span>
        </a>

        <a href="index.php" class="sidebar-link" title="Transaksi Penjualan">
          <i class="bi bi-cart-plus"></i><span class="sidebar-text">Transaksi Penjualan</span>
        </a>

        <a href="riwayat.php" class="sidebar-link active" aria-current="page" title="Riwayat Transaksi">
          <i class="bi bi-clock-history"></i><span class="sidebar-text">Riwayat Transaksi</span>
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

        <a href="../../../login.php" class="btn btn-outline-sage btn-sm w-100 sidebar-logout-btn">
          <i class="bi bi-box-arrow-left"></i>
          <span class="sidebar-text ms-2">Keluar</span>
        </a>
      </div>
    </aside>

    <!-- Mobile Offcanvas -->
    <div class="offcanvas offcanvas-start" tabindex="-1" id="mobileSidebar" aria-labelledby="mobileSidebarLabel">
      <div class="offcanvas-header border-bottom">
        <div class="d-flex align-items-center gap-2">
          <img src="../../../assets/images/logo-koperasi.svg" alt="Logo" width="34" height="34">
          <h5 class="offcanvas-title fs-6 fw-bold mb-0" id="mobileSidebarLabel">Koperasi Mandiri</h5>
        </div>

        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Tutup"></button>
      </div>

      <div class="offcanvas-body d-flex flex-column justify-content-between p-3">
        <nav>
          <a href="../dashboard/index.php" class="sidebar-link">
            <i class="bi bi-shop"></i><span>Dashboard Kasir</span>
          </a>

          <a href="index.php" class="sidebar-link">
            <i class="bi bi-cart-plus"></i><span>Transaksi Penjualan</span>
          </a>

          <a href="riwayat.php" class="sidebar-link active">
            <i class="bi bi-clock-history"></i><span>Riwayat Transaksi</span>
          </a>
        </nav>

        <a href="../../../login.php" class="btn btn-outline-sage btn-sm w-100">
          <i class="bi bi-box-arrow-left me-2"></i>Keluar
        </a>
      </div>
    </div>

    <div class="app-main">
      <header class="app-topbar d-flex align-items-center justify-content-between gap-2">
        <div class="d-flex align-items-center gap-2">
          <button type="button" class="btn btn-sage-soft btn-sm d-none d-lg-inline-flex align-items-center justify-content-center" id="sidebarToggleBtn" aria-label="Toggle sidebar" aria-expanded="true" style="width:36px;height:36px;">
            <i class="bi bi-layout-sidebar-inset"></i>
          </button>

          <button type="button" class="btn btn-sage-soft btn-sm d-lg-none d-inline-flex align-items-center justify-content-center" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar" style="width:36px;height:36px;">
            <i class="bi bi-list fs-5"></i>
          </button>

          <nav aria-label="Breadcrumb" class="d-none d-sm-block ms-1">
            <ol class="breadcrumb mb-0">
              <li class="breadcrumb-item">
                <a href="../dashboard/index.php">Dashboard</a>
              </li>
              <li class="breadcrumb-item active" aria-current="page">Riwayat Transaksi</li>
            </ol>
          </nav>
        </div>

        <div class="d-flex align-items-center gap-2">
          <span class="badge badge-soft-success d-none d-md-inline-flex align-items-center gap-1 py-2 px-2">
            <i class="bi bi-circle-fill" style="font-size:0.45rem;"></i>Shift Pagi
          </span>

          <div class="dropdown">
            <button class="btn btn-light btn-sm border d-flex align-items-center gap-2 py-1 px-2" type="button" data-bs-toggle="dropdown" aria-expanded="false">
              <span class="avatar-circle avatar-circle--sm">SR</span>
              <span class="d-none d-md-inline fw-semibold small">Siti Rahmawati</span>
              <i class="bi bi-chevron-down small text-sage-muted"></i>
            </button>

            <ul class="dropdown-menu dropdown-menu-end">
              <li>
                <a class="dropdown-item" href="../dashboard/index.php">
                  <i class="bi bi-shop me-2"></i>Dashboard Kasir
                </a>
              </li>

              <li>
                <a class="dropdown-item" href="index.php">
                  <i class="bi bi-cart-plus me-2"></i>Transaksi Baru
                </a>
              </li>

              <li><hr class="dropdown-divider"></li>

              <li>
                <a class="dropdown-item text-danger" href="../../../login.php">
                  <i class="bi bi-box-arrow-left me-2"></i>Keluar
                </a>
              </li>
            </ul>
          </div>
        </div>
      </header>

      <main class="app-content">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
          <div>
            <h1 class="h3 fw-bold mb-1">Riwayat Transaksi</h1>
            <p class="text-sage-muted small mb-0" id="kasirHistorySummary">
              Catatan transaksi shift pagi Siti Rahmawati.
            </p>
          </div>

          <a href="index.php" class="btn btn-sage btn-sm px-3 py-2">
            <i class="bi bi-plus-lg me-1"></i>Transaksi Baru
          </a>
        </div>

        <section class="card sage-card">
          <div class="card-header">
            <div class="row g-2 align-items-center">
              <div class="col-lg-4">
                <div class="input-group input-group-sm">
                  <span class="input-group-text"><i class="bi bi-search"></i></span>
                  <input type="search" class="form-control" id="kasirSearchRiwayat" placeholder="Cari nomor transaksi atau pembeli...">
                </div>
              </div>

              <div class="col-6 col-lg-2">
                <input type="date" class="form-control form-control-sm" id="kasirFilterTanggal" aria-label="Filter tanggal">
              </div>

              <div class="col-6 col-lg-2">
                <select class="form-select form-select-sm" id="kasirFilterMetode" aria-label="Filter metode pembayaran">
                  <option value="">Semua Metode</option>
                  <option value="Tunai">Tunai</option>
                  <option value="Non-tunai">Non-tunai</option>
                </select>
              </div>

              <div class="col-6 col-lg-2">
                <select class="form-select form-select-sm" id="kasirFilterStatus" aria-label="Filter status">
                  <option value="">Semua Status</option>
                  <option value="Selesai">Selesai</option>
                  <option value="Dibatalkan">Dibatalkan</option>
                </select>
              </div>

              <div class="col-6 col-lg-2 text-lg-end">
                <button type="button" class="btn btn-outline-sage btn-sm w-100" id="resetFilterBtn">
                  <i class="bi bi-arrow-counterclockwise me-1"></i>Reset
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
                  <th>Metode Pembayaran</th>
                  <th>Bukti Pembayaran</th>
                  <th>Total</th>
                  <th>Status</th>
                  <th class="text-end">Aksi</th>
                </tr>
              </thead>
              <tbody id="kasirRiwayatBody"></tbody>
            </table>
          </div>

          <div class="card-footer bg-transparent border-top d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2 py-3">
            <small class="text-sage-muted" id="paginationInfo">Menampilkan data...</small>

            <nav aria-label="Pagination riwayat transaksi kasir">
              <ul class="pagination pagination-sm mb-0" id="paginationList"></ul>
            </nav>
          </div>
        </section>

        <div class="preview-banner mt-3">
          <i class="bi bi-info-circle-fill text-sage me-1"></i>
          <strong>Mode Preview Frontend:</strong>
          Aksi edit dan hapus transaksi kasir hanya simulasi di sisi browser. Pada sistem produksi, perubahan/penghapusan transaksi memerlukan otorisasi Admin.
        </div>
      </main>

      <footer class="app-footer d-flex flex-column flex-sm-row justify-content-between gap-2">
        <span>Koperasi Sekolah Mandiri &mdash; SMA Negeri 1 Harapan</span>
        <span>Panel Kasir Point of Sale (Frontend Preview)</span>
      </footer>
    </div>
  </div>

  <!-- Modal Bukti Pembayaran -->
  <div class="modal fade" id="paymentProofModal" tabindex="-1" aria-labelledby="paymentProofModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <div>
            <h5 class="modal-title fw-bold mb-0" id="paymentProofModalLabel">
              <i class="bi bi-image me-2 text-sage"></i>Bukti Pembayaran
            </h5>
            <small class="text-sage-muted" id="paymentProofModalSubtitle">-</small>
          </div>

          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
        </div>

        <div class="modal-body" id="paymentProofModalBody"></div>

        <div class="modal-footer">
          <button type="button" class="btn btn-outline-sage btn-sm" data-bs-dismiss="modal">Tutup</button>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal Struk -->
  <div class="modal fade" id="receiptModal" tabindex="-1" aria-labelledby="receiptModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title fw-bold" id="receiptModalLabel">
            <i class="bi bi-receipt me-2 text-sage"></i>Struk Transaksi
          </h5>

          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
        </div>

        <div class="modal-body" id="receiptModalBody"></div>

        <div class="modal-footer no-print">
          <button type="button" class="btn btn-outline-sage btn-sm" data-bs-dismiss="modal">Tutup</button>
          <button type="button" class="btn btn-sage btn-sm" id="btnPrintReceipt">
            <i class="bi bi-printer me-1"></i>Cetak Struk
          </button>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal Edit Status -->
  <div class="modal fade" id="editStatusModal" tabindex="-1" aria-labelledby="editStatusModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
      <div class="modal-content">
        <form id="editStatusForm" class="needs-validation" novalidate>
          <div class="modal-header">
            <h5 class="modal-title fw-bold" id="editStatusModalLabel">Edit Status</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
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

  <!-- Modal Konfirmasi Hapus -->
  <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title fw-bold text-danger" id="deleteModalLabel">
            <i class="bi bi-exclamation-triangle me-2"></i>Hapus Transaksi
          </h5>

          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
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
  <script src="../../../assets/js/data.js"></script>
  <script src="../../../assets/js/app.js"></script>
  <script src="../../../assets/js/kasir-riwayat.js"></script>
</body>
</html>