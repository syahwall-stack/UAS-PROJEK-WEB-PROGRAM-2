<?php
session_start();

require_once 'config/database.php';
require_once 'includes/csrf.php';
require_once 'includes/auth_check.php';

$csrfToken = generate_csrf_token();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Memeriksa token CSRF
    $token = $_POST['csrf_token'] ?? '';

    if (!verify_csrf_token($token)) {
        $error = 'Token CSRF tidak valid. Silakan muat ulang halaman.';
    } else {

        // Mengambil data dari form
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        // Memastikan semua kolom terisi
        if ($username === '' || $password === '') {
            $error = 'Username dan password wajib diisi.';
        } else {

            // Mencari akun berdasarkan username
            $query = "SELECT id, nama_lengkap, username, password, role
                      FROM users
                      WHERE username = :username
                      LIMIT 1";

            $stmt = $pdo->prepare($query);
            $stmt->execute([
                ':username' => $username
            ]);

            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            // Memeriksa username dan password
            if (!$user || !password_verify($password, $user['password'])) {
                $error = 'Username atau password salah.';
            } else {

                // Memperbarui ID session setelah login
                session_regenerate_id(true);

                // Menyimpan data pengguna ke session
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['nama_lengkap'] = $user['nama_lengkap'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['role'] = $user['role'];

                // Mengarahkan pengguna sesuai role
                if ($user['role'] === 'admin') {
                    header('Location: modules/dashboard/index.php');
                } else {
                    header('Location: modules/kasir/dashboard/index.php');
                }

                exit;
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Halaman masuk Sistem Informasi Koperasi Sekolah Mandiri untuk peran Admin dan Kasir.">
  <title>Masuk — Koperasi Sekolah Mandiri</title>
  <!-- Google Fonts: Plus Jakarta Sans -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <!-- Bootstrap 5 CSS & Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <!-- Custom Gentle Sage Green CSS -->
  <link href="assets/css/css.css" rel="stylesheet">
</head>
<body class="auth-page">
  <main class="auth-shell">
    <div class="row g-0">
      <!-- Brand Panel -->
      <aside class="col-lg-5 auth-brand-panel" aria-label="Informasi Koperasi Sekolah">
        <div>
          <div class="d-flex align-items-center gap-3 mb-4">
            <img src="assets/images/logo-koperasi.svg" alt="Logo Koperasi Sekolah Mandiri" class="auth-brand-logo shadow-sm">
            <div>
              <strong class="d-block fs-6 lh-sm">Koperasi Sekolah Mandiri</strong>
              <small class="text-white-50">SMA Negeri 1 Harapan</small>
            </div>
          </div>

          <h1 class="h3 fw-bold mb-3">Sistem Informasi Koperasi Sekolah</h1>
          <p class="small mb-4" style="color: #E7EFE2;">
            Platform operasional terpadu untuk pengelolaan master data, keanggotaan, persediaan barang, dan transaksi penjualan Point of Sale (POS).
          </p>

          <div class="d-grid gap-2">
            <div class="auth-feature-item">
              <i class="bi bi-database-check fs-5 flex-shrink-0"></i>
              <span>Manajemen anggota, kategori, dan stok produk terstruktur</span>
            </div>
            <div class="auth-feature-item">
              <i class="bi bi-calculator fs-5 flex-shrink-0"></i>
              <span>Antarmuka kasir POS cepat dengan kalkulasi kembalian otomatis</span>
            </div>
            <div class="auth-feature-item">
              <i class="bi bi-graph-up-arrow fs-5 flex-shrink-0"></i>
              <span>Pemantauan riwayat transaksi dan grafik penjualan interaktif</span>
            </div>
          </div>
        </div>

        <div class="pt-4 mt-4 border-top border-light border-opacity-25">
          <small style="color: #DCE4D6;">Identitas Visual: Modern Minimalist &mdash; Gentle Sage Green</small>
        </div>
      </aside>

      <!-- Form Panel -->
      <section class="col-lg-7 auth-form-panel" aria-labelledby="loginHeading">
        <header class="mb-4">
          <span class="badge badge-sage mb-2"><i class="bi bi-shield-lock me-1"></i>Multi-Role Access</span>
          <h2 id="loginHeading" class="h4 fw-bold mb-1">Masuk ke Sistem</h2>
          <p class="text-sage-muted small mb-0">Masukkan kredensial akun Anda untuk menuju panel sesuai peran.</p>
          <?php if ($error !== ''): ?>
            <div class="alert alert-danger small" role="alert">
            <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?>
            </div>
            <?php endif; ?>
        </header>

        <form id="loginForm" class="needs-validation" method="POST" action="login.php" novalidate>
            <input type="hidden" name="csrf_token"value="<?= htmlspecialchars($csrfToken); ?>">
          <div class="mb-3">
            <label for="loginUsername" class="form-label">Username atau NIP/NIS</label>
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-person"></i></span>
              <input type="text" name="username" class="form-control" id="loginUsername" placeholder="Contoh: admin.koperasi" autocomplete="username" required minlength="3">
              <div class="invalid-feedback">Username wajib diisi minimal 3 karakter.</div>
            </div>
          </div>

          <div class="mb-3">
            <label for="loginPassword" class="form-label">Kata Sandi</label>
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-lock"></i></span>
              <input type="password" name="password" class="form-control" id="loginPassword" placeholder="Masukkan kata sandi" autocomplete="current-password" required minlength="4">
              <button class="btn btn-outline-secondary" type="button" id="togglePasswordBtn" aria-label="Tampilkan kata sandi">
                <i class="bi bi-eye"></i>
              </button>
              <div class="invalid-feedback">Kata sandi wajib diisi minimal 4 karakter.</div>
            </div>
          </div>

          <div class="d-flex justify-content-between align-items-center mb-4">
            <div class="form-check">
              <input class="form-check-input" type="checkbox" id="rememberMe">
              <label class="form-check-label small text-sage-muted" for="rememberMe">Ingat perangkat ini</label>
            </div>
            <button type="button" class="btn btn-link btn-sm p-0 text-decoration-none text-sage" data-bs-toggle="modal" data-bs-target="#forgotPasswordModal">
              Lupa kata sandi?
            </button>
          </div>

          <button type="submit" class="btn btn-sage w-100 py-2">
            <i class="bi bi-box-arrow-in-right me-2"></i>Masuk ke Dashboard
          </button>
        </form>
      </section>
    </div>
  </main>

  <!-- Modal Bantuan Kata Sandi -->
  <div class="modal fade" id="forgotPasswordModal" tabindex="-1" aria-labelledby="forgotPasswordModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title fw-bold" id="forgotPasswordModalLabel"><i class="bi bi-key me-2 text-sage"></i>Bantuan Akses Akun</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
        </div>
        <div class="modal-body small text-sage-muted">
          <p class="mb-2">Pengaturan ulang kata sandi memerlukan verifikasi melalui pengurus utama atau administrator Koperasi Sekolah Mandiri.</p>
          <p class="mb-0">Pada tahap frontend ini, fitur reset kata sandi belum terhubung ke server/email.</p>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-sage btn-sm" data-bs-dismiss="modal">Mengerti</button>
        </div>
      </div>
    </div>
  </div>

  <!-- Bootstrap 5 JS Bundle & App Scripts -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="assets/js/app.js"></script>
  <script src="assets/js/login.js"></script>
</body>
</html>
