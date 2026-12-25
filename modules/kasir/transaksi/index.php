<?php
$pageTitle = 'Transaksi Penjualan';
$pageDescription = 'Halaman Transaksi Penjualan Point of Sale Koperasi Sekolah Mandiri.';
$roleClass = 'role-kasir';
$basePath = '../../../';

include __DIR__ . '/../../../includes/header.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Halaman Transaksi Penjualan Point of Sale (POS) Koperasi Sekolah Mandiri.">
  <title>Transaksi Penjualan — Koperasi Sekolah Mandiri</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="../../../assets/css/css.css" rel="stylesheet">
</head>

<body class="role-kasir">
<div class="app-wrapper">

  <!-- SIDEBAR -->
  <aside class="app-sidebar" aria-label="Navigasi utama Kasir">
    <a href="../dashboard/index.php" class="app-sidebar__brand">
      <img src="../../../assets/images/logo-koperasi.svg" alt="Logo Koperasi" class="app-sidebar__logo">

      <div class="sidebar-text">
        <div class="app-sidebar__title">Koperasi Mandiri</div>
        <div class="app-sidebar__subtitle">Kasir — POS</div>
      </div>
    </a>

    <nav class="app-sidebar__nav">
      <p class="sidebar-section-label">Menu Kasir</p>

      <a href="../dashboard/index.php" class="sidebar-link" title="Dashboard Kasir">
        <i class="bi bi-shop"></i>
        <span>Dashboard Kasir</span>
      </a>

      <a href="index.php" class="sidebar-link active" aria-current="page" title="Transaksi Penjualan">
        <i class="bi bi-cart-plus"></i>
        <span>Transaksi Penjualan</span>
      </a>

      <a href="riwayat.php" class="sidebar-link" title="Riwayat Transaksi">
        <i class="bi bi-clock-history"></i>
        <span>Riwayat Transaksi</span>
      </a>
    </nav>

    <div class="app-sidebar__footer">
      <div class="sidebar-user-card">
        <span class="avatar-circle">SR</span>

        <div class="sidebar-user-info min-w-0">
          <strong class="d-block small text-truncate">Siti Rahmawati</strong>
          <small class="text-sage-muted">Kasir • Shift Pagi</small>
        </div>
      </div>

      <a href="../../../login.php" class="btn btn-outline-sage btn-sm w-100 sidebar-logout-btn">
        <i class="bi bi-box-arrow-left me-2"></i>
        <span>Keluar</span>
      </a>
    </div>
  </aside>

  <!-- MOBILE SIDEBAR -->
  <div class="offcanvas offcanvas-start" tabindex="-1" id="mobileSidebar" aria-labelledby="mobileSidebarLabel">
    <div class="offcanvas-header border-bottom">
      <div class="d-flex align-items-center gap-2">
        <img src="../../../assets/images/logo-koperasi.svg" alt="Logo" width="34" height="34">
        <h5 class="offcanvas-title fs-6 fw-bold mb-0" id="mobileSidebarLabel">
          Koperasi Mandiri
        </h5>
      </div>

      <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Tutup"></button>
    </div>

    <div class="offcanvas-body d-flex flex-column justify-content-between p-3">
      <nav>
        <a href="../dashboard/index.php" class="sidebar-link">
          <i class="bi bi-shop"></i>
          <span>Dashboard Kasir</span>
        </a>

        <a href="index.php" class="sidebar-link active">
          <i class="bi bi-cart-plus"></i>
          <span>Transaksi Penjualan</span>
        </a>

        <a href="riwayat.php" class="sidebar-link">
          <i class="bi bi-clock-history"></i>
          <span>Riwayat Transaksi</span>
        </a>
      </nav>

      <a href="../../../login.php" class="btn btn-outline-sage btn-sm w-100 mt-3">
        <i class="bi bi-box-arrow-left me-2"></i>Keluar
      </a>
    </div>
  </div>

  <!-- MAIN -->
  <div class="app-main">

    <!-- TOPBAR -->
    <header class="app-topbar d-flex align-items-center justify-content-between gap-2">
      <div class="d-flex align-items-center gap-2">

        <button type="button" class="btn btn-action-icon d-none d-lg-inline-flex"
                id="sidebarToggleBtn" aria-label="Toggle sidebar">
          <i class="bi bi-list"></i>
        </button>

        <button type="button" class="btn btn-action-icon d-lg-none"
                data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar"
                aria-label="Buka menu">
          <i class="bi bi-list"></i>
        </button>

        <nav aria-label="Breadcrumb" class="d-none d-sm-block ms-1">
          <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item">
              <a href="../dashboard/index.php">Dashboard</a>
            </li>
            <li class="breadcrumb-item active" aria-current="page">
              Transaksi Penjualan
            </li>
          </ol>
        </nav>
      </div>

      <div class="d-flex align-items-center gap-2">
        <span class="badge badge-sage py-2 px-2">
          Draft: <strong id="posDraftCode">TRX-20261225-005</strong>
        </span>

        <div class="dropdown">
          <button class="btn btn-light border btn-sm d-flex align-items-center gap-2 py-1 px-2"
                  type="button" data-bs-toggle="dropdown">
            <span class="avatar-circle avatar-circle--sm">SR</span>
            <span class="d-none d-md-inline fw-semibold small">Siti Rahmawati</span>
            <i class="bi bi-chevron-down small"></i>
          </button>

          <ul class="dropdown-menu dropdown-menu-end">
            <li>
              <a class="dropdown-item" href="../dashboard/index.php">
                <i class="bi bi-shop me-2"></i>Dashboard Kasir
              </a>
            </li>
            <li>
              <a class="dropdown-item" href="riwayat.php">
                <i class="bi bi-clock-history me-2"></i>Riwayat Transaksi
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

    <!-- CONTENT -->
    <main class="app-content">

      <div class="row g-3 align-items-start">

        <!-- KATALOG PRODUK -->
        <section class="col-lg-7 col-xl-8" aria-labelledby="catalogHeading">

          <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 mb-3">
            <div>
              <h4 id="catalogHeading" class="fw-bold mb-1">Katalog Produk</h4>
              <p class="text-secondary small mb-0">
                Klik tombol tambah untuk memasukkan barang ke keranjang belanja.
              </p>
            </div>

            <a href="riwayat.php" class="btn btn-outline-sage btn-sm">
              <i class="bi bi-clock-history me-1"></i>Riwayat Hari Ini
            </a>
          </div>

          <div class="card sage-card mb-3">
            <div class="card-body py-3">

              <div class="input-group mb-3">
                <span class="input-group-text">
                  <i class="bi bi-search"></i>
                </span>
                <input type="search" class="form-control" id="posSearchInput"
                       placeholder="Cari nama produk, kode SKU, atau kategori..."
                       aria-label="Cari produk">
              </div>

              <div class="d-flex flex-wrap gap-2" id="posCategoryPills"
                   role="group" aria-label="Filter kategori produk"></div>

            </div>
          </div>

          <div class="row g-3" id="posProductGrid"></div>

        </section>

        <!-- KERANJANG DAN PEMBAYARAN -->
        <section class="col-lg-5 col-xl-4" aria-labelledby="cartHeading">

          <div class="card sage-card pos-cart-sticky">

            <div class="card-header d-flex justify-content-between align-items-center">
              <div class="d-flex align-items-center gap-2">
                <h2 id="cartHeading" class="h6 fw-bold mb-0">
                  <i class="bi bi-cart3 me-1 text-sage"></i>Keranjang
                </h2>
                <span class="badge badge-sage" id="posCartCountBadge">8 item</span>
              </div>

              <button type="button" class="btn btn-sm btn-outline-danger py-1 px-2" id="btnClearCart">
                <i class="bi bi-trash me-1"></i>Kosongkan
              </button>
            </div>

            <div class="card-body">
              <form id="posCheckoutForm">

                <!-- PEMBELI -->
                <div class="mb-3">
                  <label for="posPembeli" class="form-label">Pembeli / Anggota</label>
                  <select class="form-select form-select-sm" id="posPembeli"></select>

                  <div class="form-check mt-2">
                    <input class="form-check-input" type="checkbox" id="posMemberDiscount">
                    <label class="form-check-label small text-secondary" for="posMemberDiscount">
                      Terapkan diskon anggota koperasi (5%)
                    </label>
                  </div>
                </div>

                <!-- DETAIL KERANJANG -->
                <div class="table-responsive border rounded mb-3" style="max-height:260px;">
                  <table class="table table-sage table-sm mb-0">
                    <thead>
                      <tr>
                        <th>Produk</th>
                        <th class="text-center">Qty</th>
                        <th class="text-end">Subtotal</th>
                        <th></th>
                      </tr>
                    </thead>
                    <tbody id="posCartBody"></tbody>
                  </table>
                </div>

                <!-- RINGKASAN PEMBAYARAN -->
                <div class="pos-summary-box mb-3">
                  <div class="d-flex justify-content-between small mb-1">
                    <span class="text-secondary">Subtotal</span>
                    <span class="fw-semibold" id="posSubtotal">Rp 38.500</span>
                  </div>

                  <div class="d-flex justify-content-between small mb-1">
                    <span class="text-secondary">Diskon Anggota</span>
                    <span class="text-success fw-semibold" id="posDiskon">Rp 0</span>
                  </div>

                  <div class="d-flex justify-content-between align-items-center pos-total-row">
                    <span class="fw-bold">Total Pembayaran</span>
                    <span class="fw-bold fs-5 text-sage" id="posTotal">Rp 38.500</span>
                  </div>
                </div>

                <!-- METODE PEMBAYARAN -->
                <div class="mb-3">
                  <label for="posMetode" class="form-label">Metode Pembayaran</label>
                  <select class="form-select form-select-sm" id="posMetode">
                    <option value="tunai" selected>Tunai</option>
                    <option value="non-tunai">Non-tunai</option>
                  </select>
                </div>

                <!-- PEMBAYARAN TUNAI -->
                <div id="posCashSection">

                  <div class="mb-2">
                    <label for="posUangDibayar" class="form-label">Uang Dibayar (Rp)</label>
                    <input type="number" class="form-control fw-bold"
                           id="posUangDibayar" value="50000" min="0" step="500">
                  </div>

                  <div class="d-flex flex-wrap gap-1 mb-3">
                    <button type="button" class="btn btn-sm btn-sage-soft flex-fill" data-quick-cash="exact">
                      Uang Pas
                    </button>
                    <button type="button" class="btn btn-sm btn-light border flex-fill" data-quick-cash="20000">
                      20rb
                    </button>
                    <button type="button" class="btn btn-sm btn-light border flex-fill" data-quick-cash="50000">
                      50rb
                    </button>
                    <button type="button" class="btn btn-sm btn-light border flex-fill" data-quick-cash="100000">
                      100rb
                    </button>
                  </div>

                  <div class="d-flex justify-content-between align-items-center p-2 px-3 rounded bg-sage-subtle mb-3">
                    <div>
                      <span class="small fw-semibold d-block">Kembalian</span>
                      <small class="text-secondary" id="posChangeHint" style="font-size:0.74rem;">
                        Kembalian dihitung otomatis.
                      </small>
                    </div>
                    <span class="fw-bold text-sage fs-5" id="posKembalian">Rp 11.500</span>
                  </div>

                </div>

                <!-- PEMBAYARAN NON-TUNAI -->
                <div id="posNonCashSection" class="d-none mb-3">

                  <label for="posProofInput" class="form-label">
                    Upload Bukti Transfer <span class="text-danger">*</span>
                  </label>

                  <div class="pos-upload-box" id="posUploadBox">

                    <div id="posUploadPlaceholder" class="text-center">
                      <i class="bi bi-cloud-arrow-up fs-3 text-sage d-block mb-1"></i>

                      <p class="small fw-semibold mb-1">Unggah gambar bukti transfer</p>
                      <p class="text-secondary mb-2" style="font-size:0.75rem;">
                        Format: JPG, JPEG, atau PNG (maks. 5 MB)
                      </p>

                      <input type="file" class="form-control form-control-sm"
                             id="posProofInput"
                             accept=".jpg,.jpeg,.png,image/jpeg,image/png"
                             aria-describedby="posProofHelp posProofFeedback">

                      <div id="posProofHelp" class="form-text text-start mt-2 mb-0" style="font-size:0.73rem;">
                        Wajib diunggah sebelum transaksi non-tunai dapat diselesaikan.
                      </div>
                    </div>

                    <div id="posUploadPreview" class="pos-upload-preview d-none">
                      <img id="posProofImage" src="" alt="Preview bukti pembayaran"
                           class="pos-upload-preview__img mb-2">

                      <div class="d-flex justify-content-between align-items-center gap-2 mb-2">
                        <span id="posProofFileName" class="small fw-semibold text-truncate" title="">-</span>
                        <span id="posProofFileSize" class="badge badge-sage flex-shrink-0">-</span>
                      </div>

                      <div class="d-flex gap-2">
                        <button type="button" class="btn btn-sm btn-sage-soft flex-fill" id="btnReplaceProof">
                          <i class="bi bi-arrow-repeat me-1"></i>Ganti Gambar
                        </button>

                        <button type="button" class="btn btn-sm btn-outline-danger flex-fill" id="btnRemoveProof">
                          <i class="bi bi-trash me-1"></i>Hapus
                        </button>
                      </div>
                    </div>

                  </div>

                  <div id="posProofFeedback" class="invalid-feedback d-none small mt-1">
                    Bukti transfer (JPG, JPEG, atau PNG) wajib diunggah sebelum memproses transaksi non-tunai.
                  </div>

                </div>

                <button type="submit" class="btn btn-sage w-100 py-2">
                  <i class="bi bi-check2-circle me-2"></i>Proses Transaksi
                </button>

              </form>
            </div>
          </div>

        </section>
      </div>

      <!-- INFORMASI PREVIEW -->
      <div class="alert alert-info mt-3 mb-0 small">
        <i class="bi bi-info-circle-fill me-1"></i>
        <strong>Mode Preview Frontend:</strong>
        Seluruh perhitungan keranjang dan kembalian berjalan di browser.
        Proses transaksi menampilkan pratinjau struk tanpa menyimpan ke database.
      </div>

    </main>

    <!-- FOOTER -->
    <footer class="app-footer d-flex flex-column flex-sm-row justify-content-between gap-2">
      <span>Koperasi Sekolah Mandiri — SMA Negeri 1 Harapan</span>
      <span>Panel Kasir Point of Sale (Frontend Preview)</span>
    </footer>

  </div>
</div>

<!-- MODAL STRUK HASIL TRANSAKSI -->
<div class="modal fade" id="posReceiptModal" tabindex="-1" aria-labelledby="posReceiptModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title fw-bold" id="posReceiptModalLabel">
          <i class="bi bi-receipt-cutoff me-2 text-sage"></i>Struk Penjualan
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>

      <div class="modal-body" id="posReceiptModalBody"></div>

      <div class="modal-footer no-print">
        <button type="button" class="btn btn-outline-sage btn-sm" id="btnPrintPosReceipt">
          <i class="bi bi-printer me-1"></i>Cetak
        </button>

        <button type="button" class="btn btn-sage btn-sm" id="btnNewTransactionAfterReceipt">
          <i class="bi bi-plus-circle me-1"></i>Transaksi Baru
        </button>
      </div>

    </div>
  </div>
</div>

<!-- JAVASCRIPT -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="../../../assets/js/data.js"></script>
<script src="../../../assets/js/app.js"></script>
<script src="../../../assets/js/kasir-pos.js"></script>

</body>
</html>
