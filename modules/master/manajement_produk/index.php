
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Manajemen data produk, harga, dan stok barang Koperasi Sekolah Mandiri.">
  <title>Manajemen Produk — Koperasi Sekolah Mandiri</title>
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
              <li class="breadcrumb-item active" aria-current="page">Manajemen Produk</li>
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
            <h1 class="h3 fw-bold mb-1">Manajemen Produk</h1>
            <p class="text-sage-muted small mb-0" id="produkSummaryText">Kelola katalog barang, harga beli, harga jual, dan ketersediaan stok.</p>
          </div>
          <button type="button" class="btn btn-sage btn-sm px-3 py-2" id="btnAddProduk">
            <i class="bi bi-plus-lg me-1"></i>Tambah Produk
          </button>
        </div>

        <section class="card sage-card">
          <div class="card-header">
            <div class="row g-2 align-items-center">
              <div class="col-md-5">
                <div class="input-group input-group-sm">
                  <span class="input-group-text"><i class="bi bi-search"></i></span>
                  <input type="search" class="form-control" id="searchProduk" placeholder="Cari SKU, nama produk, atau kategori...">
                </div>
              </div>
              <div class="col-6 col-md-3">
                <select class="form-select form-select-sm" id="filterKategori" aria-label="Filter kategori produk">
                  <option value="">Semua Kategori</option>
                </select>
              </div>
              <div class="col-6 col-md-2">
                <select class="form-select form-select-sm" id="filterStok" aria-label="Filter status stok">
                  <option value="">Semua Stok</option>
                  <option value="tersedia">Tersedia</option>
                  <option value="menipis">Menipis / Kritis</option>
                  <option value="habis">Habis</option>
                </select>
              </div>
              <div class="col-md-2 text-md-end">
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
                  <th>SKU</th>
                  <th>Nama Produk</th>
                  <th>Kategori</th>
                  <th>Harga Beli</th>
                  <th>Harga Jual</th>
                  <th>Stok</th>
                  <th>Status</th>
                  <th class="text-end">Aksi</th>
                </tr>
              </thead>
              <tbody id="produkTableBody"></tbody>
            </table>
          </div>

          <div class="card-footer bg-transparent border-top d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2 py-3">
            <small class="text-sage-muted" id="paginationInfo">Menampilkan data...</small>
            <nav aria-label="Pagination daftar produk">
              <ul class="pagination pagination-sm mb-0" id="paginationList"></ul>
            </nav>
          </div>
        </section>

        <div class="preview-banner mt-3">
          <i class="bi bi-info-circle-fill text-sage me-1"></i>
          <strong>Mode Preview Frontend:</strong> Perubahan data produk hanya bersifat sementara di browser dan tidak tersimpan ke database.
        </div>
      </main>

      <footer class="app-footer d-flex flex-column flex-sm-row justify-content-between gap-2">
        <span>Koperasi Sekolah Mandiri &mdash; SMA Negeri 1 Harapan</span>
        <span>Panel Admin Back Office (Frontend Preview)</span>
      </footer>
    </div>
  </div>

  <!-- Modal Tambah / Edit Produk -->
  <div class="modal fade" id="produkFormModal" tabindex="-1" aria-labelledby="produkFormModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content">
        <form id="produkForm" class="needs-validation" novalidate>
          <div class="modal-header">
            <h5 class="modal-title fw-bold" id="produkFormModalLabel">Tambah Produk Baru</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
          </div>
          <div class="modal-body">
            <div class="row g-3">
              <div class="col-md-4">
                <label for="produkSku" class="form-label">Kode SKU</label>
                <input type="text" class="form-control" id="produkSku" required placeholder="Contoh: PRD-042">
                <div class="invalid-feedback">Kode SKU wajib diisi.</div>
              </div>
              <div class="col-md-8">
                <label for="produkNama" class="form-label">Nama Produk</label>
                <input type="text" class="form-control" id="produkNama" required minlength="3" placeholder="Masukkan nama produk">
                <div class="invalid-feedback">Nama produk minimal 3 karakter.</div>
              </div>
              <div class="col-md-6">
                <label for="produkKategori" class="form-label">Kategori</label>
                <select class="form-select" id="produkKategori" required></select>
              </div>
              <div class="col-md-6">
                <label for="produkSatuan" class="form-label">Satuan</label>
                <input type="text" class="form-control" id="produkSatuan" required placeholder="pcs, btl, pack">
                <div class="invalid-feedback">Satuan produk wajib diisi.</div>
              </div>
              <div class="col-md-6">
                <label for="produkHargaBeli" class="form-label">Harga Beli (Rp)</label>
                <input type="number" class="form-control" id="produkHargaBeli" min="0" required placeholder="0">
                <div class="invalid-feedback">Harga beli tidak boleh negatif.</div>
              </div>
              <div class="col-md-6">
                <label for="produkHargaJual" class="form-label">Harga Jual (Rp)</label>
                <input type="number" class="form-control" id="produkHargaJual" min="100" required placeholder="0">
                <div class="invalid-feedback">Harga jual minimal Rp 100.</div>
              </div>
              <div class="col-md-6">
                <label for="produkStok" class="form-label">Stok</label>
                <input type="number" class="form-control" id="produkStok" min="0" required placeholder="0">
                <div class="invalid-feedback">Stok minimal 0.</div>
              </div>
              <div class="col-md-6">
                <label for="produkMinStok" class="form-label">Batas Stok Minimum</label>
                <input type="number" class="form-control" id="produkMinStok" min="1" required placeholder="10">
                <div class="invalid-feedback">Batas minimum minimal 1.</div>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-outline-sage btn-sm" data-bs-dismiss="modal">Batal</button>
            <button type="submit" class="btn btn-sage btn-sm"><i class="bi bi-check2 me-1"></i>Simpan Produk</button>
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
          <h5 class="modal-title fw-bold" id="detailModalLabel"><i class="bi bi-box-seam me-2 text-sage"></i>Detail Produk</h5>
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
          <h5 class="modal-title fw-bold text-danger" id="deleteModalLabel"><i class="bi bi-exclamation-triangle me-2"></i>Hapus Produk</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
        </div>
        <div class="modal-body small">
          Hapus <strong id="deleteItemName">produk ini</strong> dari tampilan preview?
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
  <script src="../../../assets/js/admin-produk.js"></script>
</body>
</html>
