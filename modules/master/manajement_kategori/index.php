
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Manajemen kategori produk Koperasi Sekolah Mandiri.">
  <title>Manajemen Kategori — Koperasi Sekolah Mandiri</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="../../../assets/css/css.css" rel="stylesheet">
</head>
<body class="role-admin">
  <div class="app-wrapper">
    
  <?php include '../../../includes/sidebar.php'; ?>

    <div class="app-main">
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
              <li class="breadcrumb-item"><a href="../../dashboard/index.php">Dashboard</a></li>
              <li class="breadcrumb-item"><a href="../index.php">Master Data</a></li>
              <li class="breadcrumb-item active" aria-current="page">Manajemen Kategori</li>
            </ol>
          </nav>
        </div>
        <div class="d-flex align-items-center gap-2">
          <span class="badge badge-sage d-none d-md-inline-flex align-items-center gap-1 py-2 px-2"><i class="bi bi-calendar3"></i>25 Des 2026</span>
          <div class="dropdown">
            <button class="btn btn-light btn-sm border d-flex align-items-center gap-2 py-1 px-2" type="button" data-bs-toggle="dropdown" aria-expanded="false">
              <span class="avatar-circle avatar-circle--sm">BS</span>
              <span class="d-none d-md-inline fw-semibold small">Budi Santoso</span>
              <i class="bi bi-chevron-down small text-sage-muted"></i>
            </button>
            <ul class="dropdown-menu dropdown-menu-end">
              <li><a class="dropdown-item" href="../../dashboard/index.php"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a></li>
              <li><hr class="dropdown-divider"></li>
              <li><a class="dropdown-item text-danger" href="../../../logout.php"><i class="bi bi-box-arrow-left me-2"></i>Logout</a></li>
            </ul>
          </div>
        </div>
      </header>

      <main class="app-content">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
          <div>
            <h1 class="h3 fw-bold mb-1">Manajemen Kategori</h1>
            <p class="text-sage-muted small mb-0" id="kategoriSummaryText">Kelompokkan produk agar pencarian di back office maupun kasir lebih cepat.</p>
          </div>
          <button type="button" class="btn btn-sage btn-sm px-3 py-2" id="btnAddKategori">
            <i class="bi bi-plus-lg me-1"></i>Tambah Kategori
          </button>
        </div>

        <section class="card sage-card">
          <div class="card-header">
            <div class="row g-2 align-items-center">
              <div class="col-md-6">
                <div class="input-group input-group-sm">
                  <span class="input-group-text"><i class="bi bi-search"></i></span>
                  <input type="search" class="form-control" id="searchKategori" placeholder="Cari kode, nama kategori, atau deskripsi...">
                </div>
              </div>
              <div class="col-7 col-md-3">
                <select class="form-select form-select-sm" id="filterStatus" aria-label="Filter status kategori">
                  <option value="">Semua Status</option>
                  <option value="Aktif">Aktif</option>
                  <option value="Nonaktif">Nonaktif</option>
                </select>
              </div>
              <div class="col-5 col-md-3 text-md-end">
                <button type="button" class="btn btn-outline-sage btn-sm w-100 w-md-auto" id="resetFilterBtn">
                  <i class="bi bi-arrow-counterclockwise me-1"></i>Reset
                </button>
              </div>
            </div>
          </div>

          <div class="table-responsive">
            <table class="table table-sage">
              <thead>
                <tr>
                  <th>Kode</th>
                  <th>Nama Kategori</th>
                  <th>Deskripsi</th>
                  <th>Produk</th>
                  <th>Status</th>
                  <th class="text-end">Aksi</th>
                </tr>
              </thead>
              <tbody id="kategoriTableBody"></tbody>
            </table>
          </div>

          <div class="card-footer bg-transparent border-top d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2 py-3">
            <small class="text-sage-muted" id="paginationInfo">Menampilkan data...</small>
            <nav aria-label="Pagination daftar kategori">
              <ul class="pagination pagination-sm mb-0" id="paginationList"></ul>
            </nav>
          </div>
        </section>

        <div class="preview-banner mt-3">
          <i class="bi bi-info-circle-fill text-sage me-1"></i>
          <strong>Mode Preview Frontend:</strong> Perubahan kategori hanya berlaku sementara pada tampilan browser (tidak tersimpan ke database).
        </div>
      </main>

      <footer class="app-footer d-flex flex-column flex-sm-row justify-content-between gap-2">
        <span>Koperasi Sekolah Mandiri &mdash; SMA Negeri 1 Harapan</span>
        <span>Panel Admin Back Office (Frontend Preview)</span>
      </footer>
    </div>
  </div>

  <!-- Modal Tambah / Edit Kategori -->
  <div class="modal fade" id="kategoriFormModal" tabindex="-1" aria-labelledby="kategoriFormModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <form id="kategoriForm" class="needs-validation" novalidate>
          <div class="modal-header">
            <h5 class="modal-title fw-bold" id="kategoriFormModalLabel">Tambah Kategori Baru</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
          </div>
          <div class="modal-body">
            <div class="mb-3">
              <label for="kategoriKode" class="form-label">Kode Kategori</label>
              <input type="text" class="form-control" id="kategoriKode" required placeholder="Contoh: KAT-08">
              <div class="invalid-feedback">Kode kategori wajib diisi.</div>
            </div>
            <div class="mb-3">
              <label for="kategoriNama" class="form-label">Nama Kategori</label>
              <input type="text" class="form-control" id="kategoriNama" required minlength="3" placeholder="Masukkan nama kategori">
              <div class="invalid-feedback">Nama kategori minimal 3 karakter.</div>
            </div>
            <div class="mb-3">
              <label for="kategoriDeskripsi" class="form-label">Deskripsi</label>
              <textarea class="form-control" id="kategoriDeskripsi" rows="3" required placeholder="Ringkasan jenis barang"></textarea>
              <div class="invalid-feedback">Deskripsi singkat wajib diisi.</div>
            </div>
            <div>
              <label for="kategoriStatus" class="form-label">Status</label>
              <select class="form-select" id="kategoriStatus" required>
                <option value="Aktif">Aktif</option>
                <option value="Nonaktif">Nonaktif</option>
              </select>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-outline-sage btn-sm" data-bs-dismiss="modal">Batal</button>
            <button type="submit" class="btn btn-sage btn-sm"><i class="bi bi-check2 me-1"></i>Simpan</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- Modal Detail -->
  <div class="modal fade" id="detailModal" tabindex="-1" aria-labelledby="detailModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title fw-bold" id="detailModalLabel"><i class="bi bi-tags me-2 text-sage"></i>Detail Kategori</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
        </div>
        <div class="modal-body" id="detailModalBody"></div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-sage btn-sm" data-bs-dismiss="modal">Tutup</button>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal Konfirmasi Hapus -->
  <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title fw-bold text-danger" id="deleteModalLabel"><i class="bi bi-exclamation-triangle me-2"></i>Hapus Kategori</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
        </div>
        <div class="modal-body small">
          Hapus <strong id="deleteItemName">kategori ini</strong> dari tampilan preview?
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-light btn-sm border" data-bs-dismiss="modal">Batal</button>
          <button type="button" class="btn btn-danger btn-sm" id="confirmDeleteBtn">Hapus</button>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="../../../assets/js/data.js"></script>
  <script src="../../../assets/js/app.js"></script>
  <script src="../../../assets/js/admin-kategori.js"></script>
</body>
</html>
