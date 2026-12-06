<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-3 mb-6">
    <div>
        <h2 class="text-xl sm:text-2xl font-bold mb-1 text-ink tracking-[-0.01em]">
            Master Data Pemasok &amp; Vendor
        </h2>
        <p class="text-ink-muted text-xs sm:text-sm mb-0">
            Daftar rekanan vendor penyuplai produk dan riwayat kontak untuk kebutuhan pengadaan.
        </p>
    </div>
    <div class="flex items-center gap-2">
        <?php if (!empty($is_admin)): ?>
            <button type="button" class="mb-btn mb-btn-sm mb-btn-brand px-3 py-1.5 shadow-sm" data-mb-modal-open="#modalTambahPemasok">
                <i class="bi bi-plus-lg"></i> Tambah Pemasok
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
            <input type="text" id="pemasokSearchInput" class="mb-input" placeholder="Cari nama vendor, kontak, alamat...">
        </div>
        <div class="flex items-center gap-2">
            <span class="badge-soft badge-soft-secondary" id="pemasokCountBadge">
                <i class="bi bi-truck"></i> Total <?= count($suppliers); ?> Pemasok
            </span>
        </div>
    </div>

    <!-- 1. Desktop High-Density Table (Hidden on Phones) -->
    <div class="overflow-x-auto hidden md:block">
        <table class="table-modern" id="pemasokTable">
            <thead>
                <tr>
                    <th class="!text-center" style="width: 50px;">No</th>
                    <th style="width: 260px;">Nama Pemasok / Vendor</th>
                    <th style="width: 180px;">Kontak &amp; Telp</th>
                    <th>Alamat Operasional</th>
                    <th class="!text-center" style="width: 150px;">Produk Dipasok</th>
                    <?php if (!empty($is_admin)): ?>
                    <th class="!text-center" style="width: 90px;">Aksi</th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody id="pemasokTableBody">
                <?php if (empty($suppliers)): ?>
                    <tr>
                        <td colspan="<?= !empty($is_admin) ? 6 : 5; ?>">
                            <div class="table-empty-state">
                                <div class="table-empty-icon">
                                    <i class="bi bi-truck"></i>
                                </div>
                                <h6 class="font-bold mb-1 text-ink">Belum Ada Pemasok</h6>
                                <p class="text-ink-muted text-xs mb-3">Daftarkan rekanan distributor atau vendor pemasok barang pergudangan.</p>
                                <?php if (!empty($is_admin)): ?>
                                <a href="<?= site_url('pemasok/create'); ?>" class="mb-btn mb-btn-sm mb-btn-brand px-3">
                                    <i class="bi bi-plus-lg mr-1"></i> Tambah Pemasok
                                </a>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php $no = 1; foreach ($suppliers as $sup): ?>
                        <tr class="pemasok-row" data-search="<?= strtolower(html_escape($sup['nama_pemasok'] . ' ' . ($sup['kontak'] ?? '') . ' ' . ($sup['alamat'] ?? ''))); ?>">
                            <td class="text-center text-ink-muted font-semibold tabular-nums"><?= $no++; ?></td>
                            <td>
                                <div class="flex items-center gap-2.5">
                                    <div class="rounded-lg flex items-center justify-center text-blue-500 shrink-0"
                                         style="width: 32px; height: 32px; background-color: var(--mb-info-subtle); border: 1px solid rgba(59, 130, 246, 0.2);">
                                        <i class="bi bi-building text-[0.85rem]"></i>
                                    </div>
                                    <span class="font-semibold text-ink text-[0.88rem]">
                                        <?= html_escape($sup['nama_pemasok']); ?>
                                    </span>
                                </div>
                            </td>
                            <td>
                                <?php if (!empty($sup['kontak'])): ?>
                                    <span class="inline-flex items-center gap-1.5 font-mono text-ink-muted text-xs">
                                        <i class="bi bi-telephone text-blue-500 text-[0.76rem]"></i>
                                        <?= html_escape($sup['kontak']); ?>
                                    </span>
                                <?php else: ?>
                                    <span class="text-ink-muted text-xs">-</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="text-ink-muted text-xs">
                                    <i class="bi bi-geo-alt mr-1 text-ink-secondary text-[0.74rem]"></i>
                                    <?= html_escape($sup['alamat'] ?? '-'); ?>
                                </span>
                            </td>
                            <td class="text-center">
                                <span class="badge-soft badge-soft-secondary">
                                    <i class="bi bi-box-seam mr-1 text-[0.72rem]"></i>
                                    <strong class="tabular-nums font-mono"><?= number_format($sup['total_produk'] ?? 0); ?></strong> Item
                                </span>
                            </td>
                            <?php if (!empty($is_admin)): ?>
                            <td class="text-center">
                                <div class="inline-flex items-center gap-1">
                                    <button type="button" class="table-action-btn btn-edit btn-edit-pemasok" title="Edit Pemasok"
                                            data-id="<?= $sup['id']; ?>"
                                            data-nama="<?= html_escape($sup['nama_pemasok']); ?>"
                                            data-kontak="<?= html_escape($sup['kontak']); ?>"
                                            data-alamat="<?= html_escape($sup['alamat'] ?? ''); ?>">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <a href="<?= site_url('pemasok/delete/' . $sup['id']); ?>" class="table-action-btn btn-delete btn-delete-confirm" title="Hapus Pemasok" data-confirm-name="<?= html_escape($sup['nama_pemasok']); ?>" data-confirm-type="pemasok">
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
    <div class="mobile-card-list md:hidden p-3" id="pemasokMobileCards">
        <?php if (empty($suppliers)): ?>
            <div class="table-empty-state py-6 text-center">
                <div class="table-empty-icon mb-2">
                    <i class="bi bi-truck text-2xl text-ink-muted"></i>
                </div>
                <h6 class="font-bold mb-1 text-ink">Belum Ada Pemasok</h6>
                <p class="text-ink-muted text-xs mb-3">Daftarkan rekanan distributor atau vendor pemasok barang pergudangan.</p>
                <?php if (!empty($is_admin)): ?>
                <button type="button" class="mb-btn mb-btn-sm mb-btn-brand px-3" data-mb-modal-open="#modalTambahPemasok">
                    <i class="bi bi-plus-lg mr-1"></i> Tambah Pemasok
                </button>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <?php foreach ($suppliers as $sup): ?>
                <div class="mobile-data-card pemasok-card-item" data-search="<?= strtolower(html_escape($sup['nama_pemasok'] . ' ' . ($sup['kontak'] ?? '') . ' ' . ($sup['alamat'] ?? ''))); ?>">
                    <div class="mobile-card-header">
                        <span class="badge-soft badge-soft-secondary">
                            <i class="bi bi-box-seam mr-1"></i> <?= number_format($sup['total_produk'] ?? 0); ?> Item Pasokan
                        </span>
                        <?php if (!empty($sup['kontak'])): ?>
                            <a href="tel:<?= preg_replace('/[^0-9+]/', '', $sup['kontak']); ?>" class="mb-btn mb-btn-sm mb-btn-outline-primary py-1 px-2.5 rounded-full text-[0.72rem]">
                                <i class="bi bi-telephone-fill mr-1"></i> Hubungi
                            </a>
                        <?php endif; ?>
                    </div>

                    <div class="mobile-card-body mb-2">
                        <div class="rounded-lg flex items-center justify-center text-blue-500 shrink-0"
                             style="width: 44px; height: 44px; background-color: var(--mb-info-subtle); border: 1px solid rgba(59, 130, 246, 0.2);">
                            <i class="bi bi-building text-lg"></i>
                        </div>
                        <div class="mobile-card-content">
                            <div class="mobile-card-title"><?= html_escape($sup['nama_pemasok']); ?></div>
                            <div class="mobile-card-subtitle">
                                <?php if (!empty($sup['kontak'])): ?>
                                    <div class="mb-1 font-mono"><i class="bi bi-telephone mr-1 text-ink-muted"></i> <?= html_escape($sup['kontak']); ?></div>
                                <?php endif; ?>
                                <div><i class="bi bi-geo-alt mr-1 text-ink-muted"></i> <?= html_escape($sup['alamat'] ?? '-'); ?></div>
                            </div>
                        </div>
                    </div>

                    <?php if (!empty($is_admin)): ?>
                    <div class="mobile-card-actions">
                        <button type="button" class="mb-btn mb-btn-outline btn-edit-pemasok"
                                data-id="<?= $sup['id']; ?>"
                                data-nama="<?= html_escape($sup['nama_pemasok']); ?>"
                                data-kontak="<?= html_escape($sup['kontak']); ?>"
                                data-alamat="<?= html_escape($sup['alamat'] ?? ''); ?>">
                            <i class="bi bi-pencil"></i> Edit
                        </button>
                        <a href="<?= site_url('pemasok/delete/' . $sup['id']); ?>" class="mb-btn mb-btn-outline-danger btn-delete-confirm" data-confirm-name="<?= html_escape($sup['nama_pemasok']); ?>" data-confirm-type="pemasok">
                            <i class="bi bi-trash"></i> Hapus Rekanan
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
    const searchInput = document.getElementById('pemasokSearchInput');
    const tableBody = document.getElementById('pemasokTableBody');
    const mobileCardsContainer = document.getElementById('pemasokMobileCards');
    const countBadge = document.getElementById('pemasokCountBadge');
    const rows = document.querySelectorAll('.pemasok-row');
    const cards = document.querySelectorAll('.pemasok-card-item');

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
                    ? `<i class="bi bi-truck"></i> ${visibleCount} Ditemukan`
                    : `<i class="bi bi-truck"></i> Total ${rows.length} Pemasok`;
            }

            let noMatchRow = document.getElementById('noMatchRowPem');
            if (visibleCount === 0 && rows.length > 0) {
                if (!noMatchRow) {
                    noMatchRow = document.createElement('tr');
                    noMatchRow.id = 'noMatchRowPem';
                    noMatchRow.innerHTML = `
                        <td colspan="<?= !empty($is_admin) ? 6 : 5; ?>" class="text-center py-8 text-ink-muted">
                            <i class="bi bi-search text-2xl block mb-2 text-ink-secondary"></i>
                            Tidak ada pemasok yang cocok dengan pencarian "<strong class="text-ink"></strong>"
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

            let noMatchMobile = document.getElementById('noMatchMobilePem');
            if (visibleCount === 0 && cards.length > 0) {
                if (!noMatchMobile) {
                    noMatchMobile = document.createElement('div');
                    noMatchMobile.id = 'noMatchMobilePem';
                    noMatchMobile.className = 'text-center py-8 text-ink-muted text-sm';
                    noMatchMobile.innerHTML = `
                        <i class="bi bi-search text-2xl block mb-2 text-ink-secondary"></i>
                        Tidak ada pemasok yang cocok dengan "<strong class="text-ink"></strong>"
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

    // Edit Pemasok Modal Handler
    const modalEditPemEl = document.getElementById('modalEditPemasok');
    const formEditPem = document.getElementById('formEditPemasok');
    const editNamaPem = document.getElementById('edit_nama_pemasok');
    const editKontakPem = document.getElementById('edit_kontak_pemasok');
    const editAlamatPem = document.getElementById('edit_alamat_pemasok');

    document.querySelectorAll('.btn-edit-pemasok').forEach(btn => {
        btn.addEventListener('click', function() {
            const id = this.getAttribute('data-id');
            if (formEditPem) formEditPem.action = '<?= site_url("pemasok/update/"); ?>' + id;
            if (editNamaPem) editNamaPem.value = this.getAttribute('data-nama') || '';
            if (editKontakPem) editKontakPem.value = this.getAttribute('data-kontak') || '';
            if (editAlamatPem) editAlamatPem.value = this.getAttribute('data-alamat') || '';

            if (modalEditPemEl && window.MBModal) {
                window.MBModal.open(modalEditPemEl);
            }
        });
    });
});
</script>

