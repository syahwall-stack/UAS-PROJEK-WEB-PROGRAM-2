/**
 * Koperasi Sekolah Mandiri — Kasir Dashboard Script
 */
(function () {
  'use strict';

    document.addEventListener('DOMContentLoaded', () => {
    const data = window.KasirDashboardData;
    const app = window.KoperasiApp;

    if (!data || !app) return;

    initHourlyChart(data, app);

    document.getElementById('btnPrintReceipt')?.addEventListener('click', () => {
      app.showToast('Membuka dialog cetak dashboard.', 'info', 'Cetak');
      window.print();
    });
  });

  function initHourlyChart(data, app) {
    const wrap = document.getElementById('kasirHourlyChartWrap');
    if (!wrap) return;

    const transaksi = data.transactionsPerHour || [];

    const labels = Array.from({ length: 24 }, (_, jam) =>
      String(jam).padStart(2, '0') + ':00'
    );

    const values = labels.map((_, jam) => {
      const ditemukan = transaksi.find((t) => Number(t.jam) === jam);
      return ditemukan ? Number(ditemukan.total) : 0;
    });

    if (typeof window.Chart === 'undefined') {
      app.renderFallbackBarChart(wrap, labels, values);
      return;
    }

    wrap.innerHTML = '<canvas id="kasirHourlyCanvas" aria-label="Grafik transaksi per jam"></canvas>';

    const canvas = document.getElementById('kasirHourlyCanvas');

    new window.Chart(canvas, {
      type: 'line',
      data: {
        labels: labels,
        datasets: [{
          label: 'Jumlah Transaksi',
          data: values,
          borderColor: '#71866A',
          backgroundColor: 'rgba(113, 134, 106, 0.16)',
          pointBackgroundColor: '#71866A',
          pointRadius: 4,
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
            callbacks: {
              label: (ctx) => `Transaksi: ${ctx.parsed.y}`
            }
          }
        },
        scales: {
          x: {
            grid: { display: false },
            ticks: { color: '#5A685C' }
          },
          y: {
            beginAtZero: true,
            grid: { color: '#E7ECE3' },
            ticks: {
              precision: 0,
              color: '#5A685C'
            }
          }
        }
      }
    });
  }
})();