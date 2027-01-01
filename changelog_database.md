# Changelog Database — Koperasi Sekolah Mandiri

Dokumentasi perubahan struktur database `db_koperasi`.

## 1. Tabel `kategori`

### Penambahan kolom

| Nama Kolom | Tipe Data | Keterangan |
|---|---|---|
| `gambar` | VARCHAR(255) | Menyimpan nama file gambar kategori |

### SQL penambahan gambar

```sql
ALTER TABLE kategori
ADD COLUMN gambar VARCHAR(255) DEFAULT NULL;
```

Folder penyimpanan gambar: `uploads/kategori/`

## 2. Tabel `produk`

### Penambahan kolom

| Nama Kolom | Tipe Data | Keterangan |
|---|---|---|
| `status` | ENUM('Aktif', 'Nonaktif') | Menentukan apakah produk aktif atau nonaktif |

### SQL

```sql
ALTER TABLE produk
ADD COLUMN status ENUM('Aktif', 'Nonaktif')
NOT NULL DEFAULT 'Aktif';
```

## Catatan

- Dokumentasi ini mencatat perubahan struktur database selama pengembangan.
- Tipe data kolom lainnya perlu disesuaikan dengan SQL aktual yang digunakan.
- Sebelum menjalankan tolong diperhatikan dan disesuaikan terlebih dahulu masing masing databasenya.
