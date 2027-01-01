<?php
require_once '../../../includes/auth_check.php';
require_once __DIR__ . '/../../../config/database.php';

require_role('kasir');
$idKasir = $_SESSION['user_id'];

$queryStatistik = "SELECT
                    COUNT(*) AS total_transaksi,
                    COALESCE(SUM(CASE
                        WHEN status = 'selesai' THEN total_bayar
                        ELSE 0
                    END), 0) AS total_penjualan,
                    COALESCE(SUM(CASE
                        WHEN status = 'selesai'
                        AND metode_pembayaran = 'tunai'
                        THEN total_bayar
                        ELSE 0
                    END), 0) AS total_tunai,
                    COALESCE(SUM(CASE
                        WHEN status = 'selesai'
                        AND metode_pembayaran = 'non_tunai'
                        THEN total_bayar
                        ELSE 0
                    END), 0) AS total_non_tunai
                  FROM transaksi
                  WHERE id_kasir = ?
                  AND DATE(tanggal_transaksi) = CURDATE()";

$stmt = $pdo->prepare($queryStatistik);
$stmt->execute([$idKasir]);
$statistik = $stmt->fetch(PDO::FETCH_ASSOC);

$queryTerbaru = "SELECT
                    t.no_invoice,
                    t.total_bayar,
                    t.metode_pembayaran,
                    t.tanggal_transaksi,
                    t.status,
                    a.nama_anggota
                 FROM transaksi t
                 LEFT JOIN anggota a ON t.id_anggota = a.id_anggota
                 WHERE t.id_kasir = ?
                 ORDER BY t.tanggal_transaksi DESC
                 LIMIT 5";

$stmt = $pdo->prepare($queryTerbaru);
$stmt->execute([$idKasir]);
$transaksiTerbaru = $stmt->fetchAll(PDO::FETCH_ASSOC);

$queryPerJam = "SELECT
                    HOUR(tanggal_transaksi) AS jam,
                    COUNT(*) AS total
                FROM transaksi
                WHERE id_kasir = ?
                AND status = 'selesai'
                AND DATE(tanggal_transaksi) = CURDATE()
                GROUP BY HOUR(tanggal_transaksi)
                ORDER BY jam ASC";

$stmt = $pdo->prepare($queryPerJam);
$stmt->execute([$idKasir]);
$transaksiPerJam = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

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

    <?php include '../../../includes/kasir-sidebar.php'; ?>

    <!-- Main Content -->
    <div class="app-main">

      <?php include '../../../includes/kasir-header.php'; ?>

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
                  <p class="stat-card__value" id="kasirTodayCount"><?= (int) $statistik['total_transaksi'] ?></p>
                  <p class="stat-card__meta mb-0">Seluruh transaksi hari ini</p>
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
                  <p class="stat-card__value" id="kasirTodaySales"><?= 'Rp ' . number_format((float) $statistik['total_penjualan'], 0, ',', '.') ?></p>

                  <p class="stat-card__meta mb-0" id="kasirPaymentSplit">
                    Tunai: Rp <?= number_format((float) $statistik['total_tunai'], 0, ',', '.') ?>
                    |
                    Non-tunai: Rp <?= number_format((float) $statistik['total_non_tunai'], 0, ',', '.') ?>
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
                    </tr>
                  </thead>

                  <tbody id="kasirRecentTrxBody">
                        <?php if (empty($transaksiTerbaru)): ?>
                            <tr>
                                <td colspan="6" class="text-center py-4">
                                    Belum ada transaksi.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($transaksiTerbaru as $trx): ?>
                                <tr>
                                    <td><?= htmlspecialchars($trx['no_invoice']) ?></td>
                                    <td>
                                        <?= date('H:i', strtotime($trx['tanggal_transaksi'])) ?>
                                    </td>
                                    <td>
                                        <?= htmlspecialchars($trx['nama_anggota'] ?? 'Pembeli Umum') ?>
                                    </td>
                                    <td>
                                        <?= htmlspecialchars($trx['metode_pembayaran'] === 'non_tunai' ? 'Non-tunai' : 'Tunai') ?>
                                    </td>
                                    <td>
                                        Rp <?= number_format((float) $trx['total_bayar'], 0, ',', '.') ?>
                                    </td>
                                    <td>
                                        <span class="badge <?= $trx['status'] === 'selesai' ? 'bg-success' : 'bg-danger' ?>">
                                            <?= htmlspecialchars(ucfirst($trx['status'])) ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                  </tbody>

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


      <?php
      $footerRole = 'Kasir Point of Sale (Frontend Preview)';
      include '../../../includes/footer.php';
      ?>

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
  <script src="../../../assets/js/app.js"></script>
  <script>
      window.KasirDashboardData = {
          transactionsPerHour: <?= json_encode(
              $transaksiPerJam,
              JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT
          ) ?>
      };
  </script>
  <script src="../../../assets/js/kasir-dashboard.js"></script>

</body>

</html>