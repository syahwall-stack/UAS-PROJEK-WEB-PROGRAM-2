
/**
 * Koperasi Sekolah Mandiri
 * Admin Riwayat Transaksi — Frontend Preview
 */
(function () {
  'use strict';

  const PAGE_SIZE = 5;

  let state = {
    items: [],
    search: '',
    tanggal: '',
    kasir: '',
    metode: '',
    status: '',
    page: 1,
    editingKode: null,
    deletingKode: null
  };

  document.addEventListener('DOMContentLoaded', async () => {
    console.log('ADMIN RIWAYAT JS BERJALAN');
    const app = window.KoperasiApp;

    if (!app) {
      console.error('Aplikasi belum tersedia.');
      return;
    }

    // Mengambil data transaksi dari database
    try {
      const response = await fetch('get_riwayat.php');
      const result = await response.json();

      if (!response.ok || !result.success) {
        throw new Error('Gagal mengambil data transaksi.');
      }

      state.items = result.data.map((t) => {
        const tanggalWaktu = t.tanggal_transaksi.split(' ');

        return {
          id: t.id_transaksi,
          kode: t.no_invoice,
          pembeli: t.id_anggota
            ? `Anggota #${t.id_anggota}`
            : 'Umum',
          kasir: t.nama_kasir || 'Tidak diketahui',
          tanggal: tanggalWaktu[0],
          waktu: tanggalWaktu[1],
          metode: t.metode_pembayaran === 'tunai'
            ? 'Tunai'
            : 'Non-tunai',
          bukti: t.bukti_pembayaran,
          total: Number(t.total_bayar),
          bayar: Number(t.uang_dibayar),
          kembalian: Number(t.kembalian),
          status: t.status === 'selesai'
            ? 'Selesai'
            : 'Dibatalkan',
          items: (t.items || []).map((item) => ({
          nama: item.nama,
          harga: Number(item.harga),
          qty: Number(item.qty)
          }))
        };
      });

    } catch (error) {
      console.error(error);

      document.getElementById('adminRiwayatBody').innerHTML = `
        <tr>
          <td colspan="9" class="text-center text-danger py-4">
            Gagal memuat data transaksi.
          </td>
        </tr>
      `;

      return;
    }

    // Elemen pencarian dan filter
    const searchEl = document.getElementById('adminSearchRiwayat');
    const tanggalEl = document.getElementById('adminFilterTanggal');
    const kasirEl = document.getElementById('adminFilterKasir');
    const metodeEl = document.getElementById('adminFilterMetode');
    const statusEl = document.getElementById('adminFilterStatus');

    const resetBtn = document.getElementById('resetFilterBtn');
    const exportBtn = document.getElementById('btnExportTransaksi');

    const editForm = document.getElementById('editStatusForm');
    const confirmDeleteBtn = document.getElementById('confirmDeleteBtn');

    // Event pencarian
    searchEl?.addEventListener('input', () => {
      state.search = searchEl.value.trim().toLowerCase();
      state.page = 1;
      render(app);
    });

    // Event filter tanggal
    tanggalEl?.addEventListener('change', () => {
      state.tanggal = tanggalEl.value;
      state.page = 1;
      render(app);
    });

    // Event filter kasir
    kasirEl?.addEventListener('change', () => {
      state.kasir = kasirEl.value;
      state.page = 1;
      render(app);
    });

    // Event filter metode pembayaran
    metodeEl?.addEventListener('change', () => {
      state.metode = metodeEl.value;
      state.page = 1;
      render(app);
    });

    // Event filter status
    statusEl?.addEventListener('change', () => {
      state.status = statusEl.value;
      state.page = 1;
      render(app);
    });

    // Reset filter
    resetBtn?.addEventListener('click', () => {
      state.search = '';
      state.tanggal = '';
      state.kasir = '';
      state.metode = '';
      state.status = '';
      state.page = 1;

      [
        searchEl,
        tanggalEl,
        kasirEl,
        metodeEl,
        statusEl
      ].forEach((el) => {
        if (el) el.value = '';
      });

      render(app);
      app.showToast(
        'Seluruh filter riwayat transaksi direset.',
        'info',
        'Filter'
      );
    });

    // Export
    exportBtn?.addEventListener('click', () => {
      app.showToast(
        'Fitur ekspor CSV/PDF memerlukan backend pada tahap integrasi server.',
        'info',
        'Mode Pratinjau'
      );
    });

   // Edit status transaksi
app.attachFormValidation(editForm, async () => {
  if (!state.editingKode) return;

  const newStatus = document.getElementById('editTrxStatus').value;

  const idx = state.items.findIndex(
    (item) => item.kode === state.editingKode
  );

  if (idx === -1) return;

  const trx = state.items[idx];

  // Konversi status tampilan ke status database
  const statusDB = newStatus === 'Selesai' ? 'selesai' : 'batal';

  try {
    const response = await fetch('update_status.php', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json'
      },
      body: JSON.stringify({
        id_transaksi: trx.id,
        status: statusDB
      })
    });

    const result = await response.json();

    if (!response.ok || !result.success) {
      throw new Error(result.message || 'Gagal memperbarui status.');
    }

    state.items[idx].status = newStatus;

    const kode = state.editingKode;
    state.editingKode = null;

    window.bootstrap.Modal
      .getOrCreateInstance(document.getElementById('editStatusModal'))
      .hide();

    render(app);

    app.showToast(
      `Status transaksi ${kode} berhasil diperbarui.`,
      'success',
      'Status Diperbarui'
    );

  } catch (error) {
    console.error(error);

    app.showToast(
      error.message || 'Gagal memperbarui status transaksi.',
      'danger',
      'Kesalahan'
    );
  }
});

    // Hapus transaksi
    confirmDeleteBtn?.addEventListener('click', () => {
      if (!state.deletingKode) return;

      const kode = state.deletingKode;

      state.items = state.items.filter(
        (item) => item.kode !== kode
      );

      state.deletingKode = null;

      window.bootstrap.Modal
        .getOrCreateInstance(document.getElementById('deleteModal'))
        .hide();

      render(app);

      app.showToast(
        `Transaksi ${kode} dihapus dari daftar preview.`,
        'warning',
        'Data Dihapus'
      );
    });

    render(app);
  });

  // Mendapatkan tanggal lokal YYYY-MM-DD
  function getToday() {
    const now = new Date();
    const year = now.getFullYear();
    const month = String(now.getMonth() + 1).padStart(2, '0');
    const day = String(now.getDate()).padStart(2, '0');

    return `${year}-${month}-${day}`;
  }

  // Filter transaksi
  function getFiltered() {
    return state.items.filter((trx) => {
      const matchSearch =
        !state.search ||
        String(trx.kode || '').toLowerCase().includes(state.search) ||
        String(trx.pembeli || '').toLowerCase().includes(state.search) ||
        String(trx.kasir || '').toLowerCase().includes(state.search);

      const matchTanggal =
        !state.tanggal || trx.tanggal === state.tanggal;

      const matchKasir =
        !state.kasir || trx.kasir === state.kasir;

      const matchMetode =
        !state.metode ||
        (state.metode === 'Non-tunai'
          ? String(trx.metode).toLowerCase() !== 'tunai'
          : String(trx.metode).toLowerCase() === 'tunai');

      const matchStatus =
        !state.status || trx.status === state.status;

      return (
        matchSearch &&
        matchTanggal &&
        matchKasir &&
        matchMetode &&
        matchStatus
      );
    });
  }

  // Render halaman
  function render(app) {
    // Ringkasan transaksi
    const totalEl = document.getElementById('totalTransaksi');
    const todayCountEl = document.getElementById('transaksiSelesai');
    const todaySalesEl = document.getElementById('penjualanHariIni');

    const today = getToday();

    const todayCompleted = state.items.filter(
      (trx) => trx.status === 'Selesai'
    );

    const todaySales = todayCompleted.reduce(
      (sum, trx) => sum + Number(trx.total || 0),
      0
    );

    if (totalEl) {
      totalEl.textContent = state.items.length;
    }

    if (todayCountEl) {
      todayCountEl.textContent = todayCompleted.length;
    }

    if (todaySalesEl) {
      todaySalesEl.textContent = app.formatRupiah(todaySales);
    }

    // Elemen tabel dan pagination
    const tbody = document.getElementById('adminRiwayatBody');
    const paginationEl = document.getElementById('paginationList');
    const paginationInfoEl = document.getElementById('paginationInfo');

    if (!tbody) return;

    const filtered = getFiltered();

    const totalPages = Math.max(
      1,
      Math.ceil(filtered.length / PAGE_SIZE)
    );

    if (state.page > totalPages) {
      state.page = totalPages;
    }

    const start = (state.page - 1) * PAGE_SIZE;

    const pageItems = filtered.slice(
      start,
      start + PAGE_SIZE
    );

    // Jika data kosong
    if (pageItems.length === 0) {
      tbody.innerHTML = `
        <tr>
          <td colspan="9" class="empty-state">
            <i class="bi bi-receipt d-block"></i>
            <p class="mb-0">
              Tidak ada transaksi yang cocok dengan pencarian/filter.
            </p>
          </td>
        </tr>
      `;
    } else {
      // Tampilkan transaksi
      tbody.innerHTML = pageItems.map((trx) => `
        <tr>
          <td class="fw-semibold">
            ${app.escapeHtml(trx.kode)}
          </td>

          <td class="text-nowrap">
            ${app.formatDateID(trx.tanggal)},
            ${app.escapeHtml(trx.waktu)}
          </td>

          <td>${app.escapeHtml(trx.pembeli)}</td>

          <td>${app.escapeHtml(trx.kasir)}</td>

          <td class="text-nowrap">
            ${app.renderPaymentMethodBadge(trx.metode)}
          </td>

          <td class="text-nowrap">
            ${app.renderPaymentProofCell(trx)}
          </td>

          <td class="fw-semibold text-nowrap">
            ${app.formatRupiah(trx.total)}
          </td>

          <td>
            <span class="badge ${app.getTransactionBadgeClass(trx.status)}">
              ${app.escapeHtml(trx.status)}
            </span>
          </td>

          <td class="text-end text-nowrap">
            <button
              type="button"
              class="btn btn-sm btn-outline-sage btn-action-icon me-1"
              data-action="detail"
              data-kode="${app.escapeHtml(trx.kode)}"
              title="Detail">
              <i class="bi bi-eye"></i>
            </button>

            <button
              type="button"
              class="btn btn-sm btn-sage-soft btn-action-icon me-1"
              data-action="edit"
              data-kode="${app.escapeHtml(trx.kode)}"
              title="Edit Status">
              <i class="bi bi-pencil"></i>
            </button>

            <button
              type="button"
              class="btn btn-sm btn-outline-danger btn-action-icon"
              data-action="delete"
              data-kode="${app.escapeHtml(trx.kode)}"
              title="Hapus">
              <i class="bi bi-trash"></i>
            </button>
          </td>
        </tr>
      `).join('');
    }

    // Event tombol aksi
    tbody.querySelectorAll('button[data-action]').forEach((btn) => {
      btn.addEventListener('click', () => {
        const kode = btn.getAttribute('data-kode');
        const action = btn.getAttribute('data-action');

        const trx = state.items.find(
          (item) => item.kode === kode
        );

        if (!trx) return;

        if (action === 'detail') {
          openDetailModal(trx, app);
        }

        if (action === 'edit') {
          state.editingKode = trx.kode;

          document.getElementById('editTrxKodeLabel').textContent =
            trx.kode;

          document.getElementById('editTrxStatus').value =
            trx.status;

          window.bootstrap.Modal
            .getOrCreateInstance(document.getElementById('editStatusModal'))
            .show();
        }

        if (action === 'delete') {
          state.deletingKode = trx.kode;

          document.getElementById('deleteItemName').textContent =
            `${trx.kode} (${app.formatRupiah(trx.total)})`;

          window.bootstrap.Modal
            .getOrCreateInstance(document.getElementById('deleteModal'))
            .show();
        }
      });
    });

    // Pagination
    app.renderPagination(
      paginationEl,
      filtered.length,
      state.page,
      PAGE_SIZE,
      (page) => {
        state.page = page;
        render(app);
      },
      paginationInfoEl
    );
  }

  // Modal detail transaksi
  function openDetailModal(trx, app) {
    const bodyEl = document.getElementById(
      'transactionDetailModalBody'
    );

    if (!bodyEl) return;

    const rowsHtml = trx.items.map((item) => `
      <tr>
        <td>${app.escapeHtml(item.nama)}</td>
        <td class="text-end">${app.formatRupiah(item.harga)}</td>
        <td class="text-center">${item.qty}</td>
        <td class="text-end fw-semibold">
          ${app.formatRupiah(item.harga * item.qty)}
        </td>
      </tr>
    `).join('');

    bodyEl.innerHTML = `
      <div class="row g-3 mb-3 small">

        <div class="col-6 col-md-4">
          <span class="text-sage-muted d-block">No. Transaksi</span>
          <strong>${app.escapeHtml(trx.kode)}</strong>
        </div>

        <div class="col-6 col-md-4">
          <span class="text-sage-muted d-block">Tanggal</span>
          <strong>
            ${app.formatDateID(trx.tanggal)},
            ${app.escapeHtml(trx.waktu)}
          </strong>
        </div>

        <div class="col-6 col-md-4">
          <span class="text-sage-muted d-block">Status</span>
          <span class="badge ${app.getTransactionBadgeClass(trx.status)}">
            ${app.escapeHtml(trx.status)}
          </span>
        </div>

        <div class="col-6 col-md-4">
          <span class="text-sage-muted d-block">Pembeli</span>
          <strong>${app.escapeHtml(trx.pembeli)}</strong>
        </div>

        <div class="col-6 col-md-4">
          <span class="text-sage-muted d-block">Kasir</span>
          <strong>${app.escapeHtml(trx.kasir)}</strong>
        </div>

        <div class="col-6 col-md-4">
          <span class="text-sage-muted d-block">Metode Pembayaran</span>
          ${app.renderPaymentMethodBadge(trx.metode)}
        </div>

      </div>

      ${String(trx.metode).toLowerCase() !== 'tunai' ? `
        <div class="d-flex justify-content-between align-items-center p-2 px-3 rounded bg-sage-subtle mb-3 small">
          <span>
            <i class="bi bi-image me-1 text-sage"></i>
            Bukti Pembayaran Non-tunai
          </span>
          <button type="button" class="btn btn-sm btn-sage" id="detailOpenProofBtn">
            Lihat Bukti
          </button>
        </div>
      ` : ''}

      <div class="table-responsive border rounded">
        <table class="table table-sage table-sm mb-0">
          <thead>
            <tr>
              <th>Produk</th>
              <th class="text-end">Harga</th>
              <th class="text-center">Qty</th>
              <th class="text-end">Subtotal</th>
            </tr>
          </thead>

          <tbody>${rowsHtml}</tbody>

          <tfoot class="table-light">
            <tr>
              <th colspan="3" class="text-end">Total Pembayaran</th>
              <th class="text-end">${app.formatRupiah(trx.total)}</th>
            </tr>
            <tr>
              <td colspan="3" class="text-end text-sage-muted">Uang Dibayar</td>
              <td class="text-end">${app.formatRupiah(trx.bayar)}</td>
            </tr>
            <tr>
              <td colspan="3" class="text-end text-sage-muted">Kembalian</td>
              <td class="text-end">${app.formatRupiah(trx.kembalian)}</td>
            </tr>
          </tfoot>
        </table>
      </div>
    `;

    const detailModal = window.bootstrap.Modal.getOrCreateInstance(
      document.getElementById('transactionDetailModal')
    );

    document.getElementById('detailOpenProofBtn')?.addEventListener(
      'click',
      () => {
        detailModal.hide();
        app.openPaymentProofModal(trx, '../../');
      }
    );

    detailModal.show();
  }

})();