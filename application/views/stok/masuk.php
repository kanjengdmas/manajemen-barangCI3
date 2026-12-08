<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<div class="max-w-4xl mx-auto">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-6">
        <div>
            <h2 class="text-xl sm:text-2xl font-bold mb-1 text-ink">Pencatatan Stok Masuk (Multi-Item)</h2>
            <p class="text-ink-muted text-xs sm:text-sm mb-0">
                Catat satu atau beberapa barang masuk sekaligus — otomatis tergabung dalam <strong>1 Surat Bukti Penerimaan (GRN)</strong>.
            </p>
        </div>
        <div class="flex items-center gap-2 self-start sm:self-auto">
            <a href="<?= site_url('qc'); ?>" class="mb-btn mb-btn-sm mb-btn-outline-warning" title="Buka fitur Quality Check & Retur Barang Cacat">
                <i class="bi bi-clipboard2-pulse"></i> Quality Check (QC)
            </a>
            <a href="<?= site_url('stok'); ?>" class="mb-btn mb-btn-sm mb-btn-outline">
                <i class="bi bi-arrow-left"></i> Riwayat
            </a>
        </div>
    </div>

    <div class="mb-card p-5 sm:p-6">
        <?= form_open('stok/masuk_store', ['id' => 'formStokMasuk']); ?>
            <input type="hidden" name="scan_mode" value="<?= (!empty($prefill_produk_id) || !empty($prefill_batch_id)) ? 'qr' : 'manual'; ?>">

            <!-- Header Daftar Barang -->
            <div class="flex flex-wrap items-center justify-between gap-2 pb-3 mb-4 border-b border-line">
                <div class="flex items-center gap-2">
                    <span class="font-bold text-sm text-ink">
                        <i class="bi bi-box-arrow-in-down text-emerald-500 mr-1"></i> Daftar Barang Diterima
                    </span>
                    <span class="badge-soft badge-soft-success font-mono text-[0.72rem]" id="masuk-summary-badge">
                        1 barang · 10 unit
                    </span>
                </div>
                <button type="button" class="mb-btn mb-btn-sm mb-btn-outline-success" id="btn-add-masuk-row">
                    <i class="bi bi-plus-lg"></i> Tambah Barang Lain
                </button>
            </div>

            <!-- Dynamic Multi-Item Rows -->
            <div id="masuk-items-container" class="space-y-3 mb-5"></div>

            <!-- Shared Document Notes -->
            <div class="mb-5">
                <label class="mb-label">Keterangan / Nomor Surat Jalan Pengirim (Berlaku untuk 1 Dokumen GRN)</label>
                <textarea name="catatan" class="mb-textarea" rows="2" placeholder="Contoh: Penerimaan PO #9910 dari supplier PT. Sumber Makmur..."></textarea>
            </div>

            <!-- Footer Actions -->
            <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3 pt-4 border-t border-line">
                <div class="text-xs text-ink-muted">
                    <i class="bi bi-file-earmark-check text-emerald-500 mr-1"></i>
                    Seluruh barang di atas diterbitkan dalam <strong>1 Nomor Dokumen GRN</strong>. Pemeriksaan barang cacat &amp; retur dapat dilakukan di menu <a href="<?= site_url('qc'); ?>" class="text-red-500 font-semibold hover:underline">Quality Check (QC)</a>.
                </div>
                <div class="flex flex-col sm:flex-row justify-end gap-2">
                    <a href="<?= site_url('stok'); ?>" class="mb-btn mb-btn-outline order-2 sm:order-1">Batal</a>
                    <button type="submit" class="mb-btn mb-btn-success px-5 order-1 sm:order-2">
                        <i class="bi bi-check-lg"></i> Simpan Stok Masuk
                    </button>
                </div>
            </div>
        <?= form_close(); ?>
    </div>
</div>

