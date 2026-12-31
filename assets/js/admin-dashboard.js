/**
 * Dashboard Admin Koperasi
 * Seluruh data berasal dari PHP/MySQL melalui window.dashboardData.
 */
(function () {
  'use strict';

  let revenueChart = null;

  document.addEventListener('DOMContentLoaded', function () {
    const data = window.dashboardData;

    if (!data) {
      console.error('Data dashboard tidak ditemukan. Periksa window.dashboardData di index.php.');
      return;
    }

    renderKpis(data);
    renderLowStock(data);
    renderRecentTransactions(data);
    initRevenueChart(data);
    initPeriodSelect();
  });

  function formatRupiah(value) {
    return 'Rp ' + Number(value || 0).toLocaleString('id-ID');
  }

  function escapeHtml(value) {
    return String(value ?? '').replace(/[&<>"']/g, function (char) {
      return ({
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#039;'
      })[char];
    });
  }

  function formatDate(value) {
    if (!value) return '-';
    const normalized = String(value).replace(' ', 'T');
    const date = new Date(normalized);
    if (Number.isNaN(date.getTime())) return escapeHtml(value);

    return date.toLocaleDateString('id-ID', {
      day: '2-digit',
      month: 'short',
      year: 'numeric'
    });
  }

  function renderKpis(data) {
    const kpi = data.kpi || {};

    setText('kpiTotalProduk', kpi.totalProduk);
    setText('kpiTotalAnggota', kpi.totalAnggota);
    setText('kpiTotalTransaksi', kpi.totalTransaksi);
    setText('kpiTotalPendapatan', formatRupiah(kpi.totalPendapatan));
    setText('kpiAnggotaMeta', `${kpi.anggotaAktif || 0} anggota aktif dari ${kpi.totalAnggota || 0} anggota`);
    setText('kpiTransaksiMeta', `${kpi.transaksiHariIni || 0} transaksi selesai hari ini`);
    setText('lowStockCountBadge', `${(data.lowStockProducts || []).length} Produk`);
  }

  function setText(id, value) {
    const element = document.getElementById(id);
    if (element && value !== undefined && value !== null) {
      element.textContent = String(value);
    }
  }

  function renderLowStock(data) {
    const container = document.getElementById('lowStockList');
    if (!container) return;

    const products = data.lowStockProducts || [];

    if (products.length === 0) {
      container.innerHTML = `
        <div class="empty-state py-4 text-center">
          <i class="bi bi-check-circle d-block fs-2 mb-2"></i>
          <p class="mb-0">Seluruh stok produk dalam kondisi aman.</p>
        </div>`;
      return;
    }

    container.innerHTML = products.map(function (product) {
      const stock = Number(product.stok || 0);
      const badgeClass = stock <= 0 ? 'badge-soft-danger' : 'badge-soft-warning';
      const status = stock <= 0 ? 'Habis' : 'Stok menipis';

      return `
        <div class="stock-alert-item">
          <div class="d-flex align-items-center gap-3 min-w-0">
            <span class="pos-product-thumb flex-shrink-0">
              <i class="bi bi-box-seam"></i>
            </span>
            <div class="min-w-0">
              <p class="mb-0 fw-semibold text-truncate">${escapeHtml(product.nama)}</p>
              <small class="text-sage-muted">
                ${escapeHtml(product.kode)} &bull; Satuan ${escapeHtml(product.satuan)}
              </small>
            </div>
          </div>
          <div class="text-end flex-shrink-0">
            <div class="fw-bold small mb-1">${stock} ${escapeHtml(product.satuan)}</div>
            <span class="badge ${badgeClass}">${status}</span>
          </div>
        </div>`;
    }).join('');
  }

  function renderRecentTransactions(data) {
    const tbody = document.getElementById('dashboardRecentTrxBody');
    if (!tbody) return;

    const transactions = data.recentTransactions || [];

    if (transactions.length === 0) {
      tbody.innerHTML = `
        <tr>
          <td colspan="8" class="text-center text-sage-muted py-4">
            Belum ada transaksi.
          </td>
        </tr>`;
      return;
    }

    tbody.innerHTML = transactions.map(function (trx) {
      const statusClass = trx.status === 'Selesai'
        ? 'badge-soft-success'
        : 'badge-soft-danger';

      const paymentClass = trx.metode === 'Tunai'
        ? 'badge-soft-neutral'
        : 'badge-sage';

      return `
        <tr>
          <td class="fw-semibold">${escapeHtml(trx.kode)}</td>
          <td><span class="text-nowrap">${formatDate(trx.tanggal)}</span></td>
          <td>${escapeHtml(trx.pembeli)}</td>
          <td>${escapeHtml(trx.kasir)}</td>
          <td><span class="badge ${paymentClass}">${escapeHtml(trx.metode)}</span></td>
          <td class="fw-semibold text-nowrap">${formatRupiah(trx.total)}</td>
          <td><span class="badge ${statusClass}">${escapeHtml(trx.status)}</span></td>
          <td class="text-end">
            <button
              type="button"
              class="btn btn-sm btn-outline-sage"
              data-trx-detail="${Number(trx.id)}">
              <i class="bi bi-eye me-1"></i>Detail
            </button>
          </td>
        </tr>`;
    }).join('');

    tbody.querySelectorAll('[data-trx-detail]').forEach(function (button) {
      button.addEventListener('click', function () {
        const id = Number(button.dataset.trxDetail);
        const transaction = transactions.find(function (item) {
          return Number(item.id) === id;
        });

        if (transaction) openTransactionDetail(transaction);
      });
    });
  }

  function openTransactionDetail(trx) {
    const modalElement = document.getElementById('trxDetailModal');
    const bodyElement = document.getElementById('trxDetailModalBody');

    if (!modalElement || !bodyElement) return;

    const items = trx.items || [];

    const itemRows = items.length
      ? items.map(function (item) {
          return `
            <tr>
              <td>${escapeHtml(item.nama)}</td>
              <td class="text-end">${formatRupiah(item.harga)}</td>
              <td class="text-center">${Number(item.qty)}</td>
              <td class="text-end fw-semibold">${formatRupiah(item.subtotal)}</td>
            </tr>`;
        }).join('')
      : `<tr><td colspan="4" class="text-center text-sage-muted">Rincian barang tidak tersedia.</td></tr>`;

    bodyElement.innerHTML = `
      <div class="row g-3 mb-3 small">
        <div class="col-6 col-md-4">
          <span class="text-sage-muted d-block">No. Transaksi</span>
          <strong>${escapeHtml(trx.kode)}</strong>
        </div>
        <div class="col-6 col-md-4">
          <span class="text-sage-muted d-block">Tanggal</span>
          <strong>${formatDate(trx.tanggal)}</strong>
        </div>
        <div class="col-6 col-md-4">
          <span class="text-sage-muted d-block">Status</span>
          <strong>${escapeHtml(trx.status)}</strong>
        </div>
        <div class="col-6 col-md-4">
          <span class="text-sage-muted d-block">Pembeli</span>
          <strong>${escapeHtml(trx.pembeli)}</strong>
        </div>
        <div class="col-6 col-md-4">
          <span class="text-sage-muted d-block">Kasir</span>
          <strong>${escapeHtml(trx.kasir)}</strong>
        </div>
        <div class="col-6 col-md-4">
          <span class="text-sage-muted d-block">Metode</span>
          <strong>${escapeHtml(trx.metode)}</strong>
        </div>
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
          <tbody>${itemRows}</tbody>
          <tfoot class="table-light">
            <tr>
              <th colspan="3" class="text-end">Total Pembayaran</th>
              <th class="text-end">${formatRupiah(trx.total)}</th>
            </tr>
            <tr>
              <td colspan="3" class="text-end text-sage-muted">Uang Dibayar</td>
              <td class="text-end">${formatRupiah(trx.bayar)}</td>
            </tr>
            <tr>
              <td colspan="3" class="text-end text-sage-muted">Kembalian</td>
              <td class="text-end">${formatRupiah(trx.kembalian)}</td>
            </tr>
          </tfoot>
        </table>
      </div>`;

    if (window.bootstrap && window.bootstrap.Modal) {
      window.bootstrap.Modal.getOrCreateInstance(modalElement).show();
    } else {
      console.error('Bootstrap Modal belum dimuat.');
    }
  }

  function initRevenueChart(data) {
    const select = document.getElementById('chartPeriodSelect');
    const chartWrap = document.getElementById('revenueChartWrap');
    const subtitle = document.getElementById('chartSubtitle');

    if (!chartWrap) return;

    const seriesMap = data.chartSeries || {};

    function drawChart(period) {
      const series = seriesMap[String(period)] || seriesMap['6'];
      if (!series) {
        chartWrap.innerHTML = '<p class="text-danger">Data grafik tidak tersedia.</p>';
        return;
      }

      if (subtitle) {
        subtitle.textContent = `${series.title} (${series.subtitle})`;
      }

      const total = (series.values || []).reduce(function (sum, value) {
        return sum + Number(value || 0);
      }, 0);
      setText('kpiTotalPendapatan', formatRupiah(total));

      if (revenueChart) {
        revenueChart.destroy();
        revenueChart = null;
      }

      if (typeof window.Chart === 'undefined') {
        renderFallbackChart(chartWrap, series.labels, series.values);
        return;
      }

      chartWrap.innerHTML = '<canvas id="revenueChartCanvas" aria-label="Grafik pendapatan interaktif"></canvas>';
      const canvas = document.getElementById('revenueChartCanvas');

      revenueChart = new window.Chart(canvas, {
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
          interaction: {
            intersect: false,
            mode: 'index'
          },
          plugins: {
            legend: { display: false },
            tooltip: {
              backgroundColor: '#29352B',
              padding: 12,
              callbacks: {
                label: function (context) {
                  return 'Pendapatan: ' + formatRupiah(context.parsed.y);
                }
              }
            }
          },
          scales: {
            x: {
              grid: { display: false },
              ticks: {
                color: '#5A685C',
                font: { family: 'Plus Jakarta Sans', size: 12 }
              }
            },
            y: {
              beginAtZero: true,
              grid: { color: '#E7ECE3' },
              ticks: {
                color: '#5A685C',
                font: { family: 'Plus Jakarta Sans', size: 11 },
                callback: function (value) {
                  if (value >= 1000000) return 'Rp ' + (value / 1000000).toFixed(1) + ' jt';
                  if (value >= 1000) return 'Rp ' + (value / 1000).toFixed(0) + ' rb';
                  return 'Rp ' + value;
                }
              }
            }
          }
        }
      });
    }

    drawChart(select ? select.value : data.periode || 6);

    // Pilihan periode dikirim ke PHP agar seluruh dashboard memakai periode yang sama.
    if (select) {
      select.addEventListener('change', function () {
        const allowedPeriods = ['6', '30', '7'];
        const selectedPeriod = allowedPeriods.includes(select.value) ? select.value : '6';
        const url = new URL(window.location.href);
        url.searchParams.set('periode', selectedPeriod);
        window.location.href = url.toString();
      });
    }
  }

  function renderFallbackChart(container, labels, values) {
    const maxValue = Math.max(...values.map(Number), 1);

    container.innerHTML = `
      <div class="fallback-chart" role="img" aria-label="Grafik batang pendapatan">
        ${labels.map(function (label, index) {
          const value = Number(values[index] || 0);
          const height = value > 0 ? Math.max(8, (value / maxValue) * 82) : 3;
          const shortValue = value >= 1000000
            ? (value / 1000000).toFixed(1) + ' jt'
            : value >= 1000
              ? Math.round(value / 1000) + ' rb'
              : String(value);

          return `
            <div class="fallback-chart__col" title="${escapeHtml(label)}: ${formatRupiah(value)}">
              <span class="fallback-chart__val">${escapeHtml(shortValue)}</span>
              <div class="fallback-chart__bar" style="height:${height}%"></div>
              <span class="fallback-chart__label">${escapeHtml(label)}</span>
            </div>`;
        }).join('')}
      </div>`;
  }

  function initPeriodSelect() {
    const select = document.getElementById('chartPeriodSelect');
    if (!select) return;

    const params = new URLSearchParams(window.location.search);
    const current = params.get('periode');

    if (current && ['6', '30', '7'].includes(current)) {
      select.value = current;
    }
  }
})();
