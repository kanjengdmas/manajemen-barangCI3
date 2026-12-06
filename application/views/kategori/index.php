<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-3 mb-6">
    <div>
        <h2 class="text-xl sm:text-2xl font-bold mb-1 text-ink tracking-[-0.01em]">
            Master Data Kategori
        </h2>
        <p class="text-ink-muted text-xs sm:text-sm mb-0">
            Klasifikasi kelompok barang untuk pengorganisasian stok dan laporan pergudangan.
        </p>
    </div>
    <div class="flex items-center gap-2">
        <?php if (!empty($is_admin)): ?>
            <button type="button" class="mb-btn mb-btn-sm mb-btn-brand px-3 py-1.5 shadow-sm" data-mb-modal-open="#modalTambahKategori">
                <i class="bi bi-plus-lg"></i> Tambah Kategori
            </button>
        <?php else: ?>
            <span class="badge-soft badge-soft-primary px-2.5 py-1 text-xs">
                <i class="bi bi-eye mr-1"></i> Mode Lihat Saja
            </span>
        <?php endif; ?>
    </div>
</div>

<div class="table-card mb-6">
    <!-- Modern Table Toolbar -->
    <div class="table-toolbar">
        <div class="table-search-input">
            <i class="bi bi-search"></i>
            <input type="text" id="kategoriSearchInput" class="mb-input" placeholder="Cari nama kategori atau deskripsi...">
        </div>
        <div class="flex items-center gap-2">
            <span class="badge-soft badge-soft-secondary" id="kategoriCountBadge">
                <i class="bi bi-tags"></i> Total <?= count($categories); ?> Kategori
            </span>
        </div>
    </div>

    <!-- 1. Desktop High-Density Table (Hidden on Phones) -->
    <div class="overflow-x-auto hidden md:block">
        <table class="table-modern" id="kategoriTable">
            <thead>
                <tr>
                    <th class="!text-center" style="width: 50px;">No</th>
                    <th style="width: 260px;">Nama Kategori</th>
                    <th>Deskripsi &amp; Catatan</th>
                    <th class="!text-center" style="width: 160px;">Jumlah Produk</th>
                    <?php if (!empty($is_admin)): ?>
                    <th class="!text-center" style="width: 90px;">Aksi</th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody id="kategoriTableBody">
                <?php if (empty($categories)): ?>
                    <tr>
                        <td colspan="<?= !empty($is_admin) ? 5 : 4; ?>">
                            <div class="table-empty-state">
                                <div class="table-empty-icon">
                                    <i class="bi bi-tags"></i>
                                </div>
                                <h6 class="font-bold mb-1 text-ink">Belum Ada Kategori</h6>
                                <p class="text-ink-muted text-xs mb-3">Buat klasifikasi kategori pertama untuk mengelompokkan barang gudang.</p>
                                <?php if (!empty($is_admin)): ?>
                                <a href="<?= site_url('kategori/create'); ?>" class="mb-btn mb-btn-sm mb-btn-brand px-3">
                                    <i class="bi bi-plus-lg mr-1"></i> Tambah Kategori
                                </a>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php $no = 1; foreach ($categories as $cat): ?>
                        <tr class="kategori-row" data-search="<?= strtolower(html_escape($cat['nama_kategori'] . ' ' . ($cat['deskripsi'] ?? ''))); ?>">
                            <td class="text-center text-ink-muted font-semibold tabular-nums"><?= $no++; ?></td>
                            <td>
                                <div class="flex items-center gap-2.5">
                                    <div class="rounded-lg flex items-center justify-center text-red-500 shrink-0"
                                         style="width: 32px; height: 32px; background-color: var(--mb-brand-subtle); border: 1px solid var(--mb-brand-border);">
                                        <i class="bi bi-tag-fill text-[0.85rem]"></i>
                                    </div>
                                    <span class="font-semibold text-ink text-[0.88rem]">
                                        <?= html_escape($cat['nama_kategori']); ?>
                                    </span>
                                </div>
                            </td>
                            <td>
                                <span class="text-ink-muted text-xs">
                                    <?= html_escape($cat['deskripsi'] ?? '-'); ?>
                                </span>
                            </td>
                            <td class="text-center">
                                <span class="badge-soft badge-soft-primary">
                                    <i class="bi bi-box mr-1 text-[0.72rem]"></i>
                                    <strong class="tabular-nums font-mono"><?= number_format($cat['total_produk'] ?? 0); ?></strong> Item
                                </span>
                            </td>
                            <?php if (!empty($is_admin)): ?>
                            <td class="text-center">
                                <div class="inline-flex items-center gap-1">
                                    <button type="button" class="table-action-btn btn-edit btn-edit-kategori" title="Edit Kategori"
                                            data-id="<?= $cat['id']; ?>"
                                            data-nama="<?= html_escape($cat['nama_kategori']); ?>"
                                            data-deskripsi="<?= html_escape($cat['deskripsi'] ?? ''); ?>">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <a href="<?= site_url('kategori/delete/' . $cat['id']); ?>" class="table-action-btn btn-delete btn-delete-confirm" title="Hapus Kategori" data-confirm-name="<?= html_escape($cat['nama_kategori']); ?>" data-confirm-text="Hapus kategori '<?= html_escape($cat['nama_kategori']); ?>'? Produk terkait akan kehilangan relasi kategori.">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </div>
                            </td>
                            <?php endif; ?>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- 2. Mobile Touch-Optimized Cards (Visible on Phones < 768px) -->
    <div class="mobile-card-list md:hidden p-3" id="kategoriMobileCards">
        <?php if (empty($categories)): ?>
            <div class="table-empty-state py-6 text-center">
                <div class="table-empty-icon mb-2">
                    <i class="bi bi-tags text-2xl text-ink-muted"></i>
                </div>
                <h6 class="font-bold mb-1 text-ink">Belum Ada Kategori</h6>
                <p class="text-ink-muted text-xs mb-3">Buat kelompok kategori barang pertama.</p>
                <?php if (!empty($is_admin)): ?>
                <button type="button" class="mb-btn mb-btn-sm mb-btn-brand px-3" data-mb-modal-open="#modalTambahKategori">
                    <i class="bi bi-plus-lg mr-1"></i> Tambah Kategori
                </button>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <?php foreach ($categories as $cat): ?>
                <div class="mobile-data-card kategori-card-item" data-search="<?= strtolower(html_escape($cat['nama_kategori'] . ' ' . ($cat['deskripsi'] ?? ''))); ?>">
                    <div class="mobile-card-header">
                        <span class="badge-soft badge-soft-primary">
                            <i class="bi bi-box mr-1"></i> <?= number_format($cat['total_produk'] ?? 0); ?> Produk Terdaftar
                        </span>
                    </div>

                    <div class="mobile-card-body mb-2">
                        <div class="rounded-lg flex items-center justify-center text-red-500 shrink-0"
                             style="width: 44px; height: 44px; background-color: var(--mb-brand-subtle); border: 1px solid var(--mb-brand-border);">
                            <i class="bi bi-tag-fill text-lg"></i>
                        </div>
                        <div class="mobile-card-content">
                            <div class="mobile-card-title"><?= html_escape($cat['nama_kategori']); ?></div>
                            <div class="mobile-card-subtitle">
                                <?= !empty($cat['deskripsi']) ? html_escape($cat['deskripsi']) : '<span class="italic text-ink-muted">Tidak ada catatan deskripsi.</span>'; ?>
                            </div>
                        </div>
                    </div>

                    <?php if (!empty($is_admin)): ?>
                    <div class="mobile-card-actions">
                        <button type="button" class="mb-btn mb-btn-outline btn-edit-kategori"
                                data-id="<?= $cat['id']; ?>"
                                data-nama="<?= html_escape($cat['nama_kategori']); ?>"
                                data-deskripsi="<?= html_escape($cat['deskripsi'] ?? ''); ?>">
                            <i class="bi bi-pencil"></i> Edit
                        </button>
                        <a href="<?= site_url('kategori/delete/' . $cat['id']); ?>" class="mb-btn mb-btn-outline-danger btn-delete-confirm" data-confirm-name="<?= html_escape($cat['nama_kategori']); ?>" data-confirm-text="Hapus kategori '<?= html_escape($cat['nama_kategori']); ?>'? Produk terkait akan kehilangan relasi kategori.">
                            <i class="bi bi-trash"></i> Hapus Kategori
                        </a>
                    </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('kategoriSearchInput');
    const tableBody = document.getElementById('kategoriTableBody');
    const mobileCardsContainer = document.getElementById('kategoriMobileCards');
    const countBadge = document.getElementById('kategoriCountBadge');
    const rows = document.querySelectorAll('.kategori-row');
    const cards = document.querySelectorAll('.kategori-card-item');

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
                    ? `<i class="bi bi-tags"></i> ${visibleCount} Ditemukan`
                    : `<i class="bi bi-tags"></i> Total ${rows.length} Kategori`;
            }

            let noMatchRow = document.getElementById('noMatchRowKat');
            if (visibleCount === 0 && rows.length > 0) {
                if (!noMatchRow) {
                    noMatchRow = document.createElement('tr');
                    noMatchRow.id = 'noMatchRowKat';
                    noMatchRow.innerHTML = `
                        <td colspan="<?= !empty($is_admin) ? 5 : 4; ?>" class="text-center py-8 text-ink-muted">
                            <i class="bi bi-search text-2xl block mb-2 text-ink-secondary"></i>
                            Tidak ada kategori yang cocok dengan pencarian "<strong class="text-ink"></strong>"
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

            let noMatchMobile = document.getElementById('noMatchMobileKat');
            if (visibleCount === 0 && cards.length > 0) {
                if (!noMatchMobile) {
                    noMatchMobile = document.createElement('div');
                    noMatchMobile.id = 'noMatchMobileKat';
                    noMatchMobile.className = 'text-center py-8 text-ink-muted text-sm';
                    noMatchMobile.innerHTML = `
                        <i class="bi bi-search text-2xl block mb-2 text-ink-secondary"></i>
                        Tidak ada kategori yang cocok dengan "<strong class="text-ink"></strong>"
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

    // Edit Kategori Modal Handler
    const modalEditKatEl = document.getElementById('modalEditKategori');
    const formEditKat = document.getElementById('formEditKategori');
    const editNamaKat = document.getElementById('edit_nama_kategori');
    const editDeskripsiKat = document.getElementById('edit_deskripsi_kategori');

    document.querySelectorAll('.btn-edit-kategori').forEach(btn => {
        btn.addEventListener('click', function() {
            const id = this.getAttribute('data-id');
            if (formEditKat) formEditKat.action = '<?= site_url("kategori/update/"); ?>' + id;
            if (editNamaKat) editNamaKat.value = this.getAttribute('data-nama') || '';
            if (editDeskripsiKat) editDeskripsiKat.value = this.getAttribute('data-deskripsi') || '';

            if (modalEditKatEl && window.MBModal) {
                window.MBModal.open(modalEditKatEl);
            }
        });
    });
});
</script>

