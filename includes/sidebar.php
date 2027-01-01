<?php
require_once __DIR__ . '/admin-profile.php';

// Mengambil lokasi folder utama proyek secara otomatis.
$projectRoot = str_replace('\\', '/', realpath(__DIR__ . '/..'));
$documentRoot = str_replace('\\', '/', realpath($_SERVER['DOCUMENT_ROOT']));

$baseUrl = str_replace($documentRoot, '', $projectRoot);
$baseUrl = rtrim($baseUrl, '/');

// URL navigasi
$dashboardUrl = $baseUrl . '/modules/dashboard/index.php';
$masterUrl = $baseUrl . '/modules/master/index.php';
$anggotaUrl = $baseUrl . '/modules/master/manajement_anggota/index.php';
$kategoriUrl = $baseUrl . '/modules/master/manajement_kategori/index.php';
$produkUrl = $baseUrl . '/modules/master/manajement_produk/index.php';
$userUrl = $baseUrl . '/modules/master/manjement_user/index.php';
$transaksiUrl = $baseUrl . '/modules/transaksi/index.php';
$logoutUrl = $baseUrl . '/logout.php';

$logoUrl = $baseUrl . '/assets/images/logo-koperasi.svg';

// Mengambil nama file dan folder halaman yang sedang dibuka
$currentPage = basename($_SERVER['PHP_SELF']);
$currentPath = str_replace('\\', '/', $_SERVER['PHP_SELF']);

// Menentukan halaman aktif
$isDashboard = $currentPage === 'index.php'
  && strpos($currentPath, '/modules/dashboard/') !== false;

$isMaster = strpos($currentPath, '/modules/master/') !== false;

$isTransaksi = strpos($currentPath, '/modules/transaksi/') !== false;
?>

<!-- Desktop Sidebar (Admin) -->
<aside class="app-sidebar" aria-label="Navigasi utama Admin">
  <a href="<?= $dashboardUrl ?>" class="app-sidebar__brand">
    <img src="<?= $logoUrl ?>" alt="Logo" class="app-sidebar__logo">
    <div class="sidebar-text">
      <div class="app-sidebar__title">Koperasi Mandiri</div>
      <div class="app-sidebar__subtitle">Admin Back Office</div>
    </div>
  </a>

  <nav class="app-sidebar__nav">
    <p class="sidebar-section-label">Utama</p>

    <a href="<?= $dashboardUrl ?>"
      class="sidebar-link <?= $isDashboard ? 'active' : '' ?>"
      title="Dashboard Admin">
      <i class="bi bi-speedometer2"></i>
      <span class="sidebar-text">Dashboard Admin</span>
    </a>

    <p class="sidebar-section-label mt-2">Master Data</p>

    <a class="sidebar-link sidebar-dropdown-toggle <?= $isMaster ? 'active' : '' ?>"
      data-bs-toggle="collapse"
      href="#adminMasterMenu"
      role="button"
      aria-expanded="true"
      aria-controls="adminMasterMenu"
      title="Master Data">
      <i class="bi bi-database"></i>
      <span class="sidebar-text">Master Data</span>
      <i class="bi bi-chevron-down ms-auto small sidebar-caret"></i>
    </a>

    <div class="collapse <?= $isMaster ? 'show' : '' ?> sidebar-collapse-panel" id="adminMasterMenu">
      <a href="<?= $masterUrl ?>" class="sidebar-link sidebar-link--submenu <?= $currentPath === $masterUrl ? 'active' : '' ?>">
        <i class="bi bi-grid"></i><span>Ringkasan Master</span>
      </a>

      <a href="<?= $anggotaUrl ?>" class="sidebar-link sidebar-link--submenu <?= $currentPath === $anggotaUrl ? 'active' : '' ?>">
        <i class="bi bi-people"></i><span>Manajemen Anggota</span>
      </a>

      <a href="<?= $kategoriUrl ?>" class="sidebar-link sidebar-link--submenu <?= $currentPath === $kategoriUrl ? 'active' : '' ?>">
        <i class="bi bi-tags"></i><span>Manajemen Kategori</span>
      </a>

      <a href="<?= $produkUrl ?>" class="sidebar-link sidebar-link--submenu <?= $currentPath === $produkUrl ? 'active' : '' ?>">
        <i class="bi bi-box-seam"></i><span>Manajemen Produk</span>
      </a>

      <a href="<?= $userUrl ?>" class="sidebar-link sidebar-link--submenu <?= $currentPath === $userUrl ? 'active' : '' ?>">
        <i class="bi bi-person-gear"></i><span>Manajemen User</span>
      </a>
    </div>

    <p class="sidebar-section-label mt-2">Operasional</p>

    <a href="<?= $transaksiUrl ?>"
      class="sidebar-link <?= $isTransaksi ? 'active' : '' ?>">
      <i class="bi bi-receipt"></i>
      <span class="sidebar-text">Riwayat Transaksi</span>
    </a>
  </nav>

  <div class="app-sidebar__footer">
    <div class="sidebar-user-card">
      <span class="avatar-circle"><?= htmlspecialchars($inisialAdmin); ?></span>
      <div class="sidebar-user-info min-w-0">
          <strong class="d-block small text-truncate"><?= htmlspecialchars($namaAdmin); ?></strong>
          <small class="text-sage-muted">Admin Koperasi</small>
      </div>
    </div>

    <a href="<?= $logoutUrl ?>" class="btn btn-outline-sage btn-sm w-100 sidebar-logout-btn">
      <i class="bi bi-box-arrow-left"></i>
      <span class="sidebar-text ms-2">Logout</span>
    </a>
  </div>
