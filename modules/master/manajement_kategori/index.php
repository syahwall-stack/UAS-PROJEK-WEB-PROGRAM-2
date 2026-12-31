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
header('Location: index.php' . ($qs ? '?' . $qs : ''));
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

    try {
    $stmt = $pdo->prepare("DELETE FROM kategori WHERE id_kategori = :id");
    $stmt->execute([':id' => $id]);
    $_SESSION['flash_success'] = 'Kategori berhasil dihapus.';
    } catch (PDOException $e) {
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

    $stokProduk = max(0, (int)($_POST['stok_produk'] ?? 0));
    //yang ditambahin
    $upload = upload_file($_FILES['gambar'] ?? [], 'kategori');

if (!$upload['success']) {
    $_SESSION['flash_error'] = $upload['error'];
    redirect_back();
}
// sampe sini
$gambar = $upload['filename'];
    $data = [
    ':kode' => $kodeKategori,
    ':nama' => $namaKategori,
    ':deskripsi' => $deskripsi,
    ':status' => $status,
    ':stok' => $stokProduk,
    ':gambar' => $gambar,
    ];

    try {
        if ($id > 0) {
        $stmt = $pdo->prepare("UPDATE kategori SET nama_kategori = :nama, deskripsi = :deskripsi, status = :status, stok_produk = :stok, gambar = COALESCE(:gambar, gambar) WHERE id_kategori = :id");
        unset($data[':kode']);
        $stmt->execute($data + [':id' => $id]);

        $_SESSION['flash_success'] = "Kategori \"$namaKategori\" berhasil diperbarui.";
    } else {
        $pdo->beginTransaction();

        $kodeSementara = 'TMP-' . bin2hex(random_bytes(8));

        $stmt = $pdo->prepare("INSERT INTO kategori (kode_kategori, nama_kategori, deskripsi, status, stok_produk, gambar) VALUES (:kode, :nama, :deskripsi, :status, :stok, :gambar)");

        $data[':kode'] = $kodeSementara;
        $stmt->execute($data);

        $idBaru = (int) $pdo->lastInsertId();
        $kodeBaru = 'KAT-' . str_pad($idBaru, 2, '0', STR_PAD_LEFT);

        $stmt = $pdo->prepare("UPDATE kategori SET kode_kategori = :kode WHERE id_kategori = :id");
        $stmt->execute([
            ':kode' => $kodeBaru,
            ':id' => $idBaru
        ]);

        $pdo->commit();

        $_SESSION['flash_success'] = "Kategori \"$namaKategori\" berhasil ditambahkan.";
    }
    } catch (PDOException $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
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
"SELECT k.id_kategori, k.kode_kategori, k.nama_kategori, k.deskripsi, 
k.gambar, k.status, COALESCE(SUM(p.stok), 0) AS stok_produk, COUNT(p.id_produk) AS jumlah_produk
FROM kategori k
LEFT JOIN produk p ON k.id_kategori = p.id_kategori
$whereSql
GROUP BY k.id_kategori, k.kode_kategori, k.nama_kategori, k.deskripsi, k.gambar, k.status
ORDER BY k.nama_kategori ASC
LIMIT :limit OFFSET :offset"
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
    "SELECT id_kategori, nama_produk, harga_jual, harga_beli, stok FROM produk WHERE id_kategori IN ($in) ORDER BY nama_produk ASC"
);
$stmt->execute($ids);
foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $p) {
    $produkByKategori[$p['id_kategori']][] = $p;
}
}

//Ringkasan total (di luar filter, buat teks summary atas)
$totalKategori = (int)$pdo->query("SELECT COUNT(*) FROM kategori")->fetchColumn();
$totalAktif = (int)$pdo->query("SELECT COUNT(*) FROM kategori WHERE status = 'Aktif'")->fetchColumn();

