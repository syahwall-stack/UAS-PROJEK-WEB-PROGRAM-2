/**
 * Koperasi Sekolah Mandiri — Shared UI Utilities
 * Mengelola sidebar collapse, toast notification, validasi form, format mata uang,
 * pagination generik, dan fallback grafik.
 */
(function () {
  'use strict';

  const SIDEBAR_STORAGE_KEY = 'koperasi_sidebar_collapsed';

  /**
   * Format angka menjadi Rupiah (Rp 12.500)
   */
  function formatRupiah(amount) {
    const num = Number(amount) || 0;
    return 'Rp ' + num.toLocaleString('id-ID');
  }

  /**
   * Format tanggal ISO (2026-12-25) menjadi format Indonesia (25 Des 2026)
   */
  function formatDateID(isoDate) {
    if (!isoDate) return '-';
    const months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    const parts = isoDate.split('-');
    if (parts.length !== 3) return isoDate;
    const year = parts[0];
    const month = months[parseInt(parts[1], 10) - 1] || parts[1];
    const day = parseInt(parts[2], 10);
    return `${day} ${month} ${year}`;
  }

  /**
   * Escape HTML sederhana untuk keamanan render template literal
   */
  function escapeHtml(str) {
    return String(str ?? '')
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;')
      .replace(/'/g, '&#39;');
  }

  /**
   * Pastikan container toast tersedia di DOM
   */
  function ensureToastContainer() {
    let container = document.getElementById('sageToastContainer');
    if (!container) {
      container = document.createElement('div');
      container.id = 'sageToastContainer';
      container.className = 'sage-toast-container';
      container.setAttribute('aria-live', 'polite');
      container.setAttribute('aria-atomic', 'true');
      document.body.appendChild(container);
    }
    return container;
  }

  /**
   * Tampilkan Bootstrap Toast notification
   * @param {string} message - Isi pesan
   * @param {'success'|'warning'|'danger'|'info'} [type='success'] - Jenis toast
   * @param {string} [title] - Judul opsional
   */
  function showToast(message, type = 'success', title = '') {
    const container = ensureToastContainer();
    const config = {
      success: { icon: 'bi-check-circle-fill text-success', defaultTitle: 'Berhasil' },
      warning: { icon: 'bi-exclamation-triangle-fill text-warning', defaultTitle: 'Perhatian' },
      danger: { icon: 'bi-x-circle-fill text-danger', defaultTitle: 'Gagal' },
      info: { icon: 'bi-info-circle-fill text-sage', defaultTitle: 'Informasi' }
    }[type] || { icon: 'bi-info-circle-fill text-sage', defaultTitle: 'Informasi' };

    const toastEl = document.createElement('div');
    toastEl.className = 'toast';
    toastEl.setAttribute('role', 'alert');
    toastEl.setAttribute('aria-live', 'assertive');
    toastEl.setAttribute('aria-atomic', 'true');
    toastEl.innerHTML = `
      <div class="toast-header">
        <i class="bi ${config.icon} me-2"></i>
        <strong class="me-auto">${escapeHtml(title || config.defaultTitle)}</strong>
        <small class="text-sage-muted">Baru saja</small>
        <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Tutup"></button>
      </div>
      <div class="toast-body">${escapeHtml(message)}</div>
    `;

    container.appendChild(toastEl);

    if (window.bootstrap && window.bootstrap.Toast) {
      const instance = new window.bootstrap.Toast(toastEl, { delay: 3800 });
      toastEl.addEventListener('hidden.bs.toast', () => toastEl.remove());
      instance.show();
    } else {
      toastEl.classList.add('show');
      setTimeout(() => toastEl.remove(), 3800);
    }
  }

  /**
   * Inisialisasi toggle sidebar desktop (collapse/expand) dengan localStorage
   */
  function initSidebarToggle() {
    const toggleBtn = document.getElementById('sidebarToggleBtn');
    if (!toggleBtn) return;

    try {
      if (localStorage.getItem(SIDEBAR_STORAGE_KEY) === 'true') {
        document.body.classList.add('sidebar-collapsed');
      }
    } catch (_) {
      // Abaikan jika storage diblokir
    }

    toggleBtn.addEventListener('click', () => {
      document.body.classList.toggle('sidebar-collapsed');
      const isCollapsed = document.body.classList.contains('sidebar-collapsed');
      toggleBtn.setAttribute('aria-expanded', String(!isCollapsed));
      try {
        localStorage.setItem(SIDEBAR_STORAGE_KEY, String(isCollapsed));
      } catch (_) {
        // Abaikan
      }
    });
  }

  /**
   * Pasang validasi sisi klien Bootstrap 5 ke sebuah form
   */
  function attachFormValidation(formEl, onValid) {
    if (!formEl) return;
    formEl.addEventListener('submit', (event) => {
      event.preventDefault();
      event.stopPropagation();

      if (!formEl.checkValidity()) {
        formEl.classList.add('was-validated');
        showToast('Mohon lengkapi seluruh kolom wajib dengan format yang benar.', 'warning', 'Validasi Form');
        return;
      }

      formEl.classList.add('was-validated');
      if (typeof onValid === 'function') {
        onValid(formEl);
      }
    });
  }

  /**
   * Reset state validasi Bootstrap pada form
   */
  function resetFormValidation(formEl) {
    if (!formEl) return;
    formEl.classList.remove('was-validated');
    formEl.reset();
  }

  /**
   * Render pagination Bootstrap 5 yang interaktif
   */
  function renderPagination(containerEl, totalItems, currentPage, pageSize, onPageChange, infoEl = null) {
    if (!containerEl) return;
    const totalPages = Math.max(1, Math.ceil(totalItems / pageSize));
    const safePage = Math.min(Math.max(1, currentPage), totalPages);
    const startIdx = totalItems === 0 ? 0 : (safePage - 1) * pageSize + 1;
    const endIdx = Math.min(safePage * pageSize, totalItems);

    if (infoEl) {
      infoEl.textContent = totalItems === 0
        ? 'Tidak ada data yang cocok'
        : `Menampilkan ${startIdx}–${endIdx} dari ${totalItems} data`;
    }

    const items = [];
    items.push(`
      <li class="page-item ${safePage === 1 ? 'disabled' : ''}">
        <button type="button" class="page-link" data-page="${safePage - 1}" ${safePage === 1 ? 'disabled' : ''} aria-label="Sebelumnya">
          <i class="bi bi-chevron-left"></i>
        </button>
      </li>
    `);

    for (let p = 1; p <= totalPages; p++) {
      items.push(`
        <li class="page-item ${p === safePage ? 'active' : ''}">
          <button type="button" class="page-link" data-page="${p}" ${p === safePage ? 'aria-current="page"' : ''}>${p}</button>
        </li>
      `);
    }

    items.push(`
      <li class="page-item ${safePage === totalPages ? 'disabled' : ''}">
        <button type="button" class="page-link" data-page="${safePage + 1}" ${safePage === totalPages ? 'disabled' : ''} aria-label="Berikutnya">
          <i class="bi bi-chevron-right"></i>
        </button>
      </li>
    `);

    containerEl.innerHTML = items.join('');
    containerEl.querySelectorAll('button[data-page]').forEach((btn) => {
      btn.addEventListener('click', () => {
        const nextPage = parseInt(btn.getAttribute('data-page'), 10);
        if (!Number.isNaN(nextPage) && nextPage >= 1 && nextPage <= totalPages && nextPage !== safePage) {
          onPageChange(nextPage);
        }
      });
    });
  }

  /**
   * Render fallback bar chart berbasis HTML/CSS apabila Chart.js CDN tidak tersedia offline
   */
  function renderFallbackBarChart(wrapperEl, labels, values) {
    if (!wrapperEl) return;
    const maxVal = Math.max(...values, 1);
    const barsHtml = labels.map((label, idx) => {
      const val = values[idx] || 0;
      const pct = val > 0 ? Math.max(8, Math.round((val / maxVal) * 82)) : 3;
      const shortVal = val >= 1000000
        ? (val / 1000000).toFixed(1).replace('.', ',') + ' jt'
        : val >= 1000
          ? Math.round(val / 1000) + ' rb'
          : String(val);

      return `
        <div class="fallback-chart__col" title="${escapeHtml(label)}: ${escapeHtml(formatRupiah(val))}">
          <span class="fallback-chart__val">${escapeHtml(shortVal)}</span>
          <div class="fallback-chart__bar" style="height: ${pct}%"></div>
          <span class="fallback-chart__label">${escapeHtml(label)}</span>
        </div>
      `;
    }).join('');

    wrapperEl.innerHTML = `<div class="fallback-chart" role="img" aria-label="Grafik batang pendapatan">${barsHtml}</div>`;
  }

  /**
   * Helper untuk badge status transaksi
   */
  function getTransactionBadgeClass(status) {
    if (status === 'Selesai') return 'badge-soft-success';
    if (status === 'Dibatalkan') return 'badge-soft-danger';
    return 'badge-soft-warning';
  }

  /**
   * Format label & badge metode pembayaran agar konsisten di Admin dan Kasir
   */
  function renderPaymentMethodBadge(metode) {
    const isNonCash = String(metode || '').toLowerCase() !== 'tunai';
    if (!isNonCash) {
      return '<span class="badge badge-soft-neutral"><i class="bi bi-cash me-1"></i>Tunai</span>';
    }
    return `<span class="badge badge-sage"><i class="bi bi-credit-card me-1"></i>Non-tunai <span class="fw-normal">(${escapeHtml(metode)})</span></span>`;
  }

  /**
   * Render isi kolom Bukti Pembayaran pada tabel riwayat transaksi
   */
  function renderPaymentProofCell(trx) {
    const isNonCash = String(trx.metode || '').toLowerCase() !== 'tunai';
    if (!isNonCash) {
      return '<span class="text-sage-muted">-</span>';
    }
    return `
      <button type="button" class="btn btn-sm btn-sage-soft text-nowrap" data-action="proof" data-kode="${escapeHtml(trx.kode)}">
        <i class="bi bi-image me-1"></i>Lihat Bukti
      </button>
    `;
  }

  /**
   * Buka Bootstrap 5 Modal untuk menampilkan bukti transfer dengan kontrol zoom
   */
  function openPaymentProofModal(trx, assetPrefix = '../../') {
    const modalEl = document.getElementById('paymentProofModal');
    const bodyEl = document.getElementById('paymentProofModalBody');
    const subtitleEl = document.getElementById('paymentProofModalSubtitle');
    if (!modalEl || !bodyEl) return;

    if (subtitleEl) {
      subtitleEl.textContent = `${trx.kode} • ${formatDateID(trx.tanggal)}, ${trx.waktu}`;
    }

    const metaHtml = `
      <div class="row g-2 small mb-3 p-2 px-3 rounded bg-sage-subtle">
        <div class="col-6 col-md-4"><span class="text-sage-muted d-block">Pembeli</span><strong class="text-truncate d-block">${escapeHtml(trx.pembeli)}</strong></div>
        <div class="col-6 col-md-4"><span class="text-sage-muted d-block">Metode</span>${renderPaymentMethodBadge(trx.metode)}</div>
        <div class="col-12 col-md-4"><span class="text-sage-muted d-block">Total Pembayaran</span><strong class="text-sage">${formatRupiah(trx.total)}</strong></div>
      </div>
    `;

    const missingHtml = `
      <div class="proof-missing text-center py-5 px-3">
        <i class="bi bi-image-alt fs-1 text-sage-muted d-block mb-2"></i>
        <p class="fw-bold mb-1">Bukti pembayaran tidak tersedia</p>
        <p class="small text-sage-muted mb-0">Belum ada gambar bukti transfer yang terlampir pada transaksi non-tunai ini.</p>
      </div>
    `;

    if (!trx.buktiPembayaran) {
      bodyEl.innerHTML = `${metaHtml}${missingHtml}`;
      window.bootstrap.Modal.getOrCreateInstance(modalEl).show();
      return;
    }

    const imgUrl = `${assetPrefix}${trx.buktiPembayaran}`;
    let zoomLevel = 100;

    bodyEl.innerHTML = `
      ${metaHtml}
      <div class="proof-viewer__toolbar d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
        <div class="btn-group btn-group-sm" role="group" aria-label="Kontrol perbesaran gambar">
          <button type="button" class="btn btn-outline-sage" id="proofZoomOutBtn" title="Perkecil gambar" disabled>
            <i class="bi bi-zoom-out"></i>
          </button>
          <span class="btn btn-light border disabled fw-semibold" id="proofZoomLabel" style="min-width:60px;">100%</span>
          <button type="button" class="btn btn-outline-sage" id="proofZoomInBtn" title="Perbesar gambar">
            <i class="bi bi-zoom-in"></i>
          </button>
          <button type="button" class="btn btn-outline-sage" id="proofZoomResetBtn" title="Ukuran awal">
            <i class="bi bi-arrow-counterclockwise me-1"></i>Reset
          </button>
        </div>
        <a href="${escapeHtml(imgUrl)}" target="_blank" rel="noopener" class="btn btn-sm btn-sage-soft">
          <i class="bi bi-arrows-fullscreen me-1"></i>Buka Ukuran Penuh
        </a>
      </div>
      <div class="proof-viewer__viewport" id="proofViewport">
        <img src="${escapeHtml(imgUrl)}" alt="Bukti pembayaran ${escapeHtml(trx.kode)}" class="proof-viewer__img" id="proofViewerImg">
      </div>
      <p class="small text-sage-muted text-center mt-2 mb-0">
        <i class="bi bi-info-circle me-1"></i>Klik gambar atau gunakan tombol zoom untuk memperbesar bukti transfer (simulasi frontend).
      </p>
    `;

    const imgEl = document.getElementById('proofViewerImg');
    const zoomLabelEl = document.getElementById('proofZoomLabel');
    const zoomOutBtn = document.getElementById('proofZoomOutBtn');
    const zoomInBtn = document.getElementById('proofZoomInBtn');
    const zoomResetBtn = document.getElementById('proofZoomResetBtn');
    const viewportEl = document.getElementById('proofViewport');

    function applyZoom(nextZoom) {
      zoomLevel = Math.min(250, Math.max(100, nextZoom));
      if (imgEl) {
        if (zoomLevel === 100) {
          imgEl.style.width = '';
          imgEl.style.maxHeight = '56vh';
          imgEl.classList.remove('is-zoomed');
        } else {
          imgEl.style.width = `${zoomLevel}%`;
          imgEl.style.maxHeight = 'none';
          imgEl.classList.add('is-zoomed');
        }
      }
      if (zoomLabelEl) zoomLabelEl.textContent = `${zoomLevel}%`;
      if (zoomOutBtn) zoomOutBtn.disabled = zoomLevel <= 100;
      if (zoomInBtn) zoomInBtn.disabled = zoomLevel >= 250;
    }

    zoomInBtn?.addEventListener('click', () => applyZoom(zoomLevel + 25));
    zoomOutBtn?.addEventListener('click', () => applyZoom(zoomLevel - 25));
    zoomResetBtn?.addEventListener('click', () => {
      applyZoom(100);
      if (viewportEl) {
        viewportEl.scrollTop = 0;
        viewportEl.scrollLeft = 0;
      }
    });
    imgEl?.addEventListener('click', () => {
      applyZoom(zoomLevel === 100 ? 175 : 100);
    });
    imgEl?.addEventListener('error', () => {
      bodyEl.innerHTML = `${metaHtml}${missingHtml}`;
    });

    window.bootstrap.Modal.getOrCreateInstance(modalEl).show();
  }

  document.addEventListener('DOMContentLoaded', () => {
    initSidebarToggle();

    // Tampilkan konfirmasi toast lembut pada tombol notifikasi kosong/preview
    document.querySelectorAll('[data-preview-toast]').forEach((el) => {
      el.addEventListener('click', (e) => {
        if (el.getAttribute('href') === '#') e.preventDefault();
        const msg = el.getAttribute('data-preview-toast');
        showToast(msg, 'info', 'Mode Pratinjau');
      });
    });
  });

  window.KoperasiApp = {
    formatRupiah,
    formatDateID,
    escapeHtml,
    showToast,
    attachFormValidation,
    resetFormValidation,
    renderPagination,
    renderFallbackBarChart,
    getTransactionBadgeClass,
    renderPaymentMethodBadge,
    renderPaymentProofCell,
    openPaymentProofModal
  };
})();