</aside>

<!-- Mobile Sidebar -->
<div class="offcanvas offcanvas-start"
  tabindex="-1"
  id="mobileSidebar"
  aria-labelledby="mobileSidebarLabel">

  <div class="offcanvas-header border-bottom">
    <div class="d-flex align-items-center gap-2">
      <img src="<?= $logoUrl ?>" alt="Logo" width="34" height="34">

      <div>
        <h5 class="offcanvas-title fs-6 fw-bold mb-0" id="mobileSidebarLabel">
          Koperasi Mandiri
        </h5>
        <small class="text-sage fw-semibold">Admin Back Office</small>
      </div>
    </div>

    <button type="button"
      class="btn-close"
      data-bs-dismiss="offcanvas"
      aria-label="Tutup"></button>
  </div>

  <div class="offcanvas-body d-flex flex-column justify-content-between p-3">
    <nav>
      <p class="sidebar-section-label">Utama</p>

      <a href="<?= $dashboardUrl ?>"
        class="sidebar-link <?= $isDashboard ? 'active' : '' ?>">
        <i class="bi bi-speedometer2"></i>
        <span>Dashboard Admin</span>
      </a>

      <p class="sidebar-section-label mt-2">Master Data</p>

      <a href="<?= $masterUrl ?>" class="sidebar-link sidebar-link--submenu <?= $currentPath === $masterUrl ? 'active' : '' ?>">
        <i class="bi bi-grid"></i><span>Ringkasan Master Data</span>
      </a>

      <a href="<?= $anggotaUrl ?>" class="sidebar-link <?= $currentPath === $anggotaUrl ? 'active' : '' ?>">
        <i class="bi bi-people"></i><span>Manajemen Anggota</span>
      </a>

      <a href="<?= $kategoriUrl ?>" class="sidebar-link <?= $currentPath === $kategoriUrl ? 'active' : '' ?>">
        <i class="bi bi-tags"></i><span>Manajemen Kategori</span>
      </a>

      <a href="<?= $produkUrl ?>" class="sidebar-link <?= $currentPath === $produkUrl ? 'active' : '' ?>">
        <i class="bi bi-box-seam"></i><span>Manajemen Produk</span>
      </a>

      <a href="<?= $userUrl ?>" class="sidebar-link <?= $currentPath === $userUrl ? 'active' : '' ?>">
        <i class="bi bi-person-gear"></i><span>Manajemen User</span>
      </a>

      <p class="sidebar-section-label mt-2">Operasional</p>

      <a href="<?= $transaksiUrl ?>"
        class="sidebar-link <?= $isTransaksi ? 'active' : '' ?>">
        <i class="bi bi-receipt"></i><span>Riwayat Transaksi</span>
      </a>
    </nav>

    <div class="pt-3 border-top">
      <a href="<?= $logoutUrl ?>" class="btn btn-outline-sage btn-sm w-100">
        <i class="bi bi-box-arrow-left me-2"></i>Logout
      </a>
    </div>
  </div>
</div>