// Menentukan kode kategori berikutnya || tambahan
$stmtKode = $pdo->query("
    SELECT COALESCE(MAX(id_kategori), 0) + 1
    FROM kategori
");

$nextId = (int) $stmtKode->fetchColumn();

$kodeBerikutnya = 'KAT-' . str_pad($nextId, 2, '0', STR_PAD_LEFT);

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
            <p class="text-sage-muted small mb-0" id="kategoriSummaryText">Total <?= $totalKategori ?> kategori (<?= $totalAktif ?> aktif)</p>
        </div>
        <button type="button" class="btn btn-sage btn-sm px-3 py-2" data-bs-toggle="modal" data-bs-target="#kategoriFormModal">
            <i class="bi bi-plus-lg me-1"></i>Tambah Kategori
        </button>
        </div>

        <section class="card sage-card">
        <div class="card-header">
            <form method="GET" action="index.php" class="row g-2 align-items-center">
            <div class="col-md-6">
                <div class="input-group input-group-sm">
                <span class="input-group-text"><i class="bi bi-search"></i></span>
                <input type="search" class="form-control" name="q" value="<?= htmlspecialchars($search) ?>" placeholder="Cari kode, nama kategori, atau deskripsi...">
                </div>
            </div>
            <div class="col-7 col-md-3">
                <select class="form-select form-select-sm" name="status" aria-label="Filter status kategori" onchange="this.form.submit()">
                <option value="">Semua Status</option>
                <option value="Aktif" <?= $statusFilter === 'Aktif' ? 'selected' : '' ?>>Aktif</option>
                <option value="Nonaktif" <?= $statusFilter === 'Nonaktif' ? 'selected' : '' ?>>Nonaktif</option>
                </select>
            </div>
            <div class="col-5 col-md-3 text-md-end">
                <a href="index.php" class="btn btn-outline-sage btn-sm w-100 w-md-auto">
                <i class="bi bi-arrow-counterclockwise me-1"></i>Reset
                </a>
            </div>
            </form>
        </div>

        <div class="table-responsive">
            <table class="table table-sage">
            <thead>
                <tr>
                <th>Kode</th>
                <th>Nama Kategori</th>
                <th>Gambar</th>
                <th>Deskripsi</th>
                <th>Stok Produk</th>
                <th>Status</th>
                <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!$kategoriList): ?>
                <tr>
                    <td colspan="7" class="empty-state"><i class="bi bi-tags d-block"></i>
                    <p class="mb-0">Tidak ada kategori yang sesuai.</p>
                    </td>
                </tr>
                <?php endif; ?>
                <?php foreach ($kategoriList as $k): ?>
                <?php
                //Data baris ini, dibaca JavaScript saat tombol diklik
                $dataRow = htmlspecialchars(json_encode([
                    'id' => $k['id_kategori'],
                    'kode' => $k['kode_kategori'],
                    'nama' => $k['nama_kategori'],
                    'deskripsi' => $k['deskripsi'] ?? '',
                    'gambar' => $k['gambar'] ?? '',
                    'status' => $k['status'],
                    'stok' => (int)$k['stok_produk'],
                    'jumlah' => (int)$k['jumlah_produk'],
                    'produk' => $produkByKategori[$k['id_kategori']] ?? [],
                ]), ENT_QUOTES, 'UTF-8');
                ?>
                <tr>
                    <td class="fw-semibold"><?= htmlspecialchars($k['kode_kategori']) ?></td>
                    <td class="fw-medium"><?= htmlspecialchars($k['nama_kategori']) ?></td>
                    <td>
                        <?php if (!empty($k['gambar'])): ?>
                            <img src="../../../uploads/kategori/<?= htmlspecialchars($k['gambar']) ?>"
                                width="50" height="50" style="object-fit: cover; border-radius: 8px;">
                        <?php else: ?>
                            <span class="text-muted">Belum ada gambar</span>
                        <?php endif; ?>
                    </td>
                    <td class="text-sage-muted"><?= htmlspecialchars($k['deskripsi'] ?? '') ?></td>
                    <td><span class="badge badge-sage"><?= (int)$k['stok_produk'] ?></span></td>
                    <td><span class="badge <?= $k['status'] === 'Aktif' ? 'badge-soft-success' : 'badge-soft-neutral' ?>"><?= htmlspecialchars($k['status']) ?></span></td>
                    <td class="text-end text-nowrap">
                    <button type="button" class="btn btn-sm btn-outline-sage btn-action-icon me-1" data-bs-toggle="modal" data-bs-target="#detailModal" data-kategori="<?= $dataRow ?>" title="Detail"><i class="bi bi-eye"></i></button>
                    <button type="button" class="btn btn-sm btn-sage-soft btn-action-icon me-1" data-bs-toggle="modal" data-bs-target="#kategoriFormModal" data-kategori="<?= $dataRow ?>" title="Edit"><i class="bi bi-pencil"></i></button>
                    <button type="button" class="btn btn-sm btn-outline-danger btn-action-icon" data-bs-toggle="modal" data-bs-target="#deleteModal" data-kategori="<?= $dataRow ?>" title="Hapus"><i class="bi bi-trash"></i></button>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
            </table>
        </div>

        <div class="card-footer bg-transparent border-top d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2 py-3">
            <small class="text-sage-muted">Menampilkan <?= count($kategoriList) ?> dari <?= $totalData ?> data</small>
            <nav aria-label="Pagination daftar kategori">
            <ul class="pagination pagination-sm mb-0">
                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <li class="page-item <?= $i === $page ? 'active' : '' ?>">
                    <a class="page-link" href="<?= htmlspecialchars(build_page_url($i)) ?>"><?= $i ?></a>
                </li>
                <?php endfor; ?>
            </ul>
            </nav>
        </div>
        </section>
    </main>

    <footer class="app-footer d-flex flex-column flex-sm-row justify-content-between gap-2">
        <span>Koperasi Sekolah Mandiri &mdash; SMA Negeri 1 Harapan</span>
        <span>Panel Admin Back Office</span>
    </footer>
    </div>
