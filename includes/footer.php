
<?php
$footerRole = $footerRole ?? 'Admin Back Office (Frontend Preview)';
?>

<footer class="app-footer d-flex flex-column flex-sm-row justify-content-between gap-2">
  <span>Koperasi Sekolah Mandiri &mdash; SMA Negeri 1 Harapan</span>
  <span>Panel <?= htmlspecialchars($footerRole); ?></span>
</footer>
