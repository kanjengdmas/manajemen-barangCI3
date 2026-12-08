<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-3 mb-6">
    <div>
        <h2 class="text-xl sm:text-2xl font-bold mb-1 text-ink tracking-[-0.01em]">
            Quality Check (QC) &amp; Retur Supplier
        </h2>
        <p class="text-ink-muted text-xs sm:text-sm mb-0">
            Periksa kondisi barang yang sudah ada di gudang, keluarkan unit cacat dari stok layak, dan terbitkan <strong>Surat Retur</strong> resmi ke supplier terkait.
        </p>
    </div>
    <div class="flex flex-wrap items-center gap-2">
        <a href="<?= site_url('stok'); ?>" class="mb-btn mb-btn-sm mb-btn-outline px-3 py-1.5">
            <i class="bi bi-arrow-left-right"></i> Riwayat Mutasi
        </a>
    </div>
</div>

<!-- 4 Compact KPI Cards -->
<div class="grid grid-cols-2 xl:grid-cols-4 gap-2 md:gap-4 mb-6">
    <div class="mb-card stat-card">
        <div class="stat-card-top">
            <div class="min-w-0">
                <div class="stat-label">Total Inspeksi QC</div>
                <div class="stat-value tabular-nums"><?= number_format((int)($stats['total_qc'] ?? 0)); ?></div>
            </div>
            <div class="stat-icon primary"><i class="bi bi-clipboard2-pulse"></i></div>
        </div>
        <div class="stat-footer"><span>Riwayat pemeriksaan</span><span class="stat-badge neutral">QC Log</span></div>
    </div>

    <div class="mb-card stat-card">
        <div class="stat-card-top">
            <div class="min-w-0">
                <div class="stat-label">Lolos Baik</div>
                <div class="stat-value tabular-nums !text-emerald-500"><?= number_format((int)($stats['total_lolos'] ?? 0)); ?></div>
            </div>
            <div class="stat-icon success"><i class="bi bi-patch-check"></i></div>
        </div>
        <div class="stat-footer"><span>Kondisi layak pakai</span><span class="stat-badge safe">Aman</span></div>
    </div>

    <div class="mb-card stat-card">
        <div class="stat-card-top">
            <div class="min-w-0">
                <div class="stat-label">Temuan Cacat</div>
                <div class="stat-value tabular-nums !text-red-500"><?= number_format((int)($stats['total_cacat'] ?? 0)); ?></div>
            </div>
            <div class="stat-icon danger"><i class="bi bi-exclamation-octagon"></i></div>
        </div>
        <div class="stat-footer"><span>Retur &amp; karantina</span><span class="stat-badge alert">Perlu Aksi</span></div>
    </div>

    <div class="mb-card stat-card">
        <div class="stat-card-top">
            <div class="min-w-0">
                <div class="stat-label">Retur Aktif</div>
                <div class="stat-value tabular-nums !text-amber-500"><?= number_format((int)($stats['retur_aktif'] ?? 0)); ?></div>
            </div>
            <div class="stat-icon warning"><i class="bi bi-arrow-return-left"></i></div>
        </div>
        <div class="stat-footer"><span>Proses ke supplier</span><span class="stat-badge neutral">Surat Retur</span></div>
    </div>
</div>

<?php if (!empty($last_retur_docs)): ?>
<!-- Instant Print Banner after QC Retur -->
<div class="mb-card p-4 mb-6 border-l-4" style="border-left-color: var(--mb-brand); background-color: var(--mb-brand-subtle);">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div class="flex items-start gap-2.5">
            <i class="bi bi-printer-fill text-red-500 text-xl mt-0.5 shrink-0"></i>
            <div>
                <div class="font-bold text-sm text-ink">Surat Retur Barang Cacat Siap Dicetak!</div>
                <div class="text-xs text-ink-secondary">
                    Unit cacat telah otomatis dikeluarkan dari stok layak gudang. Klik tombol di samping untuk mencetak Surat Retur resmi ke supplier.
                </div>
            </div>
        </div>
        <div class="flex flex-wrap items-center gap-2 shrink-0">
            <?php foreach ($last_retur_docs as $rDoc): ?>
                <a href="<?= site_url('qc/surat_retur?doc=' . urlencode($rDoc)); ?>" target="_blank" class="mb-btn mb-btn-sm mb-btn-brand px-3 py-1.5 shadow-sm">
                    <i class="bi bi-printer"></i> Cetak <?= html_escape($rDoc); ?>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Segmented Navigation Tabs -->
<div class="report-tabs-container mb-6">
    <a href="<?= site_url('qc?tab=inspeksi'); ?>" class="report-tab-btn <?= ($active_tab === 'inspeksi') ? 'active' : ''; ?>">
        <i class="bi bi-clipboard2-pulse"></i> Inspeksi QC Barang
    </a>
    <a href="<?= site_url('qc?tab=retur'); ?>" class="report-tab-btn <?= ($active_tab === 'retur') ? 'active' : ''; ?>">
        <i class="bi bi-arrow-return-left"></i> Daftar Retur Supplier
        <?php if ((int)($stats['retur_aktif'] ?? 0) > 0): ?>
            <span class="badge-soft badge-soft-danger font-mono text-[0.65rem] px-1.5 py-0 ml-1"><?= (int)$stats['retur_aktif']; ?></span>
        <?php endif; ?>
    </a>
    <a href="<?= site_url('qc?tab=riwayat'); ?>" class="report-tab-btn <?= ($active_tab === 'riwayat') ? 'active' : ''; ?>">
        <i class="bi bi-clock-history"></i> Riwayat Hasil QC
    </a>
