/**
 * Koperasi Sekolah Mandiri — Login Page Interaction (Frontend Preview)
 */
(function () {
  'use strict';

  document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('loginForm');
    const roleSelect = document.getElementById('loginRole');
    const togglePasswordBtn = document.getElementById('togglePasswordBtn');
    const passwordInput = document.getElementById('loginPassword');

    // Toggle tampilkan / sembunyikan kata sandi
    if (togglePasswordBtn && passwordInput) {
      togglePasswordBtn.addEventListener('click', () => {
        const isPassword = passwordInput.getAttribute('type') === 'password';
        passwordInput.setAttribute('type', isPassword ? 'text' : 'password');
        const icon = togglePasswordBtn.querySelector('i');
        if (icon) {
          icon.classList.toggle('bi-eye', !isPassword);
          icon.classList.toggle('bi-eye-slash', isPassword);
        }
        togglePasswordBtn.setAttribute('aria-label', isPassword ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
      });
    }

    // Validasi & simulasi navigasi sesuai role (tanpa autentikasi server)
    window.KoperasiApp.attachFormValidation(form, () => {
      const role = roleSelect ? roleSelect.value : 'admin';
      const targetUrl = role === 'kasir' ? 'modules/kasir/dashboard/index.php' : 'modules/dashboard/index.php';
      const roleLabel = role === 'kasir' ? 'Kasir (Point of Sale)' : 'Admin (Back Office)';

      window.KoperasiApp.showToast(
        `Validasi frontend berhasil. Mengarahkan pratinjau ke panel ${roleLabel}. (Tanpa autentikasi server)`,
        'success',
        'Mode Pratinjau'
      );

      setTimeout(() => {
        window.location.href = targetUrl;
      }, 900);
    });
  });
})();
