<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-3 mb-6">
    <div>
        <h2 class="text-xl sm:text-2xl font-bold mb-1 text-ink tracking-[-0.01em]">
            Master Data Produk &amp; Barang
        </h2>
        <p class="text-ink-muted text-xs sm:text-sm mb-0">
            Daftar lengkap katalog barang inventaris, ambang batas minimum, dan kode QR unik.
        </p>
    </div>
    <div class="flex items-center gap-2">
        <?php if (!empty($is_admin)): ?>
            <button type="button" class="mb-btn mb-btn-sm mb-btn-brand px-3 py-1.5 shadow-sm" data-mb-modal-open="#modalTambahProduk">
                <i class="bi bi-plus-lg"></i> Tambah Produk
            </button>
        <?php else: ?>
            <span class="badge-soft badge-soft-primary px-2.5 py-1 text-xs">
                <i class="bi bi-eye mr-1"></i> Mode Lihat &amp; Unduh QR
            </span>
        <?php endif; ?>
    </div>
</div>

<div class="table-card mb-6">
    <!-- Modern Table Toolbar -->
    <div class="table-toolbar">
        <div class="table-search-input">
            <i class="bi bi-search"></i>
            <input type="text" id="productSearchInput" class="mb-input" placeholder="Cari nama barang, SKU, kategori...">
        </div>
        <div class="flex items-center gap-2">
            <span class="badge-soft badge-soft-secondary" id="productCountBadge">
                <i class="bi bi-box-seam"></i> Total <?= count($products); ?> Produk
            </span>
        </div>
    </div>

    <!-- 1. Desktop High-Density Table View (Hidden on Phones) -->
    <div class="overflow-x-auto hidden md:block">
        <table class="table-modern" id="productTable">
            <thead>
                <tr>
                    <th class="!text-center" style="width: 50px;">No</th>
                    <th class="!text-center" style="width: 80px;">QR Barcode</th>
                    <th>Nama Produk</th>
                    <th>SKU Barang</th>
                    <th>Kategori</th>
                    <th>Pemasok</th>
                    <th class="!text-right" style="width: 140px;">Stok Fisik</th>
                    <th class="!text-right" style="width: 100px;">Batas Min.</th>
                    <th class="!text-center" style="width: 110px;">Status</th>
                    <th class="!text-center" style="width: 100px;">Aksi</th>
                </tr>
            </thead>
            <tbody id="productTableBody">
                <?php if (empty($products)): ?>
                    <tr id="emptyRow">
                        <td colspan="10">
                            <div class="table-empty-state">
                                <div class="table-empty-icon">
                                    <i class="bi bi-inbox"></i>
                                </div>
                                <h6 class="font-bold mb-1 text-ink">Belum Ada Produk</h6>
                                <p class="text-ink-muted text-xs mb-3">Katalog inventaris masih kosong. Daftarkan produk baru untuk memulai.</p>
                                <?php if (!empty($is_admin)): ?>
                                <a href="<?= site_url('produk/create'); ?>" class="mb-btn mb-btn-sm mb-btn-brand px-3">
                                    <i class="bi bi-plus-lg mr-1"></i> Tambah Produk Pertama
                                </a>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php $no = 1; foreach ($products as $p): ?>
                        <?php
                            $stok = (int)$p['stok'];
                            $minStok = (int)$p['stok_minimal'];
                            $pct = $minStok > 0 ? min(100, round(($stok / ($minStok * 2)) * 100)) : 100;
                            if ($stok <= 0) {
                                $meterClass = 'danger';
                            } elseif ($stok <= $minStok) {
                                $meterClass = 'warning';
                            } else {
                                $meterClass = 'safe';
                            }
                        ?>
                        <tr class="product-row" data-search="<?= strtolower(html_escape($p['nama_produk'] . ' ' . $p['sku'] . ' ' . ($p['nama_kategori'] ?? '') . ' ' . ($p['nama_pemasok'] ?? ''))); ?>">
                            <td class="text-center text-ink-muted font-semibold tabular-nums row-index"><?= $no++; ?></td>
                            <td class="text-center">
                                <?php if (!empty($p['qr_code']) && file_exists(FCPATH . $p['qr_code'])): ?>
                                    <div class="table-qr-thumb" title="QR Code: <?= html_escape($p['sku']); ?>">
                                        <img src="<?= base_url($p['qr_code']) . '?v=' . @filemtime(FCPATH . $p['qr_code']); ?>" alt="QR">
                                    </div>
                                <?php else: ?>
                                    <span class="badge-soft badge-soft-secondary text-[0.68rem]">No QR</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="font-semibold text-ink text-[0.88rem]">
                                    <?= html_escape($p['nama_produk']); ?>
                                </div>
                                <?php if (!empty($p['deskripsi'])): ?>
                                    <div class="text-ink-muted truncate max-w-[260px] text-[0.74rem]">
                                        <?= html_escape($p['deskripsi']); ?>
                                    </div>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="sku-badge">
                                    <i class="bi bi-upc-scan text-ink-muted text-[0.7rem]"></i>
                                    <?= html_escape($p['sku']); ?>
                                </span>
                            </td>
                            <td>
                                <span class="badge-soft badge-soft-secondary">
                                    <?= html_escape($p['nama_kategori'] ?? '-'); ?>
                                </span>
                            </td>
                            <td>
                                <span class="text-ink-muted text-[0.82rem]">
                                    <?= html_escape($p['nama_pemasok'] ?? '-'); ?>
                                </span>
                            </td>
                            <td class="text-right">
                                <div class="stock-level-cell">
                                    <span class="font-bold tabular-nums font-mono text-ink">
                                        <?= number_format($p['stok']); ?> <span class="text-ink-muted font-normal text-[0.72rem]">unit</span>
                                    </span>
                                    <div class="stock-meter-bar" title="Kapasitas vs Min: <?= $pct; ?>%">
                                        <div class="stock-meter-fill <?= $meterClass; ?>" style="width: <?= max(6, $pct); ?>%;"></div>
                                    </div>
                                </div>
                            </td>
                            <td class="text-right text-ink-muted tabular-nums font-mono text-[0.82rem]">
                                <?= number_format($p['stok_minimal']); ?>
                            </td>
                            <td class="text-center">
                                <?php if ($p['stok'] <= 0): ?>
                                    <span class="badge-soft badge-soft-danger">
                                        <span class="badge-dot dot-danger"></span> Habis
                                    </span>
                                <?php elseif ($p['stok'] <= $p['stok_minimal']): ?>
                                    <span class="badge-soft badge-soft-warning">
                                        <span class="badge-dot dot-warning"></span> Menipis
                                    </span>
                                <?php else: ?>
                                    <span class="badge-soft badge-soft-success">
                                        <span class="badge-dot dot-success"></span> Aman
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <div class="inline-flex items-center gap-1">
                                    <a href="<?= site_url('api/produk/' . $p['id'] . '/download-qr'); ?>" target="_blank" class="table-action-btn btn-qr" title="Unduh Label Barcode QR">
                                        <i class="bi bi-qr-code"></i>
                                    </a>
                                    <?php if (!empty($is_admin)): ?>
                                    <button type="button" class="table-action-btn btn-edit btn-edit-product" title="Edit Data Produk"
                                            data-id="<?= $p['id']; ?>"
                                            data-nama="<?= html_escape($p['nama_produk']); ?>"
                                            data-sku="<?= html_escape($p['sku']); ?>"
                                            data-kategori="<?= $p['kategori_id']; ?>"
                                            data-pemasok="<?= $p['pemasok_id'] ?? ''; ?>"
                                            data-stok-minimal="<?= $p['stok_minimal']; ?>"
                                            data-deskripsi="<?= html_escape($p['deskripsi'] ?? ''); ?>">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <a href="<?= site_url('produk/delete/' . $p['id']); ?>" class="table-action-btn btn-delete btn-delete-confirm" title="Hapus Produk" data-confirm-name="<?= html_escape($p['nama_produk']); ?>" data-confirm-type="produk">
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

    <!-- 2. Mobile Touch-Optimized Card Feed (Visible on Phones < 768px) -->
    <div class="mobile-card-list md:hidden p-3" id="productMobileCards">
        <?php if (empty($products)): ?>
            <div class="table-empty-state py-6 text-center">
                <div class="table-empty-icon mb-2">
                    <i class="bi bi-inbox text-2xl text-ink-muted"></i>
                </div>
                <h6 class="font-bold mb-1 text-ink">Belum Ada Produk</h6>
                <p class="text-ink-muted text-xs mb-3">Katalog masih kosong. Tambahkan produk pertama Anda.</p>
                <?php if (!empty($is_admin)): ?>
                <button type="button" class="mb-btn mb-btn-sm mb-btn-brand px-3" data-mb-modal-open="#modalTambahProduk">
                    <i class="bi bi-plus-lg mr-1"></i> Tambah Produk
                </button>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <?php foreach ($products as $p): ?>
                <?php
                    $stok = (int)$p['stok'];
                    $minStok = (int)$p['stok_minimal'];
                    $pct = $minStok > 0 ? min(100, round(($stok / ($minStok * 2)) * 100)) : 100;
                    if ($stok <= 0) {
                        $meterClass = 'danger';
                    } elseif ($stok <= $minStok) {
                        $meterClass = 'warning';
                    } else {
                        $meterClass = 'safe';
                    }
                ?>
                <div class="mobile-data-card product-card-item" data-search="<?= strtolower(html_escape($p['nama_produk'] . ' ' . $p['sku'] . ' ' . ($p['nama_kategori'] ?? '') . ' ' . ($p['nama_pemasok'] ?? ''))); ?>">
                    <div class="mobile-card-header">
                        <?php if ($stok <= 0): ?>
                            <span class="badge-soft badge-soft-danger"><span class="badge-dot dot-danger"></span> Habis</span>
                        <?php elseif ($stok <= $minStok): ?>
                            <span class="badge-soft badge-soft-warning"><span class="badge-dot dot-warning"></span> Menipis</span>
                        <?php else: ?>
                            <span class="badge-soft badge-soft-success"><span class="badge-dot dot-success"></span> Aman</span>
                        <?php endif; ?>
                        <span class="mobile-card-sku-pill">
                            <i class="bi bi-upc-scan mr-1"></i><?= html_escape($p['sku']); ?>
                        </span>
                    </div>

                    <div class="mobile-card-body">
                        <?php if (!empty($p['qr_code']) && file_exists(FCPATH . $p['qr_code'])): ?>
                            <div class="mobile-card-thumb bg-white">
                                <img src="<?= base_url($p['qr_code']) . '?v=' . @filemtime(FCPATH . $p['qr_code']); ?>" alt="QR">
                            </div>
                        <?php else: ?>
                            <div class="mobile-card-thumb text-ink-muted">
                                <i class="bi bi-box-seam mobile-card-thumb-icon"></i>
                            </div>
                        <?php endif; ?>
                        <div class="mobile-card-content">
                            <div class="mobile-card-title"><?= html_escape($p['nama_produk']); ?></div>
                            <div class="mobile-card-subtitle">
                                <span class="badge-soft badge-soft-secondary mr-1"><?= html_escape($p['nama_kategori'] ?? '-'); ?></span>
                                <?php if (!empty($p['nama_pemasok'])): ?>
                                    <span>· <?= html_escape($p['nama_pemasok']); ?></span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <div class="mobile-card-stats-box">
                        <div class="mobile-stat-row mb-1.5">
                            <span class="mobile-stat-label">Sisa Stok Fisik:</span>
                            <span class="mobile-stat-value tabular-nums font-mono <?= $stok <= 0 ? '!text-red-500' : ($stok <= $minStok ? '!text-amber-500' : '!text-emerald-500'); ?>">
                                <?= number_format($p['stok']); ?> unit
                            </span>
                        </div>
                        <div class="flex items-center justify-between text-ink-muted text-[0.7rem] mb-1.5">
                            <span>Batas Minimal: <?= number_format($p['stok_minimal']); ?></span>
                            <span>Kapasitas: <?= $pct; ?>%</span>
                        </div>
                        <div class="stock-meter-bar w-full" style="height: 5px;">
                            <div class="stock-meter-fill <?= $meterClass; ?>" style="width: <?= max(6, $pct); ?>%;"></div>
                        </div>
                    </div>

                    <div class="mobile-card-actions">
                        <a href="<?= site_url('api/produk/' . $p['id'] . '/download-qr'); ?>" target="_blank" class="mb-btn mb-btn-outline" title="Unduh Barcode QR">
                            <i class="bi bi-qr-code"></i> Unduh QR
                        </a>
                        <?php if (!empty($is_admin)): ?>
                        <button type="button" class="mb-btn mb-btn-outline btn-edit-product"
                                data-id="<?= $p['id']; ?>"
                                data-nama="<?= html_escape($p['nama_produk']); ?>"
                                data-sku="<?= html_escape($p['sku']); ?>"
                                data-kategori="<?= $p['kategori_id']; ?>"
                                data-pemasok="<?= $p['pemasok_id'] ?? ''; ?>"
                                data-stok-minimal="<?= $p['stok_minimal']; ?>"
                                data-deskripsi="<?= html_escape($p['deskripsi'] ?? ''); ?>">
                            <i class="bi bi-pencil"></i> Edit
                        </button>
                        <a href="<?= site_url('produk/delete/' . $p['id']); ?>" class="mb-btn mb-btn-outline-danger btn-delete-confirm" data-confirm-name="<?= html_escape($p['nama_produk']); ?>" data-confirm-type="produk">
                            <i class="bi bi-trash"></i> Hapus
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
    const searchInput = document.getElementById('productSearchInput');
    const tableBody = document.getElementById('productTableBody');
    const mobileCardsContainer = document.getElementById('productMobileCards');
    const countBadge = document.getElementById('productCountBadge');
    const rows = document.querySelectorAll('.product-row');
    const cards = document.querySelectorAll('.product-card-item');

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
                    ? `<i class="bi bi-box-seam"></i> ${visibleCount} Ditemukan`
                    : `<i class="bi bi-box-seam"></i> Total ${rows.length} Produk`;
            }

            let noMatchRow = document.getElementById('noMatchRow');
            if (visibleCount === 0 && rows.length > 0) {
                if (!noMatchRow) {
                    noMatchRow = document.createElement('tr');
                    noMatchRow.id = 'noMatchRow';
                    noMatchRow.innerHTML = `
                        <td colspan="10" class="text-center py-8 text-ink-muted">
                            <i class="bi bi-search text-2xl block mb-2 text-ink-secondary"></i>
                            Tidak ada produk yang cocok dengan pencarian "<strong class="text-ink"></strong>"
                        </td>
                    `;
                    tableBody.appendChild(noMatchRow);
                } else {
                    noMatchRow.style.display = '';
                }
                noMatchRow.querySelector('strong').textContent = query;
            } else if (noMatchRow) {
                noMatchRow.style.display = 'none';
            }

            let noMatchMobile = document.getElementById('noMatchMobile');
            if (visibleCount === 0 && cards.length > 0) {
                if (!noMatchMobile) {
                    noMatchMobile = document.createElement('div');
                    noMatchMobile.id = 'noMatchMobile';
                    noMatchMobile.className = 'text-center py-8 text-ink-muted text-sm';
                    noMatchMobile.innerHTML = `
                        <i class="bi bi-search text-2xl block mb-2 text-ink-secondary"></i>
                        Tidak ada produk yang cocok dengan "<strong class="text-ink"></strong>"
                    `;
                    mobileCardsContainer.appendChild(noMatchMobile);
                } else {
                    noMatchMobile.style.display = '';
                }
                noMatchMobile.querySelector('strong').textContent = query;
            } else if (noMatchMobile) {
                noMatchMobile.style.display = 'none';
            }
        });
    }

    // Edit Product Modal Handler
    const modalEditEl = document.getElementById('modalEditProduk');
    const formEdit = document.getElementById('formEditProduk');
    const editNama = document.getElementById('edit_nama_produk');
    const editSku = document.getElementById('edit_sku');
    const editKategori = document.getElementById('edit_kategori_id');
    const editPemasok = document.getElementById('edit_pemasok_id');
    const editMinStok = document.getElementById('edit_stok_minimal');
    const editDeskripsi = document.getElementById('edit_deskripsi');

    document.querySelectorAll('.btn-edit-product').forEach(btn => {
        btn.addEventListener('click', function() {
            const id = this.getAttribute('data-id');
            if (formEdit) formEdit.action = '<?= site_url("produk/update/"); ?>' + id;
            if (editNama) editNama.value = this.getAttribute('data-nama') || '';
            if (editSku) editSku.value = this.getAttribute('data-sku') || '';
            if (editKategori) editKategori.value = this.getAttribute('data-kategori') || '';
            if (editPemasok) editPemasok.value = this.getAttribute('data-pemasok') || '';
            if (editMinStok) editMinStok.value = this.getAttribute('data-stok-minimal') || '10';
            if (editDeskripsi) editDeskripsi.value = this.getAttribute('data-deskripsi') || '';

            if (modalEditEl && window.MBModal) {
                window.MBModal.open(modalEditEl);
            }
        });
    });
});

