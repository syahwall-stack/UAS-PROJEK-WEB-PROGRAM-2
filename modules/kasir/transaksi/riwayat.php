<?php
require_once '../../../includes/auth_check.php';
require_once __DIR__ . '/../../../config/database.php';

require_role('kasir');

$idKasir = $_SESSION['user_id'];

$query = "SELECT
            t.id_transaksi,
            t.no_invoice,
            t.id_anggota,
            t.subtotal,
            t.diskon,
            t.total_bayar,
            t.metode_pembayaran,
            t.uang_dibayar,
            t.kembalian,
            t.bukti_pembayaran,
            t.status,
            t.tanggal_transaksi,
            a.nama_anggota
          FROM transaksi t
          LEFT JOIN anggota a ON t.id_anggota = a.id_anggota
          WHERE t.id_kasir = ?
          ORDER BY t.tanggal_transaksi DESC";

$stmt = $pdo->prepare($query);
$stmt->execute([$idKasir]);
$transaksi = $stmt->fetchAll(PDO::FETCH_ASSOC);

$queryDetail = "SELECT
                    dt.id_transaksi,
                    p.nama_produk,
                    dt.qty,
                    dt.harga_satuan,
                    dt.subtotal
                FROM detail_transaksi dt
                JOIN produk p ON dt.id_produk = p.id_produk
                JOIN transaksi t ON dt.id_transaksi = t.id_transaksi
                WHERE t.id_kasir = ?
                ORDER BY dt.id_detail ASC";

$stmtDetail = $pdo->prepare($queryDetail);
$stmtDetail->execute([$idKasir]);
$detailTransaksi = $stmtDetail->fetchAll(PDO::FETCH_ASSOC);

$detailByTransaksi = [];

foreach ($detailTransaksi as $detail) {
    $detailByTransaksi[$detail['id_transaksi']][] = [
        'nama' => $detail['nama_produk'],
        'qty' => (int) $detail['qty'],
        'harga' => (float) $detail['harga_satuan'],
        'subtotal' => (float) $detail['subtotal']
    ];
}

