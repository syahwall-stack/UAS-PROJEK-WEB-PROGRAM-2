<?php
require_once __DIR__ . '/../../../config/database.php';
require_once __DIR__ . '/../../../includes/auth_check.php';
require_role('admin');
require_once __DIR__ . '/../../../includes/csrf.php';
require_once __DIR__ . '/../../../includes/upload.php';

$search = trim($_GET['q'] ?? '');
$filterkategori = (int) ($_GET['kategori'] ?? 0);
$filterstok = $_GET['stok'] ?? '';
$page = max(1, (int)($_GET['page'] ?? 1));
$perpage = 5;

$where =[];
$params = [];
if($search !== ''){
    $where[] = "(p.kode_produk LIKE :s1 OR p.nama_produk LIKE :s2 OR k.nama_kategori LIKE :s3)";
    $params[':s1'] = $params[':s2'] = $params[':s3'] = "%$search%";
}

if($filterkategori>0){
    $where[] = "p.id_kategori = :kategori";
    $params[':kategori']= $filterkategori;
}
$kondisistok = ["tersedia"=>'p.stok >= 10', 'menipis' => 'p.stok BETWEEN 1 AND 9', 'habis' => 'p.stok<=0'];
if (isset($kondisistok[$filterstok])){
    $where[] = $kondisistok[$filterstok];
}
$wheresql = $where ? 'WHERE ' . implode(' AND ', $where) : '';
$from = "FROM produk p JOIN kategori k ON p.id_kategori = k.id_kategori $wheresql";

$stmt = $pdo ->prepare("SELECT COUNT(*) $from");
$stmt -> execute($params);
$totaldata = (int) $stmt->fetchColumn();
$totalpages = max(1, (int) ceil($totaldata/$perpage));
$page = min($page, $totalpages);
$offset = ($page - 1) * $perpage;

$stmt = $pdo->prepare("SELECT p.*, k.nama_kategori $from ORDER BY p.nama_produk LIMIT $perpage OFFSET $offset");
$stmt->execute($params);
$produk = $stmt->fetchAll(PDO::FETCH_ASSOC);

$error = '';


if (isset($_GET['gagal'])) {
        $error = 'Produk tidak bisa dihapus, mungkin sudah dipakai di transaksi.';
    }

