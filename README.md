# UAS-PROJEK-WEB-PROGRAM-2

Proyek yang dibangun 1. muhammad hiftzam rifqy rahmat syahwall 2.Rizkita Cahya Munggaran 3. Maulina Nabilla Amalia Restiadi 4. Raihan Aditya

## Database Update – Tabel Kategori

### Perubahan Struktur Tabel

Dilakukan penambahan tiga kolom baru pada tabel `kategori` menggunakan perintah SQL berikut:

```sql
ALTER TABLE kategori
  ADD kode_kategori VARCHAR(20) NOT NULL UNIQUE AFTER id_kategori,
  ADD deskripsi TEXT DEFAULT NULL,
  ADD status ENUM('Aktif','Nonaktif') NOT NULL DEFAULT 'Aktif';
```

### Detail Perubahan

| Kolom           | Tipe Data   | Keterangan                                                                         |
| --------------- | ----------- | ---------------------------------------------------------------------------------- |
| `kode_kategori` | VARCHAR(20) | Menyimpan kode unik untuk setiap kategori. Wajib diisi dan tidak boleh duplikat.   |
| `deskripsi`     | TEXT        | Menyimpan informasi atau penjelasan tambahan mengenai kategori. Boleh dikosongkan. |
| `status`        | ENUM        | Menentukan status kategori, yaitu Aktif atau Nonaktif. Default bernilai Aktif.     |

### Alasan Perubahan

1. **Penambahan `kode_kategori`**  
   Untuk memberikan identitas berupa kode unik pada setiap kategori sehingga memudahkan proses identifikasi dan pengelolaan data kategori.

2. **Penambahan `deskripsi`**  
   Untuk menyediakan informasi tambahan mengenai kategori agar pengelompokan data menjadi lebih jelas dan informatif.

3. **Penambahan `status`**  
   Untuk memungkinkan pengelolaan kategori berdasarkan status aktif dan nonaktif tanpa harus menghapus data kategori dari database.

### Dampak Perubahan

- Setiap kategori baru wajib memiliki kode kategori yang unik.
- Kategori dapat memiliki deskripsi tambahan.
- Kategori dapat dinonaktifkan tanpa menghapus data dari database.
- Kategori baru secara otomatis memiliki status `Aktif` apabila status tidak ditentukan saat penyimpanan.
