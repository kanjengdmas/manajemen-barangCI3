<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-3 mb-6">
    <div>
        <h2 class="text-xl sm:text-2xl font-bold mb-1 text-ink tracking-[-0.01em]">
            Manajemen Lot &amp; Batch Kardus
        </h2>
        <p class="text-ink-muted text-xs sm:text-sm mb-0">
            Pelacakan nomor lot kardus fisik, lokasi rak penyimpanan, dan perputaran alokasi stok metode FIFO.
        </p>
    </div>
    <div class="flex items-center gap-2">
        <button type="button" class="mb-btn mb-btn-sm mb-btn-brand px-3 py-1.5 shadow-sm" data-mb-modal-open="#modalTambahBatch">
            <i class="bi bi-plus-lg"></i> Registrasi Batch Baru
        </button>
    </div>
</div>

<div class="table-card mb-6">
    <!-- Modern Table Toolbar -->
    <div class="table-toolbar">
        <div class="table-search-input">
            <i class="bi bi-search"></i>
            <input type="text" id="batchSearchInput" class="mb-input" placeholder="Cari nomor lot, SKU, nama produk...">
        </div>
        <div class="flex items-center gap-2">
            <span class="badge-soft badge-soft-secondary" id="batchCountBadge">
                <i class="bi bi-layers"></i> Total <?= count($batches); ?> Lot Batch
            </span>
        </div>
    </div>

    <!-- 1. Desktop High-Density Table (Hidden on Phones) -->
    <div class="overflow-x-auto hidden md:block">
        <table class="table-modern" id="batchTable">
            <thead>
                <tr>
                    <th class="!text-center" style="width: 50px;">No</th>
                    <th class="!text-center" style="width: 80px;">QR Batch</th>
                    <th style="width: 160px;">Nomor Lot / Batch</th>
                    <th>Nama Produk &amp; SKU</th>
                    <th style="width: 140px;">Lokasi Rak</th>
                    <th style="width: 130px;">Tgl Masuk (FIFO)</th>
                    <th class="!text-right" style="width: 100px;">Stok Awal</th>
                    <th class="!text-right" style="width: 130px;">Sisa Stok</th>
                    <th class="!text-center" style="width: 110px;">Status Stok</th>
                    <th class="!text-center" style="width: 80px;">Aksi</th>
                </tr>
            </thead>
            <tbody id="batchTableBody">
                <?php if (empty($batches)): ?>
                    <tr>
                        <td colspan="10">
                            <div class="table-empty-state">
                                <div class="table-empty-icon">
                                    <i class="bi bi-layers"></i>
                                </div>
                                <h6 class="font-bold mb-1 text-ink">Belum Ada Lot / Batch Kardus</h6>
                                <p class="text-ink-muted text-xs mb-3">Registrasikan nomor batch kedatangan barang untuk pelacakan alokasi perputaran FIFO.</p>
                                <a href="<?= site_url('batch/create'); ?>" class="mb-btn mb-btn-sm mb-btn-brand px-3">
                                    <i class="bi bi-plus-lg mr-1"></i> Registrasi Batch Baru
                                </a>
                            </div>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php $no = 1; foreach ($batches as $b): ?>
                        <?php
                            $stok = (int)($b['stok_saat_ini'] ?? 0);
                            $awal = (int)($b['jumlah_awal'] ?? 1);
                            $pctSisa = $awal > 0 ? min(100, round(($stok / $awal) * 100)) : 0;
                            $status = $b['status'] ?? ($stok <= 0 ? 'habis' : ($pctSisa <= 20 ? 'hampir_habis' : 'tersedia'));
                        ?>
                        <tr class="batch-row" data-search="<?= strtolower(html_escape($b['nomor_batch'] . ' ' . ($b['nama_produk'] ?? '') . ' ' . ($b['sku'] ?? '') . ' ' . ($b['lokasi_rak'] ?? ''))); ?>">
                            <td class="text-center text-ink-muted font-semibold tabular-nums"><?= $no++; ?></td>
                            <td class="text-center">
                                <?php if (!empty($b['qr_code']) && file_exists(FCPATH . $b['qr_code'])): ?>
                                    <div class="table-qr-thumb" title="QR Batch: <?= html_escape($b['nomor_batch']); ?>">
                                        <img src="<?= base_url($b['qr_code']) . '?v=' . @filemtime(FCPATH . $b['qr_code']); ?>" alt="QR">
                                    </div>
                                <?php else: ?>
                                    <span class="badge-soft badge-soft-secondary text-[0.68rem]">No QR</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="sku-badge font-mono">
                                    <i class="bi bi-box text-ink-muted text-[0.7rem]"></i>
                                    <?= html_escape($b['nomor_batch']); ?>
                                </span>
                            </td>
                            <td>
                                <div class="font-semibold text-ink text-[0.88rem]">
                                    <?= html_escape($b['nama_produk'] ?? '-'); ?>
                                </div>
                                <code class="text-ink-muted font-mono text-[0.74rem]">
                                    <?= html_escape($b['sku'] ?? ''); ?>
                                </code>
                            </td>
                            <td>
                                <span class="badge-soft badge-soft-secondary font-mono text-[0.75rem]">
                                    <i class="bi bi-geo-alt text-ink-muted mr-1"></i><?= html_escape($b['lokasi_rak'] ?? '-'); ?>
                                </span>
                            </td>
                            <td class="text-ink-muted text-xs tabular-nums">
                                <?= !empty($b['tanggal_masuk']) ? format_date_by_preference($b['tanggal_masuk'], null, false) : '-'; ?>
                            </td>
                            <td class="text-right text-ink-muted tabular-nums font-mono text-[0.82rem]">
                                <?= number_format($b['jumlah_awal']); ?>
                            </td>
                            <td class="text-right">
                                <div class="stock-level-cell">
                                    <span class="font-bold tabular-nums font-mono <?= $stok <= 0 ? 'text-red-500' : 'text-emerald-500'; ?>">
                                        <?= number_format($stok); ?>
                                    </span>
                                    <div class="stock-meter-bar" title="Sisa Stok: <?= $pctSisa; ?>%">
                                        <div class="stock-meter-fill <?= $stok <= 0 ? 'danger' : ($pctSisa <= 25 ? 'warning' : 'safe'); ?>" style="width: <?= max(6, $pctSisa); ?>%;"></div>
                                    </div>
                                </div>
                            </td>
                            <td class="text-center">
                                <?php if ($status === 'habis'): ?>
                                    <span class="badge-soft badge-soft-secondary">
                                        <span class="badge-dot dot-secondary"></span> Habis
                                    </span>
                                <?php elseif ($status === 'hampir_habis'): ?>
                                    <span class="badge-soft badge-soft-warning">
                                        <span class="badge-dot dot-warning"></span> Menipis
                                    </span>
                                <?php else: ?>
                                    <span class="badge-soft badge-soft-success">
                                        <span class="badge-dot dot-success"></span> Tersedia
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <div class="inline-flex items-center gap-1">
                                    <a href="<?= site_url('api/batch/' . $b['id'] . '/download-qr'); ?>" target="_blank" class="table-action-btn btn-qr" title="Unduh Label Barcode QR">
                                        <i class="bi bi-qr-code"></i>
                                    </a>
                                    <?php if (!empty($is_admin)): ?>
                                    <a href="<?= site_url('batch/delete/' . $b['id']); ?>" class="table-action-btn btn-delete btn-delete-confirm" title="Hapus Lot / Batch" data-confirm-name="Batch <?= html_escape($b['nomor_batch']); ?>" data-confirm-type="batch">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- 2. Mobile Touch-Optimized Cards (Visible on Phones < 768px) -->
    <div class="mobile-card-list md:hidden p-3" id="batchMobileCards">
        <?php if (empty($batches)): ?>
            <div class="table-empty-state py-6 text-center">
                <div class="table-empty-icon mb-2">
                    <i class="bi bi-layers text-2xl text-ink-muted"></i>
                </div>
                <h6 class="font-bold mb-1 text-ink">Belum Ada Lot / Batch</h6>
                <p class="text-ink-muted text-xs mb-3">Registrasikan nomor batch kardus untuk pelacakan alokasi FIFO.</p>
                <button type="button" class="mb-btn mb-btn-sm mb-btn-brand px-3" data-mb-modal-open="#modalTambahBatch">
                    <i class="bi bi-plus-lg mr-1"></i> Registrasi Batch
                </button>
            </div>
        <?php else: ?>
            <?php foreach ($batches as $b): ?>
                <?php
                    $stok = (int)($b['stok_saat_ini'] ?? 0);
                    $awal = (int)($b['jumlah_awal'] ?? 1);
                    $pctSisa = $awal > 0 ? min(100, round(($stok / $awal) * 100)) : 0;
                    $status = $b['status'] ?? ($stok <= 0 ? 'habis' : ($pctSisa <= 20 ? 'hampir_habis' : 'tersedia'));
                ?>
                <div class="mobile-data-card batch-card-item" data-search="<?= strtolower(html_escape($b['nomor_batch'] . ' ' . ($b['nama_produk'] ?? '') . ' ' . ($b['sku'] ?? '') . ' ' . ($b['lokasi_rak'] ?? ''))); ?>">
                    <div class="mobile-card-header">
                        <?php if ($status === 'habis'): ?>
                            <span class="badge-soft badge-soft-secondary"><span class="badge-dot dot-secondary"></span> Habis</span>
                        <?php elseif ($status === 'hampir_habis'): ?>
                            <span class="badge-soft badge-soft-warning"><span class="badge-dot dot-warning"></span> Menipis</span>
                        <?php else: ?>
                            <span class="badge-soft badge-soft-success"><span class="badge-dot dot-success"></span> Tersedia</span>
                        <?php endif; ?>

                        <span class="mobile-card-sku-pill">
                            <i class="bi bi-layers mr-1"></i><?= html_escape($b['nomor_batch']); ?>
                        </span>
                    </div>

                    <div class="mobile-card-body">
                        <?php if (!empty($b['qr_code']) && file_exists(FCPATH . $b['qr_code'])): ?>
                            <div class="mobile-card-thumb bg-white">
                                <img src="<?= base_url($b['qr_code']) . '?v=' . @filemtime(FCPATH . $b['qr_code']); ?>" alt="QR">
                            </div>
                        <?php else: ?>
                            <div class="mobile-card-thumb text-ink-muted">
                                <i class="bi bi-qr-code mobile-card-thumb-icon"></i>
                            </div>
                        <?php endif; ?>
                        <div class="mobile-card-content">
                            <div class="mobile-card-title"><?= html_escape($b['nama_produk'] ?? 'Tanpa Produk'); ?></div>
                            <div class="mobile-card-subtitle font-mono">
                                <span>SKU: <?= html_escape($b['sku'] ?? '-'); ?></span>
                            </div>
                            <div class="mt-1 flex flex-wrap items-center gap-1.5 text-[0.72rem]">
                                <span class="text-ink-muted">Masuk:</span>
                                <strong class="text-ink"><?= !empty($b['tanggal_masuk']) ? format_date_by_preference($b['tanggal_masuk'], null, false) : '-'; ?></strong>
                                <?php if (!empty($b['lokasi_rak'])): ?>
                                    <span class="text-ink-muted">· Rak: <strong class="text-ink"><?= html_escape($b['lokasi_rak']); ?></strong></span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <div class="mobile-card-stats-box">
                        <div class="mobile-stat-row mb-1.5">
                            <span class="mobile-stat-label">Sisa Stok Lot:</span>
                            <span class="mobile-stat-value tabular-nums font-mono <?= $stok <= 0 ? '!text-red-500' : '!text-emerald-500'; ?>">
                                <?= number_format($stok); ?> / <?= number_format($awal); ?> unit
                            </span>
                        </div>
                        <div class="stock-meter-bar w-full" style="height: 5px;">
                            <div class="stock-meter-fill <?= $stok <= 0 ? 'danger' : ($pctSisa <= 25 ? 'warning' : 'safe'); ?>" style="width: <?= max(6, $pctSisa); ?>%;"></div>
                        </div>
                    </div>

                    <div class="mobile-card-actions">
                        <a href="<?= site_url('api/batch/' . $b['id'] . '/download-qr'); ?>" target="_blank" class="mb-btn mb-btn-outline">
                            <i class="bi bi-qr-code"></i> Unduh QR
                        </a>
                        <?php if (!empty($is_admin)): ?>
                        <a href="<?= site_url('batch/delete/' . $b['id']); ?>" class="mb-btn mb-btn-outline-danger btn-delete-confirm" data-confirm-name="Batch <?= html_escape($b['nomor_batch']); ?>" data-confirm-type="batch">
                            <i class="bi bi-trash"></i> Hapus Batch
                        </a>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('batchSearchInput');
    const tableBody = document.getElementById('batchTableBody');
    const mobileCardsContainer = document.getElementById('batchMobileCards');
    const countBadge = document.getElementById('batchCountBadge');
    const rows = document.querySelectorAll('.batch-row');
    const cards = document.querySelectorAll('.batch-card-item');

    if (searchInput) {
        searchInput.addEventListener('input', function() {
            const query = this.value.toLowerCase().trim();
            let visibleCount = 0;

            rows.forEach(row => {
                const searchData = row.getAttribute('data-search') || '';
                if (searchData.includes(query)) {
                    row.style.display = '';
                    visibleCount++;
                } else {
                    row.style.display = 'none';
                }
            });

            cards.forEach(card => {
                const searchData = card.getAttribute('data-search') || '';
                card.style.display = searchData.includes(query) ? '' : 'none';
            });

            if (countBadge) {
                countBadge.innerHTML = query
                    ? `<i class="bi bi-layers"></i> ${visibleCount} Ditemukan`
                    : `<i class="bi bi-layers"></i> Total ${rows.length} Lot Batch`;
            }

            let noMatchRow = document.getElementById('noMatchRowBatch');
            if (visibleCount === 0 && rows.length > 0) {
                if (!noMatchRow && tableBody) {
                    noMatchRow = document.createElement('tr');
                    noMatchRow.id = 'noMatchRowBatch';
                    noMatchRow.innerHTML = `
                        <td colspan="10" class="text-center py-8 text-ink-muted">
                            <i class="bi bi-search text-2xl block mb-2 text-ink-secondary"></i>
                            Tidak ada nomor batch yang cocok dengan pencarian "<strong class="text-ink"></strong>"
                        </td>
                    `;
                    tableBody.appendChild(noMatchRow);
                } else if (noMatchRow) {
                    noMatchRow.style.display = '';
                }
                if (noMatchRow) noMatchRow.querySelector('strong').textContent = query;
            } else if (noMatchRow) {
                noMatchRow.style.display = 'none';
            }

            let noMatchMobile = document.getElementById('noMatchMobileBatch');
            if (visibleCount === 0 && cards.length > 0) {
                if (!noMatchMobile && mobileCardsContainer) {
                    noMatchMobile = document.createElement('div');
                    noMatchMobile.id = 'noMatchMobileBatch';
                    noMatchMobile.className = 'text-center py-8 text-ink-muted text-sm';
                    noMatchMobile.innerHTML = `
                        <i class="bi bi-search text-2xl block mb-2 text-ink-secondary"></i>
                        Tidak ada batch yang cocok dengan "<strong class="text-ink"></strong>"
                    `;
                    mobileCardsContainer.appendChild(noMatchMobile);
                } else if (noMatchMobile) {
                    noMatchMobile.style.display = '';
                }
                if (noMatchMobile) noMatchMobile.querySelector('strong').textContent = query;
            } else if (noMatchMobile) {
                noMatchMobile.style.display = 'none';
            }
        });
    }
});

