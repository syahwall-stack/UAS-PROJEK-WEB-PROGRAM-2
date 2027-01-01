<?php
require_once __DIR__ . '/kasir-profile.php';
require_once __DIR__ . '/csrf.php';
if (!isset($kasirBaseUrl)) {
  $projectRoot = str_replace('\\', '/', realpath(__DIR__ . '/..'));
  $documentRoot = str_replace('\\', '/', realpath($_SERVER['DOCUMENT_ROOT']));

  $kasirBaseUrl = rtrim(str_replace($documentRoot, '', $projectRoot), '/');
}

$kasirTransaksiUrl = $kasirBaseUrl . '/modules/kasir/transaksi/index.php';
$kasirRiwayatUrl = $kasirBaseUrl . '/modules/kasir/transaksi/riwayat.php';
$kasirLogoutUrl = $kasirBaseUrl . '/logout.php';
?>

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
        <li class="breadcrumb-item text-sage-muted">Kasir</li>
        <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
      </ol>
    </nav>
  </div>

  <div class="d-flex align-items-center gap-2">

    <span class="badge badge-soft-success d-none d-md-inline-flex align-items-center gap-1 py-2 px-2">
      <i class="bi bi-circle-fill" style="font-size:0.45rem;"></i>
      Shift Pagi Aktif
    </span>

    <div class="dropdown">
      <button class="btn btn-light btn-sm border d-flex align-items-center gap-2 py-1 px-2" type="button" data-bs-toggle="dropdown" aria-expanded="false">
        <span class="avatar-circle avatar-circle--sm"><?= htmlspecialchars($inisialKasir); ?></span>
        <span class="d-none d-md-inline fw-semibold small"><?= htmlspecialchars($namaKasir); ?></span>
        <h6 class="dropdown-header">Akun Kasir</h6>
      </button>

      <ul class="dropdown-menu dropdown-menu-end">
        <li>
          <h6 class="dropdown-header">Kasir Shift Pagi</h6>
        </li>

        <li>
          <a class="dropdown-item" href="<?= htmlspecialchars($kasirTransaksiUrl); ?>">
            <i class="bi bi-cart-plus me-2"></i>
            Transaksi Baru
          </a>
        </li>

        <li>
          <a class="dropdown-item" href="<?= htmlspecialchars($kasirRiwayatUrl); ?>">
            <i class="bi bi-clock-history me-2"></i>
            Riwayat Saya
          </a>
        </li>

        <li>
          <hr class="dropdown-divider">
        </li>

        <li>
          <form action="<?= htmlspecialchars($kasirLogoutUrl); ?>" method="POST">
            <input
              type="hidden"
              name="csrf_token"
              value="<?= htmlspecialchars(generate_csrf_token()); ?>">

            <button type="submit" class="dropdown-item text-danger">
              <i class="bi bi-box-arrow-left me-2"></i>
              Logout
            </button>
          </form>
        </li>
      </ul>
    </div>

  </div>
</header>