<!-- Template Option Barang -->
<template id="masuk-product-options">
    <option value="">-- Pilih Barang --</option>
    <?php foreach ($products as $p): ?>
        <option value="<?= $p['id']; ?>" data-sku="<?= html_escape($p['sku']); ?>" data-stock="<?= (int)$p['stok']; ?>">
            <?= html_escape($p['nama_produk']); ?> (SKU: <?= html_escape($p['sku']); ?>) — Stok Saat Ini: <?= number_format($p['stok']); ?>
        </option>
    <?php endforeach; ?>
</template>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const container = document.getElementById('masuk-items-container');
    const addBtn = document.getElementById('btn-add-masuk-row');
    const summaryBadge = document.getElementById('masuk-summary-badge');
    const optionsHtml = document.getElementById('masuk-product-options').innerHTML;

    const prefillProdukId = <?= (int)($prefill_produk_id ?? 0); ?>;
    const prefillBatchId = <?= (int)($prefill_batch_id ?? 0); ?>;

    function updateSummary() {
        const rows = container.querySelectorAll('.mutation-item-row');
        let totalUnits = 0;
        rows.forEach((row, idx) => {
            const titleEl = row.querySelector('.row-number-label');
            if (titleEl) titleEl.textContent = 'Barang #' + (idx + 1);
            const delBtn = row.querySelector('.btn-remove-row');
            if (delBtn) delBtn.classList.toggle('hidden', rows.length <= 1);
            const qty = parseInt(row.querySelector('.input-jumlah')?.value || '0', 10);
            if (!isNaN(qty) && qty > 0) totalUnits += qty;
        });
        if (summaryBadge) {
            summaryBadge.textContent = `${rows.length} barang · ${totalUnits.toLocaleString()} unit`;
        }
    }

    function loadBatchesForRow(row, selectedBatchId = 0) {
        const prodSelect = row.querySelector('.select-produk');
        const batchSelect = row.querySelector('.select-batch');
        const prodId = prodSelect.value;

        batchSelect.innerHTML = '<option value="">-- Memuat batch... --</option>';
        if (!prodId) {
            batchSelect.innerHTML = '<option value="">-- Tanpa Batch / Masuk ke Stok Bebas --</option>';
            return;
        }

        fetch(window.BASE_URL + 'api/batch/recommendations?all=1&produk_id=' + encodeURIComponent(prodId))
            .then(res => res.json())
            .then(res => {
                let html = '<option value="">-- Tanpa Batch / Masuk ke Stok Bebas --</option>';
                if (res.status && res.data && res.data.length > 0) {
                    res.data.forEach(b => {
                        const isSel = selectedBatchId > 0 && Number(b.id) === Number(selectedBatchId);
                        const rak = b.lokasi_rak ? ' · Rak: ' + b.lokasi_rak : '';
                        html += `<option value="${b.id}" ${isSel ? 'selected' : ''}>${b.nomor_batch} (Sisa: ${b.stok_saat_ini} unit${rak})</option>`;
                    });
                }
                batchSelect.innerHTML = html;
            })
            .catch(() => {
                batchSelect.innerHTML = '<option value="">-- Tanpa Batch / Masuk ke Stok Bebas --</option>';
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
                    <label class="mb-label">Alokasi Lot / Batch Kardus</label>
                    <select name="batch_id[]" class="mb-select select-batch">
                        <option value="">-- Tanpa Batch / Masuk ke Stok Bebas --</option>
                    </select>
                </div>
                <div class="md:col-span-2">
                    <label class="mb-label">Jumlah <span class="text-red-500">*</span></label>
                    <input type="number" name="jumlah[]" class="mb-input input-jumlah" min="1" value="10" required>
                </div>
            </div>
        `;

        const prodSelect = row.querySelector('.select-produk');
        const qtyInput = row.querySelector('.input-jumlah');
        const removeBtn = row.querySelector('.btn-remove-row');

        prodSelect.addEventListener('change', () => loadBatchesForRow(row));
        qtyInput.addEventListener('input', updateSummary);
        removeBtn.addEventListener('click', () => {
            row.remove();
            updateSummary();
        });

        container.appendChild(row);

        if (initProdukId > 0) {
            prodSelect.value = String(initProdukId);
            loadBatchesForRow(row, initBatchId);
        }

        updateSummary();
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
