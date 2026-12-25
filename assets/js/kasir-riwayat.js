/**
 * Koperasi Sekolah Mandiri — Kasir Riwayat Transaksi (Frontend Preview)
 */
(function () {
  'use strict';

  const KASIR_NAME = 'Siti Rahmawati';
  const PAGE_SIZE = 5;
  let state = {
    items: [],
    search: '',
    tanggal: '',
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

    state.items = data.transactions
      .filter((t) => t.kasir === KASIR_NAME)
      .map((t) => ({ ...t, items: t.items.map((x) => ({ ...x })) }));

    const searchEl = document.getElementById('kasirSearchRiwayat');
    const tanggalEl = document.getElementById('kasirFilterTanggal');
    const metodeEl = document.getElementById('kasirFilterMetode');
    const statusEl = document.getElementById('kasirFilterStatus');
    const resetBtn = document.getElementById('resetFilterBtn');
    const editForm = document.getElementById('editStatusForm');
    const confirmDeleteBtn = document.getElementById('confirmDeleteBtn');

    searchEl?.addEventListener('input', () => { state.search = searchEl.value.trim().toLowerCase(); state.page = 1; render(app); });
    tanggalEl?.addEventListener('change', () => { state.tanggal = tanggalEl.value; state.page = 1; render(app); });
    metodeEl?.addEventListener('change', () => { state.metode = metodeEl.value; state.page = 1; render(app); });
    statusEl?.addEventListener('change', () => { state.status = statusEl.value; state.page = 1; render(app); });

    resetBtn?.addEventListener('click', () => {
      state.search = '';
      state.tanggal = '';
      state.metode = '';
      state.status = '';
      state.page = 1;
      [searchEl, tanggalEl, metodeEl, statusEl].forEach((el) => { if (el) el.value = ''; });
      render(app);
      app.showToast('Filter riwayat transaksi kasir direset.', 'info', 'Filter');
    });

    app.attachFormValidation(editForm, () => {
      if (!state.editingKode) return;
      const newStatus = document.getElementById('editTrxStatus').value;
      const idx = state.items.findIndex((i) => i.kode === state.editingKode);
      if (idx !== -1) state.items[idx].status = newStatus;
      window.bootstrap.Modal.getOrCreateInstance(document.getElementById('editStatusModal')).hide();
      render(app);
      app.showToast(`Perubahan status ${state.editingKode} hanya berlaku pada preview (memerlukan otorisasi admin pada produksi).`, 'info', 'Mode Pratinjau');
    });

    confirmDeleteBtn?.addEventListener('click', () => {
      if (!state.deletingKode) return;
      const kode = state.deletingKode;
      state.items = state.items.filter((i) => i.kode !== kode);
      state.deletingKode = null;
      window.bootstrap.Modal.getOrCreateInstance(document.getElementById('deleteModal')).hide();
      render(app);
      app.showToast(`Transaksi ${kode} dihapus dari preview (memerlukan otorisasi admin pada produksi).`, 'warning', 'Mode Pratinjau');
    });

    document.getElementById('btnPrintReceipt')?.addEventListener('click', () => {
      app.showToast('Membuka dialog cetak struk browser.', 'info', 'Cetak Struk');
      window.print();
    });

    render(app);
  });

  function getFiltered() {
    return state.items.filter((t) => {
      const matchSearch = !state.search ||
        t.kode.toLowerCase().includes(state.search) ||
        t.pembeli.toLowerCase().includes(state.search);
      const matchTanggal = !state.tanggal || t.tanggal === state.tanggal;
      const matchMetode = !state.metode ||
        (state.metode === 'Non-tunai' ? t.metode.toLowerCase() !== 'tunai' : t.metode === state.metode);
      const matchStatus = !state.status || t.status === state.status;
      return matchSearch && matchTanggal && matchMetode && matchStatus;
    });
  }

  function render(app) {
    const summaryEl = document.getElementById('kasirHistorySummary');
    const tbody = document.getElementById('kasirRiwayatBody');
    const paginationEl = document.getElementById('paginationList');
    const paginationInfoEl = document.getElementById('paginationInfo');
    if (!tbody) return;

    const todaySales = state.items
      .filter((t) => t.tanggal === '2026-12-25' && t.status === 'Selesai')
      .reduce((s, t) => s + t.total, 0);
    if (summaryEl) {
      summaryEl.textContent = `${state.items.length} transaksi shift pagi — Penjualan hari ini ${app.formatRupiah(todaySales)}`;
    }

    const filtered = getFiltered();
    const totalPages = Math.max(1, Math.ceil(filtered.length / PAGE_SIZE));
    if (state.page > totalPages) state.page = totalPages;

    const start = (state.page - 1) * PAGE_SIZE;
    const pageItems = filtered.slice(start, start + PAGE_SIZE);

    if (pageItems.length === 0) {
      tbody.innerHTML = `<tr><td colspan="8" class="empty-state"><i class="bi bi-receipt d-block"></i><p class="mb-0">Tidak ada transaksi yang cocok.</p></td></tr>`;
    } else {
      tbody.innerHTML = pageItems.map((trx) => `
        <tr>
          <td class="fw-semibold">${app.escapeHtml(trx.kode)}</td>
          <td class="text-nowrap">${app.formatDateID(trx.tanggal)}, ${app.escapeHtml(trx.waktu)}</td>
          <td>${app.escapeHtml(trx.pembeli)}</td>
          <td class="text-nowrap">${app.renderPaymentMethodBadge(trx.metode)}</td>
          <td class="text-nowrap">${app.renderPaymentProofCell(trx)}</td>
          <td class="fw-semibold text-nowrap">${app.formatRupiah(trx.total)}</td>
          <td><span class="badge ${app.getTransactionBadgeClass(trx.status)}">${app.escapeHtml(trx.status)}</span></td>
          <td class="text-end text-nowrap">
            <button type="button" class="btn btn-sm btn-outline-sage btn-action-icon me-1" data-action="detail" data-kode="${app.escapeHtml(trx.kode)}" title="Detail / Struk"><i class="bi bi-receipt"></i></button>
            <button type="button" class="btn btn-sm btn-sage-soft btn-action-icon me-1" data-action="edit" data-kode="${app.escapeHtml(trx.kode)}" title="Edit (Preview)"><i class="bi bi-pencil"></i></button>
            <button type="button" class="btn btn-sm btn-outline-danger btn-action-icon" data-action="delete" data-kode="${app.escapeHtml(trx.kode)}" title="Hapus (Preview)"><i class="bi bi-trash"></i></button>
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
        if (action === 'detail') openReceiptModal(trx, app);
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

  function openReceiptModal(trx, app) {
    const bodyEl = document.getElementById('receiptModalBody');
    const rows = trx.items.map((i) => `
      <div class="d-flex justify-content-between small mb-1">
        <span>${app.escapeHtml(i.nama)} (${i.qty}×${app.formatRupiah(i.harga)})</span>
        <span class="fw-semibold">${app.formatRupiah(i.harga * i.qty)}</span>
      </div>
    `).join('');

    bodyEl.innerHTML = `
      <div class="receipt-paper">
        <div class="text-center border-bottom pb-2 mb-3">
          <strong class="d-block">Koperasi Sekolah Mandiri</strong>
          <small class="text-sage-muted">SMA Negeri 1 Harapan</small>
        </div>
        <div class="small mb-2">
          <div class="d-flex justify-content-between"><span>No:</span><strong>${app.escapeHtml(trx.kode)}</strong></div>
          <div class="d-flex justify-content-between"><span>Waktu:</span><span>${app.formatDateID(trx.tanggal)}, ${app.escapeHtml(trx.waktu)}</span></div>
          <div class="d-flex justify-content-between"><span>Pembeli:</span><span>${app.escapeHtml(trx.pembeli)}</span></div>
          <div class="d-flex justify-content-between"><span>Kasir:</span><span>${app.escapeHtml(trx.kasir)}</span></div>
          <div class="d-flex justify-content-between"><span>Status:</span><span class="badge ${app.getTransactionBadgeClass(trx.status)}">${app.escapeHtml(trx.status)}</span></div>
        </div>
        <hr class="my-2">
        ${rows}
        <hr class="my-2">
        <div class="d-flex justify-content-between fw-bold mb-1"><span>Total</span><span>${app.formatRupiah(trx.total)}</span></div>
        <div class="d-flex justify-content-between small"><span>Dibayar (${app.escapeHtml(trx.metode)})</span><span>${app.formatRupiah(trx.bayar)}</span></div>
        <div class="d-flex justify-content-between small"><span>Kembalian</span><span>${app.formatRupiah(trx.kembalian)}</span></div>
      </div>
      ${trx.metode.toLowerCase() !== 'tunai' ? `
        <div class="d-flex justify-content-between align-items-center p-2 px-3 rounded bg-sage-subtle mt-3 small no-print">
          <span><i class="bi bi-image me-1 text-sage"></i>Bukti Pembayaran Non-tunai</span>
          <button type="button" class="btn btn-sm btn-sage" id="receiptOpenProofBtn">Lihat Bukti</button>
        </div>
      ` : ''}
    `;
    const receiptModal = window.bootstrap.Modal.getOrCreateInstance(document.getElementById('receiptModal'));
    document.getElementById('receiptOpenProofBtn')?.addEventListener('click', () => {
      receiptModal.hide();
      app.openPaymentProofModal(trx, '../../');
    });
    receiptModal.show();
  }
})();
