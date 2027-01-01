<?php
require_once __DIR__ . '/auth_check.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/kasir-profile.php';

$projectRoot = str_replace('\\', '/', realpath(__DIR__ . '/..'));
$documentRoot = str_replace('\\', '/', realpath($_SERVER['DOCUMENT_ROOT']));

$kasirBaseUrl = rtrim(str_replace($documentRoot, '', $projectRoot), '/');

$kasirDashboardUrl = $kasirBaseUrl . '/modules/kasir/dashboard/index.php';
$kasirTransaksiUrl = $kasirBaseUrl . '/modules/kasir/transaksi/index.php';
$kasirRiwayatUrl = $kasirBaseUrl . '/modules/kasir/transaksi/riwayat.php';
$kasirLogoutUrl = $kasirBaseUrl . '/logout.php';
$kasirLogoUrl = $kasirBaseUrl . '/assets/images/logo-koperasi.svg';

// Mengambil alamat halaman yang sedang dibuka
$kasirCurrentPath = str_replace('\\', '/', $_SERVER['PHP_SELF']);

// Menentukan menu yang sedang aktif
$isKasirDashboard = strpos($kasirCurrentPath, '/modules/kasir/dashboard/') !== false;

$isKasirTransaksi = strpos($kasirCurrentPath, '/modules/kasir/transaksi/index.php') !== false;

$isKasirRiwayat = strpos($kasirCurrentPath, '/modules/kasir/transaksi/riwayat.php') !== false;
?>

<!-- Desktop Sidebar (Kasir) -->
<aside class="app-sidebar" aria-label="Navigasi utama Kasir">

  <a href="<?= htmlspecialchars($kasirDashboardUrl); ?>" class="app-sidebar__brand">
    <img src="<?= htmlspecialchars($kasirLogoUrl); ?>" alt="Logo" class="app-sidebar__logo">

    <div class="sidebar-text">
      <div class="app-sidebar__title">Koperasi Mandiri</div>
      <div class="app-sidebar__subtitle">Kasir &mdash; POS</div>
    </div>
  </a>

  <nav class="app-sidebar__nav">
    <p class="sidebar-section-label">Menu Kasir</p>

    <a href="<?= htmlspecialchars($kasirDashboardUrl); ?>" class="sidebar-link <?= $isKasirDashboard ? 'active' : '' ?>" aria-current="<?= $isKasirDashboard ? 'page' : 'false' ?>" title="Dashboard Kasir">
      <i class="bi bi-shop"></i>
      <span class="sidebar-text">Dashboard Kasir</span>
    </a>

    <a href="<?= htmlspecialchars($kasirTransaksiUrl); ?>" class="sidebar-link <?= $isKasirTransaksi ? 'active' : '' ?>" title="Transaksi Penjualan">
      <i class="bi bi-cart-plus"></i>
      <span class="sidebar-text">Transaksi Penjualan</span>
    </a>

    <a href="<?= htmlspecialchars($kasirRiwayatUrl); ?>" class="sidebar-link <?= $isKasirRiwayat ? 'active' : '' ?>" title="Riwayat Transaksi">
      <i class="bi bi-clock-history"></i>
      <span class="sidebar-text">Riwayat Transaksi</span>
    </a>
  </nav>

  <div class="app-sidebar__footer">
    <div class="sidebar-user-card">
      <span class="avatar-circle"><?= htmlspecialchars($inisialKasir); ?></span>

      <div class="sidebar-user-info min-w-0">
        <strong class="d-block small text-truncate"><?= htmlspecialchars($namaKasir); ?></strong>
        <small class="text-sage-muted">Kasir</small>
      </div>
    </div>

    <a href="<?= htmlspecialchars($kasirLogoutUrl); ?>" class="btn btn-outline-sage btn-sm w-100 sidebar-logout-btn" title="Logout">
      <i class="bi bi-box-arrow-left"></i>
      <span class="sidebar-text ms-2">Logout</span>
    </a>
  </div>
</aside>

<!-- Mobile Offcanvas -->
<div class="offcanvas offcanvas-start" tabindex="-1" id="mobileSidebar" aria-labelledby="mobileSidebarLabel">

  <div class="offcanvas-header border-bottom">
    <div class="d-flex align-items-center gap-2">
      <img src="<?= htmlspecialchars($kasirLogoUrl); ?>" alt="Logo" width="34" height="34">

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
      <a href="<?= htmlspecialchars($kasirDashboardUrl); ?>" class="sidebar-link <?= $isKasirDashboard ? 'active' : '' ?>">
        <i class="bi bi-shop"></i>
        <span>Dashboard Kasir</span>
      </a>

      <a href="<?= htmlspecialchars($kasirTransaksiUrl); ?>" class="sidebar-link <?= $isKasirTransaksi ? 'active' : '' ?>">
        <i class="bi bi-cart-plus"></i>
        <span>Transaksi Penjualan</span>
      </a>

      <a href="<?= htmlspecialchars($kasirRiwayatUrl); ?>" class="sidebar-link <?= $isKasirRiwayat ? 'active' : '' ?>">
        <i class="bi bi-clock-history"></i>
        <span>Riwayat Transaksi</span>
      </a>
    </nav>

    <a href="<?= htmlspecialchars($kasirLogoutUrl); ?>" class="btn btn-outline-sage btn-sm w-100">
      <i class="bi bi-box-arrow-left me-2"></i>
      Logout
    </a>
  </div>
</div>