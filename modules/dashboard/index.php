<?php
require_once '../../includes/auth_check.php';
require_role('admin');
?>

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

    <?php include '../../includes/sidebar.php'; ?>

    <div class="app-main">

      <?php
      $breadcrumbParent = 'Admin';
      $pageTitle = 'Dashboard';
      include '../../includes/header.php';
      ?>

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

      <?php include '../../includes/footer.php'; ?>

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