</div>

<!-- =========================================================================
     TAB 1: FORM INSPEKSI QC BARANG GUDANG (MULTI-ITEM)
     ========================================================================= -->
<?php if ($active_tab === 'inspeksi'): ?>
<div class="mb-card p-5 sm:p-6 mb-6">
    <?= form_open('qc/store', ['id' => 'formQcInspeksi']); ?>
        <div class="flex flex-wrap items-center justify-between gap-2 pb-3 mb-4 border-b border-line">
            <div class="flex items-center gap-2 flex-wrap">
                <span class="font-bold text-sm text-ink">
                    <i class="bi bi-search text-blue-500 mr-1"></i> Formulir Pengecekan Kualitas Barang Gudang
                </span>
                <span class="badge-soft badge-soft-primary font-mono text-[0.72rem]" id="qc-summary-check">
                    1 barang · 1 diperiksa
                </span>
                <span class="badge-soft badge-soft-danger font-mono text-[0.72rem] hidden" id="qc-summary-defect">
                    0 cacat
                </span>
            </div>
            <button type="button" class="mb-btn mb-btn-sm mb-btn-outline-primary" id="btn-add-qc-row">
                <i class="bi bi-plus-lg"></i> Tambah Barang Lain
            </button>
        </div>

        <?php if (empty($products)): ?>
            <div class="table-empty-state py-8">
                <div class="table-empty-icon"><i class="bi bi-box-seam"></i></div>
                <h6 class="font-bold mb-1 text-ink">Belum Ada Stok Barang untuk Di-QC</h6>
                <p class="text-ink-muted text-xs mb-3">Catat stok masuk terlebih dahulu agar barang tersedia untuk pemeriksaan QC.</p>
                <a href="<?= site_url('stok/masuk'); ?>" class="mb-btn mb-btn-sm mb-btn-success px-3">
                    <i class="bi bi-box-arrow-in-down mr-1"></i> Catat Stok Masuk
                </a>
            </div>
        <?php else: ?>
            <div id="qc-items-container" class="space-y-4 mb-5"></div>

            <div class="mb-5">
                <label class="mb-label">Catatan Tambahan Sesi Inspeksi QC (Opsional)</label>
                <textarea name="catatan" class="mb-textarea" rows="2" placeholder="Contoh: Pengecekan berkala rak A-01 / pengecekan fisik kiriman mingguan..."></textarea>
            </div>

            <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3 pt-4 border-t border-line">
                <div class="text-xs text-ink-muted">
                    <i class="bi bi-info-circle text-blue-500 mr-1"></i>
                    Unit <strong>baik</strong> tetap berada di stok gudang; unit <strong>cacat</strong> otomatis dikurangi dari stok layak &amp; diterbitkan <strong>Surat Retur</strong> jika dipilih retur ke supplier.
                </div>
                <div class="flex flex-col sm:flex-row justify-end gap-2">
                    <button type="submit" class="mb-btn mb-btn-brand px-5">
                        <i class="bi bi-clipboard2-check"></i> Simpan Hasil QC
                    </button>
                </div>
            </div>
        <?php endif; ?>
    <?= form_close(); ?>
</div>

<template id="qc-product-options">
    <option value="">-- Pilih Barang yang Akan Di-QC --</option>
    <?php foreach ($products as $p): ?>
        <option value="<?= $p['id']; ?>"
                data-stock="<?= (int)$p['stok']; ?>"
                data-pemasok-id="<?= (int)($p['pemasok_id'] ?? 0); ?>"
                data-pemasok-nama="<?= html_escape($p['nama_pemasok'] ?? ''); ?>">
            <?= html_escape($p['nama_produk']); ?> (SKU: <?= html_escape($p['sku']); ?>) — Stok: <?= number_format($p['stok']); ?> unit<?= !empty($p['nama_pemasok']) ? ' · Supplier: ' . html_escape($p['nama_pemasok']) : ''; ?>
        </option>
    <?php endforeach; ?>
</template>

<template id="qc-supplier-options">
    <option value="">-- Pilih Supplier Tujuan Retur --</option>
    <?php foreach (($suppliers ?? []) as $sup): ?>
        <option value="<?= $sup['id']; ?>"><?= html_escape($sup['nama_pemasok']); ?><?= !empty($sup['kontak']) ? ' (' . html_escape($sup['kontak']) . ')' : ''; ?></option>
    <?php endforeach; ?>
