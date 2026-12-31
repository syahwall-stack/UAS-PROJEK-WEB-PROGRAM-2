<?php
require_once '../../includes/auth_check.php';
require_role('admin');
require_once '../../config/database.php';

/*
|--------------------------------------------------------------------------
| Periode grafik
|--------------------------------------------------------------------------
| 6  = 6 bulan terakhir
| 30 = 30 hari terakhir (ditampilkan dalam 4 kelompok pekan)
| 7  = 7 hari terakhir
*/
$periode = isset($_GET['periode']) ? (int) $_GET['periode'] : 6;
if (!in_array($periode, [6, 30, 7], true)) {
    $periode = 6;
}

$today = new DateTimeImmutable('today');
$tomorrow = $today->modify('+1 day');
$startSixMonths = $today->modify('first day of this month')->modify('-5 months');

function dashboardFetchValue(PDO $pdo, string $sql, array $params = [])
{
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchColumn();
}

$totalproduk = (int) dashboardFetchValue($pdo, "SELECT COUNT(*) FROM produk");
$totalkategori = (int) dashboardFetchValue($pdo, "SELECT COUNT(*) FROM kategori");
$totalanggota = (int) dashboardFetchValue($pdo, "SELECT COUNT(*) FROM anggota");
$totalanggotaaktif = (int) dashboardFetchValue($pdo, "SELECT COUNT(*) FROM anggota WHERE status_aktif = 1");
$totaltransaksi = (int) dashboardFetchValue($pdo, "SELECT COUNT(*) FROM transaksi");
$totaltransaksihariini = (int) dashboardFetchValue(
    $pdo,
    "SELECT COUNT(*) FROM transaksi WHERE status = 'selesai' AND tanggal_transaksi >= ? AND tanggal_transaksi < ?",
    [$today->format('Y-m-d 00:00:00'), $tomorrow->format('Y-m-d 00:00:00')]
);

