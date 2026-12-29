<?php
require_once '../../../includes/auth_check.php';
require_role('admin');
require_once '../../../config/database.php';
require_once '../../../includes/csrf.php';
require_once '../../../includes/upload.php';

$csrfToken = generate_csrf_token();

//Pesan flash dari redirect
$successMsg = $_SESSION['flash_success'] ?? null;
$errorMsg = $_SESSION['flash_error'] ?? null;
unset($_SESSION['flash_success'], $_SESSION['flash_error']);

//Redirect ke halaman ini sambil bawa filter yang sedang aktif
function redirect_back(): void
{
  $params = [];
  if (!empty($_GET['q'])) $params['q'] = $_GET['q'];
  if (!empty($_GET['status'])) $params['status'] = $_GET['status'];
  if (!empty($_GET['page'])) $params['page'] = $_GET['page'];
  $qs = http_build_query($params);
  header('Location: index.php?' . ($qs ? '?' . $qs : ''));
  exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $token = $_POST['csrf_token'] ?? '';
  if (!verify_csrf_token($token)) {
    $_SESSION['flash_error'] = 'Token CSRF tidak valid. Silakan muat ulang halaman.';
    redirect_back();
  }

  $aksi = $_POST['aksi'] ?? '';

  //HAPUS
  if ($aksi === 'hapus') {
    $id = (int)($_POST['id_kategori'] ?? 0);

    $stmt = $pdo->prepare("SELECT gambar FROM kategori WHERE id_kategori = :id");
    $stmt->execute([':id' => $id]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    try {
      $stmt = $pdo->prepare("DELETE FROM kategori WHERE id_kategori = :id");
      $stmt->execute([':id' => $id]);

      if ($row && !empty($row['gambar'])) {
        delete_uploaded_file($row['gambar'], 'kategori');
      }

      $_SESSION['flash_success'] = 'Kategori berhasil dihapus.';
    } catch (PDOException $e) {
      //Error 23000 = pelanggaran constraint (FK produk masih merujuk kategori ini)
      $_SESSION['flash_error'] = $e->getCode() === '23000' ? 'Kategori tidak dapat dihapus. Pastikan tidak ada produk yang terkait.' : 'Terjadi kesalahan saat menghapus kategori.';
    }

    redirect_back();
  }

  //Edit atau Tambah
  if ($aksi === 'simpan') {
    $id = (int)($_POST['id_kategori'] ?? 0);
    $kodeKategori = strtoupper(trim($_POST['kode_kategori'] ?? ''));
    $namaKategori = trim($_POST['nama_kategori'] ?? '');
    $deskripsi = trim($_POST['deskripsi'] ?? '');
    $status = in_array($_POST['status'] ?? '', ['Aktif', 'Nonaktif'], true) ? $_POST['status'] : 'Aktif';

    if ($kodeKategori === '' || $namaKategori === '' || $deskripsi === '') {
      $_SESSION['flash_error'] = 'Semua field harus diisi.';
      redirect_back();
    }

    $uploadResult = upload_file($_FILES['gambar'] ?? [], 'kategori');
    if (!$uploadResult['success']) {
      $_SESSION['flash_error'] = $uploadResult['error'];
      redirect_back();
    }
    $namaFileGambarBaru = $uploadResult['filename']; //null kalo ga upload file baru

    try {
      if ($id > 0) {
        //Mode edit
        if ($namaFileGambarBaru !== null) {
          $stmt = $pdo->prepare("SELECT gambar FROM kategori WHERE id_kategori = :id");
          $stmt->execute([':id' => $id]);
          $old = $stmt->fetch(PDO::FETCH_ASSOC);

          $stmt = $pdo->prepare(
            "UPDATE kategori SET kode_kategori = :kode, nama_kategori = :nama, deskripsi = :deskripsi, status = :status, gambar = :gambar WHERE id_kategori = :id"
          );
          $stmt->execute([
            ':kode' => $kodeKategori,
            ':nama' => $namaKategori,
            ':deskripsi' => $deskripsi,
            ':status' => $status,
            ':gambar' => $namaFileGambarBaru,
            ':id' => $id,
          ]);

          if ($old && !empty($old['gambar'])) {
            delete_uploaded_file($old['gambar'], 'kategori');
          }
        } else {
          $stmt = $pdo->prepare(
            "UPDATE kategori SET kode_kategori = :kode, nama_kategori = :nama, deskripsi = :deskripsi, status = :status WHERE id_kategori = :id"
          );
          $stmt->execute([
            ':kode' => $kodeKategori,
            ':nama' => $namaKategori,
            ':deskripsi' => $deskripsi,
            ':status' => $status,
            ':id' => $id,
          ]);
        }

        $_SESSION['flash_success'] = "Kategori \"$namaKategori\" berhasil diperbarui.";
      } else {
        //Mode tambah
        $stmt = $pdo->prepare(
          "INSERT INTO kategori (kode_kategori, nama_kategori, deskripsi, status, gambar) VALUES (:kode, :nama, :deskripsi, :status, :gambar)"
        );
        $stmt->execute([
          ':kode' => $kodeKategori,
          ':nama' => $namaKategori,
          ':deskripsi' => $deskripsi,
          ':status' => $status,
          ':gambar' => $namaFileGambarBaru,
        ]);

        $_SESSION['flash_success'] = "Kategori \"$namaKategori\" berhasil ditambahkan.";
      }
    } catch (PDOException $e) {
      if ($namaFileGambarBaru !== null) {
        delete_uploaded_file($namaFileGambarBaru, 'kategori'); //rollback file yang kadung ke upload
      }
      $_SESSION['flash_error'] = $e->getCode() === '23000' ? 'Kode atau nama kategori sudah dipakai.' : 'Terjadi kesalahan saat menyimpan kategori.';
    }

    redirect_back();
  }
}

//Ambil data untuk tampilan (get)
$search = trim($_GET['q'] ?? '');
$statusFilter = in_array($_GET['status'] ?? '', ['Aktif', 'Nonaktif'], true) ? $_GET['status'] : '';
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 5;

$where = [];
$params = [];

if ($search !== '') {
  $where[] = "(k.kode_kategori LIKE :search OR k.nama_kategori LIKE :search OR k.deskripsi LIKE :search)";
  $params[':search'] = "%$search%";
}

if ($statusFilter !== '') {
  $where[] = "k.status = :status";
  $params[':status'] = $statusFilter;
}
$whereSql = $where ? 'WHERE ' . implode(' AND ', $where) : '';

//Total data (hitung halaman)
$stmt = $pdo->prepare("SELECT COUNT(*) FROM kategori k $whereSql");
$stmt->execute($params);
$totalData = (int)$stmt->fetchColumn();
$totalPages = max(1, (int)ceil($totalData / $perPage));
if ($page > $totalPages) $page = $totalPages;
$offset = ($page - 1) * $perPage;

//Data kategori halaman ini + jumlah produk per kategori
$stmt = $pdo->prepare(
  "SELECT k.id_kategori, k.kode_kategori, k.nama_kategori, k.deskripsi, k.status, k.gambar, COUNT(p.id_produk) AS jumlah_produk FROM kategori k LEFT JOIN produk p ON p.id_kategori = k.id_kategori $whereSql GROUP BY k.id_kategori ORDER BY k.nama_kategori ASC LIMIT :limit OFFSET :offset"
);
foreach ($params as $key => $val) {
  $stmt->bindValue($key, $val);
}
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$kategoriList = $stmt->fetchAll(PDO::FETCH_ASSOC);

//Daftar produk per kategori (isi modal Detail)
$produkByKategori = [];
if ($kategoriList) {
  $ids = array_column($kategoriList, 'id_kategori');
  $in = implode(',', array_fill(0, count($ids), '?'));
  $stmt = $pdo->prepare(
    "SELECT id_kategori, nama_produk, harga, stok FROM produk WHERE id_kategori IN ($in) ORDER BY nama_produk ASC"
  );
  $stmt->execute($ids);
  foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $p) {
    $produkByKategori[$p['id_kategori']][] = $p;
  }
}

//Ringkasan total (di luar filter, buat teks summary atas)
$totalKategori = (int)$pdo->query("SELECT COUNT(*) FROM kategori")->fetchColumn();
$totalAktif = (int)$pdo->query("SELECT COUNT(*) FROM kategori WHERE status = 'Aktif'")->fetchColumn();

function build_page_url(int $p): string
{
  $params = $_GET;
  $params['page'] = $p;
  return 'index.php?' . http_build_query($params);
}
?>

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
      <?php
      $breadcrumbParent = 'Master Data';
      $pageTitle = 'Manajemen Kategori';
      include '../../../includes/header.php';
      ?>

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