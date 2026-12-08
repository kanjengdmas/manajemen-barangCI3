<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<div class="max-w-4xl mx-auto">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-6">
        <div>
            <h2 class="text-xl sm:text-2xl font-bold mb-1 text-ink">Pencatatan Stok Keluar (Multi-Item &amp; FIFO)</h2>
            <p class="text-ink-muted text-xs sm:text-sm mb-0">
                Keluarkan satu atau beberapa produk sekaligus dengan rekomendasi batch tertua (FIFO) — otomatis tergabung dalam <strong>1 Surat Jalan</strong>.
            </p>
        </div>
        <a href="<?= site_url('stok'); ?>" class="mb-btn mb-btn-sm mb-btn-outline self-start sm:self-auto">
            <i class="bi bi-arrow-left"></i> Kembali ke Riwayat
        </a>
    </div>

    <div class="mb-card p-5 sm:p-6">
        <?= form_open('stok/keluar_store', ['id' => 'formStokKeluar']); ?>
            <input type="hidden" name="scan_mode" value="<?= (!empty($prefill_produk_id) || !empty($prefill_batch_id)) ? 'qr' : 'manual'; ?>">

            <!-- Header Daftar Barang -->
            <div class="flex flex-wrap items-center justify-between gap-2 pb-3 mb-4 border-b border-line">
                <div class="flex items-center gap-2">
                    <span class="font-bold text-sm text-ink">
                        <i class="bi bi-box-arrow-up text-red-500 mr-1"></i> Daftar Barang Dikeluarkan
                    </span>
                    <span class="badge-soft badge-soft-danger font-mono text-[0.72rem]" id="keluar-summary-badge">
                        1 barang · 1 unit
                    </span>
                </div>
                <button type="button" class="mb-btn mb-btn-sm mb-btn-outline-danger" id="btn-add-keluar-row">
                    <i class="bi bi-plus-lg"></i> Tambah Barang Lain
                </button>
            </div>

            <!-- Dynamic Multi-Item Rows -->
            <div id="keluar-items-container" class="space-y-3 mb-5"></div>

            <!-- Shared Document Notes -->
            <div class="mb-5">
                <label class="mb-label">Tujuan Pengeluaran / Nama Teknisi / Catatan (Berlaku untuk 1 Surat Jalan)</label>
                <textarea name="catatan" class="mb-textarea" rows="2" placeholder="Contoh: Pengambilan material pemasangan oleh Teknisi Andi — WO #2026-1029..."></textarea>
            </div>

            <!-- Footer Actions -->
            <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3 pt-4 border-t border-line">
                <div class="text-xs text-ink-muted">
                    <i class="bi bi-printer text-red-500 mr-1"></i>
                    Seluruh barang di atas otomatis masuk ke dalam <strong>1 Nomor Surat Jalan (SJ)</strong> untuk dicetak &amp; ditandatangani sekaligus.
                </div>
                <div class="flex flex-col sm:flex-row justify-end gap-2">
                    <a href="<?= site_url('stok'); ?>" class="mb-btn mb-btn-outline order-2 sm:order-1">Batal</a>
                    <button type="submit" id="btn-submit-keluar" class="mb-btn mb-btn-brand px-5 order-1 sm:order-2">
                        <i class="bi bi-box-arrow-up-right"></i> Simpan Stok Keluar
                    </button>
                </div>
            </div>
        <?= form_close(); ?>
    </div>
</div>

<!-- Template Option Produk -->
<template id="keluar-product-options">
    <option value="">-- Pilih Barang --</option>
    <?php foreach ($products as $p): ?>
        <option value="<?= $p['id']; ?>" data-stock="<?= (int)$p['stok']; ?>">
            <?= html_escape($p['nama_produk']); ?> (SKU: <?= html_escape($p['sku']); ?>) — Tersedia: <?= number_format($p['stok']); ?> unit
        </option>
    <?php endforeach; ?>
