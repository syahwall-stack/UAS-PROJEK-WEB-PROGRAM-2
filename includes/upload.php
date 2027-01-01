<?php

// Konfigurasi dasar upload
define('UPLOAD_MAX_SIZE', 2 * 1024 * 1024); // 2MB
define('UPLOAD_ALLOWED_MIME', [
  'image/jpeg' => 'jpg',
  'image/png' => 'png',
  'image/gif' => 'gif'
]);

// Mengunggah satu file ke folder uploads/{subfolder}/.
// Return: ['success' => true, 'filename' => 'xxxx.jpg']
// Return: ['success' => false, 'error' => 'pesan error']
function upload_file(array $file, string $subfolder): array
{
  // Tidak ada file dipilih
  if (!isset($file['error']) || $file['error'] === UPLOAD_ERR_NO_FILE) {
    return ['success' => true, 'filename' => null];
  }

  if ($file['error'] !== UPLOAD_ERR_OK) {
    return ['success' => false, 'error' => 'Terjadi kesalahan saat mengunggah file (kode ' . $file['error'] . ').'];
  }

  if ($file['size'] > UPLOAD_MAX_SIZE) {
    return ['success' => false, 'error' => 'Ukuran file terlalu besar. Maksimal 2MB.'];
  }

  // Validasi tipe MIME asli file
  $finfo = finfo_open(FILEINFO_MIME_TYPE);
  $mimeType = finfo_file($finfo, $file['tmp_name']);
  finfo_close($finfo);

  if (
    $subfolder === 'pembayaran' &&
    !in_array($mimeType, ['image/jpeg', 'image/png'], true)
) {
    return ['success' => false, 'error' => 'Bukti pembayaran hanya boleh JPG atau PNG.'];
}

  if (!array_key_exists($mimeType, UPLOAD_ALLOWED_MIME)) {
    return ['success' => false, 'error' => 'Format file tidak diizinkan. Gunakan JPG, PNG, dan GIF.'];
  }

  if (!is_uploaded_file($file['tmp_name'])) {
    return ['success' => false, 'error' => 'File tidak valid.'];
  }

  $baseDir = realpath(__DIR__ . '/..') . '/uploads/' . $subfolder;
  if (!is_dir($baseDir)) {
    mkdir($baseDir, 0755, true);
  }

  // Nama file diacak ulang supaya aman dari path traversal dan tabrakan nama
  $ext = UPLOAD_ALLOWED_MIME[$mimeType];
  $newFilename = bin2hex(random_bytes(16)) . '.' . $ext;
  $targetPath = $baseDir . '/' . $newFilename;

  if (!move_uploaded_file($file['tmp_name'], $targetPath)) {
    return ['success' => false, 'error' => 'Gagal menyimpan file ke server.'];
  }

  return ['success' => true, 'filename' => $newFilename];
}

// Menhapus file dari folder uploads/{subfolder}/ (dipakai saat edit atau hapus data)
function delete_uploaded_file(?string $filename, string $subfolder): void
{
  if (empty($filename)) {
    return;
  }

  $path = realpath(__DIR__ . '/..') . '/uploads/' . $subfolder . '/' . basename($filename);
  if (is_file($path)) {
    unlink($path);
  }
}