function generateCreateSku() {
    const input = document.getElementById('create_sku');
    if (input) {
        const prefix = '<?= $sku_prefix; ?>';
        const randomPart = Math.random().toString(36).substring(2, 8).toUpperCase();
        input.value = prefix + randomPart;
    }
}
</script>

<?php if (!empty($is_admin)): ?>
<!-- MODAL 1: Tambah Produk Baru -->
<div class="mb-modal" id="modalTambahProduk" role="dialog" aria-modal="true" aria-labelledby="modalTambahProdukLabel" aria-hidden="true">
    <div class="mb-modal-dialog mb-modal-lg">
        <div class="mb-modal-content">
            <div class="mb-modal-header">
                <h5 class="mb-modal-title" id="modalTambahProdukLabel">
                    <i class="bi bi-box-seam text-red-500"></i> Tambah Produk Baru
                </h5>
                <button type="button" class="mb-modal-close" data-mb-modal-close aria-label="Tutup">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>
            <?= form_open('produk/store', ['id' => 'formTambahProduk']); ?>
                <div class="mb-modal-body">
                    <div class="grid grid-cols-1 md:grid-cols-12 gap-4">
                        <div class="md:col-span-8">
                            <label class="mb-label">Nama Produk <span class="text-red-500">*</span></label>
                            <input type="text" name="nama_produk" class="mb-input" placeholder="Contoh: Kertas HVS A4 80gr" required>
                        </div>
                        <div class="md:col-span-4">
                            <label class="mb-label">Kode SKU <span class="text-red-500">*</span></label>
                            <div class="mb-input-group">
                                <input type="text" name="sku" id="create_sku" class="mb-input" value="<?= $sku_prefix . strtoupper(substr(uniqid(), -6)); ?>" required>
                                <button type="button" class="mb-btn mb-btn-outline px-2.5" onclick="generateCreateSku()" title="Acak Kode SKU">
                                    <i class="bi bi-arrow-clockwise"></i>
                                </button>
                            </div>
                        </div>
                        <div class="md:col-span-6">
                            <label class="mb-label">Kategori <span class="text-red-500">*</span></label>
                            <select name="kategori_id" class="mb-select" required>
                                <option value="">-- Pilih Kategori --</option>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?= $cat['id']; ?>"><?= html_escape($cat['nama_kategori']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="md:col-span-6">
                            <label class="mb-label">Pemasok / Vendor</label>
                            <select name="pemasok_id" class="mb-select">
                                <option value="">-- Tanpa Pemasok Tetap --</option>
                                <?php foreach ($suppliers as $sup): ?>
                                    <option value="<?= $sup['id']; ?>"><?= html_escape($sup['nama_pemasok']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="md:col-span-6">
                            <label class="mb-label">Stok Fisik Awal</label>
                            <input type="number" name="stok_awal" class="mb-input" min="0" value="0">
                            <div class="text-xs text-ink-muted mt-1">Dapat diisi 0 jika barang belum tersedia.</div>
                        </div>
                        <div class="md:col-span-6">
                            <label class="mb-label">Ambang Batas Minimal Stok <span class="text-red-500">*</span></label>
                            <input type="number" name="stok_minimal" class="mb-input" min="0" value="<?= $default_min_stock; ?>" required>
                            <div class="text-xs text-ink-muted mt-1">Peringatan otomatis muncul jika stok di bawah ini.</div>
                        </div>
                        <div class="md:col-span-12">
                            <label class="mb-label">Deskripsi / Spesifikasi Tambahan</label>
                            <textarea name="deskripsi" class="mb-textarea" rows="2" placeholder="Informasi dimensi, berat, atau penempatan rak..."></textarea>
                        </div>
                    </div>
                </div>
                <div class="mb-modal-footer">
                    <button type="button" class="mb-btn mb-btn-secondary px-4" data-mb-modal-close>Batal</button>
                    <button type="submit" class="mb-btn mb-btn-brand px-5">
                        <i class="bi bi-save"></i> Simpan Produk
                    </button>
                </div>
            <?= form_close(); ?>
        </div>
    </div>
</div>

<!-- MODAL 2: Edit Data Produk -->
<div class="mb-modal" id="modalEditProduk" role="dialog" aria-modal="true" aria-labelledby="modalEditProdukLabel" aria-hidden="true">
    <div class="mb-modal-dialog mb-modal-lg">
        <div class="mb-modal-content">
            <div class="mb-modal-header">
                <h5 class="mb-modal-title" id="modalEditProdukLabel">
                    <i class="bi bi-pencil-square text-red-500"></i> Edit Data Produk
                </h5>
                <button type="button" class="mb-modal-close" data-mb-modal-close aria-label="Tutup">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>
            <form method="POST" action="" id="formEditProduk">
                <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                <div class="mb-modal-body">
                    <div class="grid grid-cols-1 md:grid-cols-12 gap-4">
                        <div class="md:col-span-8">
                            <label class="mb-label">Nama Produk <span class="text-red-500">*</span></label>
                            <input type="text" name="nama_produk" id="edit_nama_produk" class="mb-input" required>
                        </div>
                        <div class="md:col-span-4">
                            <label class="mb-label">Kode SKU <span class="text-red-500">*</span></label>
                            <input type="text" name="sku" id="edit_sku" class="mb-input" required>
                        </div>
                        <div class="md:col-span-6">
                            <label class="mb-label">Kategori <span class="text-red-500">*</span></label>
                            <select name="kategori_id" id="edit_kategori_id" class="mb-select" required>
                                <option value="">-- Pilih Kategori --</option>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?= $cat['id']; ?>"><?= html_escape($cat['nama_kategori']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="md:col-span-6">
                            <label class="mb-label">Pemasok / Vendor</label>
                            <select name="pemasok_id" id="edit_pemasok_id" class="mb-select">
                                <option value="">-- Tanpa Pemasok Tetap --</option>
                                <?php foreach ($suppliers as $sup): ?>
                                    <option value="<?= $sup['id']; ?>"><?= html_escape($sup['nama_pemasok']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="md:col-span-6">
                            <label class="mb-label">Ambang Batas Minimal Stok <span class="text-red-500">*</span></label>
                            <input type="number" name="stok_minimal" id="edit_stok_minimal" class="mb-input" min="0" required>
                            <div class="text-xs text-ink-muted mt-1">Peringatan otomatis muncul jika stok di bawah ini.</div>
                        </div>
                        <div class="md:col-span-6">
                            <label class="mb-label text-ink-muted">Stok Fisik Saat Ini</label>
                            <div class="mb-input bg-raised text-ink-muted cursor-not-allowed">
                                <i class="bi bi-lock mr-1"></i> Dikelola melalui menu Mutasi Masuk / Keluar
                            </div>
                        </div>
                        <div class="md:col-span-12">
                            <label class="mb-label">Deskripsi / Spesifikasi Tambahan</label>
                            <textarea name="deskripsi" id="edit_deskripsi" class="mb-textarea" rows="2"></textarea>
                        </div>
                    </div>
                </div>
                <div class="mb-modal-footer">
                    <button type="button" class="mb-btn mb-btn-secondary px-4" data-mb-modal-close>Batal</button>
                    <button type="submit" class="mb-btn mb-btn-brand px-5">
                        <i class="bi bi-check-lg"></i> Perbarui Produk
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endif; ?>
