/**
 * Koperasi Sekolah Mandiri — Manajemen Kategori (Frontend In-Memory Preview)
 */
(function () {
  'use strict';

  const PAGE_SIZE = 5;
  let state = {
    items: [],
    search: '',
    status: '',
    page: 1,
    editingKode: null,
    deletingKode: null
  };

  document.addEventListener('DOMContentLoaded', () => {
    const data = window.KoperasiData;
    const app = window.KoperasiApp;
    if (!data || !app) return;

    state.items = data.categories.map((c) => ({ ...c }));

    const searchInput = document.getElementById('searchKategori');
    const statusSelect = document.getElementById('filterStatus');
    const resetBtn = document.getElementById('resetFilterBtn');
    const addBtn = document.getElementById('btnAddKategori');
    const formEl = document.getElementById('kategoriForm');
    const confirmDeleteBtn = document.getElementById('confirmDeleteBtn');

    searchInput?.addEventListener('input', () => { state.search = searchInput.value.trim().toLowerCase(); state.page = 1; render(app); });
    statusSelect?.addEventListener('change', () => { state.status = statusSelect.value; state.page = 1; render(app); });

    resetBtn?.addEventListener('click', () => {
      state.search = '';
      state.status = '';
      state.page = 1;
      if (searchInput) searchInput.value = '';
      if (statusSelect) statusSelect.value = '';
      render(app);
      app.showToast('Filter pencarian kategori telah direset.', 'info', 'Filter');
    });

    addBtn?.addEventListener('click', () => openFormModal(null, app));

    app.attachFormValidation(formEl, () => {
      const payload = {
        kode: document.getElementById('kategoriKode').value.trim().toUpperCase(),
        nama: document.getElementById('kategoriNama').value.trim(),
        deskripsi: document.getElementById('kategoriDeskripsi').value.trim(),
        status: document.getElementById('kategoriStatus').value
      };

      if (state.editingKode) {
        const idx = state.items.findIndex((i) => i.kode === state.editingKode);
        if (idx !== -1) {
          state.items[idx] = { ...state.items[idx], ...payload };
          app.showToast(`Perubahan kategori "${payload.nama}" ditampilkan di preview (tidak tersimpan ke database).`, 'success', 'Kategori Diperbarui');
        }
      } else {
        if (state.items.some((i) => i.kode === payload.kode)) {
          app.showToast(`Kode kategori "${payload.kode}" sudah digunakan.`, 'danger', 'Duplikasi Kode');
          return;
        }
        state.items.unshift({ ...payload, jumlahProduk: 0 });
        state.page = 1;
        app.showToast(`Kategori "${payload.nama}" ditambahkan ke preview (tidak tersimpan ke database).`, 'success', 'Kategori Ditambahkan');
      }

      window.bootstrap.Modal.getOrCreateInstance(document.getElementById('kategoriFormModal')).hide();
      render(app);
    });

    confirmDeleteBtn?.addEventListener('click', () => {
      if (!state.deletingKode) return;
      const target = state.items.find((i) => i.kode === state.deletingKode);
      state.items = state.items.filter((i) => i.kode !== state.deletingKode);
      state.deletingKode = null;
      window.bootstrap.Modal.getOrCreateInstance(document.getElementById('deleteModal')).hide();
      render(app);
      app.showToast(`Kategori "${target ? target.nama : ''}" dihapus dari daftar preview.`, 'warning', 'Kategori Dihapus');
    });

    render(app);
  });

  function getFiltered() {
    return state.items.filter((c) => {
      const matchSearch = !state.search ||
        c.kode.toLowerCase().includes(state.search) ||
        c.nama.toLowerCase().includes(state.search) ||
        c.deskripsi.toLowerCase().includes(state.search);
      const matchStatus = !state.status || c.status === state.status;
      return matchSearch && matchStatus;
    });
  }

  function render(app) {
    const tbody = document.getElementById('kategoriTableBody');
    const summaryEl = document.getElementById('kategoriSummaryText');
    const paginationEl = document.getElementById('paginationList');
    const paginationInfoEl = document.getElementById('paginationInfo');
    if (!tbody) return;

    const activeCount = state.items.filter((c) => c.status === 'Aktif').length;
    if (summaryEl) {
      summaryEl.textContent = `Total ${state.items.length} kategori (${activeCount} aktif)`;
    }

    const filtered = getFiltered();
    const totalPages = Math.max(1, Math.ceil(filtered.length / PAGE_SIZE));
    if (state.page > totalPages) state.page = totalPages;

    const start = (state.page - 1) * PAGE_SIZE;
    const pageItems = filtered.slice(start, start + PAGE_SIZE);

    if (pageItems.length === 0) {
      tbody.innerHTML = `<tr><td colspan="6" class="empty-state"><i class="bi bi-tags d-block"></i><p class="mb-0">Tidak ada kategori yang sesuai.</p></td></tr>`;
    } else {
      tbody.innerHTML = pageItems.map((c) => {
        const badgeCls = c.status === 'Aktif' ? 'badge-soft-success' : 'badge-soft-neutral';
        return `
          <tr>
            <td class="fw-semibold">${app.escapeHtml(c.kode)}</td>
            <td class="fw-medium">${app.escapeHtml(c.nama)}</td>
            <td class="text-sage-muted">${app.escapeHtml(c.deskripsi)}</td>
            <td><span class="badge badge-sage">${c.jumlahProduk} produk</span></td>
            <td><span class="badge ${badgeCls}">${app.escapeHtml(c.status)}</span></td>
            <td class="text-end text-nowrap">
              <button type="button" class="btn btn-sm btn-outline-sage btn-action-icon me-1" data-action="detail" data-kode="${app.escapeHtml(c.kode)}" title="Detail"><i class="bi bi-eye"></i></button>
              <button type="button" class="btn btn-sm btn-sage-soft btn-action-icon me-1" data-action="edit" data-kode="${app.escapeHtml(c.kode)}" title="Edit"><i class="bi bi-pencil"></i></button>
              <button type="button" class="btn btn-sm btn-outline-danger btn-action-icon" data-action="delete" data-kode="${app.escapeHtml(c.kode)}" title="Hapus"><i class="bi bi-trash"></i></button>
            </td>
          </tr>
        `;
      }).join('');
    }

    tbody.querySelectorAll('button[data-action]').forEach((btn) => {
      btn.addEventListener('click', () => {
        const kode = btn.getAttribute('data-kode');
        const action = btn.getAttribute('data-action');
        const cat = state.items.find((i) => i.kode === kode);
        if (!cat) return;

        if (action === 'detail') openDetailModal(cat, app);
        if (action === 'edit') openFormModal(cat, app);
        if (action === 'delete') openDeleteModal(cat);
      });
    });

    app.renderPagination(paginationEl, filtered.length, state.page, PAGE_SIZE, (p) => {
      state.page = p;
      render(app);
    }, paginationInfoEl);
  }

  function openFormModal(cat, app) {
    const formEl = document.getElementById('kategoriForm');
    const titleEl = document.getElementById('kategoriFormModalLabel');
    const kodeInput = document.getElementById('kategoriKode');
    app.resetFormValidation(formEl);

    if (cat) {
      state.editingKode = cat.kode;
      titleEl.textContent = `Edit Kategori (${cat.kode})`;
      kodeInput.value = cat.kode;
      kodeInput.readOnly = true;
      document.getElementById('kategoriNama').value = cat.nama;
      document.getElementById('kategoriDeskripsi').value = cat.deskripsi;
      document.getElementById('kategoriStatus').value = cat.status;
    } else {
      state.editingKode = null;
      titleEl.textContent = 'Tambah Kategori Baru';
      kodeInput.readOnly = false;
    }

    window.bootstrap.Modal.getOrCreateInstance(document.getElementById('kategoriFormModal')).show();
  }

  function openDetailModal(cat, app) {
    const bodyEl = document.getElementById('detailModalBody');
    const badgeCls = cat.status === 'Aktif' ? 'badge-soft-success' : 'badge-soft-neutral';
    bodyEl.innerHTML = `
      <div class="d-flex justify-content-between align-items-start mb-3 pb-3 border-bottom">
        <div>
          <h6 class="mb-0 fw-bold">${app.escapeHtml(cat.nama)}</h6>
          <small class="text-sage-muted">Kode: ${app.escapeHtml(cat.kode)}</small>
        </div>
        <span class="badge ${badgeCls}">${app.escapeHtml(cat.status)}</span>
      </div>
      <dl class="row mb-0 small g-2">
        <dt class="col-4 text-sage-muted">Deskripsi</dt><dd class="col-8">${app.escapeHtml(cat.deskripsi)}</dd>
        <dt class="col-4 text-sage-muted">Jumlah Produk</dt><dd class="col-8 fw-semibold">${cat.jumlahProduk} produk</dd>
      </dl>
    `;
    window.bootstrap.Modal.getOrCreateInstance(document.getElementById('detailModal')).show();
  }

  function openDeleteModal(cat) {
    state.deletingKode = cat.kode;
    document.getElementById('deleteItemName').textContent = `${cat.nama} (${cat.kode})`;
    window.bootstrap.Modal.getOrCreateInstance(document.getElementById('deleteModal')).show();
  }
})();