</div>

<!-- Modal Tambah / Edit Kategori -->
<div class="modal fade" id="kategoriFormModal" tabindex="-1" aria-labelledby="kategoriFormModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
        <form id="kategoriForm" method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
        <input type="hidden" name="aksi" value="simpan">
        <input type="hidden" name="id_kategori" id="kategoriId" value="0">
        <div class="modal-header">
            <h5 class="modal-title fw-bold" id="kategoriFormModalLabel">Tambah Kategori Baru</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
        </div>
        <div class="modal-body">
            <div class="mb-3">
    <label for="kategoriKode" class="form-label">Kode Kategori</label>
    <input type="text" class="form-control" id="kategoriKode" name="kode_kategori" maxlength="20" required value="<?= htmlspecialchars($kodeBerikutnya) ?>" placeholder="Contoh: KAT-01">
    <div class="invalid-feedback">Kode kategori wajib diisi.</div>
</div>

            <div class="mb-3">
                <label for="kategoriNama" class="form-label">Nama Kategori</label>
                <input type="text" class="form-control" id="kategoriNama" name="nama_kategori" maxlength="80" required minlength="3" placeholder="Masukkan nama kategori">
                <div class="invalid-feedback">Nama kategori minimal 3 karakter.</div>
            </div>

            <div class="mb-3">
                <label for="gambar" class="form-label">Gambar Kategori</label>
                <input type="file" class="form-control" id="gambar" name="gambar" accept="image/jpeg,image/png,image/gif">
                <small class="text-muted">Format JPG, PNG, GIF. Maksimal 2MB.</small>
            </div>
            <div class="mb-3">
            <label for="kategoriDeskripsi" class="form-label">Deskripsi</label>
            <textarea class="form-control" id="kategoriDeskripsi" name="deskripsi" rows="3" required placeholder="Ringkasan jenis barang"></textarea>
            <div class="invalid-feedback">Deskripsi singkat wajib diisi.</div>
            </div>
            <div class="mb-3">
            <label for="kategoriStatus" class="form-label">Status</label>
            <select class="form-select" id="kategoriStatus" name="status" required>
                <option value="Aktif">Aktif</option>
                <option value="Nonaktif">Nonaktif</option>
            </select>
            </div>
            <div>
            <label for="kategoriStok" class="form-label">Stok Produk</label>
            <input type="number" class="form-control" id="kategoriStok" name="stok_produk" min="0" value="0" required>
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
        Hapus <strong id="deleteItemName">kategori ini</strong> secara permanen?
        </div>
        <div class="modal-footer">
        <button type="button" class="btn btn-light btn-sm border" data-bs-dismiss="modal">Batal</button>
        <form method="POST">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
            <input type="hidden" name="aksi" value="hapus">
            <input type="hidden" name="id_kategori" id="deleteId">
            <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
        </form>
        </div>
    </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="../../../assets/js/app.js"></script>
