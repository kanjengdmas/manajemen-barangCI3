<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<div class="max-w-4xl mx-auto">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-5">
        <div>
            <h2 class="text-xl sm:text-2xl font-bold mb-1 text-ink">Pencatatan Stok Keluar (FIFO Wajib &amp; Multi-Item)</h2>
            <p class="text-ink-muted text-xs sm:text-sm mb-0">
                Pengeluaran barang memprioritaskan <strong>batch yang lebih dulu masuk (Strict FIFO)</strong> — otomatis tergabung dalam <strong>1 Surat Jalan</strong>.
            </p>
        </div>
        <a href="<?= site_url('stok'); ?>" class="mb-btn mb-btn-sm mb-btn-outline self-start sm:self-auto">
            <i class="bi bi-arrow-left"></i> Kembali ke Riwayat
        </a>
    </div>

    <!-- Strict FIFO Policy Notice -->
    <div class="mb-alert mb-alert-warning mb-5 text-xs">
        <i class="bi bi-shield-lock-fill text-lg shrink-0"></i>
        <div>
            <strong class="block mb-0.5">Aturan FIFO Ketat Aktif (Prioritas Barang Lama)</strong>
            Sistem <strong>memaksa</strong> pengeluaran dari batch yang paling awal masuk gudang. Jika Anda memaksa memilih batch/barang yang lebih baru padahal batch lama masih memiliki stok, <strong>transaksi akan otomatis ditolak (gagal)</strong>. Untuk mengeluarkan lebih dari sisa batch lama, habiskan dulu batch tertua di Baris #1 lalu tambahkan batch berikutnya di Baris #2.
        </div>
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

