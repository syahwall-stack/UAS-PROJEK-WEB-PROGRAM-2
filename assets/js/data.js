/**
 * Koperasi Sekolah Mandiri — Dummy Dataset (Frontend Preview Only)
 * Seluruh data di file ini bersifat statis untuk kebutuhan pratinjau antarmuka.
 * Tidak ada koneksi backend, API, maupun database.
 */
(function () {
  'use strict';

  const members = [
    { id: 'ANG-001', nisNip: '242510012', nama: 'Raka Mahendra', jenis: 'Siswa', unit: 'XII IPA 2', telp: '0812-3456-7801', status: 'Aktif', bergabung: '2024-07-15' },
    { id: 'ANG-002', nisNip: '252610045', nama: 'Nadia Putri', jenis: 'Siswa', unit: 'XI IPS 1', telp: '0813-7789-2104', status: 'Aktif', bergabung: '2025-07-14' },
    { id: 'ANG-003', nisNip: '262710089', nama: 'Dimas Arya', jenis: 'Siswa', unit: 'X MIPA 3', telp: '0857-1122-3344', status: 'Aktif', bergabung: '2026-07-13' },
    { id: 'ANG-004', nisNip: '198604122010011005', nama: 'Fajar Nugroho', jenis: 'Guru', unit: 'Matematika', telp: '0811-9087-6543', status: 'Aktif', bergabung: '2022-01-10' },
    { id: 'ANG-005', nisNip: '242510104', nama: 'Aulia Zahra', jenis: 'Siswa', unit: 'XII IPS 1', telp: '0821-4567-8910', status: 'Aktif', bergabung: '2024-07-15' },
    { id: 'ANG-006', nisNip: '199209182018022003', nama: 'Lestari Handayani', jenis: 'Staf', unit: 'Tata Usaha', telp: '0815-6789-0123', status: 'Nonaktif', bergabung: '2021-08-02' },
    { id: 'ANG-007', nisNip: '252610078', nama: 'Kevin Wijaya', jenis: 'Siswa', unit: 'XI IPA 1', telp: '0852-9988-1122', status: 'Aktif', bergabung: '2025-07-14' },
    { id: 'ANG-008', nisNip: '262710014', nama: 'Salsa Bila', jenis: 'Siswa', unit: 'X MIPA 1', telp: '0878-2345-6712', status: 'Aktif', bergabung: '2026-07-13' },
    { id: 'ANG-009', nisNip: '197911052006042009', nama: 'Retno Wulandari', jenis: 'Guru', unit: 'Bahasa Indonesia', telp: '0812-8877-5544', status: 'Aktif', bergabung: '2020-07-20' },
    { id: 'ANG-010', nisNip: '242510063', nama: 'Bagas Saputra', jenis: 'Siswa', unit: 'XII IPA 1', telp: '0819-4455-6677', status: 'Aktif', bergabung: '2024-07-15' },
    { id: 'ANG-011', nisNip: '199503212020121004', nama: 'Hendrik Gunawan', jenis: 'Staf', unit: 'Perpustakaan', telp: '0856-3344-9900', status: 'Aktif', bergabung: '2023-02-01' },
    { id: 'ANG-012', nisNip: '252610119', nama: 'Citra Kirana', jenis: 'Siswa', unit: 'XI IPS 2', telp: '0813-2211-4433', status: 'Nonaktif', bergabung: '2025-07-14' }
  ];

  const categories = [
    { kode: 'KAT-01', nama: 'Alat Tulis Kantor (ATK)', deskripsi: 'Pulpen, pensil, penghapus, penggaris, map, dan perekat', jumlahProduk: 5, status: 'Aktif' },
    { kode: 'KAT-02', nama: 'Buku & Kertas', deskripsi: 'Buku tulis, buku gambar, folio bergaris, dan kertas HVS', jumlahProduk: 3, status: 'Aktif' },
    { kode: 'KAT-03', nama: 'Seragam & Atribut', deskripsi: 'Dasi, topi, ikat pinggang, kaos kaki, dan badge sekolah', jumlahProduk: 2, status: 'Aktif' },
    { kode: 'KAT-04', nama: 'Makanan Ringan', deskripsi: 'Roti kemasan, biskuit, wafer, dan camilan sehat', jumlahProduk: 2, status: 'Aktif' },
    { kode: 'KAT-05', nama: 'Minuman', deskripsi: 'Air mineral botol, susu kotak, dan teh kemasan', jumlahProduk: 1, status: 'Aktif' },
    { kode: 'KAT-06', nama: 'Kebersihan & Lainnya', deskripsi: 'Tisu saku, masker, dan perlengkapan kebersihan pribadi', jumlahProduk: 1, status: 'Aktif' },
    { kode: 'KAT-07', nama: 'Perlengkapan Pramuka', deskripsi: 'Hasduk, tali pramuka, buku saku, dan atribut gugus depan', jumlahProduk: 0, status: 'Nonaktif' }
  ];

  const products = [
    { sku: 'PRD-004', nama: 'Buku Tulis Sinar Dunia 58 Lbr', kategoriKode: 'KAT-02', hargaBeli: 4800, hargaJual: 6000, satuan: 'pcs', stok: 4, minStok: 15, icon: 'bi-journal-text' },
    { sku: 'PRD-007', nama: 'Pulpen Gel Hitam 0.5mm', kategoriKode: 'KAT-01', hargaBeli: 3200, hargaJual: 4500, satuan: 'pcs', stok: 6, minStok: 20, icon: 'bi-pen' },
    { sku: 'PRD-012', nama: 'Dasi Sekolah SMA', kategoriKode: 'KAT-03', hargaBeli: 14000, hargaJual: 18000, satuan: 'pcs', stok: 2, minStok: 10, icon: 'bi-person-badge' },
    { sku: 'PRD-015', nama: 'Map Plastik Kancing A4', kategoriKode: 'KAT-01', hargaBeli: 3500, hargaJual: 5000, satuan: 'pcs', stok: 34, minStok: 10, icon: 'bi-folder2' },
    { sku: 'PRD-019', nama: 'Air Mineral Botol 600ml', kategoriKode: 'KAT-05', hargaBeli: 2800, hargaJual: 4000, satuan: 'btl', stok: 5, minStok: 24, icon: 'bi-cup-straw' },
    { sku: 'PRD-023', nama: 'Penghapus Karet Putih', kategoriKode: 'KAT-01', hargaBeli: 1800, hargaJual: 3000, satuan: 'pcs', stok: 0, minStok: 15, icon: 'bi-eraser' },
    { sku: 'PRD-028', nama: 'Roti Sobek Cokelat', kategoriKode: 'KAT-04', hargaBeli: 5500, hargaJual: 7500, satuan: 'pcs', stok: 18, minStok: 8, icon: 'bi-basket2' },
    { sku: 'PRD-035', nama: 'Tisu Saku 12 Lembar', kategoriKode: 'KAT-06', hargaBeli: 2200, hargaJual: 3500, satuan: 'pcs', stok: 40, minStok: 12, icon: 'bi-box2-heart' },
    { sku: 'PRD-036', nama: 'Pensil 2B Ujian', kategoriKode: 'KAT-01', hargaBeli: 2500, hargaJual: 4000, satuan: 'pcs', stok: 28, minStok: 15, icon: 'bi-pencil' },
    { sku: 'PRD-037', nama: 'Penggaris Plastik 30cm', kategoriKode: 'KAT-01', hargaBeli: 2800, hargaJual: 4500, satuan: 'pcs', stok: 22, minStok: 10, icon: 'bi-rulers' },
    { sku: 'PRD-038', nama: 'Buku Gambar A4', kategoriKode: 'KAT-02', hargaBeli: 6000, hargaJual: 8500, satuan: 'pcs', stok: 16, minStok: 8, icon: 'bi-book' },
    { sku: 'PRD-039', nama: 'Kertas Folio Bergaris (10 lbr)', kategoriKode: 'KAT-02', hargaBeli: 2000, hargaJual: 3500, satuan: 'pack', stok: 25, minStok: 10, icon: 'bi-file-earmark-text' },
    { sku: 'PRD-040', nama: 'Topi Sekolah SMA', kategoriKode: 'KAT-03', hargaBeli: 17000, hargaJual: 22000, satuan: 'pcs', stok: 12, minStok: 6, icon: 'bi-award' },
    { sku: 'PRD-041', nama: 'Biskuit Gandum Sehat', kategoriKode: 'KAT-04', hargaBeli: 4000, hargaJual: 6000, satuan: 'pcs', stok: 14, minStok: 8, icon: 'bi-cookie' }
  ];

  const transactions = [
    {
      kode: 'TRX-20261225-004',
      tanggal: '2026-12-25',
      waktu: '09:45',
      pembeli: 'Raka Mahendra (XII IPA 2)',
      kasir: 'Siti Rahmawati',
      metode: 'Tunai',
      buktiPembayaran: null,
      total: 38000,
      bayar: 50000,
      kembalian: 12000,
      status: 'Selesai',
      items: [
        { nama: 'Buku Tulis Sinar Dunia 58 Lbr', harga: 6000, qty: 3 },
        { nama: 'Pulpen Gel Hitam 0.5mm', harga: 4500, qty: 2 },
        { nama: 'Map Plastik Kancing A4', harga: 5000, qty: 1 },
        { nama: 'Penghapus Karet Putih', harga: 3000, qty: 2 }
      ]
    },
    {
      kode: 'TRX-20261225-003',
      tanggal: '2026-12-25',
      waktu: '09:18',
      pembeli: 'Nadia Putri (XI IPS 1)',
      kasir: 'Siti Rahmawati',
      metode: 'QRIS',
      buktiPembayaran: 'assets/images/bukti-trx-20261225-003.svg',
      total: 24500,
      bayar: 24500,
      kembalian: 0,
      status: 'Selesai',
      items: [
        { nama: 'Roti Sobek Cokelat', harga: 7500, qty: 2 },
        { nama: 'Tisu Saku 12 Lembar', harga: 3500, qty: 1 },
        { nama: 'Biskuit Gandum Sehat', harga: 6000, qty: 1 }
      ]
    },
    {
      kode: 'TRX-20261225-002',
      tanggal: '2026-12-25',
      waktu: '08:52',
      pembeli: 'Umum / Non-Anggota',
      kasir: 'Siti Rahmawati',
      metode: 'Tunai',
      buktiPembayaran: null,
      total: 15000,
      bayar: 20000,
      kembalian: 5000,
      status: 'Selesai',
      items: [
        { nama: 'Air Mineral Botol 600ml', harga: 4000, qty: 2 },
        { nama: 'Kertas Folio Bergaris (10 lbr)', harga: 3500, qty: 2 }
      ]
    },
    {
      kode: 'TRX-20261225-001',
      tanggal: '2026-12-25',
      waktu: '08:12',
      pembeli: 'Dimas Arya (X MIPA 3)',
      kasir: 'Siti Rahmawati',
      metode: 'Tunai',
      buktiPembayaran: null,
      total: 52000,
      bayar: 60000,
      kembalian: 8000,
      status: 'Selesai',
      items: [
        { nama: 'Topi Sekolah SMA', harga: 22000, qty: 1 },
        { nama: 'Dasi Sekolah SMA', harga: 18000, qty: 1 },
        { nama: 'Buku Tulis Sinar Dunia 58 Lbr', harga: 6000, qty: 2 }
      ]
    },
    {
      kode: 'TRX-20261224-019',
      tanggal: '2026-12-24',
      waktu: '14:30',
      pembeli: 'Aulia Zahra (XII IPS 1)',
      kasir: 'Andi Pratama',
      metode: 'Tunai',
      buktiPembayaran: null,
      total: 115000,
      bayar: 120000,
      kembalian: 5000,
      status: 'Selesai',
      items: [
        { nama: 'Buku Tulis Sinar Dunia 58 Lbr', harga: 6000, qty: 10 },
        { nama: 'Pulpen Gel Hitam 0.5mm', harga: 4500, qty: 6 },
        { nama: 'Buku Gambar A4', harga: 8500, qty: 2 },
        { nama: 'Pensil 2B Ujian', harga: 4000, qty: 2 },
        { nama: 'Penggaris Plastik 30cm', harga: 4500, qty: 1 }
      ]
    },
    {
      kode: 'TRX-20261224-018',
      tanggal: '2026-12-24',
      waktu: '13:15',
      pembeli: 'Fajar Nugroho (Guru)',
      kasir: 'Andi Pratama',
      metode: 'Transfer',
      buktiPembayaran: 'assets/images/bukti-trx-20261224-018.svg',
      total: 84000,
      bayar: 84000,
      kembalian: 0,
      status: 'Selesai',
      items: [
        { nama: 'Map Plastik Kancing A4', harga: 5000, qty: 10 },
        { nama: 'Buku Gambar A4', harga: 8500, qty: 4 }
      ]
    },
    {
      kode: 'TRX-20261224-017',
      tanggal: '2026-12-24',
      waktu: '11:04',
      pembeli: 'Kevin Wijaya (XI IPA 1)',
      kasir: 'Siti Rahmawati',
      metode: 'Tunai',
      buktiPembayaran: null,
      total: 19000,
      bayar: 20000,
      kembalian: 1000,
      status: 'Dibatalkan',
      items: [
        { nama: 'Pulpen Gel Hitam 0.5mm', harga: 4500, qty: 2 },
        { nama: 'Map Plastik Kancing A4', harga: 5000, qty: 2 }
      ]
    },
    {
      kode: 'TRX-20261224-016',
      tanggal: '2026-12-24',
      waktu: '09:40',
      pembeli: 'Salsa Bila (X MIPA 1)',
      kasir: 'Siti Rahmawati',
      metode: 'QRIS',
      buktiPembayaran: 'assets/images/bukti-trx-20261224-016.svg',
      total: 31500,
      bayar: 31500,
      kembalian: 0,
      status: 'Selesai',
      items: [
        { nama: 'Roti Sobek Cokelat', harga: 7500, qty: 2 },
        { nama: 'Air Mineral Botol 600ml', harga: 4000, qty: 2 },
        { nama: 'Buku Gambar A4', harga: 8500, qty: 1 }
      ]
    },
    {
      kode: 'TRX-20261223-015',
      tanggal: '2026-12-23',
      waktu: '14:05',
      pembeli: 'Retno Wulandari (Guru)',
      kasir: 'Andi Pratama',
      metode: 'Transfer',
      buktiPembayaran: 'assets/images/bukti-trx-20261223-015.svg',
      total: 46000,
      bayar: 46000,
      kembalian: 0,
      status: 'Selesai',
      items: [
        { nama: 'Pulpen Gel Hitam 0.5mm', harga: 4500, qty: 6 },
        { nama: 'Tisu Saku 12 Lembar', harga: 3500, qty: 2 },
        { nama: 'Biskuit Gandum Sehat', harga: 6000, qty: 2 }
      ]
    },
    {
      kode: 'TRX-20261223-014',
      tanggal: '2026-12-23',
      waktu: '10:22',
      pembeli: 'Bagas Saputra (XII IPA 1)',
      kasir: 'Siti Rahmawati',
      metode: 'Tunai',
      buktiPembayaran: null,
      total: 27000,
      bayar: 50000,
      kembalian: 23000,
      status: 'Selesai',
      items: [
        { nama: 'Dasi Sekolah SMA', harga: 18000, qty: 1 },
        { nama: 'Penggaris Plastik 30cm', harga: 4500, qty: 2 }
      ]
    },
    {
      kode: 'TRX-20261223-013',
      tanggal: '2026-12-23',
      waktu: '08:30',
      pembeli: 'Hendrik Gunawan (Staf)',
      kasir: 'Siti Rahmawati',
      metode: 'QRIS',
      buktiPembayaran: null,
      total: 42000,
      bayar: 42000,
      kembalian: 0,
      status: 'Selesai',
      items: [
        { nama: 'Map Plastik Kancing A4', harga: 5000, qty: 4 },
        { nama: 'Topi Sekolah SMA', harga: 22000, qty: 1 }
      ]
    }
  ];

  const revenueSeries = {
    '6-bulan': {
      title: 'Pendapatan 6 Bulan Terakhir',
      subtitle: 'Periode Juli — Desember 2026',
      labels: ['Jul 2026', 'Agu 2026', 'Sep 2026', 'Okt 2026', 'Nov 2026', 'Des 2026'],
      values: [2450000, 3120000, 2890000, 3410000, 3280000, 3300000]
    },
    '30-hari': {
      title: 'Pendapatan 4 Pekan Terakhir',
      subtitle: 'Desember 2026',
      labels: ['Pekan 1', 'Pekan 2', 'Pekan 3', 'Pekan 4'],
      values: [785000, 840000, 915000, 760000]
    },
    '7-hari': {
      title: 'Pendapatan 7 Hari Terakhir',
      subtitle: '19 — 25 Desember 2026',
      labels: ['19 Des', '20 Des', '21 Des', '22 Des', '23 Des', '24 Des', '25 Des'],
      values: [142000, 98000, 165000, 128000, 115000, 230500, 129500]
    }
  };

  const kasirHourlySeries = {
    labels: ['07:00', '08:00', '09:00', '10:00', '11:00', '12:00'],
    values: [0, 67000, 62500, 0, 0, 0]
  };

  window.KoperasiData = {
    members,
    categories,
    products,
    transactions,
    revenueSeries,
    kasirHourlySeries,
    getCategoryName(kode) {
      const cat = categories.find((c) => c.kode === kode);
      return cat ? cat.nama : kode;
    },
    getStockStatus(product) {
      if (product.stok <= 0) return { label: 'Habis', key: 'habis', badgeClass: 'badge-soft-danger' };
      if (product.stok <= Math.max(2, Math.floor(product.minStok * 0.25))) return { label: 'Kritis', key: 'kritis', badgeClass: 'badge-soft-danger' };
      if (product.stok < product.minStok) return { label: 'Menipis', key: 'menipis', badgeClass: 'badge-soft-warning' };
      return { label: 'Tersedia', key: 'tersedia', badgeClass: 'badge-soft-success' };
    },
    isNonCashTransaction(trx) {
      return Boolean(trx && trx.metode && trx.metode.toLowerCase() !== 'tunai');
    }
  };
})();