function generateCreateBatch() {
    const input = document.getElementById('create_nomor_batch');
    if (input) {
        const prefix = '<?= $lot_prefix; ?>';
        const d = new Date();
        const y = d.getFullYear();
        const m = String(d.getMonth() + 1).padStart(2, '0');
        const day = String(d.getDate()).padStart(2, '0');
        const rand = Math.floor(100 + Math.random() * 900);
        input.value = prefix + y + m + day + '-' + rand;
    }
}
</script>

<!-- MODAL: Registrasi Batch Baru (FIFO) -->
<div class="mb-modal" id="modalTambahBatch" role="dialog" aria-modal="true" aria-labelledby="modalTambahBatchLabel" aria-hidden="true">
    <div class="mb-modal-dialog mb-modal-lg">
        <div class="mb-modal-content">
            <div class="mb-modal-header">
                <h5 class="mb-modal-title" id="modalTambahBatchLabel">
                    <i class="bi bi-layers text-red-500"></i> Registrasi Batch Baru (FIFO)
                </h5>
                <button type="button" class="mb-modal-close" data-mb-modal-close aria-label="Tutup">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>
            <?= form_open('batch/store', ['id' => 'formTambahBatch']); ?>
                <div class="mb-modal-body">
                    <div class="grid grid-cols-1 md:grid-cols-12 gap-4">
                        <div class="md:col-span-7">
                            <label class="mb-label">Produk Terkait <span class="text-red-500">*</span></label>
                            <select name="produk_id" class="mb-select" required>
                                <option value="">-- Pilih Produk --</option>
                                <?php if (!empty($products)): ?>
                                    <?php foreach ($products as $p): ?>
                                        <option value="<?= $p['id']; ?>"><?= html_escape($p['nama_produk']); ?> (SKU: <?= html_escape($p['sku']); ?>)</option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </div>
                        <div class="md:col-span-5">
                            <label class="mb-label">Nomor Lot / Batch <span class="text-red-500">*</span></label>
                            <div class="mb-input-group">
                                <input type="text" name="nomor_batch" id="create_nomor_batch" class="mb-input" value="<?= $lot_prefix . date('Ymd') . '-' . rand(100, 999); ?>" required>
                                <button type="button" class="mb-btn mb-btn-outline px-2.5" onclick="generateCreateBatch()" title="Acak Nomor Batch">
                                    <i class="bi bi-arrow-clockwise"></i>
                                </button>
                            </div>
                        </div>
                        <div class="md:col-span-4">
                            <label class="mb-label">Jumlah Lot (Unit) <span class="text-red-500">*</span></label>
                            <input type="number" name="jumlah_awal" class="mb-input" min="1" value="50" required>
                        </div>
                        <div class="md:col-span-4">
                            <label class="mb-label">Tanggal Masuk (FIFO) <span class="text-red-500">*</span></label>
                            <input type="date" name="tanggal_masuk" class="mb-input" value="<?= date('Y-m-d'); ?>" required>
                        </div>
                        <div class="md:col-span-4">
                            <label class="mb-label">Kapasitas Kardus</label>
                            <input type="number" name="kapasitas" class="mb-input" min="1" placeholder="Opsional (misal: 100)">
                        </div>
                        <div class="md:col-span-12">
                            <label class="mb-label">Lokasi Rak / Blok Gudang</label>
                            <input type="text" name="lokasi_rak" class="mb-input" placeholder="Contoh: RAK-A1-04, Blok Logistik Barat...">
                        </div>
                    </div>
                </div>
                <div class="mb-modal-footer">
                    <button type="button" class="mb-btn mb-btn-secondary px-4" data-mb-modal-close>Batal</button>
                    <button type="submit" class="mb-btn mb-btn-brand px-5">
                        <i class="bi bi-save"></i> Daftarkan Batch
                    </button>
                </div>
            <?= form_close(); ?>
        </div>
    </div>
</div>