foreach ($transaksi as &$trx) {
    $trx['items'] = $detailByTransaksi[$trx['id_transaksi']] ?? [];
    $trx['pembeli'] = $trx['nama_anggota'] ?? 'Pembeli Umum';
    $trx['kode'] = $trx['no_invoice'];
    $trx['tanggal'] = date('Y-m-d', strtotime($trx['tanggal_transaksi']));
    $trx['waktu'] = date('H:i:s', strtotime($trx['tanggal_transaksi']));
    $trx['metode'] = $trx['metode_pembayaran'] === 'non_tunai' ? 'Non-tunai' : 'Tunai';
    $trx['buktiPembayaran'] = $trx['bukti_pembayaran'];
    $trx['total'] = (float) $trx['total_bayar'];
    $trx['bayar'] = (float) $trx['uang_dibayar'];
    $trx['status'] = $trx['status'] === 'selesai' ? 'Selesai' : 'Dibatalkan';
    $trx['kasir'] = $_SESSION['nama_lengkap'] ?? 'Kasir';
}
unset($trx);
?>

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

    <!-- SIDEBAR -->
    <?php include '../../../includes/kasir-sidebar.php'; ?>

    <!-- MAIN -->
    <div class="app-main">

      <!-- TOPBAR -->
      <?php include '../../../includes/kasir-header.php'; ?>

      <!-- CONTENT -->
      <main class="app-content">

        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
          <div>
            <h4 class="fw-bold mb-1">Riwayat Transaksi</h4>
            <p class="text-secondary mb-0" id="kasirHistorySummary">
              Catatan transaksi shift pagi Siti Rahmawati.
            </p>
          </div>

          <a href="index.php" class="btn btn-sage">
            <i class="bi bi-plus-lg me-2"></i>Transaksi Baru
          </a>
        </div>

        <!-- RIWAYAT TRANSAKSI -->
        <div class="card sage-card">

          <div class="card-header">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2">
              <div>
                <h5 class="fw-bold mb-1">Daftar Transaksi Penjualan</h5>
                <p class="text-secondary small mb-0">
                  Lihat dan cari transaksi yang telah dilakukan.
                </p>
              </div>
            </div>
          </div>

          <div class="card-body">

            <!-- FILTER -->
            <div class="row g-3 mb-4">

              <div class="col-lg-4 col-md-6">
                <label for="kasirSearchRiwayat" class="form-label">Cari Transaksi</label>
                <div class="input-group">
                  <span class="input-group-text">
                    <i class="bi bi-search"></i>
                  </span>
                  <input type="search" class="form-control"
                    id="kasirSearchRiwayat"
                    placeholder="Cari nomor transaksi atau pembeli...">
                </div>
              </div>

              <div class="col-lg-2 col-md-6">
                <label for="kasirFilterTanggal" class="form-label">Tanggal</label>
                <input type="date" class="form-control" id="kasirFilterTanggal">
              </div>

              <div class="col-lg-2 col-md-6">
                <label for="kasirFilterMetode" class="form-label">Metode Pembayaran</label>
                <select class="form-select" id="kasirFilterMetode">
                  <option value="">Semua Metode</option>
                  <option value="Tunai">Tunai</option>
                  <option value="Non-tunai">Non-tunai</option>
                </select>
              </div>

              <div class="col-lg-2 col-md-6">
                <label for="kasirFilterStatus" class="form-label">Status</label>
                <select class="form-select" id="kasirFilterStatus">
                  <option value="">Semua Status</option>
                  <option value="Selesai">Selesai</option>
                  <option value="Dibatalkan">Dibatalkan</option>
                </select>
              </div>

              <div class="col-lg-2 col-md-6 d-flex align-items-end">
                <button type="button" class="btn btn-outline-sage w-100" id="resetFilterBtn">
                  <i class="bi bi-arrow-counterclockwise me-1"></i>Reset
                </button>
              </div>

            </div>

            <!-- TABLE -->
            <div class="table-responsive">
              <table class="table table-sage align-middle">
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

                <tbody id="kasirRiwayatBody">
                  <tr>
                    <td colspan="8" class="text-center py-4 text-secondary">
                      Memuat data transaksi...
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>

            <!-- PAGINATION -->
            <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center gap-3 mt-3">
              <small class="text-secondary" id="paginationInfo">
                Menampilkan data...
              </small>

              <nav aria-label="Pagination riwayat transaksi kasir">
                <ul class="pagination pagination-sm mb-0" id="paginationList"></ul>
              </nav>
            </div>

          </div>
        </div>

      </main>

      <!-- FOOTER -->
      <footer class="app-footer d-flex flex-column flex-sm-row justify-content-between gap-2">
        <span>Koperasi Sekolah Mandiri — SMA Negeri 1 Harapan</span>
        <span>Panel Kasir Point of Sale (Frontend Preview)</span>
      </footer>

    </div>
  </div>

  <!-- MODAL BUKTI PEMBAYARAN -->
  <div class="modal fade" id="paymentProofModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <div>
            <h5 class="modal-title fw-bold">
              <i class="bi bi-image me-2 text-sage"></i>Bukti Pembayaran
            </h5>
            <small class="text-secondary" id="paymentProofModalSubtitle">-</small>
          </div>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body" id="paymentProofModalBody"></div>
      </div>
    </div>
  </div>

  <!-- MODAL STRUK -->
  <div class="modal fade" id="receiptModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title fw-bold">
            <i class="bi bi-receipt me-2 text-sage"></i>Struk Transaksi
          </h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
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

  <!-- MODAL EDIT STATUS -->
  <div class="modal fade" id="editStatusModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
      <div class="modal-content">
        <form id="editStatusForm" class="needs-validation" novalidate>
          <div class="modal-header">
            <h5 class="modal-title fw-bold">Edit Status</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>

          <div class="modal-body">
            <p class="small text-secondary mb-2">
              Transaksi: <strong id="editTrxKodeLabel">-</strong>
            </p>

            <label for="editTrxStatus" class="form-label">Status Transaksi</label>
            <select class="form-select" id="editTrxStatus" required>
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
  <div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title fw-bold text-danger">Hapus Transaksi</h5>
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

  <!-- JAVASCRIPT -->
   <script>
    window.KasirRiwayatData = {
      transactions: <?= json_encode(
          $transaksi,
          JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT
      ) ?>
    };
  </script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="../../../assets/js/app.js"></script>
  <script src="../../../assets/js/kasir-riwayat.js?v=2"></script>

</body>

</html>