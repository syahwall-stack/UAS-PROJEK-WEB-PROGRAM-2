<?php
require_once __DIR__ . '/../config/database.php';

$queryAdmin = "SELECT nama_lengkap FROM users WHERE id = ?";
$stmtAdmin = $pdo->prepare($queryAdmin);
$stmtAdmin->execute([$_SESSION['user_id']]);
$adminLogin = $stmtAdmin->fetch(PDO::FETCH_ASSOC);

$namaAdmin = $adminLogin['nama_lengkap'] ?? 'Admin';

$kataNama = preg_split('/\s+/', trim($namaAdmin));

$inisialAdmin = strtoupper(
    substr($kataNama[0] ?? 'A', 0, 1) .
    (isset($kataNama[1]) ? substr($kataNama[1], 0, 1) : '')
);