if ($_SERVER['REQUEST_METHOD']==='POST'){

    if(isset($_POST['hapus_id'])){
        if(!verify_csrf_token($_POST['csrf_token'] ?? '')){
            die("token csrf tidak valid.");
        }
        try{
            $idHapus = (int) $_POST['hapus_id'];

            $stmtFoto = $pdo->prepare("SELECT foto_produk FROM produk WHERE id_produk = ?");
            $stmtFoto->execute([$idHapus]);
            $fotoHapus = $stmtFoto->fetchColumn();
            
            $stmt = $pdo->prepare("DELETE FROM produk WHERE id_produk = ?");
            $stmt->execute([(int) $_POST['hapus_id']]);

            delete_uploaded_file($fotoHapus, 'produk');

            header('location: index.php');
        }catch (PDOException $e){
            header('Location: index.php?gagal=1');
        }
        exit;
    }
    
    $id = (int) ($_POST['id_produk'] ?? 0);
    $kode = trim($_POST['kode_produk'] ?? '');

    if($id == 0){
        $stmtKode = $pdo->query("SELECT MAX(id_produk) FROM produk");
        $nomor = (int) $stmtKode->fetchColumn() + 1;
        $kode = 'PRD-' . str_pad($nomor, 2, '0', STR_PAD_LEFT);
    }

    $nama = trim($_POST['nama_produk'] ?? '');
    $satuan = trim($_POST['satuan']) ?? '';
    $idkat = (int) ($_POST['id_kategori'] ?? 0);
    $hargajual = (float) ($_POST['harga_jual'] ?? 0);
    $hargabeli = (float) ($_POST['harga_beli'] ?? 0);
    $stok = (int) ($_POST['stok'] ?? 0);
    $status = $_POST['status'] ?? 'Aktif';

    $cekKategori = $pdo->prepare("SELECT COUNT(*) FROM kategori WHERE id_kategori = ? AND status = 'Aktif'");
    $cekKategori->execute([$idkat]);
    $kategoriAktif = $cekKategori->fetchColumn();

    if(!verify_csrf_token($_POST['csrf_token']?? '')){   
        $error = 'Token Csrf Tidak Valid.';
        } elseif ($kode === '' || $nama === '' || $satuan === '' || $idkat < 1 || !$kategoriAktif || $hargabeli < 0 || $hargajual < 100 || $stok < 0 || !in_array($status, ['Aktif', 'Nonaktif'], true)){
        $error = 'Data belum lengkap atau tidak valid.';
        } else{
        try{
            $fotoLama = null;

            if($id > 0){
                $stmtFoto = $pdo->prepare("SELECT foto_produk FROM produk WHERE id_produk = ?");
                $stmtFoto->execute([$id]);
                $fotoLama = $stmtFoto->fetchColumn();
            }
            $fotoBaru = null;
            $upload = upload_file($_FILES['foto_produk'] ?? [], 'produk');

            if(!$upload['success']){
                throw new Exception($upload['error']);
            }

            $fotoProduk = $upload['filename'] ?? $fotoLama;
            $fotoBaru = $upload['filename'];
            $data = [$idkat, $kode, $nama, $satuan, $hargabeli, $hargajual, $stok, $status, $fotoProduk];
            if($id > 0){
                $sql = "UPDATE produk SET id_kategori=?, kode_produk=?, nama_produk=?, satuan=?, harga_beli=?, harga_jual=?, stok=?, status=?, foto_produk=? WHERE id_produk=?";
                $data[] = $id;
            }else {
                $sql = "INSERT INTO produk (id_kategori, kode_produk, nama_produk, satuan, harga_beli, harga_jual, stok, status, foto_produk) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
            }
            $stmt = $pdo -> prepare($sql);
            $stmt -> execute($data  );
            if(!empty($upload['filename']) && !empty($fotoLama)){
            delete_uploaded_file($fotoLama, 'produk');
            }
            header('location: index.php');
            exit;
            } catch (Exception $e){
                if(!empty($fotoBaru)){
                    delete_uploaded_file($fotoBaru, 'produk');
                }
                $error = 'Gagal menyimpan. Kode produk mungkin sudah dipakai';
            }
    }
}

