/**
 * Koperasi Sekolah Mandiri — Admin Dashboard Script
 * Mengelola KPI ringkasan, grafik pendapatan interaktif (Chart.js + fallback),
 * daftar stok menipis, tabel transaksi terbaru, dan modal detail.
 */
(function () {
  'use strict';

  let revenueChartInstance = null;

  document.addEventListener('DOMContentLoaded', () => {
    const data = window.KoperasiData;
    const app = window.KoperasiApp;
    if (!data || !app) return;

    renderKpis(data, app);
    renderLowStock(data, app);
    renderRecentTransactions(data, app);
    initRevenueChart(data, app);
  });

  function renderKpis(data, app) {
    const totalProdukEl = document.getElementById('kpiTotalProduk');
    const totalAnggotaEl = document.getElementById('kpiTotalAnggota');
    const totalTrxEl = document.getElementById('kpiTotalTransaksi');
    const totalPendapatanEl = document.getElementById('kpiTotalPendapatan');
    const lowStockCountBadge = document.getElementById('lowStockCountBadge');

    const lowStockItems = data.products.filter((p) => p.stok < p.minStok);
    const activeMembers = data.members.filter((m) => m.status === 'Aktif').length;
    const completedTrxToday = data.transactions.filter((t) => t.tanggal === '2026-12-25' && t.status === 'Selesai').length;
    const totalRevenue6M = data.revenueSeries['6-bulan'].values.reduce((sum, v) => sum + v, 0);

    // Menampilkan angka representatif dummy koperasi
    if (totalProdukEl) totalProdukEl.textContent = String(data.products.length);
    if (totalAnggotaEl) totalAnggotaEl.textContent = String(data.members.length);
    if (totalTrxEl) totalTrxEl.textContent = String(data.transactions.length);
    if (totalPendapatanEl) totalPendapatanEl.textContent = app.formatRupiah(totalRevenue6M);
    if (lowStockCountBadge) lowStockCountBadge.textContent = `${lowStockItems.length} Produk`;

    const metaMembersEl = document.getElementById('kpiAnggotaMeta');
    if (metaMembersEl) metaMembersEl.textContent = `${activeMembers} anggota aktif dari ${data.members.length} sampel`;

    const metaTrxEl = document.getElementById('kpiTransaksiMeta');
    if (metaTrxEl) metaTrxEl.textContent = `${completedTrxToday} transaksi selesai hari ini`;
  }

  function renderLowStock(data, app) {
    const container = document.getElementById('lowStockList');
    if (!container) return;

    const items = data.products
      .filter((p) => p.stok < p.minStok)
      .sort((a, b) => a.stok - b.stok);

    if (items.length === 0) {
      container.innerHTML = `<div class="empty-state py-4"><i class="bi bi-check-circle d-block"></i><p class="mb-0">Seluruh stok produk dalam kondisi aman.</p></div>`;
      return;
    }

    container.innerHTML = items.map((p) => {
      const status = data.getStockStatus(p);
      return `
        <div class="stock-alert-item">
          <div class="d-flex align-items-center gap-3 min-w-0">
            <span class="pos-product-thumb flex-shrink-0"><i class="bi ${app.escapeHtml(p.icon)}"></i></span>
            <div class="min-w-0">
              <p class="mb-0 fw-semibold text-truncate">${app.escapeHtml(p.nama)}</p>
              <small class="text-sage-muted">${app.escapeHtml(p.sku)} &bull; Min. ${p.minStok} ${app.escapeHtml(p.satuan)}</small>
            </div>
          </div>
          <div class="text-end flex-shrink-0">
            <div class="fw-bold small mb-1">${p.stok} ${app.escapeHtml(p.satuan)}</div>
            <span class="badge ${status.badgeClass}">${status.label}</span>
          </div>
        </div>
      `;
    }).join('');
  }

  function renderRecentTransactions(data, app) {
    const tbody = document.getElementById('dashboardRecentTrxBody');
    if (!tbody) return;

    const recent = data.transactions.slice(0, 5);
    tbody.innerHTML = recent.map((trx) => `
      <tr>
        <td class="fw-semibold">${app.escapeHtml(trx.kode)}</td>
        <td><span class="text-nowrap">${app.formatDateID(trx.tanggal)}, ${app.escapeHtml(trx.waktu)}</span></td>
        <td>${app.escapeHtml(trx.pembeli)}</td>
        <td>${app.escapeHtml(trx.kasir)}</td>
        <td><span class="badge badge-soft-neutral">${app.escapeHtml(trx.metode)}</span></td>
        <td class="fw-semibold text-nowrap">${app.formatRupiah(trx.total)}</td>
        <td><span class="badge ${app.getTransactionBadgeClass(trx.status)}">${app.escapeHtml(trx.status)}</span></td>
        <td class="text-end">
          <button type="button" class="btn btn-sm btn-outline-sage" data-trx-detail="${app.escapeHtml(trx.kode)}">
            <i class="bi bi-eye me-1"></i>Detail
          </button>
        </td>
      </tr>
    `).join('');

    tbody.querySelectorAll('[data-trx-detail]').forEach((btn) => {
      btn.addEventListener('click', () => {
        const kode = btn.getAttribute('data-trx-detail');
        const trx = data.transactions.find((t) => t.kode === kode);
        if (trx) openTransactionDetailModal(trx, app);
      });
    });
  }

  function openTransactionDetailModal(trx, app) {
    const modalEl = document.getElementById('trxDetailModal');
    const bodyEl = document.getElementById('trxDetailModalBody');
    if (!modalEl || !bodyEl) return;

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
        <div class="col-6 col-md-4"><span class="text-sage-muted d-block">Metode</span><strong>${app.escapeHtml(trx.metode)}</strong></div>
      </div>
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
            <tr><th colspan="3" class="text-end">Total Pembayaran</th><th class="text-end">${app.formatRupiah(trx.total)}</th></tr>
            <tr><td colspan="3" class="text-end text-sage-muted">Uang Dibayar</td><td class="text-end">${app.formatRupiah(trx.bayar)}</td></tr>
            <tr><td colspan="3" class="text-end text-sage-muted">Kembalian</td><td class="text-end">${app.formatRupiah(trx.kembalian)}</td></tr>
          </tfoot>
        </table>
      </div>
    `;

    const modal = window.bootstrap.Modal.getOrCreateInstance(modalEl);
    modal.show();
  }

  function initRevenueChart(data, app) {
    const selectEl = document.getElementById('chartPeriodSelect');
    const subtitleEl = document.getElementById('chartSubtitle');
    const chartWrap = document.getElementById('revenueChartWrap');
    if (!chartWrap) return;

    function drawChart(periodKey) {
      const series = data.revenueSeries[periodKey] || data.revenueSeries['6-bulan'];
      if (subtitleEl) subtitleEl.textContent = `${series.title} (${series.subtitle})`;

      if (typeof window.Chart === 'undefined') {
        app.renderFallbackBarChart(chartWrap, series.labels, series.values);
        return;
      }

      chartWrap.innerHTML = '<canvas id="revenueChartCanvas" aria-label="Grafik pendapatan interaktif"></canvas>';
      const canvas = document.getElementById('revenueChartCanvas');
      if (revenueChartInstance) {
        revenueChartInstance.destroy();
      }

      revenueChartInstance = new window.Chart(canvas, {
        type: 'bar',
        data: {
          labels: series.labels,
          datasets: [{
            label: 'Pendapatan (Rp)',
            data: series.values,
            backgroundColor: '#71866A',
            hoverBackgroundColor: '#5E7158',
            borderRadius: 8,
            borderSkipped: false,
            maxBarThickness: 48
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          plugins: {
            legend: { display: false },
            tooltip: {
              backgroundColor: '#29352B',
              padding: 12,
              callbacks: {
                label: (ctx) => `Pendapatan: ${app.formatRupiah(ctx.parsed.y)}`
              }
            }
          },
          scales: {
            x: {
              grid: { display: false },
              ticks: { color: '#5A685C', font: { family: 'Plus Jakarta Sans', size: 12 } }
            },
            y: {
              beginAtZero: true,
              grid: { color: '#E7ECE3' },
              ticks: {
                color: '#5A685C',
                font: { family: 'Plus Jakarta Sans', size: 11 },
                callback: (val) => val >= 1000000 ? 'Rp ' + (val / 1000000).toFixed(1) + ' jt' : 'Rp ' + (val / 1000) + ' rb'
              }
            }
          }
        }
      });
    }

    drawChart(selectEl ? selectEl.value : '6-bulan');

    if (selectEl) {
      selectEl.addEventListener('change', () => {
        drawChart(selectEl.value);
        app.showToast('Grafik pendapatan diperbarui sesuai periode terpilih.', 'info', 'Grafik');
      });
    }
  }
})();
