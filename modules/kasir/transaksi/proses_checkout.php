<?php
require_once '../../../includes/auth_check.php';
require_once __DIR__ . '/../../../config/database.php';
require_once __DIR__ . '/../../../includes/csrf.php';
require_once __DIR__ . '/../../../includes/upload.php';

require_role('kasir');

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode([
        'success' => false,
        'message' => 'Metode request tidak diizinkan.'
    ]);
    exit;
}

$token = $_POST['csrf_token'] ?? '';

if (!verify_csrf_token($token)) {
    http_response_code(403);
    echo json_encode([
        'success' => false,
        'message' => 'Token keamanan tidak valid. Silakan refresh halaman.'
    ]);
    exit;
}

// Ambil data checkout
$keranjang = json_decode($_POST['keranjang'] ?? '', true);
$idAnggota = $_POST['id_anggota'] ?? null;
$metodePembayaran = $_POST['metode_pembayaran'] ?? '';

// Validasi keranjang
if (!is_array($keranjang) || empty($keranjang)) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => 'Keranjang belanja masih kosong.'
    ]);
    exit;
}

// Validasi metode pembayaran
if (!in_array($metodePembayaran, ['tunai', 'non_tunai'], true)) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => 'Metode pembayaran tidak valid.'
    ]);
    exit;
}

// Validasi anggota
if ($idAnggota !== null && $idAnggota !== '' && $idAnggota !== 'umum') {
    $stmtAnggota = $pdo->prepare("
        SELECT id_anggota
        FROM anggota
        WHERE id_anggota = ? AND status_aktif = 1
    ");

    $stmtAnggota->execute([$idAnggota]);

    if (!$stmtAnggota->fetch()) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'message' => 'Anggota tidak ditemukan atau sudah tidak aktif.'
        ]);
        exit;
    }
} else {
    $idAnggota = null;
}
$buktiPembayaran = null;