<!-- Template Option Barang -->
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
    const form = document.getElementById('formStokKeluar');
    const container = document.getElementById('keluar-items-container');
    const addBtn = document.getElementById('btn-add-keluar-row');
    const summaryBadge = document.getElementById('keluar-summary-badge');
    const optionsHtml = document.getElementById('keluar-product-options').innerHTML;

    const prefillProdukId = <?= (int)($prefill_produk_id ?? 0); ?>;
    const prefillBatchId = <?= (int)($prefill_batch_id ?? 0); ?>;

    // Cache loaded active FIFO batches per product ID
    const batchesCache = {};

    function evaluateAllRows() {
        const rows = Array.from(container.querySelectorAll('.mutation-item-row'));
        let totalUnits = 0;
        let firstViolationMessage = null;

        // Build simulated remaining stock map per batch ID for sequential FIFO checking
        const simBatchStock = {};
        Object.values(batchesCache).forEach(list => {
            list.forEach(b => {
                simBatchStock[String(b.id)] = Number(b.stok_saat_ini) || 0;
            });
        });

        rows.forEach((row, idx) => {
            const titleEl = row.querySelector('.row-number-label');
            if (titleEl) titleEl.textContent = 'Barang #' + (idx + 1);
            const delBtn = row.querySelector('.btn-remove-row');
            if (delBtn) delBtn.classList.toggle('hidden', rows.length <= 1);

            const prodSelect = row.querySelector('.select-produk');
            const batchSelect = row.querySelector('.select-batch');
            const qtyInput = row.querySelector('.input-jumlah');
            const warnEl = row.querySelector('.stock-warning');
            const fifoErrBox = row.querySelector('.fifo-violation-box');
            const fifoErrMsg = row.querySelector('.fifo-violation-msg');
            const btnFixFifo = row.querySelector('.btn-fix-fifo');

            const prodId = prodSelect.value;
            const batchId = batchSelect.value;
            const qty = parseInt(qtyInput?.value || '0', 10);
            if (!isNaN(qty) && qty > 0) totalUnits += qty;

            // 1. Stock limit check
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

            // 2. Strict FIFO sequential validation
            fifoErrBox.classList.add('hidden');
            if (prodId && batchesCache[prodId] && batchesCache[prodId].length > 0) {
                const activeList = batchesCache[prodId];
                const oldest = activeList.find(b => (simBatchStock[String(b.id)] || 0) > 0);

                if (oldest) {
                    const oldestRemain = simBatchStock[String(oldest.id)] || 0;
                    let violationMsg = null;

                    if (!batchId) {
                        violationMsg = `Wajib pilih batch tertua ${oldest.nomor_batch} (Masuk: ${oldest.tanggal_masuk || '-'}, Sisa: ${oldestRemain} unit) — tidak boleh melewati antrean FIFO!`;
                    } else if (String(batchId) !== String(oldest.id)) {
                        const selObj = activeList.find(b => String(b.id) === String(batchId));
                        const isNewer = selObj && (
                            String(selObj.tanggal_masuk || '') > String(oldest.tanggal_masuk || '') ||
                            (String(selObj.tanggal_masuk || '') === String(oldest.tanggal_masuk || '') && Number(selObj.id) > Number(oldest.id))
                        );
                        if (isNewer) {
                            violationMsg = `Pelanggaran FIFO! Batch lebih baru (${selObj.nomor_batch}, masuk ${selObj.tanggal_masuk || '-'}) DITOLAK karena batch lama ${oldest.nomor_batch} (masuk ${oldest.tanggal_masuk || '-'}, sisa ${oldestRemain} unit) masih tersedia. Prioritaskan barang lama!`;
                        }
                    }

                    if (violationMsg) {
                        fifoErrMsg.textContent = violationMsg;
                        fifoErrBox.classList.remove('hidden');
                        if (!firstViolationMessage) firstViolationMessage = `Baris #${idx + 1}: ${violationMsg}`;
                        btnFixFifo.onclick = function() {
                            batchSelect.value = String(oldest.id);
                            syncChipActiveState(row, String(oldest.id));
                            evaluateAllRows();
                        };
                    } else if (batchId) {
                        // Valid FIFO deduction in simulation
                        simBatchStock[String(batchId)] = Math.max(0, (simBatchStock[String(batchId)] || 0) - (isNaN(qty) ? 0 : qty));
                    }
                }
            }
        });

        if (summaryBadge) {
            summaryBadge.textContent = `${rows.length} barang · ${totalUnits.toLocaleString()} unit`;
        }

        return firstViolationMessage;
    }

    function syncChipActiveState(row, selectedBatchId) {
        const recList = row.querySelector('.fifo-rec-list');
        if (!recList) return;
        recList.querySelectorAll('button[data-batch-id]').forEach(btn => {
            const isSel = btn.getAttribute('data-batch-id') === String(selectedBatchId);
            const isOldest = btn.getAttribute('data-oldest') === '1';
            btn.classList.remove('mb-btn-success', 'mb-btn-danger', 'mb-btn-outline-dark');
            if (isSel) {
                btn.classList.add(isOldest ? 'mb-btn-success' : 'mb-btn-danger');
            } else {
                btn.classList.add('mb-btn-outline-dark');
            }
        });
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
            evaluateAllRows();
            return;
        }

        fetch(window.BASE_URL + 'api/batch/recommendations?produk_id=' + encodeURIComponent(prodId))
            .then(res => res.json())
            .then(res => {
                const list = (res.status && Array.isArray(res.data)) ? res.data : [];
                batchesCache[prodId] = list;

                let html = '';
                if (list.length === 0) {
                    html = '<option value="">-- Tanpa Batch Spesifik / Stok Bebas --</option>';
                } else {
                    html = '<option value="">-- Pilih Batch (Wajib FIFO Tertua) --</option>';
                    recBox.classList.remove('hidden');
                    const oldestCode = list[0].nomor_batch;

                    list.forEach((b, idx) => {
                        const isFirst = idx === 0;
                        const isSelected = selectedBatchId > 0
                            ? (Number(b.id) === Number(selectedBatchId))
                            : isFirst;
                        const tglStr = b.tanggal_masuk ? ' | Masuk: ' + b.tanggal_masuk : '';
                        const rakStr = b.lokasi_rak ? ' | Rak: ' + b.lokasi_rak : '';
                        const fifoTag = isFirst
                            ? '★ [WAJIB FIFO - TERTUA] '
                            : `🔒 [Lebih Baru — Habiskan ${oldestCode} Dulu] `;

                        html += `<option value="${b.id}" data-stock="${b.stok_saat_ini}" ${isSelected ? 'selected' : ''}>${fifoTag}${b.nomor_batch} (Sisa: ${b.stok_saat_ini} unit${tglStr}${rakStr})</option>`;

                        const chip = document.createElement('button');
                        chip.type = 'button';
                        chip.setAttribute('data-batch-id', String(b.id));
                        chip.setAttribute('data-oldest', isFirst ? '1' : '0');
                        chip.className = `mb-btn mb-btn-sm ${isSelected ? (isFirst ? 'mb-btn-success' : 'mb-btn-danger') : 'mb-btn-outline-dark'} flex-col !items-start text-left py-1 px-2.5 text-xs`;
                        chip.innerHTML = `<div>${isFirst ? '★ WAJIB: ' : '🔒 Baru: '}<span class="font-bold font-mono">${b.nomor_batch}</span> (${b.stok_saat_ini} unit)</div>${b.tanggal_masuk ? '<small class="block whitespace-nowrap opacity-85 font-normal text-[0.68rem]">Masuk: ' + b.tanggal_masuk + (b.lokasi_rak ? ' · Rak: ' + b.lokasi_rak : '') + '</small>' : ''}`;
                        chip.onclick = function() {
                            batchSelect.value = String(b.id);
                            syncChipActiveState(row, String(b.id));
                            evaluateAllRows();
                        };
                        recList.appendChild(chip);
                    });
                }

                batchSelect.innerHTML = html;
                evaluateAllRows();
            })
            .catch(() => {
                batchSelect.innerHTML = '<option value="">-- Tanpa Batch Spesifik / Stok Bebas --</option>';
                evaluateAllRows();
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
                    <label class="mb-label">Batch Pengeluaran (Wajib FIFO)</label>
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

            <!-- Strict FIFO Violation Banner -->
            <div class="mt-3 hidden fifo-violation-box">
                <div class="rounded-lg p-3 border flex flex-col sm:flex-row sm:items-center justify-between gap-2"
                     style="background-color: var(--mb-danger-subtle); border-color: rgba(220, 38, 38, 0.45);">
                    <div class="flex items-start gap-2 text-xs text-red-600 dark:text-red-400">
                        <i class="bi bi-x-octagon-fill text-base shrink-0 mt-0.5"></i>
                        <span class="fifo-violation-msg font-semibold"></span>
                    </div>
                    <button type="button" class="mb-btn mb-btn-sm mb-btn-success shrink-0 btn-fix-fifo">
                        <i class="bi bi-check2-circle"></i> Pilih Batch Tertua
                    </button>
                </div>
            </div>

            <!-- Per-row FIFO Batch Queue Chips -->
            <div class="mt-3 hidden fifo-rec-box">
                <div class="rounded-lg p-3 border" style="background-color: var(--mb-warning-subtle); border-color: rgba(245, 158, 11, 0.3);">
                    <div class="flex items-center gap-1.5 mb-2 text-xs font-bold text-ink">
                        <i class="bi bi-clock-history text-amber-500"></i>
                        <span>Antrean Batch FIFO (Wajib Keluarkan Paling Lama Dulu):</span>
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
        batchSelect.addEventListener('change', () => {
            syncChipActiveState(row, batchSelect.value);
            evaluateAllRows();
        });
        qtyInput.addEventListener('input', evaluateAllRows);
        removeBtn.addEventListener('click', () => {
            row.remove();
            evaluateAllRows();
        });

        container.appendChild(row);

        if (initProdukId > 0) {
            prodSelect.value = String(initProdukId);
            loadBatchesKeluarForRow(row, initBatchId);
        }

        evaluateAllRows();
        return row;
    }

    // Intercept form submit if FIFO violation exists (double-protected with backend enforcement!)
    if (form) {
        form.addEventListener('submit', function(e) {
            const violation = evaluateAllRows();
            if (violation) {
                e.preventDefault();
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'error',
                        title: 'Transaksi Ditolak (Wajib FIFO)',
                        text: violation,
                        confirmButtonColor: '#dc2626',
                        confirmButtonText: 'Mengerti, Prioritaskan Barang Lama'
                    });
                } else {
                    alert(violation);
                }
            }
        });
    }

    addBtn.addEventListener('click', () => {
        const newRow = createRow();
        newRow.querySelector('.select-produk')?.focus();
    });

    // Initialize first row (with optional QR Scanner prefill)
    createRow(prefillProdukId, prefillBatchId);
});
</script>
