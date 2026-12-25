/**
 * Koperasi Sekolah Mandiri — Manajemen Anggota (Frontend In-Memory Preview)
 */
(function () {
  'use strict';

  const PAGE_SIZE = 5;
  let state = {
    items: [],
    search: '',
    jenis: '',
    status: '',
    page: 1,
    editingId: null,
    deletingId: null
  };

  document.addEventListener('DOMContentLoaded', () => {
    const data = window.KoperasiData;
    const app = window.KoperasiApp;
    if (!data || !app) return;

    state.items = data.members.map((m) => ({ ...m }));

    const searchInput = document.getElementById('searchAnggota');
    const jenisSelect = document.getElementById('filterJenis');
    const statusSelect = document.getElementById('filterStatus');
    const resetBtn = document.getElementById('resetFilterBtn');
    const addBtn = document.getElementById('btnAddAnggota');
    const formEl = document.getElementById('anggotaForm');
    const confirmDeleteBtn = document.getElementById('confirmDeleteBtn');

    searchInput?.addEventListener('input', () => { state.search = searchInput.value.trim().toLowerCase(); state.page = 1; render(app); });
    jenisSelect?.addEventListener('change', () => { state.jenis = jenisSelect.value; state.page = 1; render(app); });
    statusSelect?.addEventListener('change', () => { state.status = statusSelect.value; state.page = 1; render(app); });

    resetBtn?.addEventListener('click', () => {
      state.search = '';
      state.jenis = '';
      state.status = '';
      state.page = 1;
      if (searchInput) searchInput.value = '';
      if (jenisSelect) jenisSelect.value = '';
      if (statusSelect) statusSelect.value = '';
      render(app);
      app.showToast('Filter pencarian anggota telah direset.', 'info', 'Filter');
    });

    addBtn?.addEventListener('click', () => openFormModal(null, app));

    app.attachFormValidation(formEl, () => {
      const payload = {
        nisNip: document.getElementById('anggotaNisNip').value.trim(),
        nama: document.getElementById('anggotaNama').value.trim(),
        jenis: document.getElementById('anggotaJenis').value,
        unit: document.getElementById('anggotaUnit').value.trim(),
        telp: document.getElementById('anggotaTelp').value.trim(),
        status: document.getElementById('anggotaStatus').value
      };

      if (state.editingId) {
        const idx = state.items.findIndex((i) => i.id === state.editingId);
        if (idx !== -1) {
          state.items[idx] = { ...state.items[idx], ...payload };
          app.showToast(`Perubahan data "${payload.nama}" ditampilkan di preview (belum tersimpan ke database).`, 'success', 'Data Diperbarui');
        }
      } else {
        const nextNum = state.items.length + 1;
        const newId = 'ANG-' + String(nextNum).padStart(3, '0');
        state.items.unshift({
          id: newId,
          ...payload,
          bergabung: '2026-12-25'
        });
        state.page = 1;
        app.showToast(`Anggota baru "${payload.nama}" ditambahkan ke preview (belum tersimpan ke database).`, 'success', 'Data Ditambahkan');
      }

      window.bootstrap.Modal.getOrCreateInstance(document.getElementById('anggotaFormModal')).hide();
      render(app);
    });

    confirmDeleteBtn?.addEventListener('click', () => {
      if (!state.deletingId) return;
      const target = state.items.find((i) => i.id === state.deletingId);
      state.items = state.items.filter((i) => i.id !== state.deletingId);
      state.deletingId = null;
      window.bootstrap.Modal.getOrCreateInstance(document.getElementById('deleteModal')).hide();
      render(app);
      app.showToast(`"${target ? target.nama : 'Anggota'}" dihapus dari daftar preview (tidak mengubah database).`, 'warning', 'Data Dihapus');
    });

    render(app);
  });

  function getFiltered() {
    return state.items.filter((m) => {
      const matchSearch = !state.search ||
        m.nama.toLowerCase().includes(state.search) ||
        m.id.toLowerCase().includes(state.search) ||
        m.nisNip.toLowerCase().includes(state.search) ||
        m.unit.toLowerCase().includes(state.search);
      const matchJenis = !state.jenis || m.jenis === state.jenis;
      const matchStatus = !state.status || m.status === state.status;
      return matchSearch && matchJenis && matchStatus;
    });
  }

  function render(app) {
    const tbody = document.getElementById('anggotaTableBody');
    const summaryEl = document.getElementById('anggotaSummaryText');
    const paginationEl = document.getElementById('paginationList');
    const paginationInfoEl = document.getElementById('paginationInfo');
    if (!tbody) return;

    const activeCount = state.items.filter((m) => m.status === 'Aktif').length;
    if (summaryEl) {
      summaryEl.textContent = `Total ${state.items.length} anggota (${activeCount} aktif, ${state.items.length - activeCount} nonaktif)`;
    }

    const filtered = getFiltered();
    const totalPages = Math.max(1, Math.ceil(filtered.length / PAGE_SIZE));
    if (state.page > totalPages) state.page = totalPages;

    const start = (state.page - 1) * PAGE_SIZE;
    const pageItems = filtered.slice(start, start + PAGE_SIZE);

    if (pageItems.length === 0) {
      tbody.innerHTML = `<tr><td colspan="8" class="empty-state"><i class="bi bi-people d-block"></i><p class="mb-0">Tidak ada anggota yang sesuai dengan pencarian atau filter.</p></td></tr>`;
    } else {
      tbody.innerHTML = pageItems.map((m) => {
        const badgeCls = m.status === 'Aktif' ? 'badge-soft-success' : 'badge-soft-neutral';
        return `
          <tr>
            <td class="fw-semibold">${app.escapeHtml(m.id)}</td>
            <td>${app.escapeHtml(m.nisNip)}</td>
            <td class="fw-medium">${app.escapeHtml(m.nama)}</td>
            <td><span class="badge badge-sage">${app.escapeHtml(m.jenis)}</span></td>
            <td>${app.escapeHtml(m.unit)}</td>
            <td class="text-nowrap">${app.escapeHtml(m.telp)}</td>
            <td><span class="badge ${badgeCls}">${app.escapeHtml(m.status)}</span></td>
            <td class="text-end text-nowrap">
              <button type="button" class="btn btn-sm btn-outline-sage btn-action-icon me-1" data-action="detail" data-id="${app.escapeHtml(m.id)}" title="Detail"><i class="bi bi-eye"></i></button>
              <button type="button" class="btn btn-sm btn-sage-soft btn-action-icon me-1" data-action="edit" data-id="${app.escapeHtml(m.id)}" title="Edit"><i class="bi bi-pencil"></i></button>
              <button type="button" class="btn btn-sm btn-outline-danger btn-action-icon" data-action="delete" data-id="${app.escapeHtml(m.id)}" title="Hapus"><i class="bi bi-trash"></i></button>
            </td>
          </tr>
        `;
      }).join('');
    }

    tbody.querySelectorAll('button[data-action]').forEach((btn) => {
      btn.addEventListener('click', () => {
        const id = btn.getAttribute('data-id');
        const action = btn.getAttribute('data-action');
        const member = state.items.find((i) => i.id === id);
        if (!member) return;

        if (action === 'detail') openDetailModal(member, app);
        if (action === 'edit') openFormModal(member, app);
        if (action === 'delete') openDeleteModal(member, app);
      });
    });

    app.renderPagination(paginationEl, filtered.length, state.page, PAGE_SIZE, (p) => {
      state.page = p;
      render(app);
    }, paginationInfoEl);
  }

  function openFormModal(member, app) {
    const formEl = document.getElementById('anggotaForm');
    const titleEl = document.getElementById('anggotaFormModalLabel');
    app.resetFormValidation(formEl);

    if (member) {
      state.editingId = member.id;
      titleEl.textContent = `Edit Anggota (${member.id})`;
      document.getElementById('anggotaNisNip').value = member.nisNip;
      document.getElementById('anggotaNama').value = member.nama;
      document.getElementById('anggotaJenis').value = member.jenis;
      document.getElementById('anggotaUnit').value = member.unit;
      document.getElementById('anggotaTelp').value = member.telp;
      document.getElementById('anggotaStatus').value = member.status;
    } else {
      state.editingId = null;
      titleEl.textContent = 'Tambah Anggota Baru';
    }

    window.bootstrap.Modal.getOrCreateInstance(document.getElementById('anggotaFormModal')).show();
  }

  function openDetailModal(member, app) {
    const bodyEl = document.getElementById('detailModalBody');
    const badgeCls = member.status === 'Aktif' ? 'badge-soft-success' : 'badge-soft-neutral';
    bodyEl.innerHTML = `
      <div class="d-flex align-items-center gap-3 mb-3 pb-3 border-bottom">
        <span class="avatar-circle" style="width:52px;height:52px;font-size:1.1rem;">${app.escapeHtml(member.nama.split(' ').map(s => s[0]).slice(0,2).join(''))}</span>
        <div>
          <h6 class="mb-0 fw-bold">${app.escapeHtml(member.nama)}</h6>
          <small class="text-sage-muted">${app.escapeHtml(member.id)} &bull; ${app.escapeHtml(member.jenis)}</small>
        </div>
        <span class="badge ${badgeCls} ms-auto">${app.escapeHtml(member.status)}</span>
      </div>
      <dl class="row mb-0 small g-2">
        <dt class="col-5 text-sage-muted">NIS / NIP</dt><dd class="col-7 fw-semibold">${app.escapeHtml(member.nisNip)}</dd>
        <dt class="col-5 text-sage-muted">Kelas / Unit</dt><dd class="col-7 fw-semibold">${app.escapeHtml(member.unit)}</dd>
        <dt class="col-5 text-sage-muted">No. Telepon</dt><dd class="col-7 fw-semibold">${app.escapeHtml(member.telp)}</dd>
        <dt class="col-5 text-sage-muted">Tanggal Bergabung</dt><dd class="col-7 fw-semibold">${app.formatDateID(member.bergabung)}</dd>
      </dl>
    `;
    window.bootstrap.Modal.getOrCreateInstance(document.getElementById('detailModal')).show();
  }

  function openDeleteModal(member, app) {
    state.deletingId = member.id;
    document.getElementById('deleteItemName').textContent = `${member.nama} (${member.id})`;
    window.bootstrap.Modal.getOrCreateInstance(document.getElementById('deleteModal')).show();
  }
})();
