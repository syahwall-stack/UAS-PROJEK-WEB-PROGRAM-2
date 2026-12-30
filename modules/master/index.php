<?php
require_once '../../includes/auth_check.php';
require_role('admin');
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Pusat pengelolaan Master Data Koperasi Sekolah Mandiri mencakup anggota, kategori, dan produk.">
  <title>Master Data — Koperasi Sekolah Mandiri</title>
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
      $pageTitle = 'Master Data';
      include '../../includes/header.php';
      ?>

      <main class="app-content">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
          <div>
            <h1 class="h3 fw-bold mb-1">Master Data</h1>
            <p class="text-sage-muted small mb-0">Kelola seluruh data referensi utama yang digunakan oleh sistem koperasi dan antarmuka kasir.</p>
          </div>
          <a href="../dashboard/index.php" class="btn btn-outline-sage btn-sm px-3 py-2">
            <i class="bi bi-arrow-left me-1"></i>Kembali ke Dashboard
          </a>
        </div>

        <section class="row g-3 mb-4" aria-label="Modul Master Data">
          <div class="col-md-4">
            <article class="card sage-card sage-card--hover h-100">
              <div class="card-body d-flex flex-column">
                <div class="d-flex justify-content-between align-items-start mb-3">
                  <span class="module-icon"><i class="bi bi-people"></i></span>
                  <span class="badge badge-sage">Modul 01</span>
                </div>
                <h2 class="h5 fw-bold mb-2">Manajemen Anggota</h2>
                <p class="text-sage-muted small flex-grow-1">Kelola keanggotaan siswa, guru, dan staf sekolah beserta NIS/NIP, kelas atau unit, kontak, dan status aktif.</p>
                <div class="row g-2 py-3 my-2 border-top border-bottom small">
                  <div class="col-6"><span class="text-sage-muted d-block">Total Data</span><strong id="masterMemberCount">12</strong></div>
                  <div class="col-6"><span class="text-sage-muted d-block">Aktif</span><strong id="masterMemberActive">10</strong></div>
                </div>
                <a href="manajement_anggota/index.php" class="btn btn-sage btn-sm w-100">Buka Manajemen Anggota <i class="bi bi-arrow-right ms-1"></i></a>
              </div>
            </article>
          </div>

          <div class="col-md-4">
            <article class="card sage-card sage-card--hover h-100">
              <div class="card-body d-flex flex-column">
                <div class="d-flex justify-content-between align-items-start mb-3">
                  <span class="module-icon"><i class="bi bi-tags"></i></span>
                  <span class="badge badge-sage">Modul 02</span>
                </div>
                <h2 class="h5 fw-bold mb-2">Manajemen Kategori</h2>
                <p class="text-sage-muted small flex-grow-1">Atur pengelompokan produk seperti ATK, Buku &amp; Kertas, Seragam, Makanan Ringan, dan Minuman.</p>
                <div class="row g-2 py-3 my-2 border-top border-bottom small">
                  <div class="col-6"><span class="text-sage-muted d-block">Total Kategori</span><strong id="masterCatCount">7</strong></div>
                  <div class="col-6"><span class="text-sage-muted d-block">Aktif</span><strong id="masterCatActive">6</strong></div>
                </div>
                <a href="manajement_kategori/index.php" class="btn btn-sage btn-sm w-100">Buka Manajemen Kategori </a>
              </div>
            </article>
          </div>

          <div class="col-md-4">
            <article class="card sage-card sage-card--hover h-100">
              <div class="card-body d-flex flex-column">
                <div class="d-flex justify-content-between align-items-start mb-3">
                  <span class="module-icon"><i class="bi bi-box-seam"></i></span>
                  <span class="badge badge-sage">Modul 03</span>
                </div>
                <h2 class="h5 fw-bold mb-2">Manajemen Produk</h2>
                <p class="text-sage-muted small flex-grow-1">Kelola katalog barang koperasi, harga beli, harga jual, satuan, batas stok minimum, dan status stok.</p>
                <div class="row g-2 py-3 my-2 border-top border-bottom small">
                  <div class="col-6"><span class="text-sage-muted d-block">Total SKU</span><strong id="masterProdCount">14</strong></div>
                  <div class="col-6"><span class="text-sage-muted d-block">Stok Menipis</span><strong class="text-danger" id="masterProdLow">5</strong></div>
                </div>
                <a href="manajement_produk/index.php" class="btn btn-sage btn-sm w-100">Buka Manajemen Produk <i class="bi bi-arrow-right ms-1"></i></a>
              </div>
            </article>
          </div>
        </section>

        <section class="card sage-card">
          <div class="card-header">
            <h2 class="h6 fw-bold mb-0">Ringkasan Pembaruan Data Terakhir</h2>
          </div>
          <div class="table-responsive">
            <table class="table table-sage">
              <thead>
                <tr>
                  <th>Modul</th>
                  <th>Jumlah Entri</th>
                  <th>Pembaruan Terakhir</th>
                  <th>Diperbarui Oleh</th>
                  <th class="text-end">Aksi</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td class="fw-semibold"><i class="bi bi-people text-sage me-2"></i>Data Anggota</td>
                  <td>12 anggota (dummy)</td>
                  <td>23 Des 2026, 10:15</td>
                  <td>Budi Santoso</td>
                  <td class="text-end"><a href="manajement_anggota/index.php" class="btn btn-outline-sage btn-sm">Kelola</a></td>
                </tr>
                <tr>
                  <td class="fw-semibold"><i class="bi bi-tags text-sage me-2"></i>Data Kategori</td>
                  <td>7 kategori (dummy)</td>
                  <td>18 Des 2026, 14:20</td>
                  <td>Budi Santoso</td>
                  <td class="text-end"><a href="manajement_kategori/index.php" class="btn btn-outline-sage btn-sm">Kelola</a></td>
                </tr>
                <tr>
                  <td class="fw-semibold"><i class="bi bi-box-seam text-sage me-2"></i>Data Produk</td>
                  <td>14 produk (dummy)</td>
                  <td>25 Des 2026, 07:50</td>
                  <td>Budi Santoso</td>
                  <td class="text-end"><a href="manajement_produk/index.php" class="btn btn-outline-sage btn-sm">Kelola</a></td>
                </tr>
              </tbody>
            </table>
          </div>
        </section>
      </main>

      <footer class="app-footer d-flex flex-column flex-sm-row justify-content-between gap-2">
        <span>Koperasi Sekolah Mandiri &mdash; SMA Negeri 1 Harapan</span>
        <span>Panel Admin Back Office (Frontend Preview)</span>
      </footer>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="../../assets/js/data.js"></script>
  <script src="../../assets/js/app.js"></script>
</body>

</html>