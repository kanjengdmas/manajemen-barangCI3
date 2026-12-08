<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-3 mb-6">
    <div>
        <h2 class="text-xl sm:text-2xl font-bold mb-1 text-ink tracking-[-0.01em]">
            Riwayat Mutasi Keluar &amp; Masuk
        </h2>
        <p class="text-ink-muted text-xs sm:text-sm mb-0">
            Audit trail pergerakan stok barang, mutasi masuk, pengeluaran FIFO, dan log operator.
        </p>
    </div>
    <div class="flex flex-wrap items-center gap-2">
        <?php if (!empty($is_admin)): ?>
        <a href="<?= site_url('api/stok/export/excel'); ?>" class="mb-btn mb-btn-sm mb-btn-outline-success px-2.5 py-1.5 flex-1 sm:flex-none">
            <i class="bi bi-file-earmark-excel"></i> Ekspor Excel
        </a>
        <a href="<?= site_url('api/stok/export/pdf'); ?>" target="_blank" class="mb-btn mb-btn-sm mb-btn-outline-danger px-2.5 py-1.5 flex-1 sm:flex-none">
            <i class="bi bi-printer"></i> Cetak / PDF
        </a>
        <?php endif; ?>
        <a href="<?= site_url('stok/masuk'); ?>" class="mb-btn mb-btn-sm mb-btn-success px-3 py-1.5 flex-1 sm:flex-none">
            <i class="bi bi-arrow-down-left"></i> Masuk
        </a>
        <a href="<?= site_url('stok/keluar'); ?>" class="mb-btn mb-btn-sm mb-btn-danger px-3 py-1.5 flex-1 sm:flex-none">
            <i class="bi bi-arrow-up-right"></i> Keluar
        </a>
        <a href="<?= site_url('stok/opname'); ?>" class="mb-btn mb-btn-sm mb-btn-warning px-3 py-1.5 flex-1 sm:flex-none">
            <i class="bi bi-clipboard2-check"></i> Opname
        </a>
    </div>
</div>

<div class="table-card mb-6">
    <!-- Filter Toolbar -->
    <div class="table-toolbar">
        <div class="flex flex-wrap items-center gap-2 flex-1">
            <div class="table-search-input max-w-[220px]">
                <i class="bi bi-calendar3"></i>
                <input type="date" id="filter-start-date" class="mb-input" title="Dari Tanggal">
            </div>
            <div class="table-search-input max-w-[220px]">
                <i class="bi bi-calendar-check"></i>
                <input type="date" id="filter-end-date" class="mb-input" title="Sampai Tanggal">
            </div>
            <div class="min-w-[170px]">
                <select id="filter-type" class="mb-select mb-select-sm h-9 rounded-lg bg-raised">
                    <option value="">Semua Tipe Mutasi</option>
                    <option value="masuk">Stok Masuk (IN)</option>
                    <option value="keluar">Stok Keluar (OUT)</option>
                    <option value="penyesuaian">Stock Opname (Penyesuaian)</option>
                    <option value="retur">Retur Barang Cacat (QC)</option>
                </select>
            </div>
            <button type="button" class="mb-btn mb-btn-sm mb-btn-brand px-3 h-9 rounded-lg" onclick="loadStockHistory()">
                <i class="bi bi-funnel"></i> Terapkan
            </button>
            <button type="button" class="mb-btn mb-btn-sm mb-btn-outline px-2.5 h-9 rounded-lg" onclick="resetStockFilter()" title="Reset Filter">
                <i class="bi bi-arrow-counterclockwise"></i>
            </button>
        </div>
        <div class="flex items-center gap-2 flex-wrap">
            <button type="button" id="btn-print-combined" class="mb-btn mb-btn-sm mb-btn-brand px-3 h-9 rounded-lg hidden" onclick="printCombinedReceipt()">
                <i class="bi bi-printer-fill"></i> Cetak Surat Gabungan (<span id="combined-count">0</span>)
            </button>
            <span class="badge-soft badge-soft-secondary" id="stokCountBadge">
                <i class="bi bi-arrow-left-right"></i> Riwayat Mutasi
            </span>
        </div>
    </div>

    <!-- 1. Desktop High-Density Table (Hidden on Phones) -->
    <div class="overflow-x-auto hidden md:block">
        <table class="table-modern" id="stock-history-table">
            <thead>
                <tr>
                    <th class="!text-center" style="width: 38px;">
                        <input type="checkbox" id="check-all-stok" class="mb-checkbox" title="Pilih Semua untuk Cetak Gabungan">
                    </th>
                    <th style="width: 165px;">Dokumen &amp; Waktu</th>
                    <th>Nama Barang</th>
                    <th style="width: 130px;">SKU Barang</th>
                    <th style="width: 135px;">Lot / Batch</th>
                    <th class="!text-center" style="width: 115px;">Tipe Mutasi</th>
                    <th class="!text-right" style="width: 120px;">Jumlah Unit</th>
                    <th style="width: 130px;">Operator / User</th>
                    <th>Catatan &amp; Referensi</th>
                    <th class="!text-center" style="width: 75px;">Surat</th>
                </tr>
            </thead>
            <tbody id="history-tbody">
                <tr>
                    <td colspan="10" class="text-center py-8 text-ink-muted">
                        <span class="mb-spinner text-red-500 mr-2" role="status"></span>
                        Memuat data audit trail mutasi...
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- 2. Mobile Feed Activity Cards (Visible on Phones < 768px) -->
    <div class="mobile-card-list md:hidden p-3" id="history-mobile-cards">
        <div class="text-center py-6 text-ink-muted text-sm">
            <span class="mb-spinner text-red-500 mr-2" role="status"></span>
            Memuat transaksi mutasi...
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    loadStockHistory();

    const checkAll = document.getElementById('check-all-stok');
    if (checkAll) {
        checkAll.addEventListener('change', function() {
            document.querySelectorAll('.stok-row-check').forEach(cb => {
                cb.checked = checkAll.checked;
            });
            syncCombinedPrintButton();
        });
    }
});