<script>
    (function() {
    const app = window.KoperasiApp;
    const $ = (id) => document.getElementById(id);
    const readRow = (btn) => JSON.parse(btn.dataset.kategori);
    const form = $('kategoriForm');

    // Modal tambah / edit: isi form sesuai tombol yang diklik
    $('kategoriFormModal').addEventListener('show.bs.modal', (e) => {
        app.resetFormValidation(form);
        const btn = e.relatedTarget;
        const k = btn && btn.dataset.kategori ? readRow(btn) : null;

        $('kategoriFormModalLabel').textContent = k ? `Edit Kategori (${k.kode})` : 'Tambah Kategori Baru';
        $('kategoriId').value = k ? k.id : 0;
        $('kategoriKode').value = k ? k.kode : '<?= htmlspecialchars($kodeBerikutnya, ENT_QUOTES, 'UTF-8') ?>';
        $('kategoriKode').readOnly = true;
        $('kategoriNama').value = k ? k.nama : '';
        $('kategoriDeskripsi').value = k ? k.deskripsi : '';
        $('gambar').value = '';
        $('kategoriStatus').value = k ? k.status : 'Aktif';

        $('kategoriStok').value = k ? k.stok : 0;
    });

    // Kalau isian tidak valid, batalkan kirim. Kalau valid, form dikirim ke PHP.
    form.addEventListener('submit', (e) => {
        if (!form.checkValidity()) e.preventDefault();
        form.classList.add('was-validated');
    });

    $('deleteModal').addEventListener('show.bs.modal', (e) => {
        const k = readRow(e.relatedTarget);
        $('deleteId').value = k.id;
        $('deleteItemName').textContent = `${k.nama} (${k.kode})`;
    });

    $('detailModal').addEventListener('show.bs.modal', (e) => {
        const k = readRow(e.relatedTarget);
        const produk = k.produk.map((p) =>
        `<li class="list-group-item d-flex justify-content-between px-0">
            <span>${app.escapeHtml(p.nama_produk)}</span>
            <span class="text-sage-muted">Harga jual: ${app.formatRupiah(p.harga_jual)} (stok ${app.escapeHtml(p.stok)})</span>
        </li>`).join('');

        $('detailModalBody').innerHTML = `
        <h6 class="fw-bold mb-0">${app.escapeHtml(k.nama)}</h6>
        <small class="text-sage-muted">Kode: ${app.escapeHtml(k.kode)}, status ${app.escapeHtml(k.status)}</small>
        <p class="small mt-3">${app.escapeHtml(k.deskripsi)}</p>
        <div class="small fw-semibold">${k.jumlah} produk</div>
        <ul class="list-group list-group-flush small">${produk}</ul>`;
    });

    // Pesan sukses / gagal dari PHP
    const sukses = <?= json_encode($successMsg, JSON_HEX_TAG) ?>;
    const gagal = <?= json_encode($errorMsg, JSON_HEX_TAG) ?>;
    if (sukses) app.showToast(sukses, 'success');
    if (gagal) app.showToast(gagal, 'danger');
    })();
</script>
</body>

</html>