<?php if (!empty($is_admin)): ?>
<!-- MODAL 1: Tambah Kategori Baru -->
<div class="mb-modal" id="modalTambahKategori" role="dialog" aria-modal="true" aria-labelledby="modalTambahKategoriLabel" aria-hidden="true">
    <div class="mb-modal-dialog">
        <div class="mb-modal-content">
            <div class="mb-modal-header">
                <h5 class="mb-modal-title" id="modalTambahKategoriLabel">
                    <i class="bi bi-tag-fill text-red-500"></i> Tambah Kategori Baru
                </h5>
                <button type="button" class="mb-modal-close" data-mb-modal-close aria-label="Tutup">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>
            <?= form_open('kategori/store', ['id' => 'formTambahKategori']); ?>
                <div class="mb-modal-body space-y-4">
                    <div>
                        <label class="mb-label">Nama Kategori <span class="text-red-500">*</span></label>
                        <input type="text" name="nama_kategori" class="mb-input" placeholder="Contoh: Elektronik, ATK, Bahan Baku" required>
                    </div>
                    <div>
                        <label class="mb-label">Deskripsi</label>
                        <textarea name="deskripsi" class="mb-textarea" rows="3" placeholder="Keterangan singkat mengenai kategori ini..."></textarea>
                    </div>
                </div>
                <div class="mb-modal-footer">
                    <button type="button" class="mb-btn mb-btn-secondary px-4" data-mb-modal-close>Batal</button>
                    <button type="submit" class="mb-btn mb-btn-brand px-5">
                        <i class="bi bi-save"></i> Simpan Kategori
                    </button>
                </div>
            <?= form_close(); ?>
        </div>
    </div>