$kategori = $pdo->query("
    SELECT * FROM kategori
    WHERE status = 'Aktif'
    ORDER BY nama_kategori
")->fetchAll(PDO::FETCH_ASSOC);
$stmtKodePreview = $pdo->query("SELECT MAX(id_produk) FROM produk");
$nomorPreview = (int) $stmtKodePreview->fetchColumn() + 1;
$kodeBerikutnya = 'PRD-' . str_pad($nomorPreview, 2, '0', STR_PAD_LEFT);


?>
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
<?php
$breadcrumbParent = 'Master Data';
$pageTitle = 'Manajemen Produk';
include '../../../includes/header.php';
?>

<main class="app-content">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <h1 class="h3 fw-bold mb-1">Manajemen Produk</h1>
        <p class="text-sage-muted small mb-0" id="produkSummaryText">Kelola katalog barang, harga beli, harga jual, dan ketersediaan stok.</p>
    </div>
    <button type="button" class="btn btn-sage btn-sm px-3 py-2" id="btnAddProduk" data-bs-toggle="modal" data-bs-target="#produkFormModal">
        <i class="bi bi-plus-lg me-1"></i>Tambah Produk
    </button>
    <?php if ($error): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div> <?php endif; ?>
    </div>

    <section class="card sage-card">
    <div class="card-header">
        <form method="GET" class="row g-2 align-items-center">

            <div class="col-md-5">
                <div class="input-group input-group-sm">
                    <span class="input-group-text"><i class="bi bi-search"></i></span>
                    <input type="search" class="form-control" name="q" value="<?= htmlspecialchars($search) ?>" id="searchProduk" placeholder="Cari kode, nama, atau kategori...">
                </div>
            </div>
            <div class="col-6 col-md-3">
                <select class="form-select form-select-sm" name="kategori" onchange="this.form.submit()" id="filterKategori" aria-label="Filter kategori produk">
                <option value="">Semua Kategori</option>
                <?php foreach($kategori as $k): ?>
                    <option value="<?= (int) $k['id_kategori'] ?>" <?= $filterkategori === (int) $k['id_kategori'] ? 'selected' : '' ?>><?= htmlspecialchars($k['nama_kategori']) ?></option>
                <?php endforeach; ?>
                </select>
            </div>
            <div class="col-6 col-md-2">
                <select class="form-select form-select-sm" name="stok" onchange="this.form.submit()" id="filterStok">
                    <option value="">Semua Stok</option>
                    <option value="tersedia" <?= $filterstok === 'tersedia' ? 'selected' : '' ?>>Tersedia</option>
                    <option value="menipis" <?= $filterstok === 'menipis' ? 'selected' : '' ?>>Menipis / Kritis</option>
                    <option value="habis" <?= $filterstok === 'habis' ? 'selected' : '' ?>>Habis</option>
                </select>
            </div>
            <div class="col-md-2 text-md-end">
                <a href="index.php" class="btn btn-outline-sage btn-sm w-100 w-md-auto" id="resetFilterBtn">
                <i class="bi bi-arrow-counterclockwise me-1"></i>Reset
                </a>
            </div>  
            </form>
        
    </div>

    <div class="table-responsive">
        <table class="table table-sage">
        <thead>
            <tr>
            <th>kode produk</th>
            <th>Nama Produk</th>
            <th>Kategori</th>
            <th>Harga jual</th>
            <th>Harga beli</th>
            <th>Stok</th>
            <th>status</th>
            <th class="text-center">Foto</th>
            <th class="text-end">Aksi</th>
            </tr>
        </thead>
        <tbody id="produkTableBody">
            <?php foreach ($produk as $p):?>
                <tr>
                    <td> <?= htmlspecialchars($p['kode_produk']) ?> </td>
                    <td> <?= htmlspecialchars($p['nama_produk']) ?> </td>
                    <td> <?= htmlspecialchars($p['nama_kategori']) ?> </td>
                    <td> Rp <?= number_format($p['harga_jual'],0,',','.') ?> </td>
                    <td> Rp <?= number_format($p['harga_beli'],0,',','.') ?> </td>
                    <td> <?= (int) $p['stok'] ?></td>
                    <td>
                        <span class="badge <?= $p['status'] === 'Aktif' ? 'bg-success' : 'bg-secondary' ?>">
                            <?= htmlspecialchars($p['status']) ?>
                        </span>
                    </td>
                    <td class="text-center">
                        <?php if($p['foto_produk']): ?>
                        <img src="../../../uploads/produk/<?= htmlspecialchars($p['foto_produk']) ?>" width="50" alt="Foto Produk">
                        <?php else: ?>
                            -
                        <?php endif; ?> 
                    </td>
                    <td class="text-end text-nowrap">
                        <button type="button" class="btn btn-sm btn-outline-sage btn-action-icon me-1" title="Detail" data-bs-toggle="modal" data-bs-target="#detailModal" data-produk="<?= htmlspecialchars(json_encode($p)) ?>"><i class="bi bi-eye"></i></button>
                        <button type="button" class="btn btn-sm btn-sage-soft btn-action-icon me-1" title="Edit" data-bs-target="#produkFormModal" data-bs-toggle="modal" data-produk="<?= htmlspecialchars(json_encode($p)) ?>"><i class="bi bi-pencil"></i></button>
                        <form method="POST" class="d-inline">
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(generate_csrf_token()) ?>">
                        <input type="hidden" name="hapus_id" value="<?= (int) $p['id_produk'] ?>">
                        <button type="button" class="btn btn-sm btn-outline-danger btn-action-icon btn-delete-produk"
                        title="Hapus" data-id="<?= (int) $p['id_produk'] ?>"
                        data-nama="<?= htmlspecialchars($p['nama_produk'], ENT_QUOTES) ?>">
                        <i class="bi bi-trash"></i>
                    </button>
                    </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
        </table>
    </div>

    <div class="card-footer bg-transparent border-top d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2 py-3">
        <small class="text-sage-muted" id="paginationInfo">Menampilkan data...</small>
        <nav aria-label="Pagination daftar produk">
            <ul class="pagination pagination-sm mb-0">
                <?php for ($i = 1; $i <= $totalpages; $i++): ?>
                    <li class="page-item <?= $i === $page ? 'active' : '' ?>"><a class="page-link" href="?<?= htmlspecialchars(http_build_query(array_merge($_GET, ['page' => $i]))) ?>"><?= $i ?></a></li>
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

<!-- Modal Tambah -->
<div class="modal fade" id="produkFormModal" tabindex="-1" aria-labelledby="produkFormModalLabel" aria-hidden="true">
<div class="modal-dialog modal-dialog-centered modal-lg">
<div class="modal-content">
    <form id="produkForm" class="needs-validation" novalidate method="POST" enctype="multipart/form-data">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(generate_csrf_token())?>">
    <div class="modal-header">
        <h5 class="modal-title fw-bold" id="produkFormModalLabel">Tambah Produk Baru</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
    </div>
    <div class="modal-body">
        <div class="row g-3">
        <div class="col-md-4">
            <label for="produkSku" class="form-label">Kode Produk</label>
            <input type="text" class="form-control" id="produkSku" name="kode_produk" value="<?= htmlspecialchars($kodeBerikutnya) ?>" readonly>
            <div class="invalid-feedback">Kode Produk wajib diisi.</div>
        </div>
        <div class="col-md-8">
            <label for="produkNama" class="form-label">Nama Produk</label>
            <input type="text" class="form-control" id="produkNama" name="nama_produk" required minlength="3" placeholder="Masukkan nama produk">
            <div class="invalid-feedback">Nama produk minimal 3 karakter.</div>
        </div>
        <div class="col-md-6">
            <label for="produkKategori" class="form-label">Kategori</label>
            <select class="form-select" id="produkKategori" name="id_kategori" required>
                <?php foreach($kategori as $k): ?>
                    <option value="<?=(int) $k['id_kategori'] ?>"><?= htmlspecialchars($k['nama_kategori']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-6">
            <label for="produkSatuan" class="form-label">Satuan</label>
            <input type="text" class="form-control" id="produkSatuan" name="satuan" required placeholder="pcs, btl, pack">
            <div class="invalid-feedback">Satuan produk wajib diisi.</div>
        </div>
        <div class="col-md-6">
            <label for="produkHargaBeli" class="form-label">Harga Beli (Rp)</label>
            <input type="number" class="form-control" id="produkHargaBeli" name="harga_beli" min="0" required placeholder="0">
            <div class="invalid-feedback">Harga beli tidak boleh negatif.</div>
        </div>
        <div class="col-md-6">
            <label for="produkHargaJual" class="form-label">Harga Jual (Rp)</label>
            <input type="number" class="form-control" id="produkHargaJual" name="harga_jual" min="100" required placeholder="0">
            <div class="invalid-feedback">Harga jual minimal Rp 100.</div>
        </div>
        <div class="col-md-12">
            <label for="produkStok" class="form-label">Stok</label>
            <input type="number" class="form-control" id="produkStok" name="stok" min="0" required placeholder="0">
            <div class="invalid-feedback">Stok minimal 0.</div>
        </div>
        <div class="col-md-12">
            <label for="produkStatus" class="form-label">Status Produk</label>
            <select class="form-select" id="produkStatus" name="status" required>
                <option value="Aktif">Aktif</option>
                <option value="Nonaktif">Nonaktif</option>
            </select>
        </div>
        <div class="col-md-12 rw-md-4">
            <label for="GambarProduk" class="form-label">Gambar Produk</label>
            <input type="file" class="form-control" id="GambarProduk" name="foto_produk" accept="image/jpeg,image/png,image/gif">
            <div class="invalid-feedback">Hanya menerima bentuk PNG, JPEG.</div>
        </div>
        </div>
    </div>
    <div class="modal-footer">
        <button type="button" class="btn btn-outline-sage btn-sm" data-bs-dismiss="modal">Batal</button>
        <button type="submit" class="btn btn-sage btn-sm"><i class="bi bi-check2 me-1"></i>Simpan Produk</button>
    </div>

    <!-- Edit Produk -->
    <input type="hidden" name="id_produk" id="produkId">
    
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
            <form method="POST" id="deleteProdukForm">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold text-danger" id="deleteModalLabel">
                        <i class="bi bi-exclamation-triangle me-2"></i>Hapus Produk
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body small">
                    Yakin ingin menghapus produk <strong id="deleteItemName">produk ini</strong>?
                    Data yang dihapus tidak dapat dikembalikan.
                </div>
                <div class="modal-footer">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(generate_csrf_token()) ?>">
                    <input type="hidden" name="hapus_id" id="deleteProdukId">
                    <button type="button" class="btn btn-light btn-sm border" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger btn-sm">Ya, Hapus</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="../../../assets/js/app.js"></script>
<script>
document.getElementById('produkFormModal').addEventListener('show.bs.modal', function (e) {
    const data = e.relatedTarget.dataset.produk;
    const p = data ? JSON.parse(data): {};
    document.getElementById('produkId').value = p.id_produk || "";
    document.getElementById('produkSku').value = data ? (p.kode_produk || "") : <?= json_encode($kodeBerikutnya) ?>;
    document.getElementById('produkNama').value = p.nama_produk  || "";
    if (p.id_kategori) document.getElementById('produkKategori').value = p.id_kategori;
    document.getElementById('produkSatuan').value = p.satuan || "";
    document.getElementById('produkHargaBeli').value = p.harga_beli || "";
    document.getElementById('produkHargaJual').value = p.harga_jual || "";
    document.getElementById('produkStok').value = p.stok || "";
    document.getElementById('produkStatus').value = p.status || "Aktif";
    document.getElementById('produkFormModalLabel').textContent = data ? "Edit Produk" : "Tambah Produk Baru";
});
    document.getElementById('detailModal').addEventListener('show.bs.modal', function (e) {
    const p = JSON.parse(e.relatedTarget.dataset.produk);
    document.getElementById('detailModalBody').innerText =
        'Kode: ' + p.kode_produk + '\n' +
        'Nama: ' + p.nama_produk + '\n' +
        'Kategori: ' + p.nama_kategori + '\n' +
        'Satuan: ' + p.satuan + '\n' +
        'Harga Beli: Rp ' + Number(p.harga_beli).toLocaleString('id-ID') + '\n' +
        'Harga Jual: Rp ' + Number(p.harga_jual).toLocaleString('id-ID') + '\n' +
        'Stok: ' + p.stok + '\n' +
        'Status: ' + p.status;
});
document.querySelectorAll('.btn-delete-produk').forEach(function (button) {
    button.addEventListener('click', function () {
        document.getElementById('deleteProdukId').value = this.dataset.id;
        document.getElementById('deleteItemName').textContent = this.dataset.nama;

        const modal = new bootstrap.Modal(document.getElementById('deleteModal'));
        modal.show();
    });
});
</script>
</body>
</html>