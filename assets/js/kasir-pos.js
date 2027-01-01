/**
 * Koperasi Sekolah Mandiri — Kasir Point of Sale (POS)
 * Fitur: pencarian produk, filter kategori, keranjang interaktif, ubah qty,
 * hitung subtotal/diskon/total/kembalian otomatis, validasi bayar, & modal struk.
 */
(function () {
  'use strict';

  const ALLOWED_PROOF_TYPES = ['image/jpeg', 'image/png'];
  const ALLOWED_PROOF_EXTS = ['jpg', 'jpeg', 'png'];
  const MAX_PROOF_SIZE_BYTES = 2 * 1024 * 1024; // 2 MB

    let state = {
    search: '',
    kategori: '',
    trxCounter: 5,
    paymentProof: null,
    cart: []
  };

    document.addEventListener('DOMContentLoaded', () => {
    const data = window.KoperasiPOSData;
    const app = window.KoperasiApp;
    if (!data || !app) return;

    data.getCategoryName = (kode) => {
      const kategori = data.categories.find((c) => c.kode_kategori === kode);
      return kategori ? kategori.nama_kategori : 'Tanpa Kategori';
    };

    data.getStockStatus = (product) => {
      if (product.stok <= 0) {
        return { label: 'Habis', badgeClass: 'bg-danger-subtle text-danger' };
      }
      if (product.stok <= 2) {
        return { label: 'Kritis', badgeClass: 'bg-danger-subtle text-danger' };
      }
      if (product.stok <= 5) {
        return { label: 'Menipis', badgeClass: 'bg-warning-subtle text-warning' };
      }
      return { label: 'Tersedia', badgeClass: 'bg-success-subtle text-success' };
    };

    populateBuyers(data);
    renderCategoryPills(data, app);

    const searchInput = document.getElementById('posSearchInput');
    const clearCartBtn = document.getElementById('btnClearCart');
    const buyerSelect = document.getElementById('posPembeli');
    const discountCheck = document.getElementById('posMemberDiscount');
    const metodeSelect = document.getElementById('posMetode');
    const uangBayarInput = document.getElementById('posUangDibayar');
    const proofInput = document.getElementById('posProofInput');
    const replaceProofBtn = document.getElementById('btnReplaceProof');
    const removeProofBtn = document.getElementById('btnRemoveProof');
    const checkoutForm = document.getElementById('posCheckoutForm');

    searchInput?.addEventListener('input', () => {
      state.search = searchInput.value.trim().toLowerCase();
      renderCatalog(data, app);
    });

    clearCartBtn?.addEventListener('click', () => {
      if (state.cart.length === 0) {
        app.showToast('Keranjang belanja sudah kosong.', 'info', 'Keranjang');
        return;
      }
      state.cart = [];
      renderCart(data, app);
      app.showToast('Seluruh item dalam keranjang telah dikosongkan.', 'warning', 'Keranjang');
    });

    discountCheck?.addEventListener('change', () => updateTotals(data, app));
    buyerSelect?.addEventListener('change', () => {
      if (buyerSelect.value === 'umum' && discountCheck) {
        discountCheck.checked = false;
      }
      updateTotals(data, app);
    });

    metodeSelect?.addEventListener('change', () => {
      togglePaymentMethodUI(metodeSelect.value);
      updateTotals(data, app);
    });

    // Upload, ganti, dan hapus bukti pembayaran (Non-tunai)
    proofInput?.addEventListener('change', () => {
      const file = proofInput.files && proofInput.files[0];
      if (!file) return;
      handleProofFileSelection(file, proofInput, app);
    });

    replaceProofBtn?.addEventListener('click', () => {
      proofInput?.click();
    });

    removeProofBtn?.addEventListener('click', () => {
      clearPaymentProof();
      app.showToast('Bukti pembayaran dihapus.', 'info', 'Bukti Transfer');
    });

    uangBayarInput?.addEventListener('input', () => updateTotals(data, app));

    

    // Tombol nominal cepat
    document.querySelectorAll('[data-quick-cash]').forEach((btn) => {
      btn.addEventListener('click', () => {
        const val = btn.getAttribute('data-quick-cash');
        const { total } = calculateTotals(data);
        if (uangBayarInput) {
          uangBayarInput.value = val === 'exact' ? total : Number(val);
        }
        if (metodeSelect) {
          metodeSelect.value = 'tunai';
          togglePaymentMethodUI('tunai');
        }
        updateTotals(data, app);
      });
    });

    // Proses transaksi (validasi frontend + modal struk)
    checkoutForm?.addEventListener('submit', async (e) => {
      e.preventDefault();
      if (state.cart.length === 0) {
        app.showToast('Keranjang belanja masih kosong. Tambahkan produk terlebih dahulu.', 'warning', 'Keranjang Kosong');
        return;
      }

      const { subtotal, discount, total, paid, change, metode } = calculateTotals(data);
      if (metode === 'tunai' && paid < total) {
        app.showToast(`Uang dibayar kurang ${app.formatRupiah(total - paid)} dari total pembayaran.`, 'danger', 'Pembayaran Kurang');
        uangBayarInput?.focus();
        return;
      }

      if (metode === 'non-tunai' && !state.paymentProof) {
        setProofError('Bukti transfer (JPG, JPEG, atau PNG) wajib diunggah sebelum memproses transaksi non-tunai.');
        app.showToast('Silakan unggah bukti transfer terlebih dahulu sebelum memproses transaksi non-tunai.', 'danger', 'Bukti Transfer Wajib');
        proofInput?.focus();
        return;
      }

      const formData = new FormData();

      formData.append('csrf_token', data.csrfToken);
      formData.append('keranjang', JSON.stringify(state.cart));
      formData.append('id_anggota', buyerSelect ? buyerSelect.value : 'umum');
      formData.append('metode_pembayaran', metode === 'non-tunai' ? 'non_tunai' : 'tunai');
      formData.append('diskon_anggota', discountCheck && discountCheck.checked ? '1' : '0');
      formData.append('uang_dibayar', String(paid));

      if (metode === 'non-tunai' && state.paymentProof) {
          formData.append('bukti_pembayaran', state.paymentProof.file);
      }

      let hasilCheckout;

      try {
          const response = await fetch('proses_checkout.php', {
              method: 'POST',
              body: formData
          });

          hasilCheckout = await response.json();

          if (!response.ok || !hasilCheckout.success) {
              throw new Error(hasilCheckout.message || 'Transaksi gagal diproses.');
          }

      } catch (error) {
          app.showToast(
              error.message || 'Terjadi kesalahan saat menyimpan transaksi.',
              'danger',
              'Checkout Gagal'
          );
          return;
      }

      const trxCode = hasilCheckout.no_invoice;
      const subtotalFinal = Number(hasilCheckout.subtotal);
      const discountFinal = Number(hasilCheckout.diskon);
      const totalFinal = Number(hasilCheckout.total_bayar);
      const paidFinal = Number(hasilCheckout.uang_dibayar);
      const changeFinal = Number(hasilCheckout.kembalian);
      const buyerText = buyerSelect ? buyerSelect.options[buyerSelect.selectedIndex].text : 'Umum / Non-Anggota';
      const metodeLabel = metode === 'non-tunai' ? 'Non-tunai' : 'Tunai';

      const itemsHtml = state.cart.map((c) => {
        const prod = data.products.find((p) => p.sku === c.sku);
        return `
          <div class="d-flex justify-content-between small mb-1">
            <span>${app.escapeHtml(prod.nama)} (${c.qty}×${app.formatRupiah(prod.hargaJual)})</span>
            <span class="fw-semibold">${app.formatRupiah(prod.hargaJual * c.qty)}</span>
          </div>
        `;
      }).join('');

      const paymentDetailHtml = metode === 'non-tunai'
        ? `
          <div class="d-flex justify-content-between small mt-1"><span>Metode Pembayaran</span><span class="fw-semibold">${metodeLabel}</span></div>
          <div class="mt-2 pt-2 border-top">
            <span class="small fw-semibold d-block mb-1">Bukti Transfer:</span>
            <img src="${state.paymentProof.dataUrl}" alt="Bukti transfer ${trxCode}" class="pos-receipt-proof__img">
            <small class="text-sage-muted d-block mt-1">${app.escapeHtml(state.paymentProof.name)} (${app.escapeHtml(state.paymentProof.sizeText)})</small>
          </div>
        `
        : `
          <div class="d-flex justify-content-between small mt-1"><span>Bayar (${metodeLabel})</span><span>${app.formatRupiah(paidFinal)}</span></div>
          <div class="d-flex justify-content-between small fw-semibold"><span>Kembalian</span><span>${app.formatRupiah(changeFinal)}</span></div>
        `;

      document.getElementById('posReceiptModalBody').innerHTML = `
        <div class="alert alert-success d-flex align-items-center gap-2 py-2 small mb-3" role="alert">
          <i class="bi bi-check-circle-fill"></i>
          <span>Transaksi berhasil disimpan ke database.</span>
        </div>
        <div class="receipt-paper">
          <div class="text-center border-bottom pb-2 mb-3">
            <strong class="d-block">Koperasi Sekolah Mandiri</strong>
            <small class="text-sage-muted">SMA Negeri 1 Harapan</small>
          </div>
          <div class="small mb-2">
            <div class="d-flex justify-content-between"><span>No. Transaksi:</span><strong>${trxCode}</strong></div>
            <div class="d-flex justify-content-between"><span>Pembeli:</span><span>${app.escapeHtml(buyerText)}</span></div>
            <div class="d-flex justify-content-between">
                <span>Kasir:</span>
                <span>${app.escapeHtml(data.cashier.nama_lengkap)}</span>
            </div>
          </div>
          <hr class="my-2">
          ${itemsHtml}
          <hr class="my-2">
          <div class="d-flex justify-content-between small"><span>Subtotal</span><span>${app.formatRupiah(subtotalFinal)}</span></div>
          ${discountFinal > 0 ? `<div class="d-flex justify-content-between small text-success"><span>Diskon Anggota (5%)</span><span>-${app.formatRupiah(discountFinal)}</span></div>` : ''}
          <div class="d-flex justify-content-between fw-bold mt-1"><span>Total</span><span>${app.formatRupiah(totalFinal)}</span></div>
          ${paymentDetailHtml}
        </div>
      `;

      window.bootstrap.Modal.getOrCreateInstance(document.getElementById('posReceiptModal')).show();
      app.showToast(`Transaksi ${trxCode} berhasil disimpan.`, 'success', 'Transaksi Selesai');
    });

    document.getElementById('btnPrintPosReceipt')?.addEventListener('click', () => {
      app.showToast('Membuka dialog cetak struk browser.', 'info', 'Cetak Struk');
      window.print();
    });

    document.getElementById('btnNewTransactionAfterReceipt')?.addEventListener('click', () => {
      state.cart = [];
      clearPaymentProof();
      if (metodeSelect) {
        metodeSelect.value = 'tunai';
        togglePaymentMethodUI('tunai');
      }
      if (uangBayarInput) uangBayarInput.value = '0';
      if (discountCheck) discountCheck.checked = false;
      renderCart(data, app);
      window.bootstrap.Modal.getOrCreateInstance(document.getElementById('posReceiptModal')).hide();
      app.showToast('Siap melayani transaksi berikutnya.', 'info', 'Transaksi Baru');
    });

    togglePaymentMethodUI(metodeSelect ? metodeSelect.value : 'tunai');
    renderCatalog(data, app);
    renderCart(data, app);
  });

  function togglePaymentMethodUI(metode) {
    const cashSection = document.getElementById('posCashSection');
    const nonCashSection = document.getElementById('posNonCashSection');
    if (metode === 'non-tunai') {
      cashSection?.classList.add('d-none');
      nonCashSection?.classList.remove('d-none');
    } else {
      cashSection?.classList.remove('d-none');
      nonCashSection?.classList.add('d-none');
      clearProofError();
    }
  }

  function formatFileSize(bytes) {
    if (bytes < 1024) return `${bytes} B`;
    if (bytes < 1024 * 1024) return `${(bytes / 1024).toFixed(1)} KB`;
    return `${(bytes / (1024 * 1024)).toFixed(2)} MB`;
  }

  function handleProofFileSelection(file, inputEl, app) {
    const ext = (file.name.split('.').pop() || '').toLowerCase();
    const isValidType = ALLOWED_PROOF_TYPES.includes(file.type) || ALLOWED_PROOF_EXTS.includes(ext);

    if (!isValidType) {
      inputEl.value = '';
      setProofError('Format file tidak didukung. Harap pilih gambar JPG, JPEG, atau PNG.');
      app.showToast('Format file harus JPG, JPEG, atau PNG.', 'danger', 'Format Tidak Valid');
      return;
    }

    if (file.size > MAX_PROOF_SIZE_BYTES) {
      inputEl.value = '';
      setProofError('Ukuran gambar melebihi batas maksimal 2 MB.');
      app.showToast('Ukuran gambar maksimal 2 MB.', 'warning', 'File Terlalu Besar');
      return;
    }

    const reader = new FileReader();
    reader.onload = (event) => {
      const dataUrl = String(event.target?.result || '');
      state.paymentProof = {
        file: file,
        name: file.name,
        sizeText: formatFileSize(file.size),
        dataUrl
    };
      renderProofPreview();
      clearProofError();
      app.showToast(`Bukti transfer "${file.name}" berhasil dipilih (simulasi frontend).`, 'success', 'Preview Siap');
    };
    reader.onerror = () => {
      setProofError('Gagal membaca file gambar. Silakan pilih file lain.');
      app.showToast('Gagal membaca file gambar.', 'danger', 'Error Upload');
    };
    reader.readAsDataURL(file);
  }

  function renderProofPreview() {
    const placeholderEl = document.getElementById('posUploadPlaceholder');
    const previewEl = document.getElementById('posUploadPreview');
    const imgEl = document.getElementById('posProofImage');
    const nameEl = document.getElementById('posProofFileName');
    const sizeEl = document.getElementById('posProofFileSize');

    if (state.paymentProof) {
      if (imgEl) imgEl.src = state.paymentProof.dataUrl;
      if (nameEl) {
        nameEl.textContent = state.paymentProof.name;
        nameEl.setAttribute('title', state.paymentProof.name);
      }
      if (sizeEl) sizeEl.textContent = state.paymentProof.sizeText;
      placeholderEl?.classList.add('d-none');
      previewEl?.classList.remove('d-none');
    } else {
      if (imgEl) imgEl.src = '';
      placeholderEl?.classList.remove('d-none');
      previewEl?.classList.add('d-none');
    }
  }

  function clearPaymentProof() {
    state.paymentProof = null;
    const inputEl = document.getElementById('posProofInput');
    if (inputEl) inputEl.value = '';
    renderProofPreview();
    clearProofError();
  }

  function setProofError(message) {
    const boxEl = document.getElementById('posUploadBox');
    const inputEl = document.getElementById('posProofInput');
    const feedbackEl = document.getElementById('posProofFeedback');
    boxEl?.classList.add('is-invalid');
    inputEl?.classList.add('is-invalid');
    if (feedbackEl) {
      feedbackEl.textContent = message;
      feedbackEl.classList.remove('d-none');
    }
  }

  function clearProofError() {
    const boxEl = document.getElementById('posUploadBox');
    const inputEl = document.getElementById('posProofInput');
    const feedbackEl = document.getElementById('posProofFeedback');
    boxEl?.classList.remove('is-invalid');
    inputEl?.classList.remove('is-invalid');
    feedbackEl?.classList.add('d-none');
  }

  function populateBuyers(data) {
    const select = document.getElementById('posPembeli');
    if (!select) return;

    const opts = data.members
        .map((m) => `
            <option value="${m.id_anggota}">
                ${m.no_anggota} — ${m.nama_anggota}
            </option>
        `)
        .join('');

    select.innerHTML = `
        <option value="umum">Umum / Non-Anggota</option>
        ${opts}
    `;
}

  function renderCategoryPills(data, app) {
    const wrap = document.getElementById('posCategoryPills');
    if (!wrap) return;

    const pills = [
        { kode_kategori: '', nama_kategori: 'Semua' },
        ...data.categories
    ];

    wrap.innerHTML = pills.map((c) => `
        <button type="button" class="category-pill ${state.kategori === c.kode_kategori ? 'active' : ''}" data-cat="${app.escapeHtml(c.kode_kategori)}">
            ${app.escapeHtml(c.nama_kategori)}
        </button>
    `).join('');

    wrap.querySelectorAll('button[data-cat]').forEach((btn) => {
        btn.addEventListener('click', () => {
            state.kategori = btn.getAttribute('data-cat');
            renderCategoryPills(data, app);
            renderCatalog(data, app);
        });
    });
}

  function renderCatalog(data, app) {
    const grid = document.getElementById('posProductGrid');
    if (!grid) return;

    const filtered = data.products.filter((p) => {
      const catName = data.getCategoryName(p.kategoriKode).toLowerCase();
      const matchSearch = !state.search ||
        p.nama.toLowerCase().includes(state.search) ||
        p.sku.toLowerCase().includes(state.search) ||
        catName.includes(state.search);
      const matchCat = !state.kategori || p.kategoriKode === state.kategori;
      return matchSearch && matchCat;
    });

    if (filtered.length === 0) {
      grid.innerHTML = `<div class="col-12"><div class="empty-state border rounded bg-white"><i class="bi bi-search d-block"></i><p class="mb-0">Produk tidak ditemukan.</p></div></div>`;
      return;
    }

    grid.innerHTML = filtered.map((p) => {
      const status = data.getStockStatus(p);
      const isOut = p.stok <= 0;
      const inCart = state.cart.find((c) => c.sku === p.sku);

      return `
        <div class="col-sm-6 col-xl-4">
          <article class="pos-product-card ${isOut ? 'pos-product-card--disabled' : ''}">
            <div>
              <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                <span class="pos-product-thumb">
                    ${p.foto_produk
                        ? `<img src="../../../uploads/produk/${encodeURIComponent(p.foto_produk)}" alt="${app.escapeHtml(p.nama)}" class="w-100 h-100 object-fit-cover rounded">`
                        : '<i class="bi bi-box-seam"></i>'
                    }
                </span>
                <span class="badge ${status.badgeClass}">${status.label}</span>
              </div>
              <small class="text-sage-muted d-block">${app.escapeHtml(p.sku)} &bull; ${app.escapeHtml(data.getCategoryName(p.kategoriKode))}</small>
              <h3 class="h6 fw-bold mt-1 mb-2">${app.escapeHtml(p.nama)}</h3>
            </div>
            <div>
              <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="fw-bold text-sage fs-6">${app.formatRupiah(p.hargaJual)}</span>
                ${inCart ? `<span class="badge badge-sage">Di keranjang: ${inCart.qty}</span>` : ''}
              </div>
              <button type="button" class="btn btn-sm ${isOut ? 'btn-outline-secondary' : 'btn-sage-soft'} w-100" data-add-sku="${app.escapeHtml(p.sku)}" ${isOut ? 'disabled' : ''}>
                <i class="bi ${isOut ? 'bi-slash-circle' : 'bi-plus-lg'} me-1"></i>${isOut ? 'Stok Habis' : 'Tambah'}
              </button>
            </div>
          </article>
        </div>
      `;
    }).join('');

    grid.querySelectorAll('button[data-add-sku]').forEach((btn) => {
      btn.addEventListener('click', () => {
        const sku = btn.getAttribute('data-add-sku');
        addToCart(sku, data, app);
      });
    });
  }

  function addToCart(sku, data, app) {
    const prod = data.products.find((p) => p.sku === sku);
    if (!prod || prod.status !== 'Aktif' || prod.stok <= 0) {
      app.showToast('Produk tidak aktif atau stok produk sedang habis.', 'danger', 'Produk Tidak Tersedia');
      return;
    }

    const existing = state.cart.find((c) => c.sku === sku);
    if (existing) {
      if (existing.qty >= prod.stok) {
        app.showToast(`Maksimal stok tersedia untuk "${prod.nama}" adalah ${prod.stok} ${prod.satuan}.`, 'warning', 'Batas Stok');
        return;
      }
      existing.qty += 1;
    } else {
      state.cart.push({ sku, qty: 1 });
    }

    renderCatalog(data, app);
    renderCart(data, app);
    app.showToast(`"${prod.nama}" ditambahkan ke keranjang.`, 'success', 'Keranjang');
  }

  function renderCart(data, app) {
    const tbody = document.getElementById('posCartBody');
    const countBadge = document.getElementById('posCartCountBadge');
    if (!tbody) return;

    const totalQty = state.cart.reduce((s, c) => s + c.qty, 0);
    if (countBadge) countBadge.textContent = `${totalQty} item`;

    if (state.cart.length === 0) {
      tbody.innerHTML = `<tr><td colspan="4" class="empty-state py-4"><i class="bi bi-cart3 d-block"></i><p class="mb-0 small">Keranjang masih kosong. Pilih produk dari katalog.</p></td></tr>`;
      updateTotals(data, app);
      return;
    }

    tbody.innerHTML = state.cart.map((c) => {
      const prod = data.products.find((p) => p.sku === c.sku);
      if (!prod) return '';
      const lineSub = prod.hargaJual * c.qty;
      return `
        <tr>
          <td>
            <div class="fw-semibold small lh-sm">${app.escapeHtml(prod.nama)}</div>
            <small class="text-sage-muted">${app.formatRupiah(prod.hargaJual)} / ${app.escapeHtml(prod.satuan)}</small>
          </td>
          <td class="text-center">
            <div class="pos-qty-control">
              <button type="button" class="btn btn-sm" data-qty-minus="${app.escapeHtml(prod.sku)}" aria-label="Kurangi jumlah"><i class="bi bi-dash"></i></button>
              <input type="number" min="1" max="${prod.stok}" value="${c.qty}" data-qty-input="${app.escapeHtml(prod.sku)}" aria-label="Jumlah ${app.escapeHtml(prod.nama)}">
              <button type="button" class="btn btn-sm" data-qty-plus="${app.escapeHtml(prod.sku)}" aria-label="Tambah jumlah"><i class="bi bi-plus"></i></button>
            </div>
          </td>
          <td class="text-end fw-semibold small text-nowrap">${app.formatRupiah(lineSub)}</td>
          <td class="text-end">
            <button type="button" class="btn btn-sm btn-outline-danger btn-action-icon" style="width:28px;height:28px;" data-remove-sku="${app.escapeHtml(prod.sku)}" title="Hapus">
              <i class="bi bi-x-lg small"></i>
            </button>
          </td>
        </tr>
      `;
    }).join('');

    tbody.querySelectorAll('[data-qty-minus]').forEach((btn) => {
      btn.addEventListener('click', () => {
        const sku = btn.getAttribute('data-qty-minus');
        const item = state.cart.find((c) => c.sku === sku);
        if (!item) return;
        if (item.qty > 1) {
          item.qty -= 1;
        } else {
          state.cart = state.cart.filter((c) => c.sku !== sku);
        }
        renderCatalog(data, app);
        renderCart(data, app);
      });
    });

    tbody.querySelectorAll('[data-qty-plus]').forEach((btn) => {
      btn.addEventListener('click', () => {
        const sku = btn.getAttribute('data-qty-plus');
        const item = state.cart.find((c) => c.sku === sku);
        const prod = data.products.find((p) => p.sku === sku);
        if (!item || !prod) return;
        if (item.qty >= prod.stok) {
          app.showToast(`Stok "${prod.nama}" hanya tersedia ${prod.stok} ${prod.satuan}.`, 'warning', 'Batas Stok');
          return;
        }
        item.qty += 1;
        renderCatalog(data, app);
        renderCart(data, app);
      });
    });

    tbody.querySelectorAll('[data-qty-input]').forEach((input) => {
      input.addEventListener('change', () => {
        const sku = input.getAttribute('data-qty-input');
        const item = state.cart.find((c) => c.sku === sku);
        const prod = data.products.find((p) => p.sku === sku);
        if (!item || !prod) return;
        let val = parseInt(input.value, 10) || 1;
        if (val < 1) val = 1;
        if (val > prod.stok) {
          val = prod.stok;
          app.showToast(`Disesuaikan ke stok maksimal (${prod.stok} ${prod.satuan}).`, 'warning', 'Batas Stok');
        }
        item.qty = val;
        renderCatalog(data, app);
        renderCart(data, app);
      });
    });

    tbody.querySelectorAll('[data-remove-sku]').forEach((btn) => {
      btn.addEventListener('click', () => {
        const sku = btn.getAttribute('data-remove-sku');
        state.cart = state.cart.filter((c) => c.sku !== sku);
        renderCatalog(data, app);
        renderCart(data, app);
      });
    });

    updateTotals(data, app);
  }

  function calculateTotals(data) {
    const subtotal = state.cart.reduce((sum, c) => {
      const prod = data.products.find((p) => p.sku === c.sku);
      return sum + (prod ? prod.hargaJual * c.qty : 0);
    }, 0);

    const buyerSelect = document.getElementById('posPembeli');
    const discountCheck = document.getElementById('posMemberDiscount');
    const isMember = buyerSelect && buyerSelect.value !== 'umum';
    const discount = (isMember && discountCheck && discountCheck.checked) ? Math.round(subtotal * 0.05) : 0;
    const total = Math.max(0, subtotal - discount);

    const metode = document.getElementById('posMetode')?.value || 'tunai';
    const paidInput = parseInt(document.getElementById('posUangDibayar')?.value, 10) || 0;
    const paid = metode === 'tunai' ? paidInput : total;
    const change = paid - total;

    return { subtotal, discount, total, paid, change, metode };
  }

  function updateTotals(data, app) {
    const { subtotal, discount, total, change, metode } = calculateTotals(data);
    const subtotalEl = document.getElementById('posSubtotal');
    const discountEl = document.getElementById('posDiskon');
    const totalEl = document.getElementById('posTotal');
    const changeEl = document.getElementById('posKembalian');
    const changeHintEl = document.getElementById('posChangeHint');
    const paidInput = document.getElementById('posUangDibayar');

    if (subtotalEl) subtotalEl.textContent = app.formatRupiah(subtotal);
    if (discountEl) discountEl.textContent = discount > 0 ? '-' + app.formatRupiah(discount) : app.formatRupiah(0);
    if (totalEl) totalEl.textContent = app.formatRupiah(total);

    if (paidInput) {
      paidInput.disabled = metode !== 'tunai';
    }

    if (changeEl) {
      if (change < 0) {
        changeEl.textContent = `Kurang ${app.formatRupiah(Math.abs(change))}`;
        changeEl.className = 'fw-bold text-danger';
        if (changeHintEl) changeHintEl.textContent = 'Nominal pembayaran belum mencukupi total tagihan.';
      } else {
        changeEl.textContent = app.formatRupiah(change);
        changeEl.className = 'fw-bold text-sage fs-5';
        if (changeHintEl) changeHintEl.textContent = metode === 'tunai' ? 'Kembalian dihitung otomatis.' : 'Pembayaran non-tunai sesuai nominal total.';
      }
    }
  }
})();