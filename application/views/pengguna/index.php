<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-3 mb-6">
    <div>
        <h2 class="text-xl sm:text-2xl font-bold mb-1 text-ink tracking-[-0.01em]">
            Manajemen Pengguna &amp; Hak Akses
        </h2>
        <p class="text-ink-muted text-xs sm:text-sm mb-0">
            Kelola akun Administrator dan Petugas Gudang beserta pembatasan hak akses (RBAC).
        </p>
    </div>
    <div class="flex items-center gap-2">
        <button type="button" class="mb-btn mb-btn-sm mb-btn-brand px-3 py-1.5 shadow-sm" data-mb-modal-open="#modalTambahPengguna">
            <i class="bi bi-person-plus-fill"></i> Tambah Pengguna
        </button>
    </div>
</div>

<!-- Role Policy Info Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-3 mb-6">
    <div class="mb-card p-4 flex items-start gap-3">
        <div class="rounded-lg flex items-center justify-center text-red-500 shrink-0"
             style="width: 38px; height: 38px; background-color: var(--mb-brand-subtle); border: 1px solid var(--mb-brand-border);">
            <i class="bi bi-shield-lock-fill text-lg"></i>
        </div>
        <div class="min-w-0">
            <div class="flex items-center gap-2 mb-1">
                <span class="font-bold text-sm text-ink">Administrator</span>
                <span class="badge-soft badge-soft-danger font-mono text-[0.68rem]"><?= (int)($stats['admin'] ?? 0); ?> Akun</span>
            </div>
            <p class="text-ink-muted text-xs mb-0">
                Kontrol penuh: kelola master data (Produk, Kategori, Pemasok), hapus batch, laporan &amp; ekspor, manajemen pengguna, pengaturan sistem, dan backup database.
            </p>
        </div>
    </div>
    <div class="mb-card p-4 flex items-start gap-3">
        <div class="rounded-lg flex items-center justify-center text-blue-500 shrink-0"
             style="width: 38px; height: 38px; background-color: var(--mb-info-subtle); border: 1px solid rgba(59, 130, 246, 0.2);">
            <i class="bi bi-person-badge-fill text-lg"></i>
        </div>
        <div class="min-w-0">
            <div class="flex items-center gap-2 mb-1">
                <span class="font-bold text-sm text-ink">Petugas Gudang</span>
                <span class="badge-soft badge-soft-primary font-mono text-[0.68rem]"><?= (int)($stats['petugas'] ?? 0); ?> Akun</span>
            </div>
            <p class="text-ink-muted text-xs mb-0">
                Operasional harian: scan QR, catat stok masuk/keluar/opname, registrasi batch, lihat katalog &amp; unduh label QR. Tanpa akses hapus master, laporan massal, dan pengaturan sistem.
            </p>
        </div>
    </div>
</div>