</template>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const container = document.getElementById('qc-items-container');
    const addBtn = document.getElementById('btn-add-qc-row');
    if (!container || !addBtn) return;

    const summaryCheck = document.getElementById('qc-summary-check');
    const summaryDefect = document.getElementById('qc-summary-defect');
    const productOptionsHtml = document.getElementById('qc-product-options').innerHTML;
    const supplierOptionsHtml = document.getElementById('qc-supplier-options').innerHTML;

    function syncRowState(row) {
        const prodSelect = row.querySelector('.qc-select-produk');
        const batchSelect = row.querySelector('.qc-select-batch');
        const qtyCheckInput = row.querySelector('.qc-input-diperiksa');
        const qtyCacatInput = row.querySelector('.qc-input-cacat');
        const goodPill = row.querySelector('.qc-good-pill');
        const warnEl = row.querySelector('.qc-warn-text');
        const defectPanel = row.querySelector('.qc-defect-panel');
        const tindakanSelect = row.querySelector('.qc-select-tindakan');
        const supplierWrap = row.querySelector('.qc-supplier-wrap');
        const supplierSelect = row.querySelector('.qc-select-pemasok');
        const alasanInput = row.querySelector('.qc-input-alasan');

        const qtyCheck = Math.max(0, parseInt(qtyCheckInput.value || '0', 10) || 0);
        const qtyCacat = Math.max(0, parseInt(qtyCacatInput.value || '0', 10) || 0);
        const qtyGood = Math.max(0, qtyCheck - qtyCacat);

        // Compute stock limit (batch stock if chosen, else product stock)
        const prodOpt = prodSelect.options[prodSelect.selectedIndex];
        const prodStock = prodOpt && prodOpt.dataset.stock ? parseInt(prodOpt.dataset.stock, 10) : null;
        const batchOpt = batchSelect.options[batchSelect.selectedIndex];
        const batchStock = batchOpt && batchOpt.dataset.stock ? parseInt(batchOpt.dataset.stock, 10) : null;
        const maxStock = batchStock !== null ? batchStock : prodStock;

        let warnMsg = '';
        if (qtyCacat > qtyCheck) {
            warnMsg = 'Jumlah cacat tidak boleh melebihi jumlah diperiksa!';
        } else if (maxStock !== null && qtyCheck > maxStock) {
            warnMsg = `Melebihi stok tersedia (${maxStock} unit)!`;
        }
        warnEl.textContent = warnMsg;
        warnEl.classList.toggle('hidden', warnMsg === '');

        if (qtyCacat === 0) {
            goodPill.className = 'badge-soft badge-soft-success font-mono text-[0.7rem] qc-good-pill';
            goodPill.innerHTML = `<i class="bi bi-patch-check-fill mr-1"></i> ${qtyGood} Lolos Baik`;
        } else {
            goodPill.className = 'badge-soft badge-soft-warning font-mono text-[0.7rem] qc-good-pill';
            goodPill.innerHTML = `<i class="bi bi-exclamation-triangle-fill mr-1"></i> ${qtyGood} Baik · ${qtyCacat} Cacat`;
        }

        const hasDefect = qtyCacat > 0;
        defectPanel.classList.toggle('hidden', !hasDefect);

        const isRetur = hasDefect && tindakanSelect.value === 'retur';
        supplierWrap.classList.toggle('hidden', !isRetur);
        supplierSelect.required = isRetur;
        alasanInput.required = hasDefect;

        updateGlobalSummary();
    }

    function updateGlobalSummary() {
        const rows = container.querySelectorAll('.qc-item-row');
        let totalCheck = 0;
        let totalDefect = 0;
        let totalRetur = 0;

        rows.forEach((row, idx) => {
            const lbl = row.querySelector('.qc-row-label');
            if (lbl) lbl.textContent = 'Item QC #' + (idx + 1);
            const delBtn = row.querySelector('.btn-remove-qc-row');
            if (delBtn) delBtn.classList.toggle('hidden', rows.length <= 1);

            const qCheck = parseInt(row.querySelector('.qc-input-diperiksa')?.value || '0', 10) || 0;
            const qCacat = parseInt(row.querySelector('.qc-input-cacat')?.value || '0', 10) || 0;
            const tindak = row.querySelector('.qc-select-tindakan')?.value || 'retur';
            totalCheck += Math.max(0, qCheck);
            totalDefect += Math.max(0, qCacat);
            if (qCacat > 0 && tindak === 'retur') totalRetur += qCacat;
        });

        if (summaryCheck) {
            summaryCheck.textContent = `${rows.length} barang · ${totalCheck.toLocaleString()} diperiksa`;
        }
        if (summaryDefect) {
            if (totalDefect > 0) {
                summaryDefect.textContent = `${totalDefect.toLocaleString()} cacat (${totalRetur.toLocaleString()} retur supplier)`;
                summaryDefect.classList.remove('hidden');
            } else {
                summaryDefect.classList.add('hidden');
            }
        }
    }

    function loadBatches(row) {
        const prodSelect = row.querySelector('.qc-select-produk');
        const batchSelect = row.querySelector('.qc-select-batch');
        const supplierSelect = row.querySelector('.qc-select-pemasok');
        const supplierHint = row.querySelector('.qc-supplier-hint');
        const prodId = prodSelect.value;
        const opt = prodSelect.options[prodSelect.selectedIndex];

        if (opt && opt.dataset.pemasokId && Number(opt.dataset.pemasokId) > 0) {
            supplierSelect.value = opt.dataset.pemasokId;
            supplierHint.textContent = `Otomatis terhubung ke supplier barang: ${opt.dataset.pemasokNama}`;
            supplierHint.classList.remove('hidden');
        } else {
            supplierHint.textContent = 'Barang belum memiliki pemasok tetap — pilih supplier secara manual.';
            supplierHint.classList.remove('hidden');
        }

        batchSelect.innerHTML = '<option value="">-- Memuat batch... --</option>';
        if (!prodId) {
            batchSelect.innerHTML = '<option value="">-- Seluruh Stok Barang (Tanpa Batch Spesifik) --</option>';
            syncRowState(row);
            return;
        }

        fetch(window.BASE_URL + 'api/batch/recommendations?produk_id=' + encodeURIComponent(prodId))
            .then(res => res.json())
            .then(res => {
                let html = '<option value="">-- Seluruh Stok Barang (Tanpa Batch Spesifik) --</option>';
                if (res.status && Array.isArray(res.data) && res.data.length > 0) {
                    res.data.forEach(b => {
                        const rak = b.lokasi_rak ? ' · Rak: ' + b.lokasi_rak : '';
                        const tgl = b.tanggal_masuk ? ' · Masuk: ' + b.tanggal_masuk : '';
                        html += `<option value="${b.id}" data-stock="${b.stok_saat_ini}">${b.nomor_batch} (Sisa: ${b.stok_saat_ini} unit${tgl}${rak})</option>`;
                    });
                }
                batchSelect.innerHTML = html;
                syncRowState(row);
            })
            .catch(() => {
                batchSelect.innerHTML = '<option value="">-- Seluruh Stok Barang (Tanpa Batch Spesifik) --</option>';
                syncRowState(row);
            });
    }

    function createQcRow() {
        const row = document.createElement('div');
        row.className = 'qc-item-row rounded-xl border border-line bg-raised p-4';
        row.innerHTML = `
            <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                <div class="flex items-center gap-2">
                    <span class="badge-soft badge-soft-secondary font-mono text-[0.7rem] qc-row-label">Item QC #1</span>
                    <span class="badge-soft badge-soft-success font-mono text-[0.7rem] qc-good-pill">
                        <i class="bi bi-patch-check-fill mr-1"></i> 1 Lolos Baik
                    </span>
                </div>
                <button type="button" class="mb-btn mb-btn-sm mb-btn-outline-danger py-0.5 px-2 text-xs btn-remove-qc-row hidden">
                    <i class="bi bi-trash"></i> Hapus
                </button>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-12 gap-3">
                <div class="md:col-span-5">
                    <label class="mb-label">Barang Gudang <span class="text-red-500">*</span></label>
                    <select name="produk_id[]" class="mb-select qc-select-produk" required>
                        ${productOptionsHtml}
                    </select>
                </div>
                <div class="md:col-span-3">
                    <label class="mb-label">Lot / Batch (Opsional)</label>
                    <select name="batch_id[]" class="mb-select qc-select-batch">
                        <option value="">-- Seluruh Stok Barang --</option>
                    </select>
                </div>
                <div class="md:col-span-2">
                    <label class="mb-label">Jml Diperiksa <span class="text-red-500">*</span></label>
                    <input type="number" name="jumlah_diperiksa[]" class="mb-input qc-input-diperiksa" min="1" value="1" required>
                </div>
                <div class="md:col-span-2">
                    <label class="mb-label">Jml Cacat <span class="text-red-500">*</span></label>
                    <input type="number" name="jumlah_cacat[]" class="mb-input qc-input-cacat" min="0" value="0" required>
                </div>
            </div>

            <div class="text-xs text-red-500 font-semibold mt-2 hidden qc-warn-text"></div>

            <!-- Defect & Supplier Return Panel (auto opens when jumlah_cacat > 0) -->
            <div class="qc-defect-panel hidden mt-3 rounded-xl p-3.5 border"
                 style="background-color: var(--mb-danger-subtle); border-color: rgba(220, 38, 38, 0.35);">
                <div class="flex items-center gap-2 text-xs font-bold text-red-600 dark:text-red-400 mb-3">
                    <i class="bi bi-exclamation-octagon-fill"></i>
                    <span>Penanganan Barang Cacat (Otomatis Dikeluarkan dari Stok Layak Gudang)</span>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-12 gap-3">
                    <div class="md:col-span-5">
                        <label class="mb-label text-xs">Tindakan Barang Cacat <span class="text-red-500">*</span></label>
                        <select name="tindakan_cacat[]" class="mb-select mb-select-sm qc-select-tindakan">
                            <option value="retur" selected>↩️ Retur ke Supplier + Buat Surat Retur</option>
                            <option value="karantina">🚫 Karantina / Afkir (Tanpa Surat Retur)</option>
                        </select>
                    </div>
                    <div class="md:col-span-7 qc-supplier-wrap">
                        <label class="mb-label text-xs">Supplier Tujuan Retur <span class="text-red-500">*</span></label>
                        <select name="pemasok_id[]" class="mb-select mb-select-sm qc-select-pemasok">
                            ${supplierOptionsHtml}
                        </select>
                        <div class="text-[0.68rem] text-ink-muted mt-1 hidden qc-supplier-hint"></div>
                    </div>
                    <div class="md:col-span-12">
                        <label class="mb-label text-xs">Keterangan Kerusakan / Hasil Temuan QC <span class="text-red-500">*</span></label>
                        <input type="text" name="alasan_cacat[]" class="mb-input mb-input-sm qc-input-alasan"
                               placeholder="Contoh: Port optik rusak, modem mati total saat uji nyala, kemasan sobek & lembap...">
                    </div>
                </div>
            </div>
        `;

        row.querySelector('.qc-select-produk').addEventListener('change', () => loadBatches(row));
        row.querySelector('.qc-select-batch').addEventListener('change', () => syncRowState(row));
        row.querySelector('.qc-input-diperiksa').addEventListener('input', () => syncRowState(row));
        row.querySelector('.qc-input-cacat').addEventListener('input', () => syncRowState(row));
        row.querySelector('.qc-select-tindakan').addEventListener('change', () => syncRowState(row));
        row.querySelector('.btn-remove-qc-row').addEventListener('click', () => {
            row.remove();
            updateGlobalSummary();
        });

        container.appendChild(row);
        syncRowState(row);
        return row;
    }

    addBtn.addEventListener('click', () => {
        const r = createQcRow();
        r.querySelector('.qc-select-produk')?.focus();
    });

    createQcRow();
});
</script>
<?php endif; ?>