/* Ambil transaksi selesai dari 6 bulan kalender terakhir untuk bahan grafik. */
$stmtRevenue = $pdo->prepare("
    SELECT tanggal_transaksi, total_bayar
    FROM transaksi
    WHERE status = 'selesai'
      AND tanggal_transaksi >= ?
      AND tanggal_transaksi < ?
    ORDER BY tanggal_transaksi ASC
");
$stmtRevenue->execute([
    $startSixMonths->format('Y-m-d 00:00:00'),
    $tomorrow->format('Y-m-d 00:00:00')
]);
$revenueRows = $stmtRevenue->fetchAll(PDO::FETCH_ASSOC);

$chartSeries = [
    '6' => [
        'title' => 'Pendapatan 6 Bulan Terakhir',
        'subtitle' => $startSixMonths->format('F Y') . ' — ' . $today->format('F Y'),
        'labels' => [],
        'values' => array_fill(0, 6, 0)
    ],
    '30' => [
        'title' => 'Pendapatan 30 Hari Terakhir',
        'subtitle' => $today->modify('-29 days')->format('d M Y') . ' — ' . $today->format('d M Y'),
        'labels' => ['Pekan 1', 'Pekan 2', 'Pekan 3', 'Pekan 4'],
        'values' => [0, 0, 0, 0]
    ],
    '7' => [
        'title' => 'Pendapatan 7 Hari Terakhir',
        'subtitle' => $today->modify('-6 days')->format('d M Y') . ' — ' . $today->format('d M Y'),
        'labels' => [],
        'values' => array_fill(0, 7, 0)
    ]
];

$monthLabels = [];
$monthKeys = [];
for ($i = 0; $i < 6; $i++) {
    $month = $startSixMonths->modify("+{$i} months");
    $monthKeys[] = $month->format('Y-m');
    $monthLabels[] = $month->format('M Y');
}
$chartSeries['6']['labels'] = $monthLabels;

$dailyKeys = [];
$dailyLabels = [];
for ($i = 6; $i >= 0; $i--) {
    $day = $today->modify("-{$i} days");
    $dailyKeys[] = $day->format('Y-m-d');
    $dailyLabels[] = $day->format('d M');
}
$chartSeries['7']['labels'] = $dailyLabels;

foreach ($revenueRows as $row) {
    $date = new DateTimeImmutable($row['tanggal_transaksi']);
    $amount = (float) $row['total_bayar'];
    $dateKey = $date->format('Y-m-d');
    $monthKey = $date->format('Y-m');

    $monthIndex = array_search($monthKey, $monthKeys, true);
    if ($monthIndex !== false) {
        $chartSeries['6']['values'][$monthIndex] += $amount;
    }

    $dayIndex = array_search($dateKey, $dailyKeys, true);
    if ($dayIndex !== false) {
        $chartSeries['7']['values'][$dayIndex] += $amount;
    }

    $daysAgo = (int) $today->diff($date->setTime(0, 0))->format('%r%a');
    if ($daysAgo <= 0 && $daysAgo >= -29) {
        $daysAgo = abs($daysAgo);
        $weekIndex = min(3, (int) floor($daysAgo / 7));
        $chartSeries['30']['values'][$weekIndex] += $amount;
    }
}

/* Total pendapatan pada kartu mengikuti periode yang dipilih. */
$totalpendapatan = array_sum($chartSeries[(string) $periode]['values']);

/* Produk dengan stok 5 atau kurang dianggap stok menipis (skema DB belum memiliki kolom stok_minimum). */
$stmtLowStock = $pdo->query("
    SELECT id_produk, kode_produk, nama_produk, satuan, stok
    FROM produk
    WHERE stok <= 5
    ORDER BY stok ASC, nama_produk ASC
");
$lowStockProducts = $stmtLowStock->fetchAll(PDO::FETCH_ASSOC);

/* Lima transaksi terbaru. */
$stmtRecent = $pdo->query("
    SELECT
        t.id_transaksi,
        t.no_invoice,
        t.tanggal_transaksi,
        t.total_bayar,
        t.metode_pembayaran,
        t.status,
        t.uang_dibayar,
        t.kembalian,
        COALESCE(a.nama_anggota, 'Umum') AS nama_pembeli,
        COALESCE(u.nama_lengkap, '-') AS nama_kasir
    FROM transaksi t
    LEFT JOIN anggota a ON a.id_anggota = t.id_anggota
    LEFT JOIN users u ON u.id = t.id_kasir
    ORDER BY t.tanggal_transaksi DESC, t.id_transaksi DESC
    LIMIT 5
");
$recentTransactions = $stmtRecent->fetchAll(PDO::FETCH_ASSOC);

/* Ambil rincian barang untuk modal detail kelima transaksi tersebut. */
$transactionDetails = [];
$recentIds = array_column($recentTransactions, 'id_transaksi');
if ($recentIds) {
    $placeholders = implode(',', array_fill(0, count($recentIds), '?'));
    $stmtDetails = $pdo->prepare("
        SELECT
            dt.id_transaksi,
            p.nama_produk,
            dt.harga_satuan,
            dt.qty,
            dt.subtotal
        FROM detail_transaksi dt
        INNER JOIN produk p ON p.id_produk = dt.id_produk
        WHERE dt.id_transaksi IN ($placeholders)
        ORDER BY dt.id_detail ASC
    ");
    $stmtDetails->execute($recentIds);

    foreach ($stmtDetails->fetchAll(PDO::FETCH_ASSOC) as $detail) {
        $transactionDetails[$detail['id_transaksi']][] = [
            'nama' => $detail['nama_produk'],
            'harga' => (float) $detail['harga_satuan'],
            'qty' => (int) $detail['qty'],
            'subtotal' => (float) $detail['subtotal']
        ];
    }
}

$periodeLabel = [
    6 => '6 Bulan Terakhir',
    30 => '4 Pekan Terakhir',
    7 => '7 Hari Terakhir'
][$periode];
$chartSubtitle = $chartSeries[(string) $periode]['title'] . ' (' . $chartSeries[(string) $periode]['subtitle'] . ')';

$dashboardData = [
    'periode' => $periode,
    'kpi' => [
        'totalProduk' => $totalproduk,
        'totalKategori' => $totalkategori,
        'totalAnggota' => $totalanggota,
        'anggotaAktif' => $totalanggotaaktif,
        'totalTransaksi' => $totaltransaksi,
        'transaksiHariIni' => $totaltransaksihariini,
        'totalPendapatan' => $totalpendapatan
    ],
    'chartSeries' => $chartSeries,
    'lowStockProducts' => array_map(static function ($product) {
        return [
            'kode' => $product['kode_produk'],
            'nama' => $product['nama_produk'],
            'satuan' => $product['satuan'],
            'stok' => (int) $product['stok']
        ];
    }, $lowStockProducts),
    'recentTransactions' => array_map(static function ($trx) use ($transactionDetails) {
        return [
            'id' => (int) $trx['id_transaksi'],
            'kode' => $trx['no_invoice'],
            'tanggal' => $trx['tanggal_transaksi'],
            'pembeli' => $trx['nama_pembeli'],
            'kasir' => $trx['nama_kasir'],
            'metode' => $trx['metode_pembayaran'] === 'tunai' ? 'Tunai' : 'Non-tunai',
            'total' => (float) $trx['total_bayar'],
            'status' => $trx['status'] === 'selesai' ? 'Selesai' : 'Dibatalkan',
            'bayar' => (float) $trx['uang_dibayar'],
            'kembalian' => (float) $trx['kembalian'],
            'items' => $transactionDetails[$trx['id_transaksi']] ?? []
        ];
    }, $recentTransactions)
];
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
                <p class="stat-card__value" id="kpiTotalProduk"><?= $totalproduk ?></p>
                <p class="stat-card__meta mb-0">Dalam <?= $totalkategori ?> kategori</p>
                </div>
                <span class="stat-card__icon"><i class="bi bi-box-seam"></i></span>
            </div>
            <a href="../master/manajement_produk/index.php" class="stat-card__link">Kelola produk <i class="bi bi-arrow-right"></i></a>
            </article>
        </div>

        <div class="col-sm-6 col-xl-3">
            <article class="stat-card">
            <div class="d-flex justify-content-between align-items-start gap-2">
                <div>
                <p class="stat-card__label">Total Anggota</p>
                <p class="stat-card__value" id="kpiTotalAnggota"> <?= $totalanggota ?> </p>
                <p class="stat-card__meta mb-0" id="kpiAnggotaMeta">Dengan total  <?= $totalanggotaaktif ?> anggota aktif</p>
                </div>
                <span class="stat-card__icon"><i class="bi bi-people"></i></span>
            </div>
            <a href="../master/manajement_anggota/index.php" class="stat-card__link">Data anggota <i class="bi bi-arrow-right"></i></a>
            </article>
        </div>

        <div class="col-sm-6 col-xl-3">
            <article class="stat-card">
            <div class="d-flex justify-content-between align-items-start gap-2">
                <div>
                <p class="stat-card__label">Total Transaksi</p>
                <p class="stat-card__value" id="kpiTotalTransaksi"><?= $totaltransaksi ?></p>
                <p class="stat-card__meta mb-0" id="kpiTransaksiMeta"> <?= $totaltransaksihariini?> selesai hari ini</p>
                </div>
                <span class="stat-card__icon"><i class="bi bi-receipt-cutoff"></i></span>
            </div>
            <a href="../transaksi/index.php" class="stat-card__link">Riwayat transaksi <i class="bi bi-arrow-right"></i></a>
            </article>
        </div>

        <div class="col-sm-6 col-xl-3">
            <article class="stat-card stat-card--accent">
            <div class="d-flex justify-content-between align-items-start gap-2">
                <div>
                <p class="stat-card__label">Total Pendapatan</p>
                <p class="stat-card__value" id="kpiTotalPendapatan">Rp <?= number_format($totalpendapatan, 0, ',', '.') ?></p>
                <p class="stat-card__meta mb-0">Akumulasi <?= htmlspecialchars($periodeLabel, ENT_QUOTES, 'UTF-8') ?></p>
                </div>
            </div>
                <div class="d-flex justify-content-between align-items-start gap-2">
                    <span class="stat-card__icon"><i class="bi bi-wallet2"></i></span>
                    <a href="#chartSection" class="stat-card__link">Tinjau grafik <i class="bi bi-arrow-down"></i></a>
                </div>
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
                <small class="text-sage-muted w" id="chartSubtitle"><?= htmlspecialchars($chartSubtitle, ENT_QUOTES, 'UTF-8') ?></small>
                </div>

                <div>
                <label for="chartPeriodSelect" class="visually-hidden" >Pilih periode grafik</label>
                <select id="chartPeriodSelect" class="form-select form-select-sm">
                    <option value="6" <?= $periode === 6 ? 'selected' : '' ?>>6 Bulan Terakhir</option>
                    <option value="30" <?= $periode === 30 ? 'selected' : '' ?>>4 Pekan Terakhir</option>
                    <option value="7" <?= $periode === 7 ? 'selected' : '' ?>>7 Hari Terakhir</option>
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
                <span class="badge badge-soft-warning" id="lowStockCountBadge"><?= count($lowStockProducts) ?> Produk</span>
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
<script>
window.dashboardData = <?= json_encode(
    $dashboardData,
    JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT
) ?>;
</script>
<script src="../../assets/js/app.js"></script>
<script src="../../assets/js/admin-dashboard.js"></script>
</body>

</html>