<div class="table-card mb-6">
    <!-- Toolbar -->
    <div class="table-toolbar">
        <div class="table-search-input">
            <i class="bi bi-search"></i>
            <input type="text" id="userSearchInput" class="mb-input" placeholder="Cari nama, email, atau peran (admin / petugas)...">
        </div>
        <div class="flex items-center gap-2">
            <span class="badge-soft badge-soft-secondary" id="userCountBadge">
                <i class="bi bi-people"></i> Total <?= count($users); ?> Pengguna
            </span>
        </div>
    </div>

    <!-- 1. Desktop Table -->
    <div class="overflow-x-auto hidden md:block">
        <table class="table-modern" id="userTable">
            <thead>
                <tr>
                    <th class="!text-center" style="width: 50px;">No</th>
                    <th>Pengguna</th>
                    <th>Email Login</th>
                    <th class="!text-center" style="width: 130px;">Peran (Role)</th>
                    <th class="!text-center" style="width: 120px;">Mutasi Dicatat</th>
                    <th class="!text-center" style="width: 100px;">Total Login</th>
                    <th class="!text-center" style="width: 100px;">Aksi</th>
                </tr>
            </thead>
            <tbody id="userTableBody">
                <?php $no = 1; foreach ($users as $u): ?>
                    <?php
                        $isSelf = ((int)$u['id'] === (int)$user['id']);
                        $uIsAdmin = (strtolower($u['role']) === 'admin');
                    ?>
                    <tr class="user-row" data-search="<?= strtolower(html_escape($u['name'] . ' ' . $u['email'] . ' ' . $u['role'])); ?>">
                        <td class="text-center text-ink-muted font-semibold tabular-nums"><?= $no++; ?></td>
                        <td>
                            <div class="flex items-center gap-2.5">
                                <div class="rounded-full flex items-center justify-center font-bold overflow-hidden shrink-0"
                                     style="width: 34px; height: 34px; background-color: <?= $uIsAdmin ? 'var(--mb-brand-subtle)' : 'var(--mb-info-subtle)'; ?>; color: <?= $uIsAdmin ? 'var(--mb-brand)' : '#3b82f6'; ?>; font-size: 0.82rem;">
                                    <?php if (!empty($u['avatar']) && file_exists(FCPATH . 'uploads/avatar/' . $u['avatar'])): ?>
                                        <img src="<?= base_url('uploads/avatar/' . $u['avatar']); ?>" alt="Avatar" class="w-full h-full object-cover">
                                    <?php else: ?>
                                        <?= strtoupper(substr($u['name'] ?? 'U', 0, 1)); ?>
                                    <?php endif; ?>
                                </div>
                                <div>
                                    <div class="font-semibold text-ink text-[0.88rem] flex items-center gap-1.5">
                                        <span><?= html_escape($u['name']); ?></span>
                                        <?php if ($isSelf): ?>
                                            <span class="badge-soft badge-soft-success text-[0.65rem] px-1.5 py-0.5">Akun Anda</span>
                                        <?php endif; ?>
                                    </div>
                                    <div class="text-ink-muted text-[0.72rem]">
                                        Terdaftar: <?= !empty($u['created_at']) ? format_date_by_preference($u['created_at'], null, false) : '-'; ?>
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="font-mono text-xs text-ink-muted"><?= html_escape($u['email']); ?></span>
                        </td>
                        <td class="text-center">
                            <?php if ($uIsAdmin): ?>
                                <span class="badge-soft badge-soft-danger font-mono text-[0.72rem]">
                                    <span class="badge-dot dot-danger"></span> ADMIN
                                </span>
                            <?php else: ?>
                                <span class="badge-soft badge-soft-primary font-mono text-[0.72rem]">
                                    <span class="badge-dot dot-info"></span> PETUGAS
                                </span>
                            <?php endif; ?>
                        </td>
                        <td class="text-center">
                            <span class="font-mono font-semibold tabular-nums text-xs text-ink">
                                <?= number_format($u['total_transaksi'] ?? 0); ?> <span class="text-ink-muted font-normal">trx</span>
                            </span>
                        </td>
                        <td class="text-center">
                            <span class="badge-soft badge-soft-secondary font-mono tabular-nums text-xs">
                                <?= number_format($u['total_login'] ?? 0); ?>x
                            </span>
                        </td>
                        <td class="text-center">
                            <div class="inline-flex items-center gap-1">
                                <button type="button" class="table-action-btn btn-edit btn-edit-user" title="Edit Pengguna"
                                        data-id="<?= $u['id']; ?>"
                                        data-name="<?= html_escape($u['name']); ?>"
                                        data-email="<?= html_escape($u['email']); ?>"
                                        data-role="<?= html_escape(strtolower($u['role'])); ?>"
                                        data-self="<?= $isSelf ? '1' : '0'; ?>">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <?php if (!$isSelf): ?>
                                    <a href="<?= site_url('pengguna/delete/' . $u['id']); ?>"
                                       class="table-action-btn btn-delete btn-delete-confirm"
                                       title="Hapus Pengguna"
                                       data-confirm-name="<?= html_escape($u['name']); ?>"
                                       data-confirm-text="Hapus akun pengguna '<?= html_escape($u['name']); ?>' (<?= html_escape($u['email']); ?>)? Pengguna tidak akan bisa login lagi.">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                <?php else: ?>
                                    <span class="table-action-btn opacity-40 cursor-not-allowed" title="Tidak dapat menghapus akun sendiri">
                                        <i class="bi bi-lock"></i>
                                    </span>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <!-- 2. Mobile Cards -->
    <div class="mobile-card-list md:hidden p-3" id="userMobileCards">
        <?php foreach ($users as $u): ?>
            <?php
                $isSelf = ((int)$u['id'] === (int)$user['id']);
                $uIsAdmin = (strtolower($u['role']) === 'admin');
            ?>
            <div class="mobile-data-card user-card-item" data-search="<?= strtolower(html_escape($u['name'] . ' ' . $u['email'] . ' ' . $u['role'])); ?>">
                <div class="mobile-card-header">
                    <?php if ($uIsAdmin): ?>
                        <span class="badge-soft badge-soft-danger font-mono text-[0.7rem]"><span class="badge-dot dot-danger"></span> ADMIN</span>
                    <?php else: ?>
                        <span class="badge-soft badge-soft-primary font-mono text-[0.7rem]"><span class="badge-dot dot-info"></span> PETUGAS</span>
                    <?php endif; ?>
                    <?php if ($isSelf): ?>
                        <span class="badge-soft badge-soft-success text-[0.68rem]">Akun Anda</span>
                    <?php else: ?>
                        <span class="text-ink-muted text-[0.72rem] font-mono"><?= number_format($u['total_login'] ?? 0); ?>x login</span>
                    <?php endif; ?>
                </div>

                <div class="mobile-card-body mb-2">
                    <div class="rounded-full flex items-center justify-center font-bold overflow-hidden shrink-0"
                         style="width: 44px; height: 44px; background-color: <?= $uIsAdmin ? 'var(--mb-brand-subtle)' : 'var(--mb-info-subtle)'; ?>; color: <?= $uIsAdmin ? 'var(--mb-brand)' : '#3b82f6'; ?>;">
                        <?= strtoupper(substr($u['name'] ?? 'U', 0, 1)); ?>
                    </div>
                    <div class="mobile-card-content">
                        <div class="mobile-card-title"><?= html_escape($u['name']); ?></div>
                        <div class="mobile-card-subtitle font-mono text-xs"><?= html_escape($u['email']); ?></div>
                        <div class="text-ink-muted text-[0.72rem] mt-1">
                            <?= number_format($u['total_transaksi'] ?? 0); ?> transaksi mutasi dicatat
                        </div>
                    </div>
                </div>

                <div class="mobile-card-actions">
                    <button type="button" class="mb-btn mb-btn-outline btn-edit-user"
                            data-id="<?= $u['id']; ?>"
                            data-name="<?= html_escape($u['name']); ?>"
                            data-email="<?= html_escape($u['email']); ?>"
                            data-role="<?= html_escape(strtolower($u['role'])); ?>"
                            data-self="<?= $isSelf ? '1' : '0'; ?>">
                        <i class="bi bi-pencil"></i> Edit
                    </button>
                    <?php if (!$isSelf): ?>
                        <a href="<?= site_url('pengguna/delete/' . $u['id']); ?>"
                           class="mb-btn mb-btn-outline-danger btn-delete-confirm"
                           data-confirm-name="<?= html_escape($u['name']); ?>"
                           data-confirm-text="Hapus akun pengguna '<?= html_escape($u['name']); ?>'?">
                            <i class="bi bi-trash"></i> Hapus
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('userSearchInput');
    const countBadge = document.getElementById('userCountBadge');
    const rows = document.querySelectorAll('.user-row');
    const cards = document.querySelectorAll('.user-card-item');

    if (searchInput) {
        searchInput.addEventListener('input', function() {
            const query = this.value.toLowerCase().trim();
            let visible = 0;
            rows.forEach(r => {
                const match = (r.getAttribute('data-search') || '').includes(query);
                r.style.display = match ? '' : 'none';
                if (match) visible++;
            });
            cards.forEach(c => {
                const match = (c.getAttribute('data-search') || '').includes(query);
                c.style.display = match ? '' : 'none';
            });
            if (countBadge) {
                countBadge.innerHTML = query
                    ? `<i class="bi bi-people"></i> ${visible} Ditemukan`
                    : `<i class="bi bi-people"></i> Total ${rows.length} Pengguna`;
            }
        });
    }

    const modalEdit = document.getElementById('modalEditPengguna');
    const formEdit = document.getElementById('formEditPengguna');
    const editName = document.getElementById('edit_user_name');
    const editEmail = document.getElementById('edit_user_email');
    const editRole = document.getElementById('edit_user_role');
    const editPassword = document.getElementById('edit_user_password');
    const selfRoleNote = document.getElementById('edit_self_role_note');

    document.querySelectorAll('.btn-edit-user').forEach(btn => {
        btn.addEventListener('click', function() {
            const id = this.getAttribute('data-id');
            const isSelf = this.getAttribute('data-self') === '1';

            if (formEdit) formEdit.action = '<?= site_url("pengguna/update/"); ?>' + id;
            if (editName) editName.value = this.getAttribute('data-name') || '';
            if (editEmail) editEmail.value = this.getAttribute('data-email') || '';
            if (editRole) {
                editRole.value = this.getAttribute('data-role') || 'petugas';
                editRole.disabled = isSelf;
            }
            if (selfRoleNote) {
                selfRoleNote.classList.toggle('hidden', !isSelf);
            }
            if (editPassword) editPassword.value = '';

            // Ensure hidden fallback submits role if select is disabled for self
            let hiddenRole = document.getElementById('edit_user_role_hidden');
            if (isSelf) {
                if (!hiddenRole && formEdit) {
                    hiddenRole = document.createElement('input');
                    hiddenRole.type = 'hidden';
                    hiddenRole.name = 'role';
                    hiddenRole.id = 'edit_user_role_hidden';
                    formEdit.appendChild(hiddenRole);
                }
                if (hiddenRole) hiddenRole.value = 'admin';
            } else if (hiddenRole) {
                hiddenRole.remove();
            }

            if (modalEdit && window.MBModal) {
                window.MBModal.open(modalEdit);
            }
        });
    });
});
</script>