<!-- =========================================================================
     TAB 2: DAFTAR RETUR SUPPLIER & CETAK SURAT RETUR
     ========================================================================= -->
<?php if ($active_tab === 'retur'): ?>
<div class="table-card mb-6">
    <form method="GET" action="<?= site_url('qc'); ?>" class="table-toolbar">
        <input type="hidden" name="tab" value="retur">
        <div class="flex flex-wrap items-center gap-2 flex-1">
            <div class="min-w-[180px]">
                <select name="status" class="mb-select mb-select-sm h-9 rounded-lg bg-raised">
                    <option value="">Semua Status Retur</option>
                    <option value="diproses" <?= ($filter_status === 'diproses') ? 'selected' : ''; ?>>Diproses (Menunggu Kirim)</option>
                    <option value="dikembalikan" <?= ($filter_status === 'dikembalikan') ? 'selected' : ''; ?>>Dikembalikan ke Supplier</option>
                    <option value="selesai" <?= ($filter_status === 'selesai') ? 'selected' : ''; ?>>Selesai / Sudah Diganti</option>
                </select>
            </div>
            <div class="min-w-[200px]">
                <select name="pemasok_id" class="mb-select mb-select-sm h-9 rounded-lg bg-raised">
                    <option value="">Semua Supplier / Pemasok</option>
                    <?php foreach (($suppliers ?? []) as $sup): ?>
                        <option value="<?= $sup['id']; ?>" <?= ((string)$filter_pemasok === (string)$sup['id']) ? 'selected' : ''; ?>>
                            <?= html_escape($sup['nama_pemasok']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button type="submit" class="mb-btn mb-btn-sm mb-btn-brand px-3 h-9 rounded-lg">
                <i class="bi bi-funnel"></i> Filter
            </button>
            <?php if (!empty($filter_status) || !empty($filter_pemasok)): ?>
                <a href="<?= site_url('qc?tab=retur'); ?>" class="mb-btn mb-btn-sm mb-btn-outline px-2.5 h-9 rounded-lg" title="Reset Filter">
                    <i class="bi bi-arrow-counterclockwise"></i>
                </a>
            <?php endif; ?>
        </div>
        <div>
            <span class="badge-soft badge-soft-danger">
                <i class="bi bi-arrow-return-left"></i> Total <?= count($returns); ?> Item Retur
            </span>
        </div>
    </form>

    <!-- Desktop Table -->
    <div class="overflow-x-auto hidden md:block">
        <table class="table-modern">
            <thead>
                <tr>
                    <th style="width: 170px;">No. Retur &amp; Waktu</th>
                    <th>Barang &amp; SKU</th>
                    <th style="width: 195px;">Supplier Tujuan</th>
                    <th class="!text-right" style="width: 95px;">Cacat</th>
                    <th>Temuan Kerusakan (QC)</th>
                    <th class="!text-center" style="width: 155px;">Status Retur</th>
                    <th class="!text-center" style="width: 80px;">Surat</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($returns)): ?>
                    <tr>
                        <td colspan="7">
                            <div class="table-empty-state py-8">
                                <div class="table-empty-icon"><i class="bi bi-shield-check"></i></div>
                                <h6 class="font-bold mb-1 text-ink">Belum Ada Retur Supplier</h6>
                                <p class="text-ink-muted text-xs mb-3">Lakukan pemeriksaan di tab <strong>Inspeksi QC Barang</strong> untuk mencatat barang cacat dan menerbitkan Surat Retur.</p>
                                <a href="<?= site_url('qc?tab=inspeksi'); ?>" class="mb-btn mb-btn-sm mb-btn-brand px-3">
                                    <i class="bi bi-clipboard2-pulse mr-1"></i> Mulai Inspeksi QC
                                </a>
                            </div>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($returns as $r): ?>
                        <?php $st = strtolower($r['status'] ?? 'diproses'); ?>
                        <tr>
                            <td>
                                <div class="flex items-center gap-1 flex-wrap mb-0.5">
                                    <span class="font-mono font-bold text-xs text-red-500"><?= html_escape($r['no_retur']); ?></span>
                                    <?php if ((int)($r['doc_item_count'] ?? 1) > 1): ?>
                                        <span class="badge-soft badge-soft-danger font-mono text-[0.64rem] px-1.5 py-0"><?= (int)$r['doc_item_count']; ?> item</span>
                                    <?php endif; ?>
                                </div>
                                <div class="font-mono text-[0.72rem] text-ink-muted tabular-nums">
                                    <?= format_date_by_preference($r['tanggal'], null, true); ?>
                                </div>
                                <?php if (!empty($r['no_dokumen_masuk'])): ?>
                                    <div class="text-[0.68rem] text-ink-muted font-mono mt-0.5">Ref: <?= html_escape($r['no_dokumen_masuk']); ?></div>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="font-semibold text-ink text-[0.86rem]"><?= html_escape($r['nama_produk'] ?? '-'); ?></div>
                                <div class="flex items-center gap-1.5 mt-0.5">
                                    <span class="sku-badge text-[0.7rem]"><?= html_escape($r['sku'] ?? '-'); ?></span>
                                    <?php if (!empty($r['nomor_batch'])): ?>
                                        <span class="badge-soft badge-soft-secondary font-mono text-[0.68rem]">Lot: <?= html_escape($r['nomor_batch']); ?></span>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td>
                                <div class="font-semibold text-xs text-ink"><?= html_escape($r['nama_pemasok'] ?? '-'); ?></div>
                                <?php if (!empty($r['kontak_pemasok'])): ?>
                                    <div class="font-mono text-[0.7rem] text-ink-muted mt-0.5"><i class="bi bi-telephone mr-1"></i><?= html_escape($r['kontak_pemasok']); ?></div>
                                <?php endif; ?>
                            </td>
                            <td class="text-right">
                                <span class="font-mono font-bold text-red-500 tabular-nums text-sm"><?= number_format((int)$r['jumlah_cacat']); ?></span>
                                <span class="text-ink-muted text-[0.7rem]">unit</span>
                            </td>
                            <td>
                                <div class="text-xs text-ink-secondary"><?= html_escape($r['alasan_cacat']); ?></div>
                                <div class="text-[0.68rem] text-ink-muted mt-0.5"><i class="bi bi-person mr-1"></i>QC: <?= html_escape($r['user_name'] ?? 'Operator'); ?></div>
                            </td>
                            <td class="text-center">
                                <?= form_open('qc/retur-status', ['class' => 'm-0']); ?>
                                    <input type="hidden" name="no_retur" value="<?= html_escape($r['no_retur']); ?>">
                                    <select name="status" class="mb-select mb-select-sm text-xs py-1" onchange="this.form.submit()" title="Ubah status retur">
                                        <option value="diproses" <?= ($st === 'diproses') ? 'selected' : ''; ?>>⏳ Diproses</option>
                                        <option value="dikembalikan" <?= ($st === 'dikembalikan') ? 'selected' : ''; ?>>🚚 Dikembalikan</option>
                                        <option value="selesai" <?= ($st === 'selesai') ? 'selected' : ''; ?>>✅ Selesai</option>
                                    </select>
                                <?= form_close(); ?>
                            </td>
                            <td class="text-center">
                                <a href="<?= site_url('qc/surat_retur?doc=' . urlencode($r['no_retur'])); ?>"
                                   target="_blank"
                                   class="table-action-btn btn-qr"
                                   title="Cetak Surat Retur <?= html_escape($r['no_retur']); ?>">
                                    <i class="bi bi-printer"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Mobile Cards -->
    <div class="mobile-card-list md:hidden p-3">
        <?php if (empty($returns)): ?>
            <div class="table-empty-state py-6 text-center">
                <h6 class="font-bold mb-1 text-ink">Belum Ada Retur Supplier</h6>
                <p class="text-ink-muted text-xs mb-3">Catat temuan barang cacat di tab Inspeksi QC.</p>
                <a href="<?= site_url('qc?tab=inspeksi'); ?>" class="mb-btn mb-btn-sm mb-btn-brand px-3">Mulai Inspeksi QC</a>
            </div>
        <?php else: ?>
            <?php foreach ($returns as $r): ?>
                <?php
                    $st = strtolower($r['status'] ?? 'diproses');
                    $stClass = $st === 'selesai' ? 'badge-soft-success' : ($st === 'dikembalikan' ? 'badge-soft-primary' : 'badge-soft-warning');
                ?>
                <div class="mobile-data-card">
                    <div class="mobile-card-header">
                        <span class="font-mono font-bold text-xs text-red-500"><?= html_escape($r['no_retur']); ?></span>
                        <span class="badge-soft <?= $stClass; ?> text-[0.68rem] uppercase"><?= html_escape($st); ?></span>
                    </div>
                    <div class="mobile-card-body mb-2">
                        <div class="mobile-card-content">
                            <div class="mobile-card-title"><?= html_escape($r['nama_produk'] ?? '-'); ?></div>
                            <div class="mobile-card-subtitle">
                                <span class="badge-soft badge-soft-secondary font-mono mr-1"><?= html_escape($r['sku'] ?? '-'); ?></span>
                                <span>Supplier: <strong class="text-ink"><?= html_escape($r['nama_pemasok'] ?? '-'); ?></strong></span>
                            </div>
                            <div class="text-xs text-red-500 font-semibold mt-1">
                                Cacat: <?= number_format((int)$r['jumlah_cacat']); ?> unit — <?= html_escape($r['alasan_cacat']); ?>
                            </div>
                        </div>
                    </div>
                    <div class="mobile-card-actions">
                        <a href="<?= site_url('qc/surat_retur?doc=' . urlencode($r['no_retur'])); ?>" target="_blank" class="mb-btn mb-btn-brand flex-1">
                            <i class="bi bi-printer"></i> Cetak Surat Retur
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>
<?php endif; ?>

