/**
 * Koperasi Sekolah Mandiri — Manajemen Produk (Frontend In-Memory Preview)
 */
(function () {
  'use strict';

  const PAGE_SIZE = 5;
  let state = {
    items: [],
    search: '',
    kategori: '',
    stokFilter: '',
    page: 1,
    editingSku: null,
    deletingSku: null
  };

  document.addEventListener('DOMContentLoaded', () => {
    const data = window.KoperasiData;
    const app = window.KoperasiApp;
    if (!data || !app) return;

    state.items = data.products.map((p) => ({ ...p }));

    populateCategorySelects(data);

    const searchInput = document.getElementById('searchProduk');
    const kategoriSelect = document.getElementById('filterKategori');
    const stokSelect = document.getElementById('filterStok');
    const resetBtn = document.getElementById('resetFilterBtn');
    const addBtn = document.getElementById('btnAddProduk');
    const formEl = document.getElementById('produkForm');
    const confirmDeleteBtn = document.getElementById('confirmDeleteBtn');

    searchInput?.addEventListener('input', () => { state.search = searchInput.value.trim().toLowerCase(); state.page = 1; render(data, app); });
    kategoriSelect?.addEventListener('change', () => { state.kategori = kategoriSelect.value; state.page = 1; render(data, app); });
    stokSelect?.addEventListener('change', () => { state.stokFilter = stokSelect.value; state.page = 1; render(data, app); });

    resetBtn?.addEventListener('click', () => {
      state.search = '';
      state.kategori = '';
      state.stokFilter = '';
      state.page = 1;
      if (searchInput) searchInput.value = '';
      if (kategoriSelect) kategoriSelect.value = '';
      if (stokSelect) stokSelect.value = '';
      render(data, app);
      app.showToast('Filter pencarian produk telah direset.', 'info', 'Filter');
    });

    addBtn?.addEventListener('click', () => openFormModal(null, app));

    app.attachFormValidation(formEl, () => {
      const hargaBeli = parseInt(document.getElementById('produkHargaBeli').value, 10) || 0;
      const hargaJual = parseInt(document.getElementById('produkHargaJual').value, 10) || 0;
      if (hargaJual < hargaBeli) {
        app.showToast('Harga jual sebaiknya tidak lebih rendah dari harga beli.', 'warning', 'Periksa Harga');
      }

      const payload = {
        sku: document.getElementById('produkSku').value.trim().toUpperCase(),
        nama: document.getElementById('produkNama').value.trim(),
        kategoriKode: document.getElementById('produkKategori').value,
        satuan: document.getElementById('produkSatuan').value.trim(),
        hargaBeli,
        hargaJual,
        stok: parseInt(document.getElementById('produkStok').value, 10) || 0,
        minStok: parseInt(document.getElementById('produkMinStok').value, 10) || 10,
        icon: 'bi-box-seam'
      };

      if (state.editingSku) {
        const idx = state.items.findIndex((i) => i.sku === state.editingSku);
        if (idx !== -1) {
          state.items[idx] = { ...state.items[idx], ...payload, icon: state.items[idx].icon };
          app.showToast(`Perubahan produk "${payload.nama}" ditampilkan di preview (belum tersimpan ke database).`, 'success', 'Produk Diperbarui');
        }
      } else {
        if (state.items.some((i) => i.sku === payload.sku)) {
          app.showToast(`Kode SKU "${payload.sku}" sudah terdaftar.`, 'danger', 'Duplikasi SKU');
          return;
        }
        state.items.unshift(payload);
        state.page = 1;
        app.showToast(`Produk "${payload.nama}" ditambahkan ke preview (belum tersimpan ke database).`, 'success', 'Produk Ditambahkan');
      }

      window.bootstrap.Modal.getOrCreateInstance(document.getElementById('produkFormModal')).hide();
      render(data, app);
    });

    confirmDeleteBtn?.addEventListener('click', () => {
      if (!state.deletingSku) return;
      const target = state.items.find((i) => i.sku === state.deletingSku);
      state.items = state.items.filter((i) => i.sku !== state.deletingSku);
      state.deletingSku = null;
      window.bootstrap.Modal.getOrCreateInstance(document.getElementById('deleteModal')).hide();
      render(data, app);
      app.showToast(`Produk "${target ? target.nama : ''}" dihapus dari daftar preview.`, 'warning', 'Produk Dihapus');
    });

    render(data, app);
  });

  function populateCategorySelects(data) {
    const filterEl = document.getElementById('filterKategori');
    const formEl = document.getElementById('produkKategori');
    const options = data.categories.map((c) => `<option value="${c.kode}">${c.nama}</option>`).join('');
    if (filterEl) filterEl.innerHTML = `<option value="">Semua Kategori</option>${options}`;
    if (formEl) formEl.innerHTML = options;
  }

  function getFiltered(data) {
    return state.items.filter((p) => {
      const catName = data.getCategoryName(p.kategoriKode).toLowerCase();
      const matchSearch = !state.search ||
        p.sku.toLowerCase().includes(state.search) ||
        p.nama.toLowerCase().includes(state.search) ||
        catName.includes(state.search);
      const matchKategori = !state.kategori || p.kategoriKode === state.kategori;
      const stockKey = data.getStockStatus(p).key;
      const matchStok = !state.stokFilter ||
        (state.stokFilter === 'menipis' ? (stockKey === 'menipis' || stockKey === 'kritis') : stockKey === state.stokFilter);
      return matchSearch && matchKategori && matchStok;
    });
  }

  function render(data, app) {
    const tbody = document.getElementById('produkTableBody');
    const summaryEl = document.getElementById('produkSummaryText');
    const paginationEl = document.getElementById('paginationList');
    const paginationInfoEl = document.getElementById('paginationInfo');
    if (!tbody) return;

    const attentionCount = state.items.filter((p) => p.stok < p.minStok).length;
    if (summaryEl) {
      summaryEl.textContent = `${state.items.length} SKU produk — ${attentionCount} produk perlu perhatian stok`;
    }

    const filtered = getFiltered(data);
    const totalPages = Math.max(1, Math.ceil(filtered.length / PAGE_SIZE));
    if (state.page > totalPages) state.page = totalPages;

    const start = (state.page - 1) * PAGE_SIZE;
    const pageItems = filtered.slice(start, start + PAGE_SIZE);

    if (pageItems.length === 0) {
      tbody.innerHTML = `<tr><td colspan="8" class="empty-state"><i class="bi bi-box-seam d-block"></i><p class="mb-0">Tidak ada produk yang sesuai dengan filter.</p></td></tr>`;
    } else {
      tbody.innerHTML = pageItems.map((p) => {
        const status = data.getStockStatus(p);
        return `
          <tr>
            <td class="fw-semibold">${app.escapeHtml(p.sku)}</td>
            <td>
              <div class="d-flex align-items-center gap-2">
                <span class="pos-product-thumb flex-shrink-0" style="width:34px;height:34px;font-size:0.95rem;"><i class="bi ${app.escapeHtml(p.icon)}"></i></span>
                <span class="fw-medium">${app.escapeHtml(p.nama)}</span>
              </div>
            </td>
            <td class="text-sage-muted">${app.escapeHtml(data.getCategoryName(p.kategoriKode))}</td>
            <td class="text-nowrap">${app.formatRupiah(p.hargaBeli)}</td>
            <td class="fw-semibold text-nowrap">${app.formatRupiah(p.hargaJual)}</td>
            <td class="text-nowrap">${p.stok} ${app.escapeHtml(p.satuan)}</td>
            <td><span class="badge ${status.badgeClass}">${status.label}</span></td>
            <td class="text-end text-nowrap">
              <button type="button" class="btn btn-sm btn-outline-sage btn-action-icon me-1" data-action="detail" data-sku="${app.escapeHtml(p.sku)}" title="Detail"><i class="bi bi-eye"></i></button>
              <button type="button" class="btn btn-sm btn-sage-soft btn-action-icon me-1" data-action="edit" data-sku="${app.escapeHtml(p.sku)}" title="Edit"><i class="bi bi-pencil"></i></button>
              <button type="button" class="btn btn-sm btn-outline-danger btn-action-icon" data-action="delete" data-sku="${app.escapeHtml(p.sku)}" title="Hapus"><i class="bi bi-trash"></i></button>
            </td>
          </tr>
        `;
      }).join('');
    }

    tbody.querySelectorAll('button[data-action]').forEach((btn) => {
      btn.addEventListener('click', () => {
        const sku = btn.getAttribute('data-sku');
        const action = btn.getAttribute('data-action');
        const prod = state.items.find((i) => i.sku === sku);
        if (!prod) return;

        if (action === 'detail') openDetailModal(prod, data, app);
        if (action === 'edit') openFormModal(prod, app);
        if (action === 'delete') openDeleteModal(prod);
      });
    });

    app.renderPagination(paginationEl, filtered.length, state.page, PAGE_SIZE, (p) => {
      state.page = p;
      render(data, app);
    }, paginationInfoEl);
  }

  function openFormModal(prod, app) {
    const formEl = document.getElementById('produkForm');
    const titleEl = document.getElementById('produkFormModalLabel');
    const skuInput = document.getElementById('produkSku');
    app.resetFormValidation(formEl);

    if (prod) {
      state.editingSku = prod.sku;
      titleEl.textContent = `Edit Produk (${prod.sku})`;
      skuInput.value = prod.sku;
      skuInput.readOnly = true;
      document.getElementById('produkNama').value = prod.nama;
      document.getElementById('produkKategori').value = prod.kategoriKode;
      document.getElementById('produkSatuan').value = prod.satuan;
      document.getElementById('produkHargaBeli').value = prod.hargaBeli;
      document.getElementById('produkHargaJual').value = prod.hargaJual;
      document.getElementById('produkStok').value = prod.stok;
      document.getElementById('produkMinStok').value = prod.minStok;
    } else {
      state.editingSku = null;
      titleEl.textContent = 'Tambah Produk Baru';
      skuInput.readOnly = false;
    }

    window.bootstrap.Modal.getOrCreateInstance(document.getElementById('produkFormModal')).show();
  }

  function openDetailModal(prod, data, app) {
    const bodyEl = document.getElementById('detailModalBody');
    const status = data.getStockStatus(prod);
    const margin = prod.hargaJual - prod.hargaBeli;
    bodyEl.innerHTML = `
      <div class="d-flex align-items-center gap-3 mb-3 pb-3 border-bottom">
        <span class="pos-product-thumb" style="width:52px;height:52px;font-size:1.5rem;"><i class="bi ${app.escapeHtml(prod.icon)}"></i></span>
        <div>
          <h6 class="mb-0 fw-bold">${app.escapeHtml(prod.nama)}</h6>
          <small class="text-sage-muted">${app.escapeHtml(prod.sku)} &bull; ${app.escapeHtml(data.getCategoryName(prod.kategoriKode))}</small>
        </div>
        <span class="badge ${status.badgeClass} ms-auto">${status.label}</span>
      </div>
      <dl class="row mb-0 small g-2">
        <dt class="col-5 text-sage-muted">Harga Beli</dt><dd class="col-7 fw-semibold">${app.formatRupiah(prod.hargaBeli)}</dd>
        <dt class="col-5 text-sage-muted">Harga Jual</dt><dd class="col-7 fw-semibold text-sage">${app.formatRupiah(prod.hargaJual)}</dd>
        <dt class="col-5 text-sage-muted">Margin per Unit</dt><dd class="col-7 fw-semibold">${app.formatRupiah(margin)}</dd>
        <dt class="col-5 text-sage-muted">Stok Tersedia</dt><dd class="col-7 fw-semibold">${prod.stok} ${app.escapeHtml(prod.satuan)}</dd>
        <dt class="col-5 text-sage-muted">Batas Minimum</dt><dd class="col-7">${prod.minStok} ${app.escapeHtml(prod.satuan)}</dd>
      </dl>
    `;
    window.bootstrap.Modal.getOrCreateInstance(document.getElementById('detailModal')).show();
  }

  function openDeleteModal(prod) {
    state.deletingSku = prod.sku;
    document.getElementById('deleteItemName').textContent = `${prod.nama} (${prod.sku})`;
    window.bootstrap.Modal.getOrCreateInstance(document.getElementById('deleteModal')).show();
  }
})();