<!-- MODAL 1: Tambah Pengguna -->
<div class="mb-modal" id="modalTambahPengguna" role="dialog" aria-modal="true" aria-labelledby="modalTambahPenggunaLabel" aria-hidden="true">
    <div class="mb-modal-dialog">
        <div class="mb-modal-content">
            <div class="mb-modal-header">
                <h5 class="mb-modal-title" id="modalTambahPenggunaLabel">
                    <i class="bi bi-person-plus-fill text-red-500"></i> Tambah Pengguna Baru
                </h5>
                <button type="button" class="mb-modal-close" data-mb-modal-close aria-label="Tutup">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>
            <?= form_open('pengguna/store', ['id' => 'formTambahPengguna']); ?>
                <div class="mb-modal-body space-y-4">
                    <div>
                        <label class="mb-label">Nama Lengkap <span class="text-red-500">*</span></label>
                        <input type="text" name="name" class="mb-input" placeholder="Contoh: Budi Santoso" required>
                    </div>
                    <div>
                        <label class="mb-label">Alamat Email Login <span class="text-red-500">*</span></label>
                        <input type="email" name="email" class="mb-input" placeholder="contoh@gudang.com" required>
                    </div>
                    <div>
                        <label class="mb-label">Peran / Hak Akses (Role) <span class="text-red-500">*</span></label>
                        <select name="role" class="mb-select" required>
                            <option value="petugas" selected>Petugas Gudang (Operasional Harian)</option>
                            <option value="admin">Administrator (Akses Penuh)</option>
                        </select>
                    </div>
                    <div>
                        <label class="mb-label">Kata Sandi Awal <span class="text-red-500">*</span></label>
                        <input type="password" name="password" class="mb-input" minlength="6" placeholder="Minimal 6 karakter" required>
                    </div>
                </div>
                <div class="mb-modal-footer">
                    <button type="button" class="mb-btn mb-btn-secondary px-4" data-mb-modal-close>Batal</button>
                    <button type="submit" class="mb-btn mb-btn-brand px-5">
                        <i class="bi bi-save"></i> Simpan Pengguna
                    </button>
                </div>
            <?= form_close(); ?>
        </div>
    </div>