<!-- =========================================================================
     TAB 3: RIWAYAT SELURUH HASIL INSPEKSI QC
     ========================================================================= -->
<?php if ($active_tab === 'riwayat'): ?>
<div class="table-card mb-6">
    <form method="GET" action="<?= site_url('qc'); ?>" class="table-toolbar">
        <input type="hidden" name="tab" value="riwayat">
        <div class="flex flex-wrap items-center gap-2 flex-1">
            <div class="min-w-[200px]">
                <select name="hasil" class="mb-select mb-select-sm h-9 rounded-lg bg-raised">
                    <option value="">Semua Hasil QC</option>
                    <option value="lolos" <?= ($filter_hasil === 'lolos') ? 'selected' : ''; ?>>Lolos Baik (0 Cacat)</option>
                    <option value="cacat_retur" <?= ($filter_hasil === 'cacat_retur') ? 'selected' : ''; ?>>Cacat — Diretur ke Supplier</option>
                    <option value="cacat_karantina" <?= ($filter_hasil === 'cacat_karantina') ? 'selected' : ''; ?>>Cacat — Karantina / Afkir</option>
                </select>
            </div>
            <button type="submit" class="mb-btn mb-btn-sm mb-btn-brand px-3 h-9 rounded-lg">
                <i class="bi bi-funnel"></i> Filter
            </button>
            <?php if (!empty($filter_hasil)): ?>
                <a href="<?= site_url('qc?tab=riwayat'); ?>" class="mb-btn mb-btn-sm mb-btn-outline px-2.5 h-9 rounded-lg">
                    <i class="bi bi-arrow-counterclockwise"></i>
                </a>
            <?php endif; ?>
        </div>
        <span class="badge-soft badge-soft-secondary">
            <i class="bi bi-clipboard2-pulse"></i> <?= count($qc_history); ?> Catatan QC
        </span>
    </form>

    <div class="overflow-x-auto hidden md:block">
        <table class="table-modern">
            <thead>
                <tr>
                    <th style="width: 155px;">No. QC &amp; Waktu</th>
                    <th>Barang &amp; Batch</th>
                    <th class="!text-right" style="width: 90px;">Diperiksa</th>
                    <th class="!text-right" style="width: 80px;">Baik</th>
                    <th class="!text-right" style="width: 80px;">Cacat</th>
                    <th class="!text-center" style="width: 145px;">Hasil QC</th>
                    <th>Catatan &amp; Petugas</th>
                    <th class="!text-center" style="width: 80px;">Surat</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($qc_history)): ?>
                    <tr>
                        <td colspan="8">
                            <div class="table-empty-state py-8">
                                <div class="table-empty-icon"><i class="bi bi-clipboard2-pulse"></i></div>
                                <h6 class="font-bold mb-1 text-ink">Belum Ada Riwayat Inspeksi QC</h6>
                                <p class="text-ink-muted text-xs mb-3">Mulai pengecekan kondisi barang gudang melalui tab Inspeksi QC.</p>
                                <a href="<?= site_url('qc?tab=inspeksi'); ?>" class="mb-btn mb-btn-sm mb-btn-brand px-3">Mulai Inspeksi QC</a>
                            </div>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($qc_history as $q): ?>
                        <?php
                            $resType = $q['hasil'] ?? 'lolos';
                            $resBadge = $resType === 'lolos' ? 'badge-soft-success' : ($resType === 'cacat_retur' ? 'badge-soft-danger' : 'badge-soft-warning');
                            $resLabel = $resType === 'lolos' ? 'LOLOS BAIK' : ($resType === 'cacat_retur' ? 'RETUR SUPPLIER' : 'KARANTINA');
                        ?>
                        <tr>
                            <td>
                                <div class="font-mono font-bold text-xs text-ink"><?= html_escape($q['no_qc']); ?></div>
                                <div class="font-mono text-[0.72rem] text-ink-muted tabular-nums"><?= format_date_by_preference($q['tanggal'], null, true); ?></div>
                            </td>
                            <td>
                                <div class="font-semibold text-ink text-[0.86rem]"><?= html_escape($q['nama_produk'] ?? '-'); ?></div>
                                <div class="flex items-center gap-1.5 mt-0.5">
                                    <span class="sku-badge text-[0.7rem]"><?= html_escape($q['sku'] ?? '-'); ?></span>
                                    <?php if (!empty($q['nomor_batch'])): ?>
                                        <span class="badge-soft badge-soft-secondary font-mono text-[0.68rem]">Lot: <?= html_escape($q['nomor_batch']); ?></span>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td class="text-right font-mono font-semibold tabular-nums text-xs"><?= number_format((int)$q['jumlah_diperiksa']); ?></td>
                            <td class="text-right font-mono font-bold text-emerald-500 tabular-nums text-xs"><?= number_format((int)$q['jumlah_baik']); ?></td>
                            <td class="text-right font-mono font-bold <?= (int)$q['jumlah_cacat'] > 0 ? 'text-red-500' : 'text-ink-muted'; ?> tabular-nums text-xs"><?= number_format((int)$q['jumlah_cacat']); ?></td>
                            <td class="text-center">
                                <span class="badge-soft <?= $resBadge; ?> font-mono text-[0.68rem]"><?= $resLabel; ?></span>
                                <?php if (!empty($q['no_retur'])): ?>
                                    <div class="font-mono text-[0.68rem] text-red-500 mt-0.5"><?= html_escape($q['no_retur']); ?></div>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="text-xs text-ink-secondary"><?= html_escape($q['catatan_qc'] ?? '-'); ?></div>
                                <div class="text-[0.68rem] text-ink-muted mt-0.5"><i class="bi bi-person mr-1"></i><?= html_escape($q['user_name'] ?? 'Operator'); ?></div>
                            </td>
                            <td class="text-center">
                                <?php if (!empty($q['no_retur'])): ?>
                                    <a href="<?= site_url('qc/surat_retur?doc=' . urlencode($q['no_retur'])); ?>" target="_blank" class="table-action-btn btn-qr" title="Cetak Surat Retur <?= html_escape($q['no_retur']); ?>">
                                        <i class="bi bi-printer"></i>
                                    </a>
                                <?php else: ?>
                                    <span class="text-ink-muted text-xs">-</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Mobile Cards -->
    <div class="mobile-card-list md:hidden p-3">
        <?php if (empty($qc_history)): ?>
            <div class="table-empty-state py-6 text-center">
                <h6 class="font-bold mb-1 text-ink">Belum Ada Riwayat QC</h6>
                <a href="<?= site_url('qc?tab=inspeksi'); ?>" class="mb-btn mb-btn-sm mb-btn-brand px-3 mt-2">Mulai Inspeksi QC</a>
            </div>
        <?php else: ?>
            <?php foreach ($qc_history as $q): ?>
                <?php
                    $resType = $q['hasil'] ?? 'lolos';
                    $resBadge = $resType === 'lolos' ? 'badge-soft-success' : ($resType === 'cacat_retur' ? 'badge-soft-danger' : 'badge-soft-warning');
                    $resLabel = $resType === 'lolos' ? 'LOLOS BAIK' : ($resType === 'cacat_retur' ? 'RETUR SUPPLIER' : 'KARANTINA');
                ?>
                <div class="mobile-data-card">
                    <div class="mobile-card-header">
                        <span class="font-mono font-bold text-xs text-ink"><?= html_escape($q['no_qc']); ?></span>
                        <span class="badge-soft <?= $resBadge; ?> text-[0.68rem]"><?= $resLabel; ?></span>
                    </div>
                    <div class="mobile-card-body mb-2">
                        <div class="mobile-card-content">
                            <div class="mobile-card-title"><?= html_escape($q['nama_produk'] ?? '-'); ?></div>
                            <div class="mobile-card-subtitle font-mono text-xs">
                                Cek: <?= (int)$q['jumlah_diperiksa']; ?> · Baik: <span class="text-emerald-500 font-bold"><?= (int)$q['jumlah_baik']; ?></span> · Cacat: <span class="text-red-500 font-bold"><?= (int)$q['jumlah_cacat']; ?></span>
                            </div>
                            <div class="text-xs text-ink-muted mt-1"><?= html_escape($q['catatan_qc'] ?? '-'); ?></div>
                        </div>
                    </div>
                    <?php if (!empty($q['no_retur'])): ?>
                    <div class="mobile-card-actions">
                        <a href="<?= site_url('qc/surat_retur?doc=' . urlencode($q['no_retur'])); ?>" target="_blank" class="mb-btn mb-btn-brand flex-1">
                            <i class="bi bi-printer"></i> Cetak <?= html_escape($q['no_retur']); ?>
                        </a>
                    </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>
<?php endif; ?>
