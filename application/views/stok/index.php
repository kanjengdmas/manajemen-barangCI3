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
                </select>
            </div>
            <button type="button" class="mb-btn mb-btn-sm mb-btn-brand px-3 h-9 rounded-lg" onclick="loadStockHistory()">
                <i class="bi bi-funnel"></i> Terapkan
            </button>
            <button type="button" class="mb-btn mb-btn-sm mb-btn-outline px-2.5 h-9 rounded-lg" onclick="resetStockFilter()" title="Reset Filter">
                <i class="bi bi-arrow-counterclockwise"></i>
            </button>
        </div>
        <div>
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
                    <th class="!text-center" style="width: 50px;">No</th>
                    <th style="width: 150px;">Waktu &amp; Tanggal</th>
                    <th>Nama Produk</th>
                    <th style="width: 140px;">SKU Barang</th>
                    <th style="width: 140px;">Lot / Batch</th>
                    <th class="!text-center" style="width: 120px;">Tipe Mutasi</th>
                    <th class="!text-right" style="width: 130px;">Jumlah Unit</th>
                    <th style="width: 140px;">Operator / User</th>
                    <th>Catatan &amp; Referensi</th>
                    <th class="!text-center" style="width: 75px;">Aksi</th>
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
});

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
                const badgeClass = isMasuk ? 'badge-soft-success' : (isOpname ? 'badge-soft-warning' : 'badge-soft-danger');
                const dotClass = isMasuk ? 'dot-success' : (isOpname ? 'dot-warning' : 'dot-danger');
                const icon = isMasuk ? 'bi-arrow-down-left' : (isOpname ? 'bi-clipboard2-check' : 'bi-arrow-up-right');
                const qtyNum = Number(item.jumlah) || 0;
                const formattedQty = isOpname
                    ? `${qtyNum > 0 ? '+' : ''}${qtyNum.toLocaleString()}`
                    : `${isMasuk ? '+' : '-'}${Math.abs(qtyNum).toLocaleString()}`;
                const qtyColor = isOpname
                    ? (qtyNum > 0 ? 'text-emerald-500' : (qtyNum < 0 ? 'text-red-500' : 'text-ink-secondary'))
                    : (isMasuk ? 'text-emerald-500' : 'text-red-500');
                const iconClass = isMasuk ? 'in' : (isOpname ? 'bg-amber-500/15 text-amber-500 border border-amber-500/25' : 'out');
                const qtyClass = isOpname
                    ? (qtyNum > 0 ? 'in' : (qtyNum < 0 ? 'out' : 'bg-raised text-ink-secondary'))
                    : (isMasuk ? 'in' : 'out');

                html += `
                    <tr>
                        <td class="text-center text-ink-muted font-semibold tabular-nums">${index + 1}</td>
                        <td>
                            <div class="tabular-nums font-mono text-[0.8rem] text-ink">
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
                            <a href="${window.BASE_URL}stok/bukti/${item.id}" target="_blank" class="btn-icon-quiet" title="Cetak Bukti Serah Terima / Surat Jalan">
                                <i class="bi bi-printer"></i>
                            </a>
                        </td>
                    </tr>
                `;

                mobileHtml += `
                    <div class="mobile-mutation-card">
                        <div class="mobile-mutation-icon ${iconClass}">
                            <i class="bi ${icon}"></i>
                        </div>
                        <div class="mobile-mutation-details">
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
                            <a href="${window.BASE_URL}stok/bukti/${item.id}" target="_blank" class="mb-btn mb-btn-outline mt-1 py-0.5 px-2 text-[0.7rem]" title="Cetak Bukti">
                                <i class="bi bi-printer mr-1"></i>Bukti
                            </a>
                        </div>
                    </div>
                `;
            });

            tbody.innerHTML = html;
            mobileContainer.innerHTML = mobileHtml;
        })
        .catch(err => {
            console.error(err);
            const errorMarkup = '<div class="text-center py-6 text-red-500 text-sm"><i class="bi bi-exclamation-triangle mr-1"></i> Gagal memuat data mutasi dari server.</div>';
            tbody.innerHTML = `<tr><td colspan="10">${errorMarkup}</td></tr>`;
            mobileContainer.innerHTML = errorMarkup;
        });
}
</script>