</div>

<!-- MODAL 2: Edit Pengguna -->
<div class="mb-modal" id="modalEditPengguna" role="dialog" aria-modal="true" aria-labelledby="modalEditPenggunaLabel" aria-hidden="true">
    <div class="mb-modal-dialog">
        <div class="mb-modal-content">
            <div class="mb-modal-header">
                <h5 class="mb-modal-title" id="modalEditPenggunaLabel">
                    <i class="bi bi-pencil-square text-red-500"></i> Edit Akun Pengguna
                </h5>
                <button type="button" class="mb-modal-close" data-mb-modal-close aria-label="Tutup">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>
            <form method="POST" action="" id="formEditPengguna">
                <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                <div class="mb-modal-body space-y-4">
                    <div>
                        <label class="mb-label">Nama Lengkap <span class="text-red-500">*</span></label>
                        <input type="text" name="name" id="edit_user_name" class="mb-input" required>
                    </div>
                    <div>
                        <label class="mb-label">Alamat Email Login <span class="text-red-500">*</span></label>
                        <input type="email" name="email" id="edit_user_email" class="mb-input" required>
                    </div>
                    <div>
                        <label class="mb-label">Peran / Hak Akses (Role) <span class="text-red-500">*</span></label>
                        <select name="role" id="edit_user_role" class="mb-select" required>
                            <option value="petugas">Petugas Gudang (Operasional Harian)</option>
                            <option value="admin">Administrator (Akses Penuh)</option>
                        </select>
                        <div id="edit_self_role_note" class="text-ink-muted text-[0.72rem] mt-1 hidden">
                            <i class="bi bi-info-circle mr-1"></i> Anda tidak dapat menurunkan peran akun Anda sendiri.
                        </div>
                    </div>
                    <div>
                        <label class="mb-label">Reset Kata Sandi (Opsional)</label>
                        <input type="password" name="password" id="edit_user_password" class="mb-input" minlength="6" placeholder="Kosongkan jika tidak ingin mengubah kata sandi">
                    </div>
                </div>
                <div class="mb-modal-footer">
                    <button type="button" class="mb-btn mb-btn-secondary px-4" data-mb-modal-close>Batal</button>
                    <button type="submit" class="mb-btn mb-btn-brand px-5">
                        <i class="bi bi-check-lg"></i> Perbarui Pengguna
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
