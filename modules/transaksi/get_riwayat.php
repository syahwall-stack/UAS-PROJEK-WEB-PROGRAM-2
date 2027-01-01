<?php
require_once '../../includes/auth_check.php';
require_role('admin');

require_once '../../config/database.php';

header('Content-Type: application/json');

try {
    $query = "SELECT
                t.id_transaksi,
                t.no_invoice,
                t.id_anggota,
                t.subtotal,
                t.diskon,
                t.total_bayar,
                t.metode_pembayaran,
                t.uang_dibayar,
                t.kembalian,
                t.bukti_pembayaran,
                t.status,
                t.tanggal_transaksi,
                u.nama_lengkap AS nama_kasir
            FROM transaksi t
            LEFT JOIN users u ON t.id_kasir = u.id
            ORDER BY t.tanggal_transaksi DESC";

    $stmt = $pdo->prepare($query);
    $stmt->execute();

    $transaksi = $stmt->fetchAll(PDO::FETCH_ASSOC);
    foreach ($transaksi as &$trx) {
    $queryDetail = "SELECT
                        p.nama_produk AS nama,
                        dt.harga_satuan AS harga,
                        dt.qty
                    FROM detail_transaksi dt
                    JOIN produk p ON dt.id_produk = p.id_produk
                    WHERE dt.id_transaksi = ?";

    $stmtDetail = $pdo->prepare($queryDetail);
    $stmtDetail->execute([$trx['id_transaksi']]);

    $trx['items'] = $stmtDetail->fetchAll(PDO::FETCH_ASSOC);
}

unset($trx);

    echo json_encode([
        'success' => true,
        'data' => $transaksi
    ]);

} catch (PDOException $e) {
    http_response_code(500);

    echo json_encode([
        'success' => false,
        'message' => 'Gagal mengambil data transaksi.'
    ]);
}