<?php if (!empty($is_admin)): ?>
<!-- MODAL 1: Tambah Pemasok Baru -->
<div class="mb-modal" id="modalTambahPemasok" role="dialog" aria-modal="true" aria-labelledby="modalTambahPemasokLabel" aria-hidden="true">
    <div class="mb-modal-dialog">
        <div class="mb-modal-content">
            <div class="mb-modal-header">
                <h5 class="mb-modal-title" id="modalTambahPemasokLabel">
                    <i class="bi bi-truck text-red-500"></i> Tambah Pemasok Baru
                </h5>
                <button type="button" class="mb-modal-close" data-mb-modal-close aria-label="Tutup">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>
            <?= form_open('pemasok/store', ['id' => 'formTambahPemasok']); ?>
                <div class="mb-modal-body space-y-4">
                    <div>
                        <label class="mb-label">Nama Pemasok / Badan Usaha <span class="text-red-500">*</span></label>
                        <input type="text" name="nama_pemasok" class="mb-input" placeholder="Contoh: PT. Sumber Makmur Perkasa" required>
                    </div>
                    <div>
                        <label class="mb-label">Nomor Telepon / Kontak <span class="text-red-500">*</span></label>
                        <input type="text" name="kontak" class="mb-input" placeholder="Contoh: 0812-3456-7890 / (021) 555-1234" required>
                    </div>
                    <div>
                        <label class="mb-label">Alamat Lengkap</label>
                        <textarea name="alamat" class="mb-textarea" rows="3" placeholder="Alamat kantor atau gudang suplai..."></textarea>
                    </div>
                </div>
                <div class="mb-modal-footer">
                    <button type="button" class="mb-btn mb-btn-secondary px-4" data-mb-modal-close>Batal</button>
                    <button type="submit" class="mb-btn mb-btn-brand px-5">
                        <i class="bi bi-save"></i> Simpan Pemasok
                    </button>
                </div>
            <?= form_close(); ?>
        </div>
    </div>