function syncCombinedPrintButton() {
    const selectedIds = new Set();
    document.querySelectorAll('.stok-row-check:checked, .stok-mobile-check:checked').forEach(cb => {
        selectedIds.add(cb.value);
    });
    const btn = document.getElementById('btn-print-combined');
    const countEl = document.getElementById('combined-count');
    if (countEl) countEl.textContent = selectedIds.size;
    if (btn) btn.classList.toggle('hidden', selectedIds.size === 0);
}

function toggleTxSelection(txId, isChecked) {
    document.querySelectorAll(`.stok-row-check[value="${txId}"], .stok-mobile-check[value="${txId}"]`).forEach(cb => {
        cb.checked = isChecked;
    });
    syncCombinedPrintButton();
}

function printCombinedReceipt() {
    const selectedIds = [];
    document.querySelectorAll('.stok-row-check:checked').forEach(cb => {
        if (!selectedIds.includes(cb.value)) selectedIds.push(cb.value);
    });
    document.querySelectorAll('.stok-mobile-check:checked').forEach(cb => {
        if (!selectedIds.includes(cb.value)) selectedIds.push(cb.value);
    });
    if (selectedIds.length === 0) return;
    window.open(window.BASE_URL + 'stok/bukti?ids=' + encodeURIComponent(selectedIds.join(',')), '_blank');
}

function escapeHtmlStok(str) {
    if (!str) return '';
    return String(str)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');
}

function resetStockFilter() {
    document.getElementById('filter-start-date').value = '';
    document.getElementById('filter-end-date').value = '';
    document.getElementById('filter-type').value = '';
    loadStockHistory();
}

