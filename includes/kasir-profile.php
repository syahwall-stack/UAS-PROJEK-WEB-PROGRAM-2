<?php
$queryKasir = "SELECT nama_lengkap FROM users WHERE id = ?";
$stmtKasir = $pdo->prepare($queryKasir);
$stmtKasir->execute([$_SESSION['user_id']]);
$kasirLogin = $stmtKasir->fetch(PDO::FETCH_ASSOC);

$namaKasir = $kasirLogin['nama_lengkap'] ?? 'Kasir';
$inisialKasir = strtoupper(
    implode('', array_map(
        fn($kata) => $kata[0],
        array_slice(explode(' ', trim($namaKasir)), 0, 2)
    ))
); 