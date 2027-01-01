<?php
require_once __DIR__ . '/csrf.php';
require_once __DIR__ . '/admin-profile.php';

// Mengambil URL dasar proyek jika belum dibuat oleh sidebar.php.
if (!isset($baseUrl)) {
  $projectRoot = str_replace('\\', '/', realpath(__DIR__ . '/..'));
  $documentRoot = str_replace('\\', '/', realpath($_SERVER['DOCUMENT_ROOT']));

  $baseUrl = str_replace($documentRoot, '', $projectRoot);
  $baseUrl = rtrim($baseUrl, '/');
}

// URL navigasi header
$produkUrl = $baseUrl . '/modules/master/manajement_produk/index.php';
$masterUrl = $baseUrl . '/modules/master/index.php';
$transaksiUrl = $baseUrl . '/modules/transaksi/index.php';
$logoutUrl = $baseUrl . '/logout.php';
?>

<header class="app-topbar d-flex align-items-center justify-content-between gap-2">
  <div class="d-flex align-items-center gap-2 min-w-0">
    <button type="button" class="btn btn-sage-soft btn-sm d-none d-lg-inline-flex align-items-center justify-content-center" id="sidebarToggleBtn" aria-label="Toggle sidebar" aria-expanded="true" style="width:36px;height:36px;">
      <i class="bi bi-layout-sidebar-inset"></i>
    </button>

    <button type="button" class="btn btn-sage-soft btn-sm d-lg-none d-inline-flex align-items-center justify-content-center" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar" aria-label="Buka menu navigasi" style="width:36px;height:36px;">
      <i class="bi bi-list fs-5"></i>
    </button>

    <nav aria-label="Breadcrumb" class="d-none d-sm-block ms-1">
      <ol class="breadcrumb mb-0">
        <li class="breadcrumb-item text-sage-muted">
          <?= htmlspecialchars($breadcrumbParent ?? 'Admin'); ?>
        </li>
        <li class="breadcrumb-item active" aria-current="page">
          <?= htmlspecialchars($pageTitle ?? 'Dashboard'); ?>
        </li>
      </ol>
    </nav>
  </div>

  <div class="d-flex align-items-center gap-2 gap-md-3">
    <span class="badge badge-sage d-none d-md-inline-flex align-items-center gap-1 py-2 px-2">
      <i class="bi bi-calendar3"></i>25 Des 2026
    </span>

    <!-- Notification Dropdown -->
    <div class="dropdown">
      <button class="btn btn-light btn-sm border position-relative" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Notifikasi">
        <i class="bi bi-bell"></i>
        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size:0.65rem;">4</span>
      </button>

      <div class="dropdown-menu dropdown-menu-end" style="width:280px;">
        <h6 class="dropdown-header fw-bold">Peringatan Stok</h6>
        <a class="dropdown-item small" href="<?= htmlspecialchars($produkUrl); ?>">
          <i class="bi bi-exclamation-circle text-danger me-2"></i>Penghapus Karet Putih habis (0 pcs)
        </a>
        <a class="dropdown-item small" href="<?= htmlspecialchars($produkUrl); ?>">
          <i class="bi bi-exclamation-triangle text-warning me-2"></i>Dasi Sekolah SMA kritis (2 pcs)
        </a>
        <div class="dropdown-divider"></div>
        <a class="dropdown-item small text-center text-sage fw-semibold" href="<?= htmlspecialchars($produkUrl); ?>">Kelola Semua Produk</a>
      </div>
    </div>

    <!-- User Profile Dropdown -->
    <div class="dropdown">
      <button class="btn btn-light btn-sm border d-flex align-items-center gap-2 py-1 px-2" type="button" data-bs-toggle="dropdown" aria-expanded="false">
        <span class="avatar-circle avatar-circle--sm"><?= htmlspecialchars($inisialAdmin); ?></span>
        <span class="d-none d-md-inline fw-semibold small"><?= htmlspecialchars($namaAdmin); ?></span>
        <i class="bi bi-chevron-down small text-sage-muted"></i>
      </button>

      <ul class="dropdown-menu dropdown-menu-end">
        <li>
          <h6 class="dropdown-header">Admin Koperasi</h6>
        </li>
        <li><a class="dropdown-item" href="<?= htmlspecialchars($masterUrl); ?>"><i class="bi bi-database me-2"></i>Master Data</a></li>
        <li><a class="dropdown-item" href="<?= htmlspecialchars($transaksiUrl); ?>"><i class="bi bi-receipt me-2"></i>Riwayat Transaksi</a></li>
        <li>
          <hr class="dropdown-divider">
        </li>
        <li>
          <form action="<?= htmlspecialchars($logoutUrl); ?>" method="POST">
            <input
              type="hidden"
              name="csrf_token"
              value="<?= htmlspecialchars(generate_csrf_token()); ?>">

            <button type="submit" class="dropdown-item text-danger">
              <i class="bi bi-box-arrow-left me-2"></i>Logout
            </button>
          </form>
        </li>
      </ul>
    </div>
  </div>
</header>