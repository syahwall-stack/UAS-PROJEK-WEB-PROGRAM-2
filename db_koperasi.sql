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
(1, 'Administrator Koperasi', 'admin', '$2y$10$hO6MBLoswEnDAPT3Uyc2q.bqqHWeo17HZiD9A3naoLB3YiKg.aUyG', 'admin'),
(2, 'Kasir Utama', 'kasir1', '$2y$10$HRZeGuuV4IWl0pFaR7eeK.v8nr8ueGQ9b4zewupzqRAWFLsfSnlm6', 'kasir');

INSERT INTO anggota (id_anggota, no_anggota, nama_anggota) VALUES
(1, 'AGT-001', 'Raka Mahendra'),
(2, 'AGT-002', 'Nadia Putri');

INSERT INTO kategori (id_kategori, kode_kategori, nama_kategori, deskripsi) VALUES
(1, 'KAT-01', 'Alat Tulis', 'Perlengkapan tulis siswa'),
(2, 'KAT-02', 'Minuman', 'Minuman kemasan');

INSERT INTO produk (id_produk, id_kategori, kode_produk, nama_produk, satuan, harga_beli, harga_jual, stok) VALUES
(1, 1, 'PRD-001', 'Pulpen Hitam', 'pcs', 3000, 4000, 50),
(2, 1, 'PRD-002', 'Buku Tulis', 'pcs', 4800, 6000, 30),
(3, 2, 'PRD-003', 'Air Mineral', 'btl', 3000, 4000, 24);

INSERT INTO transaksi (id_transaksi, no_invoice, id_anggota, id_kasir, subtotal, diskon, total_bayar, metode_pembayaran, uang_dibayar, kembalian) VALUES
(1, 'TRX-20261230-001', 1, 2, 14000, 700, 13300, 'tunai', 20000, 6700),
(2, 'TRX-20261230-002', NULL, 2, 8000, 0, 8000, 'non_tunai', 8000, 0);

INSERT INTO detail_transaksi (id_transaksi, id_produk, qty, harga_satuan, subtotal) VALUES
(1, 1, 2, 4000, 8000),
(1, 2, 1, 6000, 6000),
(2, 3, 2, 4000, 8000);