</div>

<!-- MODAL 2: Edit Kategori -->
<div class="mb-modal" id="modalEditKategori" role="dialog" aria-modal="true" aria-labelledby="modalEditKategoriLabel" aria-hidden="true">
    <div class="mb-modal-dialog">
        <div class="mb-modal-content">
            <div class="mb-modal-header">
                <h5 class="mb-modal-title" id="modalEditKategoriLabel">
                    <i class="bi bi-pencil-square text-red-500"></i> Edit Kategori
                </h5>
                <button type="button" class="mb-modal-close" data-mb-modal-close aria-label="Tutup">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>
            <form method="POST" action="" id="formEditKategori">
                <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                <div class="mb-modal-body space-y-4">
                    <div>
                        <label class="mb-label">Nama Kategori <span class="text-red-500">*</span></label>
                        <input type="text" name="nama_kategori" id="edit_nama_kategori" class="mb-input" required>
                    </div>
                    <div>
                        <label class="mb-label">Deskripsi</label>
                        <textarea name="deskripsi" id="edit_deskripsi_kategori" class="mb-textarea" rows="3"></textarea>
                    </div>
                </div>
                <div class="mb-modal-footer">
                    <button type="button" class="mb-btn mb-btn-secondary px-4" data-mb-modal-close>Batal</button>
                    <button type="submit" class="mb-btn mb-btn-brand px-5">
                        <i class="bi bi-check-lg"></i> Perbarui Kategori
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endif; ?>