// Mulai transaksi database
$pdo->beginTransaction();
try {

// Gabungkan produk dengan SKU yang sama
$keranjangGabungan = [];

foreach ($keranjang as $item) {
    $sku = trim($item['sku'] ?? '');
    $qty = filter_var($item['qty'] ?? null, FILTER_VALIDATE_INT);

    if ($sku === '' || $qty === false || $qty <= 0) {
        throw new Exception('Data produk atau jumlah barang tidak valid.');
    }

    if (!isset($keranjangGabungan[$sku])) {
        $keranjangGabungan[$sku] = 0;
    }

    $keranjangGabungan[$sku] += $qty;
}

// Validasi produk dan stok
$detailProduk = [];
$subtotal = 0;

foreach ($keranjangGabungan as $sku => $qty) {
    $sku = trim($item['sku'] ?? '');
    $qty = filter_var($item['qty'] ?? null, FILTER_VALIDATE_INT);

    if ($sku === '' || $qty === false || $qty <= 0) {
        throw new Exception('Data produk atau jumlah barang tidak valid.');
    }

    $queryProduk = "
        SELECT
            p.id_produk,
            p.kode_produk,
            p.nama_produk,
            p.harga_jual,
            p.stok
        FROM produk p
        INNER JOIN kategori k ON p.id_kategori = k.id_kategori
        WHERE p.kode_produk = ?
        AND p.status = 'Aktif'
        AND k.status = 'Aktif'
        FOR UPDATE
    ";

    $stmtProduk = $pdo->prepare($queryProduk);
    $stmtProduk->execute([$sku]);
    $produk = $stmtProduk->fetch(PDO::FETCH_ASSOC);

    if (!$produk) {
        throw new Exception("Produk dengan kode $sku tidak ditemukan.");
    }

    if ($qty > $produk['stok']) {
        throw new Exception("Stok {$produk['nama_produk']} tidak mencukupi.");
    }

    $harga = (float) $produk['harga_jual'];
    $totalProduk = $harga * $qty;

    $detailProduk[] = [
        'id_produk' => $produk['id_produk'],
        'nama_produk' => $produk['nama_produk'],
        'qty' => $qty,
        'harga_satuan' => $harga,
        'subtotal' => $totalProduk
    ];

    $subtotal += $totalProduk;
}

// Ambil data pembayaran
$diskonInput = $_POST['diskon_anggota'] ?? '0';

if (!in_array($diskonInput, ['0', '1'], true)) {
    throw new Exception('Data diskon tidak valid.');
}

$diskonAnggota = $diskonInput === '1';
$diskon = ($idAnggota !== null && $diskonAnggota)
    ? round($subtotal * 0.05)
    : 0;

$uangDibayarInput = $_POST['uang_dibayar'] ?? null;

if (
    $uangDibayarInput === null ||
    !is_numeric($uangDibayarInput) ||
    !is_finite((float) $uangDibayarInput) ||
    (float) $uangDibayarInput < 0
) {
    throw new Exception('Nominal pembayaran tidak valid.');
}

$uangDibayar = (float) $uangDibayarInput;

// Validasi diskon
if ($diskon < 0 || $diskon > $subtotal) {
    throw new Exception('Nominal diskon tidak valid.');
}

// Hitung total pembayaran
$totalBayar = $subtotal - $diskon;
$kembalian = 0;

// Validasi pembayaran tunai
if ($metodePembayaran === 'tunai') {
    if ($uangDibayar < $totalBayar) {
    throw new Exception('Uang pembayaran masih kurang.');
}

    $kembalian = $uangDibayar - $totalBayar;
} else {
    // Pembayaran non-tunai harus sesuai total
    $uangDibayar = $totalBayar;
    $kembalian = 0;
}

// Validasi bukti pembayaran non-tunai
if ($metodePembayaran === 'non_tunai') {
    if (!isset($_FILES['bukti_pembayaran'])) {
        throw new Exception('Bukti pembayaran wajib diunggah.');
    }

    if ($_FILES['bukti_pembayaran']['error'] !== UPLOAD_ERR_OK) {
        throw new Exception('Gagal mengunggah bukti pembayaran.');
    }

        $hasilUpload = upload_file(
            $_FILES['bukti_pembayaran'],
            'pembayaran'
        );

    if (!$hasilUpload['success']) {
    throw new Exception($hasilUpload['error']);
    }

    if (
    $hasilUpload['filename'] === null ||
    !in_array(
        strtolower(pathinfo($hasilUpload['filename'], PATHINFO_EXTENSION)),
        ['jpg', 'jpeg', 'png'],
        true
    )
) {
    delete_uploaded_file($hasilUpload['filename'], 'pembayaran');
    throw new Exception('Bukti pembayaran hanya boleh JPG atau PNG.');
}

    $buktiPembayaran = $hasilUpload['filename'];
}

// Buat nomor invoice unik
$noInvoice = 'TRX-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(6)));

// Simpan transaksi utama
$queryTransaksi = "
    INSERT INTO transaksi (
        no_invoice,
        id_anggota,
        id_kasir,
        subtotal,
        total_bayar,
        metode_pembayaran,
        diskon,
        uang_dibayar,
        kembalian,
        bukti_pembayaran
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
";

$stmtTransaksi = $pdo->prepare($queryTransaksi);
$stmtTransaksi->execute([
    $noInvoice,
    $idAnggota,
    $_SESSION['user_id'],
    $subtotal,
    $totalBayar,
    $metodePembayaran,
    $diskon,
    $uangDibayar,
    $kembalian,
    $buktiPembayaran
]);

$idTransaksi = $pdo->lastInsertId();

// Simpan detail setiap produk
$queryDetail = "
    INSERT INTO detail_transaksi (
        id_transaksi,
        id_produk,
        qty,
        harga_satuan,
        subtotal
    ) VALUES (?, ?, ?, ?, ?)
";

$stmtDetail = $pdo->prepare($queryDetail);

foreach ($detailProduk as $item) {
    $stmtDetail->execute([
        $idTransaksi,
        $item['id_produk'],
        $item['qty'],
        $item['harga_satuan'],
        $item['subtotal']
    ]);
}

// Kurangi stok setiap produk
$queryStok = "
    UPDATE produk
    SET stok = stok - ?
    WHERE id_produk = ?
      AND stok >= ?
";

$stmtStok = $pdo->prepare($queryStok);

foreach ($detailProduk as $item) {
    $stmtStok->execute([
        $item['qty'],
        $item['id_produk'],
        $item['qty']
    ]);

    if ($stmtStok->rowCount() === 0) {
        throw new Exception(
            "Stok {$item['nama_produk']} tidak mencukupi."
        );
    }
}

// Simpan seluruh perubahan ke database
$pdo->commit();

// Kirim respons berhasil
echo json_encode([
    'success' => true,
    'message' => 'Transaksi berhasil disimpan.',
    'no_invoice' => $noInvoice,
    'id_transaksi' => $idTransaksi,
    'subtotal' => $subtotal,
    'diskon' => $diskon,
    'total_bayar' => $totalBayar,
    'uang_dibayar' => $uangDibayar,
    'kembalian' => $kembalian
]);

} catch (Throwable $e) {
    // Batalkan seluruh perubahan jika terjadi kegagalan
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    // Hapus bukti pembayaran jika sudah terunggah
    if ($buktiPembayaran !== null) {
        delete_uploaded_file($buktiPembayaran, 'pembayaran');
    }

    http_response_code(500);

    echo json_encode([
        'success' => false,
        'message' => 'Transaksi gagal diproses.'
    ]);
}