function loadStockHistory() {
    const tbody = document.getElementById('history-tbody');
    const mobileContainer = document.getElementById('history-mobile-cards');
    const startDate = document.getElementById('filter-start-date').value;
    const endDate = document.getElementById('filter-end-date').value;
    const type = document.getElementById('filter-type').value;
    const countBadge = document.getElementById('stokCountBadge');

    let url = window.BASE_URL + 'api/stok/history?limit=50';
    if (startDate) url += '&start_date=' + encodeURIComponent(startDate);
    if (endDate) url += '&end_date=' + encodeURIComponent(endDate);
    if (type) url += '&tipe=' + encodeURIComponent(type);

    fetch(url)
        .then(res => res.json())
        .then(res => {
            if (!res.status || !res.data || res.data.length === 0) {
                if (countBadge) countBadge.innerHTML = `<i class="bi bi-arrow-left-right"></i> 0 Transaksi`;
                const emptyMarkup = `
                    <div class="table-empty-state py-6 text-center">
                        <div class="table-empty-icon mb-2">
                            <i class="bi bi-inbox text-2xl text-ink-muted"></i>
                        </div>
                        <h6 class="font-bold mb-1 text-ink">Tidak Ada Data Mutasi</h6>
                        <p class="text-ink-muted text-xs mb-0">Belum ada transaksi pergerakan stok yang sesuai dengan filter.</p>
                    </div>
                `;
                tbody.innerHTML = `<tr><td colspan="10">${emptyMarkup}</td></tr>`;
                mobileContainer.innerHTML = emptyMarkup;
                return;
            }

            if (countBadge) {
                countBadge.innerHTML = `<i class="bi bi-arrow-left-right"></i> ${res.data.length} Transaksi Terkini`;
            }

            let html = '';
            let mobileHtml = '';

            res.data.forEach((item, index) => {
                const isMasuk = item.tipe === 'masuk';
                const isOpname = item.tipe === 'penyesuaian';
                const isRetur = item.tipe === 'retur';
                const badgeClass = isMasuk ? 'badge-soft-success' : (isOpname ? 'badge-soft-warning' : (isRetur ? 'badge-soft-primary' : 'badge-soft-danger'));
                const dotClass = isMasuk ? 'dot-success' : (isOpname ? 'dot-warning' : (isRetur ? 'dot-info' : 'dot-danger'));
                const icon = isMasuk ? 'bi-arrow-down-left' : (isOpname ? 'bi-clipboard2-check' : (isRetur ? 'bi-arrow-return-left' : 'bi-arrow-up-right'));
                const qtyNum = Number(item.jumlah) || 0;
                const formattedQty = isOpname
                    ? `${qtyNum > 0 ? '+' : ''}${qtyNum.toLocaleString()}`
                    : (isRetur ? `${Math.abs(qtyNum).toLocaleString()} (Retur)` : `${isMasuk ? '+' : '-'}${Math.abs(qtyNum).toLocaleString()}`);
                const qtyColor = isOpname
                    ? (qtyNum > 0 ? 'text-emerald-500' : (qtyNum < 0 ? 'text-red-500' : 'text-ink-secondary'))
                    : (isMasuk ? 'text-emerald-500' : (isRetur ? 'text-orange-500' : 'text-red-500'));
                const iconClass = isMasuk ? 'in' : (isOpname ? 'bg-amber-500/15 text-amber-500 border border-amber-500/25' : (isRetur ? 'bg-orange-500/15 text-orange-500 border border-orange-500/25' : 'out'));
                const qtyClass = isOpname
                    ? (qtyNum > 0 ? 'in' : (qtyNum < 0 ? 'out' : 'bg-raised text-ink-secondary'))
                    : (isMasuk ? 'in' : 'out');

                const docBadge = item.no_dokumen
                    ? `<div class="mb-0.5 flex items-center gap-1 flex-wrap"><span class="font-mono font-bold text-[0.72rem] text-ink">${escapeHtmlStok(item.no_dokumen)}</span>${Number(item.doc_item_count) > 1 ? `<span class="badge-soft badge-soft-primary font-mono text-[0.64rem] px-1.5 py-0">${item.doc_item_count} item</span>` : ''}</div>`
                    : '';
                const printUrl = isRetur && item.no_dokumen
                    ? `${window.BASE_URL}stok/surat_retur?doc=${encodeURIComponent(item.no_dokumen)}`
                    : (item.no_dokumen
                        ? `${window.BASE_URL}stok/bukti?doc=${encodeURIComponent(item.no_dokumen)}`
                        : `${window.BASE_URL}stok/bukti/${item.id}`);
                const printTitle = isRetur
                    ? `Cetak Surat Retur Supplier (${item.no_dokumen || ''})`
                    : (Number(item.doc_item_count) > 1
                        ? `Cetak 1 Surat Gabungan (${item.doc_item_count} item — ${item.no_dokumen})`
                        : 'Cetak Bukti Serah Terima / Surat Jalan');

                html += `
                    <tr>
                        <td class="text-center">
                            <input type="checkbox" class="mb-checkbox stok-row-check" value="${item.id}" onchange="toggleTxSelection('${item.id}', this.checked)" title="Pilih untuk cetak surat gabungan">
                        </td>
                        <td>
                            ${docBadge}
                            <div class="tabular-nums font-mono text-[0.76rem] text-ink-muted">
                                ${escapeHtmlStok(item.tanggal)}
                            </div>
                        </td>
                        <td>
                            <div class="font-semibold text-ink text-[0.88rem]">
                                ${escapeHtmlStok(item.nama_produk || '-')}
                            </div>
                        </td>
                        <td>
                            <span class="sku-badge">
                                <i class="bi bi-upc-scan text-ink-muted text-[0.68rem]"></i>
                                ${escapeHtmlStok(item.sku || '-')}
                            </span>
                        </td>
                        <td>
                            ${item.nomor_batch
                                ? '<span class="sku-badge font-mono"><i class="bi bi-box text-ink-muted text-[0.68rem]"></i> ' + escapeHtmlStok(item.nomor_batch) + '</span>'
                                : '<span class="text-ink-muted text-xs">-</span>'}
                        </td>
                        <td class="text-center">
                            <span class="badge-soft ${badgeClass}">
                                <span class="badge-dot ${dotClass}"></span>
                                <i class="bi ${icon} text-[0.72rem]"></i>
                                ${escapeHtmlStok(item.tipe.toUpperCase())}
                            </span>
                        </td>
                        <td class="text-right">
                            <span class="font-bold tabular-nums font-mono ${qtyColor} text-[0.88rem]">
                                ${formattedQty} <span class="font-normal text-ink-muted text-[0.7rem]">unit</span>
                            </span>
                        </td>
                        <td>
                            <div class="flex items-center gap-1.5 text-xs text-ink-muted">
                                <i class="bi bi-person-circle text-ink-secondary text-[0.82rem]"></i>
                                <span class="truncate max-w-[110px]">${escapeHtmlStok(item.user_name || 'System')}</span>
                            </div>
                        </td>
                        <td>
                            <span class="text-ink-muted text-xs">${escapeHtmlStok(item.catatan || '-')}</span>
                        </td>
                        <td class="text-center">
                            <a href="${printUrl}" target="_blank" class="btn-icon-quiet" title="${escapeHtmlStok(printTitle)}">
                                <i class="bi bi-printer"></i>
                            </a>
                        </td>
                    </tr>
                `;

                mobileHtml += `
                    <div class="mobile-mutation-card">
                        <div class="flex flex-col items-center gap-2 shrink-0">
                            <input type="checkbox" class="mb-checkbox stok-mobile-check" value="${item.id}" onchange="toggleTxSelection('${item.id}', this.checked)" title="Pilih untuk cetak gabungan">
                            <div class="mobile-mutation-icon ${iconClass}">
                                <i class="bi ${icon}"></i>
                            </div>
                        </div>
                        <div class="mobile-mutation-details">
                            ${item.no_dokumen ? `<div class="flex items-center gap-1.5 mb-0.5"><span class="font-mono font-bold text-[0.7rem] text-ink-secondary">${escapeHtmlStok(item.no_dokumen)}</span>${Number(item.doc_item_count) > 1 ? `<span class="badge-soft badge-soft-primary font-mono text-[0.62rem] px-1.5 py-0">${item.doc_item_count} item</span>` : ''}</div>` : ''}
                            <div class="mobile-mutation-prod">${escapeHtmlStok(item.nama_produk || 'Barang Inventaris')}</div>
                            <div class="mobile-mutation-meta">
                                <span class="badge-soft badge-soft-secondary font-mono text-[0.68rem]">${escapeHtmlStok(item.sku || '-')}</span>
                                ${item.nomor_batch ? `<span class="badge-soft badge-soft-warning font-mono text-[0.68rem]">Lot: ${escapeHtmlStok(item.nomor_batch)}</span>` : ''}
                                <span>· ${escapeHtmlStok(item.user_name || 'System')}</span>
                            </div>
                            ${item.catatan ? `<div class="text-ink-muted text-[0.72rem] mt-1 truncate"><i class="bi bi-chat-left-text mr-1"></i>${escapeHtmlStok(item.catatan)}</div>` : ''}
                        </div>
                        <div class="mobile-mutation-qty">
                            <div class="mobile-qty-pill ${qtyClass}">${formattedQty}</div>
                            <div class="mobile-mutation-time tabular-nums">${item.tanggal ? escapeHtmlStok(item.tanggal.substring(11, 16)) : ''}</div>
                            <a href="${printUrl}" target="_blank" class="mb-btn mb-btn-outline mt-1 py-0.5 px-2 text-[0.7rem]" title="${escapeHtmlStok(printTitle)}">
                                <i class="bi bi-printer mr-1"></i>${Number(item.doc_item_count) > 1 ? 'Surat (' + item.doc_item_count + ')' : 'Bukti'}
                            </a>
                        </div>
                    </div>
                `;
            });

            tbody.innerHTML = html;
            mobileContainer.innerHTML = mobileHtml;
            const checkAll = document.getElementById('check-all-stok');
            if (checkAll) checkAll.checked = false;
            syncCombinedPrintButton();
        })
        .catch(err => {
            console.error(err);
            const errorMarkup = '<div class="text-center py-6 text-red-500 text-sm"><i class="bi bi-exclamation-triangle mr-1"></i> Gagal memuat data mutasi dari server.</div>';
            tbody.innerHTML = `<tr><td colspan="10">${errorMarkup}</td></tr>`;
            mobileContainer.innerHTML = errorMarkup;
        });
}
</script>