</template>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const container = document.getElementById('keluar-items-container');
    const addBtn = document.getElementById('btn-add-keluar-row');
    const summaryBadge = document.getElementById('keluar-summary-badge');
    const optionsHtml = document.getElementById('keluar-product-options').innerHTML;

    const prefillProdukId = <?= (int)($prefill_produk_id ?? 0); ?>;
    const prefillBatchId = <?= (int)($prefill_batch_id ?? 0); ?>;

    function updateSummaryAndValidation() {
        const rows = container.querySelectorAll('.mutation-item-row');
        let totalUnits = 0;

        rows.forEach((row, idx) => {
            const titleEl = row.querySelector('.row-number-label');
            if (titleEl) titleEl.textContent = 'Barang #' + (idx + 1);
            const delBtn = row.querySelector('.btn-remove-row');
            if (delBtn) delBtn.classList.toggle('hidden', rows.length <= 1);

            const prodSelect = row.querySelector('.select-produk');
            const batchSelect = row.querySelector('.select-batch');
            const qtyInput = row.querySelector('.input-jumlah');
            const warnEl = row.querySelector('.stock-warning');

            const qty = parseInt(qtyInput?.value || '0', 10);
            if (!isNaN(qty) && qty > 0) totalUnits += qty;

            // Check per-row available stock (batch limit if chosen, else product limit)
            const prodOpt = prodSelect.options[prodSelect.selectedIndex];
            const prodMax = prodOpt && prodOpt.dataset.stock ? parseInt(prodOpt.dataset.stock, 10) : null;
            const batchOpt = batchSelect.options[batchSelect.selectedIndex];
            const batchMax = batchOpt && batchOpt.dataset.stock ? parseInt(batchOpt.dataset.stock, 10) : null;

            const limit = batchMax !== null ? batchMax : prodMax;
            if (warnEl) {
                if (limit !== null && qty > limit) {
                    warnEl.textContent = `Melebihi stok tersedia (maks. ${limit} unit)!`;
                    warnEl.classList.remove('hidden');
                } else {
                    warnEl.classList.add('hidden');
                }
            }
        });

        if (summaryBadge) {
            summaryBadge.textContent = `${rows.length} barang · ${totalUnits.toLocaleString()} unit`;
        }
    }

    function loadBatchesKeluarForRow(row, selectedBatchId = 0) {
        const prodSelect = row.querySelector('.select-produk');
        const batchSelect = row.querySelector('.select-batch');
        const recBox = row.querySelector('.fifo-rec-box');
        const recList = row.querySelector('.fifo-rec-list');
        const prodId = prodSelect.value;

        batchSelect.innerHTML = '<option value="">-- Memuat batch... --</option>';
        recBox.classList.add('hidden');
        recList.innerHTML = '';

        if (!prodId) {
            batchSelect.innerHTML = '<option value="">-- Tanpa Batch Spesifik / Stok Bebas --</option>';
            updateSummaryAndValidation();
            return;
        }

        fetch(window.BASE_URL + 'api/batch/recommendations?produk_id=' + encodeURIComponent(prodId))
            .then(res => res.json())
            .then(res => {
                let html = '<option value="">-- Tanpa Batch Spesifik / Stok Bebas --</option>';
                if (res.status && res.data && res.data.length > 0) {
                    recBox.classList.remove('hidden');
                    res.data.forEach((b, idx) => {
                        const isFirst = idx === 0;
                        const isSelected = selectedBatchId > 0
                            ? (Number(b.id) === Number(selectedBatchId))
                            : isFirst;
                        const tglStr = b.tanggal_masuk ? ' | Masuk: ' + b.tanggal_masuk : '';
                        const rakStr = b.lokasi_rak ? ' | Rak: ' + b.lokasi_rak : '';
                        const fifoTag = isFirst ? '⭐ [FIFO] ' : '';
                        html += `<option value="${b.id}" data-stock="${b.stok_saat_ini}" ${isSelected ? 'selected' : ''}>${fifoTag}${b.nomor_batch} (Sisa: ${b.stok_saat_ini} unit${tglStr}${rakStr})</option>`;

                        const chip = document.createElement('button');
                        chip.type = 'button';
                        chip.className = `mb-btn mb-btn-sm ${isSelected ? 'mb-btn-danger' : 'mb-btn-outline-dark'} flex-col !items-start text-left py-1 px-2.5 text-xs`;
                        chip.innerHTML = `<div>${isFirst ? '★ ' : ''}<span class="font-bold font-mono">${b.nomor_batch}</span> (${b.stok_saat_ini} unit)</div>${b.tanggal_masuk ? '<small class="block whitespace-nowrap opacity-80 font-normal text-[0.68rem]">Masuk: ' + b.tanggal_masuk + (b.lokasi_rak ? ' · Rak: ' + b.lokasi_rak : '') + '</small>' : ''}`;
                        chip.onclick = function() {
                            batchSelect.value = b.id;
                            recList.querySelectorAll('button').forEach(btn => {
                                btn.classList.remove('mb-btn-danger');
                                btn.classList.add('mb-btn-outline-dark');
                            });
                            chip.classList.remove('mb-btn-outline-dark');
                            chip.classList.add('mb-btn-danger');
                            updateSummaryAndValidation();
                        };
                        recList.appendChild(chip);
                    });
                }
                batchSelect.innerHTML = html;
                updateSummaryAndValidation();
            })
            .catch(() => {
                batchSelect.innerHTML = '<option value="">-- Tanpa Batch Spesifik / Stok Bebas --</option>';
                updateSummaryAndValidation();
            });
    }

    function createRow(initProdukId = 0, initBatchId = 0) {
        const row = document.createElement('div');
        row.className = 'mutation-item-row rounded-xl border border-line bg-raised p-4';
        row.innerHTML = `
            <div class="flex items-center justify-between gap-2 mb-3">
                <span class="badge-soft badge-soft-secondary font-mono text-[0.7rem] row-number-label">Barang #1</span>
                <button type="button" class="mb-btn mb-btn-sm mb-btn-outline-danger py-0.5 px-2 text-xs btn-remove-row hidden" title="Hapus Baris">
                    <i class="bi bi-trash"></i> Hapus
                </button>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-12 gap-3">
                <div class="md:col-span-5">
                    <label class="mb-label">Barang <span class="text-red-500">*</span></label>
                    <select name="produk_id[]" class="mb-select select-produk" required>
                        ${optionsHtml}
                    </select>
                </div>
                <div class="md:col-span-5">
                    <label class="mb-label">Batch Pengeluaran (Auto-FIFO)</label>
                    <select name="batch_id[]" class="mb-select select-batch">
                        <option value="">-- Tanpa Batch Spesifik / Stok Bebas --</option>
                    </select>
                </div>
                <div class="md:col-span-2">
                    <label class="mb-label">Jumlah <span class="text-red-500">*</span></label>
                    <input type="number" name="jumlah[]" class="mb-input input-jumlah" min="1" value="1" required>
                    <div class="text-[0.7rem] text-red-500 mt-1 hidden stock-warning"></div>
                </div>
            </div>
            <!-- Per-row FIFO Recommendation Chips -->
            <div class="mt-3 hidden fifo-rec-box">
                <div class="rounded-lg p-3 border" style="background-color: var(--mb-warning-subtle); border-color: rgba(245, 158, 11, 0.3);">
                    <div class="flex items-center gap-1.5 mb-2 text-xs font-bold text-ink">
                        <i class="bi bi-clock-history text-amber-500"></i>
                        <span>Rekomendasi Batch Tertua (FIFO):</span>
                    </div>
                    <div class="flex flex-wrap gap-1.5 fifo-rec-list"></div>
                </div>
            </div>
        `;

        const prodSelect = row.querySelector('.select-produk');
        const batchSelect = row.querySelector('.select-batch');
        const qtyInput = row.querySelector('.input-jumlah');
        const removeBtn = row.querySelector('.btn-remove-row');

        prodSelect.addEventListener('change', () => loadBatchesKeluarForRow(row));
        batchSelect.addEventListener('change', updateSummaryAndValidation);
        qtyInput.addEventListener('input', updateSummaryAndValidation);
        removeBtn.addEventListener('click', () => {
            row.remove();
            updateSummaryAndValidation();
        });

        container.appendChild(row);

        if (initProdukId > 0) {
            prodSelect.value = String(initProdukId);
            loadBatchesKeluarForRow(row, initBatchId);
        }

        updateSummaryAndValidation();
        return row;
    }

    addBtn.addEventListener('click', () => {
        const newRow = createRow();
        newRow.querySelector('.select-produk')?.focus();
    });

    // Initialize first row (with optional QR Scanner prefill)
    createRow(prefillProdukId, prefillBatchId);
});
</script>
