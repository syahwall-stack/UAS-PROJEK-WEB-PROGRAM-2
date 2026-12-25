/**
 * Koperasi Sekolah Mandiri — Kasir Dashboard Script
 */
(function () {
  'use strict';

  const KASIR_NAME = 'Siti Rahmawati';
  const TODAY = '2026-12-25';

  document.addEventListener('DOMContentLoaded', () => {
    const data = window.KoperasiData;
    const app = window.KoperasiApp;
    if (!data || !app) return;

    const todayTrx = data.transactions.filter(
      (t) => t.tanggal === TODAY && t.kasir === KASIR_NAME && t.status === 'Selesai'
    );
    const totalSales = todayTrx.reduce((sum, t) => sum + t.total, 0);
    const tunaiTotal = todayTrx.filter((t) => t.metode === 'Tunai').reduce((s, t) => s + t.total, 0);
    const qrisTotal = todayTrx.filter((t) => t.metode === 'QRIS').reduce((s, t) => s + t.total, 0);

    const countEl = document.getElementById('kasirTodayCount');
    const salesEl = document.getElementById('kasirTodaySales');
    const splitEl = document.getElementById('kasirPaymentSplit');

    if (countEl) countEl.textContent = String(todayTrx.length);
    if (salesEl) salesEl.textContent = app.formatRupiah(totalSales);
    if (splitEl) splitEl.textContent = `Tunai: ${app.formatRupiah(tunaiTotal)} | QRIS: ${app.formatRupiah(qrisTotal)}`;

    renderRecentTransactions(todayTrx, app);
    initHourlyChart(data, app);

    document.getElementById('btnPrintReceipt')?.addEventListener('click', () => {
      app.showToast('Pratinjau cetak struk dibuka (simulasi frontend).', 'info', 'Cetak Struk');
      window.print();
    });
  });

  function renderRecentTransactions(list, app) {
    const tbody = document.getElementById('kasirRecentTrxBody');
    if (!tbody) return;

    tbody.innerHTML = list.map((trx) => `
      <tr>
        <td class="fw-semibold">${app.escapeHtml(trx.kode)}</td>
        <td class="text-nowrap">${app.escapeHtml(trx.waktu)} WIB</td>
        <td>${app.escapeHtml(trx.pembeli)}</td>
        <td><span class="badge badge-soft-neutral">${app.escapeHtml(trx.metode)}</span></td>
        <td class="fw-semibold text-nowrap">${app.formatRupiah(trx.total)}</td>
        <td><span class="badge ${app.getTransactionBadgeClass(trx.status)}">${app.escapeHtml(trx.status)}</span></td>
        <td class="text-end">
          <button type="button" class="btn btn-sm btn-outline-sage" data-detail-kode="${app.escapeHtml(trx.kode)}">
            <i class="bi bi-receipt me-1"></i>Struk
          </button>
        </td>
      </tr>
    `).join('');

    tbody.querySelectorAll('[data-detail-kode]').forEach((btn) => {
      btn.addEventListener('click', () => {
        const kode = btn.getAttribute('data-detail-kode');
        const trx = list.find((t) => t.kode === kode);
        if (!trx) return;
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
            </div>
            <hr class="my-2">
            ${rows}
            <hr class="my-2">
            <div class="d-flex justify-content-between fw-bold mb-1"><span>Total</span><span>${app.formatRupiah(trx.total)}</span></div>
            <div class="d-flex justify-content-between small"><span>Dibayar (${app.escapeHtml(trx.metode)})</span><span>${app.formatRupiah(trx.bayar)}</span></div>
            <div class="d-flex justify-content-between small"><span>Kembalian</span><span>${app.formatRupiah(trx.kembalian)}</span></div>
          </div>
        `;
        window.bootstrap.Modal.getOrCreateInstance(document.getElementById('receiptModal')).show();
      });
    });
  }

  function initHourlyChart(data, app) {
    const wrap = document.getElementById('kasirHourlyChartWrap');
    if (!wrap) return;

    const series = data.kasirHourlySeries;
    if (typeof window.Chart === 'undefined') {
      app.renderFallbackBarChart(wrap, series.labels, series.values);
      return;
    }

    wrap.innerHTML = '<canvas id="kasirHourlyCanvas" aria-label="Grafik penjualan per jam"></canvas>';
    const canvas = document.getElementById('kasirHourlyCanvas');
    new window.Chart(canvas, {
      type: 'line',
      data: {
        labels: series.labels,
        datasets: [{
          label: 'Penjualan (Rp)',
          data: series.values,
          borderColor: '#71866A',
          backgroundColor: 'rgba(113, 134, 106, 0.16)',
          pointBackgroundColor: '#71866A',
          pointRadius: 5,
          fill: true,
          tension: 0.35
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: { display: false },
          tooltip: {
            backgroundColor: '#29352B',
            callbacks: {
              label: (ctx) => `Penjualan: ${app.formatRupiah(ctx.parsed.y)}`
            }
          }
        },
        scales: {
          x: { grid: { display: false }, ticks: { color: '#5A685C' } },
          y: {
            beginAtZero: true,
            grid: { color: '#E7ECE3' },
            ticks: {
              color: '#5A685C',
              callback: (v) => 'Rp ' + (v / 1000) + ' rb'
            }
          }
        }
      }
    });
  }
})();
