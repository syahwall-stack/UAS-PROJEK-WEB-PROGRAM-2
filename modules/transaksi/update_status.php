<?php
require_once '../../includes/auth_check.php';
require_once '../../config/database.php';

header('Content-Type: application/json');

require_role('admin');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode([
        'success' => false,
        'message' => 'Metode tidak diizinkan.'
    ]);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);

$idTransaksi = $data['id_transaksi'] ?? null;
$status = $data['status'] ?? '';

if (!$idTransaksi || !in_array($status, ['selesai', 'batal'], true)) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => 'Data transaksi tidak valid.'
    ]);
    exit;
}

$stmt = $pdo->prepare(
    "UPDATE transaksi SET status = ? WHERE id_transaksi = ?"
);

$stmt->execute([$status, $idTransaksi]);

echo json_encode([
    'success' => true,
    'message' => 'Status transaksi berhasil diperbarui.'
]);