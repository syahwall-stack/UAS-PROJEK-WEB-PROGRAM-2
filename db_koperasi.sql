-- PERHATIAN: semua data lama di db_koperasi akan TERHAPUS
DROP DATABASE IF EXISTS db_koperasi;
CREATE DATABASE db_koperasi;
USE db_koperasi;

CREATE TABLE users (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama_lengkap VARCHAR(120) NOT NULL,
    username VARCHAR(60) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin','kasir') NOT NULL DEFAULT 'kasir',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE anggota (
    id_anggota BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    no_anggota VARCHAR(30) NOT NULL UNIQUE,
    nama_anggota VARCHAR(120) NOT NULL,
    status_aktif TINYINT(1) NOT NULL DEFAULT 1,
    foto VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE kategori (
    id_kategori INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    kode_kategori VARCHAR(20) NOT NULL UNIQUE,
    nama_kategori VARCHAR(80) NOT NULL UNIQUE,
    stok_produk INT UNSIGNED NOT NULL DEFAULT 0,
    deskripsi TEXT,
    status ENUM('Aktif','Nonaktif') NOT NULL DEFAULT 'Aktif',
    gambar VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE produk (
    id_produk BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    id_kategori INT UNSIGNED NOT NULL,
    kode_produk VARCHAR(30) NOT NULL UNIQUE,
    nama_produk VARCHAR(120) NOT NULL,
    satuan VARCHAR(20) NOT NULL DEFAULT 'pcs',
    harga_beli DECIMAL(12,2) NOT NULL DEFAULT 0,
    harga_jual DECIMAL(12,2) NOT NULL DEFAULT 0,
    stok INT NOT NULL DEFAULT 0,
    foto_produk VARCHAR(255) DEFAULT NULL,
    FOREIGN KEY (id_kategori) REFERENCES kategori(id_kategori)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE transaksi (
    id_transaksi BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    no_invoice VARCHAR(35) NOT NULL UNIQUE,
    id_anggota BIGINT UNSIGNED DEFAULT NULL,
    id_kasir BIGINT UNSIGNED NOT NULL,
    subtotal DECIMAL(12,2) NOT NULL,
    diskon DECIMAL(12,2) NOT NULL DEFAULT 0,
    total_bayar DECIMAL(12,2) NOT NULL,
    metode_pembayaran ENUM('tunai','non_tunai') NOT NULL DEFAULT 'tunai',
    uang_dibayar DECIMAL(12,2) NOT NULL,
    kembalian DECIMAL(12,2) NOT NULL DEFAULT 0,
    bukti_pembayaran VARCHAR(255) DEFAULT NULL,
    status ENUM('selesai','batal') NOT NULL DEFAULT 'selesai',
    tanggal_transaksi DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_anggota) REFERENCES anggota(id_anggota) ON DELETE SET NULL,
    FOREIGN KEY (id_kasir) REFERENCES users(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE detail_transaksi (
    id_detail BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    id_transaksi BIGINT UNSIGNED NOT NULL,
    id_produk BIGINT UNSIGNED NOT NULL,
    qty INT UNSIGNED NOT NULL,
    harga_satuan DECIMAL(12,2) NOT NULL,
    subtotal DECIMAL(12,2) NOT NULL,
    FOREIGN KEY (id_transaksi) REFERENCES transaksi(id_transaksi) ON DELETE CASCADE,
    FOREIGN KEY (id_produk) REFERENCES produk(id_produk)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO users (id, nama_lengkap, username, password, role) VALUES
(1, 'Administrator Koperasi', 'admin', 'admin123', 'admin'),
(2, 'Kasir Utama', 'kasir1', 'kasir123', 'kasir');

ALTER TABLE anggota ADD foto VARCHAR(255) DEFAULT NULL;
ALTER TABLE kategori ADD gambar VARCHAR(255) DEFAULT NULL;

ALTER TABLE kategori
  ADD kode_kategori VARCHAR(20) NOT NULL UNIQUE AFTER id_kategori,
  ADD deskripsi TEXT DEFAULT NULL,
  ADD status ENUM('Aktif','Nonaktif') NOT NULL DEFAULT 'Aktif';