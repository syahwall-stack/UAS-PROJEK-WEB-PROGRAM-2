/**
 * Koperasi Sekolah Mandiri — Admin Riwayat Transaksi (Frontend Preview)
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

  document.addEventListener('DOMContentLoaded', () => {
    const data = window.KoperasiData;
    const app = window.KoperasiApp;
    if (!data || !app) return;

    state.items = data.transactions.map((t) => ({ ...t, items: t.items.map((x) => ({ ...x })) }));

    const searchEl = document.getElementById('searchRiwayat');
    const tanggalEl = document.getElementById('filterTanggal');
    const kasirEl = document.getElementById('filterKasir');
    const metodeEl = document.getElementById('filterMetode');
    const statusEl = document.getElementById('filterStatus');
    const resetBtn = document.getElementById('resetFilterBtn');
    const exportBtn = document.getElementById('btnExportLaporan');
    const editForm = document.getElementById('editStatusForm');
    const confirmDeleteBtn = document.getElementById('confirmDeleteBtn');

    searchEl?.addEventListener('input', () => { state.search = searchEl.value.trim().toLowerCase(); state.page = 1; render(app); });
    tanggalEl?.addEventListener('change', () => { state.tanggal = tanggalEl.value; state.page = 1; render(app); });
    kasirEl?.addEventListener('change', () => { state.kasir = kasirEl.value; state.page = 1; render(app); });
    metodeEl?.addEventListener('change', () => { state.metode = metodeEl.value; state.page = 1; render(app); });
    statusEl?.addEventListener('change', () => { state.status = statusEl.value; state.page = 1; render(app); });

    resetBtn?.addEventListener('click', () => {
      state.search = '';
      state.tanggal = '';
      state.kasir = '';
      state.metode = '';
      state.status = '';
      state.page = 1;
      [searchEl, tanggalEl, kasirEl, metodeEl, statusEl].forEach((el) => { if (el) el.value = ''; });
      render(app);
      app.showToast('Seluruh filter riwayat transaksi direset.', 'info', 'Filter');
    });

    exportBtn?.addEventListener('click', () => {
      app.showToast('Fitur ekspor CSV/PDF memerlukan backend pada tahap integrasi server.', 'info', 'Mode Pratinjau');
    });

    app.attachFormValidation(editForm, () => {
      if (!state.editingKode) return;
      const newStatus = document.getElementById('editTrxStatus').value;
      const idx = state.items.findIndex((i) => i.kode === state.editingKode);
      if (idx !== -1) {
        state.items[idx].status = newStatus;
      }
      window.bootstrap.Modal.getOrCreateInstance(document.getElementById('editStatusModal')).hide();
      render(app);
      app.showToast(`Status transaksi ${state.editingKode} diubah menjadi "${newStatus}" di preview.`, 'success', 'Status Diperbarui');
    });

    confirmDeleteBtn?.addEventListener('click', () => {
      if (!state.deletingKode) return;
      const kode = state.deletingKode;
      state.items = state.items.filter((i) => i.kode !== kode);
      state.deletingKode = null;
      window.bootstrap.Modal.getOrCreateInstance(document.getElementById('deleteModal')).hide();
      render(app);
      app.showToast(`Transaksi ${kode} dihapus dari daftar preview (tidak mengubah database).`, 'warning', 'Data Dihapus');
    });

    render(app);
  });

  function getFiltered() {
    return state.items.filter((t) => {
      const matchSearch = !state.search ||
        t.kode.toLowerCase().includes(state.search) ||
        t.pembeli.toLowerCase().includes(state.search) ||
        t.kasir.toLowerCase().includes(state.search);
      const matchTanggal = !state.tanggal || t.tanggal === state.tanggal;
      const matchKasir = !state.kasir || t.kasir === state.kasir;
      const matchMetode = !state.metode ||
        (state.metode === 'Non-tunai' ? t.metode.toLowerCase() !== 'tunai' : t.metode === state.metode);
      const matchStatus = !state.status || t.status === state.status;
      return matchSearch && matchTanggal && matchKasir && matchMetode && matchStatus;
    });
  }

  function render(app) {
    // Summary cards
    const totalEl = document.getElementById('summaryTotalTrx');
    const todayCountEl = document.getElementById('summaryTodayCount');
    const todaySalesEl = document.getElementById('summaryTodaySales');
    const todayCompleted = state.items.filter((t) => t.tanggal === '2026-12-25' && t.status === 'Selesai');
    const todaySales = todayCompleted.reduce((sum, t) => sum + t.total, 0);

    if (totalEl) totalEl.textContent = String(state.items.length);
    if (todayCountEl) todayCountEl.textContent = String(todayCompleted.length);
    if (todaySalesEl) todaySalesEl.textContent = app.formatRupiah(todaySales);

    const tbody = document.getElementById('riwayatTableBody');
    const paginationEl = document.getElementById('paginationList');
    const paginationInfoEl = document.getElementById('paginationInfo');
    if (!tbody) return;

    const filtered = getFiltered();
    const totalPages = Math.max(1, Math.ceil(filtered.length / PAGE_SIZE));
    if (state.page > totalPages) state.page = totalPages;

    const start = (state.page - 1) * PAGE_SIZE;
    const pageItems = filtered.slice(start, start + PAGE_SIZE);

    if (pageItems.length === 0) {
      tbody.innerHTML = `<tr><td colspan="9" class="empty-state"><i class="bi bi-receipt d-block"></i><p class="mb-0">Tidak ada transaksi yang cocok dengan pencarian/filter.</p></td></tr>`;
    } else {
      tbody.innerHTML = pageItems.map((trx) => `
        <tr>
          <td class="fw-semibold">${app.escapeHtml(trx.kode)}</td>
          <td class="text-nowrap">${app.formatDateID(trx.tanggal)}, ${app.escapeHtml(trx.waktu)}</td>
          <td>${app.escapeHtml(trx.pembeli)}</td>
          <td>${app.escapeHtml(trx.kasir)}</td>
          <td class="text-nowrap">${app.renderPaymentMethodBadge(trx.metode)}</td>
          <td class="text-nowrap">${app.renderPaymentProofCell(trx)}</td>
          <td class="fw-semibold text-nowrap">${app.formatRupiah(trx.total)}</td>
          <td><span class="badge ${app.getTransactionBadgeClass(trx.status)}">${app.escapeHtml(trx.status)}</span></td>
          <td class="text-end text-nowrap">
            <button type="button" class="btn btn-sm btn-outline-sage btn-action-icon me-1" data-action="detail" data-kode="${app.escapeHtml(trx.kode)}" title="Detail"><i class="bi bi-eye"></i></button>
            <button type="button" class="btn btn-sm btn-sage-soft btn-action-icon me-1" data-action="edit" data-kode="${app.escapeHtml(trx.kode)}" title="Edit Status"><i class="bi bi-pencil"></i></button>
            <button type="button" class="btn btn-sm btn-outline-danger btn-action-icon" data-action="delete" data-kode="${app.escapeHtml(trx.kode)}" title="Hapus"><i class="bi bi-trash"></i></button>
          </td>
        </tr>
      `).join('');
    }

    tbody.querySelectorAll('button[data-action]').forEach((btn) => {
      btn.addEventListener('click', () => {
        const kode = btn.getAttribute('data-kode');
        const action = btn.getAttribute('data-action');
        const trx = state.items.find((i) => i.kode === kode);
        if (!trx) return;

        if (action === 'proof') app.openPaymentProofModal(trx, '../../');
        if (action === 'detail') openDetailModal(trx, app);
        if (action === 'edit') {
          state.editingKode = trx.kode;
          document.getElementById('editTrxKodeLabel').textContent = trx.kode;
          document.getElementById('editTrxStatus').value = trx.status;
          window.bootstrap.Modal.getOrCreateInstance(document.getElementById('editStatusModal')).show();
        }
        if (action === 'delete') {
          state.deletingKode = trx.kode;
          document.getElementById('deleteItemName').textContent = `${trx.kode} (${app.formatRupiah(trx.total)})`;
          window.bootstrap.Modal.getOrCreateInstance(document.getElementById('deleteModal')).show();
        }
      });
    });

    app.renderPagination(paginationEl, filtered.length, state.page, PAGE_SIZE, (p) => {
      state.page = p;
      render(app);
    }, paginationInfoEl);
  }

  function openDetailModal(trx, app) {
    const bodyEl = document.getElementById('trxDetailModalBody');
    const rowsHtml = trx.items.map((item) => `
      <tr>
        <td>${app.escapeHtml(item.nama)}</td>
        <td class="text-end">${app.formatRupiah(item.harga)}</td>
        <td class="text-center">${item.qty}</td>
        <td class="text-end fw-semibold">${app.formatRupiah(item.harga * item.qty)}</td>
      </tr>
    `).join('');

    bodyEl.innerHTML = `
      <div class="row g-3 mb-3 small">
        <div class="col-6 col-md-4"><span class="text-sage-muted d-block">No. Transaksi</span><strong>${app.escapeHtml(trx.kode)}</strong></div>
        <div class="col-6 col-md-4"><span class="text-sage-muted d-block">Tanggal</span><strong>${app.formatDateID(trx.tanggal)}, ${app.escapeHtml(trx.waktu)}</strong></div>
        <div class="col-6 col-md-4"><span class="text-sage-muted d-block">Status</span><span class="badge ${app.getTransactionBadgeClass(trx.status)}">${app.escapeHtml(trx.status)}</span></div>
        <div class="col-6 col-md-4"><span class="text-sage-muted d-block">Pembeli</span><strong>${app.escapeHtml(trx.pembeli)}</strong></div>
        <div class="col-6 col-md-4"><span class="text-sage-muted d-block">Kasir</span><strong>${app.escapeHtml(trx.kasir)}</strong></div>
        <div class="col-6 col-md-4"><span class="text-sage-muted d-block">Metode Pembayaran</span>${app.renderPaymentMethodBadge(trx.metode)}</div>
      </div>
      ${trx.metode.toLowerCase() !== 'tunai' ? `
        <div class="d-flex justify-content-between align-items-center p-2 px-3 rounded bg-sage-subtle mb-3 small">
          <span><i class="bi bi-image me-1 text-sage"></i>Bukti Pembayaran Non-tunai</span>
          <button type="button" class="btn btn-sm btn-sage" id="detailOpenProofBtn">Lihat Bukti</button>
        </div>
      ` : ''}
      <div class="table-responsive border rounded">
        <table class="table table-sage table-sm mb-0">
          <thead>
            <tr><th>Produk</th><th class="text-end">Harga</th><th class="text-center">Qty</th><th class="text-end">Subtotal</th></tr>
          </thead>
          <tbody>${rowsHtml}</tbody>
          <tfoot class="table-light">
            <tr><th colspan="3" class="text-end">Total Pembayaran</th><th class="text-end">${app.formatRupiah(trx.total)}</th></tr>
            <tr><td colspan="3" class="text-end text-sage-muted">Uang Dibayar</td><td class="text-end">${app.formatRupiah(trx.bayar)}</td></tr>
            <tr><td colspan="3" class="text-end text-sage-muted">Kembalian</td><td class="text-end">${app.formatRupiah(trx.kembalian)}</td></tr>
          </tfoot>
        </table>
      </div>
    `;
    const detailModal = window.bootstrap.Modal.getOrCreateInstance(document.getElementById('trxDetailModal'));
    document.getElementById('detailOpenProofBtn')?.addEventListener('click', () => {
      detailModal.hide();
      app.openPaymentProofModal(trx, '../../');
    });
    detailModal.show();
  }
})();
