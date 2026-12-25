
<?php
// Pengaturan halaman
$pageTitle = $pageTitle ?? 'Koperasi Sekolah Mandiri';
$pageDescription = $pageDescription ?? 'Sistem Informasi Koperasi Sekolah Mandiri';
$roleClass = $roleClass ?? 'role-kasir';

// Path menuju folder utama project
$basePath = $basePath ?? '../../../';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?= htmlspecialchars($pageDescription) ?>">

    <title><?= htmlspecialchars($pageTitle) ?> — Koperasi Sekolah Mandiri</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link href="<?= $basePath ?>assets/css/css.css" rel="stylesheet">
</head>

<body class="<?= htmlspecialchars($roleClass) ?>">
