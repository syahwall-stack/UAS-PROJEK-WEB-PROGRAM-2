<?php
require_once '../../../includes/auth_check.php';
require_once __DIR__ . '/../../../config/database.php';
require_once __DIR__ . '/../../../includes/csrf.php';

require_role('kasir');
$csrfToken = generate_csrf_token();

// Ambil identitas kasir yang sedang login
$queryKasir = "SELECT id, nama_lengkap FROM users WHERE id = ?";
$stmtKasir = $pdo->prepare($queryKasir);
$stmtKasir->execute([$_SESSION['user_id']]);
$kasirPOS = $stmtKasir->fetch(PDO::FETCH_ASSOC);

// Ambil produk dari database
$queryProduk = "SELECT
                    p.kode_produk AS sku,
                    p.nama_produk AS nama,
                    k.kode_kategori AS kategoriKode,
                    p.harga_jual AS hargaJual,
                    p.satuan,
                    p.stok,
                    p.status,
                    p.foto_produk
                FROM produk p
                INNER JOIN kategori k ON p.id_kategori = k.id_kategori
                WHERE k.status = 'Aktif'
                AND p.status = 'Aktif'
                ORDER BY p.nama_produk ASC";

$stmtProduk = $pdo->prepare($queryProduk);
$stmtProduk->execute();
$produkPOS = $stmtProduk->fetchAll(PDO::FETCH_ASSOC);

// Ambil kategori aktif dari database
$queryKategori = "SELECT
                    id_kategori,
                    kode_kategori,
                    nama_kategori
                  FROM kategori
                  WHERE status = 'Aktif'
                  ORDER BY nama_kategori ASC";

$stmtKategori = $pdo->prepare($queryKategori);
$stmtKategori->execute();
$kategoriPOS = $stmtKategori->fetchAll(PDO::FETCH_ASSOC);

// Ambil anggota aktif dari database
$queryAnggota = "SELECT
                    id_anggota,
                    no_anggota,
                    nama_anggota
                 FROM anggota
                 WHERE status_aktif = 1
                 ORDER BY nama_anggota ASC";

$stmtAnggota = $pdo->prepare($queryAnggota);
$stmtAnggota->execute();
$anggotaPOS = $stmtAnggota->fetchAll(PDO::FETCH_ASSOC);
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
    <?php include '../../../includes/kasir-sidebar.php'; ?>

    <!-- MAIN -->
    <div class="app-main">

      <!-- TOPBAR -->
      <?php include '../../../includes/kasir-header.php'; ?>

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
   <script>
    window.KoperasiPOSData = {
        products: <?= json_encode($produkPOS, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>,
        categories: <?= json_encode($kategoriPOS, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>,
        members: <?= json_encode($anggotaPOS, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>,
        cashier: <?= json_encode($kasirPOS, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>,
        csrfToken: <?= json_encode($csrfToken, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>
    };
</script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="../../../assets/js/app.js"></script>
  <script src="../../../assets/js/kasir-pos.js"></script>

</body>

</html>