</div>

<!-- MODAL 2: Edit Pemasok -->
<div class="mb-modal" id="modalEditPemasok" role="dialog" aria-modal="true" aria-labelledby="modalEditPemasokLabel" aria-hidden="true">
    <div class="mb-modal-dialog">
        <div class="mb-modal-content">
            <div class="mb-modal-header">
                <h5 class="mb-modal-title" id="modalEditPemasokLabel">
                    <i class="bi bi-pencil-square text-red-500"></i> Edit Pemasok
                </h5>
                <button type="button" class="mb-modal-close" data-mb-modal-close aria-label="Tutup">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>
            <form method="POST" action="" id="formEditPemasok">
                <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                <div class="mb-modal-body space-y-4">
                    <div>
                        <label class="mb-label">Nama Pemasok / Badan Usaha <span class="text-red-500">*</span></label>
                        <input type="text" name="nama_pemasok" id="edit_nama_pemasok" class="mb-input" required>
                    </div>
                    <div>
                        <label class="mb-label">Nomor Telepon / Kontak <span class="text-red-500">*</span></label>
                        <input type="text" name="kontak" id="edit_kontak_pemasok" class="mb-input" required>
                    </div>
                    <div>
                        <label class="mb-label">Alamat Lengkap</label>
                        <textarea name="alamat" id="edit_alamat_pemasok" class="mb-textarea" rows="3"></textarea>
                    </div>
                </div>
                <div class="mb-modal-footer">
                    <button type="button" class="mb-btn mb-btn-secondary px-4" data-mb-modal-close>Batal</button>
                    <button type="submit" class="mb-btn mb-btn-brand px-5">
                        <i class="bi bi-check-lg"></i> Perbarui Pemasok
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endif; ?>
