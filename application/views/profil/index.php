<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<div class="w-full">
    <!-- Page Header & Action Bar -->
    <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-3 mb-6">
        <div>
            <div class="flex flex-wrap items-center gap-2 mb-1">
                <h1 class="text-xl sm:text-2xl font-bold mb-0 text-ink tracking-[-0.01em]">Profil Saya &amp; Pengaturan Akun</h1>
                <span class="badge-soft badge-soft-success px-2.5 py-1 text-[0.72rem]">
                    <span class="badge-dot dot-success"></span> Akun Terverifikasi
                </span>
            </div>
            <p class="text-ink-muted text-xs sm:text-sm mb-0">Kelola identitas operator inventaris, kredensial keamanan akun, dan preferensi antarmuka personal.</p>
        </div>
    </div>

    <!-- Profile Hero Card (Identity & Quick Stats) -->
    <div class="profile-hero-card">
        <div class="flex flex-col md:flex-row items-center gap-6">
            <div class="text-center md:text-left shrink-0">
                <!-- Interactive Avatar Container -->
                <div class="profile-avatar-container mx-auto md:mx-0">
                    <div class="profile-avatar-frame" id="avatar-frame">
                        <?php if (!empty($user['avatar']) && file_exists(FCPATH . 'uploads/avatar/' . $user['avatar'])): ?>
                            <img src="<?= base_url('uploads/avatar/' . $user['avatar']); ?>" alt="<?= html_escape($user['name']); ?>" id="avatar-preview-img">
                            <div class="profile-avatar-fallback hidden" id="avatar-preview-fallback">
                                <?= strtoupper(substr($user['name'] ?? 'U', 0, 1)); ?>
                            </div>
                        <?php else: ?>
                            <img src="" alt="Avatar" id="avatar-preview-img" class="hidden">
                            <div class="profile-avatar-fallback" id="avatar-preview-fallback">
                                <?= strtoupper(substr($user['name'] ?? 'U', 0, 1)); ?>
                            </div>
                        <?php endif; ?>
                    </div>
                    <label for="avatar-input" class="profile-avatar-overlay" title="Klik untuk mengunggah foto baru">
                        <i class="bi bi-camera-fill text-lg"></i>
                        <span>Ubah</span>
                    </label>
                    <label for="avatar-input" class="profile-avatar-badge" title="Ganti Foto Profil">
                        <i class="bi bi-camera"></i>
                    </label>
                </div>
            </div>

            <div class="flex-1 text-center md:text-left min-w-0">
                <div class="flex flex-wrap items-center justify-center md:justify-start gap-2 mb-1.5">
                    <h2 class="text-xl font-bold mb-0 text-ink" id="hero-display-name"><?= html_escape($user['name']); ?></h2>
                    <span class="badge-soft <?= !empty($is_admin) ? 'badge-soft-danger' : 'badge-soft-primary'; ?> font-mono font-bold text-[0.72rem] px-2.5 py-0.5">
                        <?= strtoupper($user['role'] ?? 'OPERATOR'); ?>
                    </span>
                </div>
                <div class="text-ink-muted text-xs sm:text-sm mb-3" id="hero-display-email">
                    <i class="bi bi-envelope mr-1"></i> <span><?= html_escape($user['email']); ?></span>
                </div>

                <!-- Avatar Quick Actions & Format Hints -->
                <div class="flex flex-wrap items-center justify-center md:justify-start gap-2">
                    <label for="avatar-input" class="mb-btn mb-btn-sm mb-btn-outline py-1 px-2.5 rounded-full text-[0.72rem] cursor-pointer">
                        <i class="bi bi-upload mr-1"></i> Pilih Foto Baru
                    </label>
                    <button type="button" class="mb-btn mb-btn-sm mb-btn-outline-danger py-1 px-2.5 rounded-full text-[0.72rem] <?= empty($user['avatar']) ? 'hidden' : ''; ?>" id="btn-remove-avatar">
                        <i class="bi bi-trash3 mr-1"></i> Hapus Foto
                    </button>
                    <span class="text-ink-muted text-[0.7rem]">(JPG, PNG, WebP maks. 2MB)</span>
                </div>
            </div>

            <!-- Operator Telemetry Stat Pills -->
            <div class="w-full lg:w-auto lg:ml-auto">
                <div class="flex flex-wrap justify-center md:justify-end gap-2.5">
                    <div class="profile-stat-box text-center md:text-left">
                        <span class="profile-stat-label">Aktivitas Transaksi</span>
                        <span class="profile-stat-value tabular-nums !text-blue-500"><?= number_format($stats['total_actions'] ?? 0); ?></span>
                    </div>
                    <div class="profile-stat-box text-center md:text-left">
                        <span class="profile-stat-label">Total Login</span>
                        <span class="profile-stat-value tabular-nums !text-emerald-500"><?= number_format($stats['total_login'] ?? 1); ?>x</span>
                    </div>
                    <div class="profile-stat-box text-center md:text-left">
                        <span class="profile-stat-label">Bergabung</span>
                        <span class="profile-stat-value text-[0.88rem]"><?= date('M Y', strtotime($user['created_at'])); ?></span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Mobile Quick Tab Selector (< 768px) -->
    <div class="md:hidden mb-3">
        <label class="block text-[0.68rem] font-bold text-ink-muted uppercase tracking-[0.05em] mb-1">
            <i class="bi bi-segmented-nav mr-1 text-red-500"></i> Menu Profil Operator:
        </label>
        <div class="mb-input-group shadow-sm">
            <span class="mb-input-addon !text-red-500">
                <i class="bi bi-person-gear"></i>
            </span>
            <select class="mb-select font-semibold text-[0.85rem]" id="mobile-profile-tab-dropdown">
                <option value="tab-info" selected>👤 Informasi Akun Operator</option>
                <option value="tab-security">🔒 Keamanan &amp; Kata Sandi</option>
                <option value="tab-session">💻 Sesi &amp; Audit Log</option>
            </select>
        </div>
    </div>

    <!-- Segmented Navigation Tabs -->
    <div class="report-tabs-container mb-6">
        <button type="button" class="report-tab-btn active" data-tab="tab-info">
            <i class="bi bi-person-badge"></i> Informasi Akun Operator
        </button>
        <button type="button" class="report-tab-btn" data-tab="tab-security">
            <i class="bi bi-shield-lock"></i> Keamanan &amp; Kata Sandi
        </button>
        <button type="button" class="report-tab-btn" data-tab="tab-session">
            <i class="bi bi-laptop"></i> Sesi &amp; Audit Log
        </button>
    </div>

    <!-- TAB 1: INFORMASI AKUN OPERATOR -->
    <div class="report-tab-content mb-tab-pane active" id="tab-info">
        <div class="settings-section-card">
            <div class="settings-section-header">
                <div>
                    <h3 class="settings-section-title mb-1">Informasi Identitas Operator</h3>
                    <p class="settings-section-subtitle mb-0">Informasi nama lengkap dan email resmi yang terdaftar pada sistem pergudangan.</p>
                </div>
                <span class="sku-badge text-xs px-2.5 py-1">UID: #<?= $user['id']; ?></span>
            </div>
            <div class="p-6">
                <form id="profile-form" enctype="multipart/form-data">
                    <input type="file" name="avatar" id="avatar-input" class="hidden" accept="image/jpeg,image/png,image/webp">
                    <input type="hidden" name="delete_avatar" id="delete-avatar-flag" value="0">

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-5">
                        <div>
                            <label class="mb-label text-xs" for="prof-name">Nama Lengkap Operator <span class="text-red-500">*</span></label>
                            <div class="mb-input-group">
                                <span class="mb-input-addon"><i class="bi bi-person"></i></span>
                                <input type="text" name="name" id="prof-name" class="mb-input" value="<?= html_escape($user['name']); ?>" required placeholder="Masukkan nama lengkap">
                            </div>
                            <div class="text-xs text-ink-muted mt-1">Nama ini akan tercantum pada setiap catatan mutasi barang dan laporan audit.</div>
                        </div>

                        <div>
                            <label class="mb-label text-xs" for="prof-email">Alamat Email Resmi <span class="text-red-500">*</span></label>
                            <div class="mb-input-group">
                                <span class="mb-input-addon"><i class="bi bi-envelope"></i></span>
                                <input type="email" name="email" id="prof-email" class="mb-input" value="<?= html_escape($user['email']); ?>" required placeholder="nama@perusahaan.com">
                            </div>
                            <div class="text-xs text-ink-muted mt-1">Digunakan untuk keperluan autentikasi login dan pengiriman digest laporan harian.</div>
                        </div>

                        <div>
                            <label class="mb-label text-xs">Peran / Hak Akses Sistem</label>
                            <div class="mb-input-group">
                                <span class="mb-input-addon"><i class="bi bi-shield-check"></i></span>
                                <input type="text" class="mb-input" value="<?= ucfirst($user['role']); ?> (Hak Penuh Operasional)" readonly disabled>
                            </div>
                            <div class="text-xs text-ink-muted mt-1">Peran hak akses hanya dapat diubah oleh Administrator Utama sistem.</div>
                        </div>

                        <div>
                            <label class="mb-label text-xs">Tanggal Pendaftaran Akun</label>
                            <div class="mb-input-group">
                                <span class="mb-input-addon"><i class="bi bi-calendar3"></i></span>
                                <input type="text" class="mb-input" value="<?= format_date_by_preference($user['created_at']); ?> (<?= date('H:i:s', strtotime($user['created_at'])); ?> WIB)" readonly disabled>
                            </div>
                            <div class="text-xs text-ink-muted mt-1">Waktu pertama kali akun operator dibuat di basis data.</div>
                        </div>
                    </div>

                    <!-- Staged Avatar Notification Banner -->
                    <div id="staged-avatar-banner" class="mb-alert mb-alert-info py-2.5 px-3 hidden mb-5 justify-between">
                        <div class="flex items-center gap-2 text-xs">
                            <i class="bi bi-info-circle-fill text-lg shrink-0"></i>
                            <span>Foto avatar baru siap disimpan. Jangan lupa klik <strong>Simpan Perubahan Profil</strong>.</span>
                        </div>
                        <button type="button" class="mb-btn mb-btn-sm mb-btn-outline py-0.5 px-2.5 text-xs" id="btn-cancel-avatar-stage">Batal</button>
                    </div>

                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pt-4 border-t border-line">
                        <div class="text-ink-muted text-xs">
                            <i class="bi bi-clock-history mr-1"></i> Terakhir diperbarui: <span class="tabular-nums"><?= format_date_by_preference($user['updated_at'] ?? $user['created_at']); ?></span>
                        </div>
                        <button type="submit" class="mb-btn mb-btn-primary px-5 rounded-full" id="btn-save-profile">
                            <i class="bi bi-check2"></i> Simpan Perubahan Profil
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- TAB 2: KEAMANAN & KATA SANDI -->
    <div class="report-tab-content mb-tab-pane hidden" id="tab-security">
        <div class="settings-section-card">
            <div class="settings-section-header">
                <div>
                    <h3 class="settings-section-title mb-1">Kredensial &amp; Kata Sandi Akun</h3>
                    <p class="settings-section-subtitle mb-0">Pastikan akun Anda terlindungi dengan menggunakan kata sandi yang aman dan tidak mudah ditebak.</p>
                </div>
                <i class="bi bi-key-fill text-amber-500 text-2xl"></i>
            </div>
            <div class="p-6">
                <form id="password-form">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-5">
                        <!-- Current Password -->
                        <div>
                            <label class="mb-label text-xs" for="pass-current">Kata Sandi Saat Ini <span class="text-red-500">*</span></label>
                            <div class="mb-input-group">
                                <span class="mb-input-addon"><i class="bi bi-lock"></i></span>
                                <input type="password" name="current_password" id="pass-current" class="mb-input" required placeholder="Masukkan kata sandi lama">
                                <button type="button" class="mb-btn mb-btn-outline px-3 toggle-password-visibility" data-target="pass-current" title="Tampilkan / Sembunyikan">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                            <div class="text-xs text-ink-muted mt-1">Diperlukan untuk memverifikasi kepemilikan akun sah.</div>
                        </div>

                        <div class="hidden md:block"></div>

                        <!-- New Password -->
                        <div>
                            <label class="mb-label text-xs" for="pass-new">Kata Sandi Baru <span class="text-red-500">*</span></label>
                            <div class="mb-input-group">
                                <span class="mb-input-addon"><i class="bi bi-shield-plus"></i></span>
                                <input type="password" name="new_password" id="pass-new" class="mb-input" minlength="8" required placeholder="Minimal 8 karakter unik">
                                <button type="button" class="mb-btn mb-btn-outline px-3 toggle-password-visibility" data-target="pass-new" title="Tampilkan / Sembunyikan">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>

                            <!-- Realtime Password Strength Meter -->
                            <div class="pwd-strength-container mt-2">
                                <div class="flex justify-between items-center mb-1">
                                    <span class="text-ink-muted text-[0.7rem]">Kekuatan Sandi:</span>
                                    <span id="pwd-strength-label" class="font-bold text-[0.72rem] text-ink-muted">Belum Diisi</span>
                                </div>
                                <div class="pwd-strength-bars">
                                    <div class="pwd-strength-bar" id="pwd-bar-1"></div>
                                    <div class="pwd-strength-bar" id="pwd-bar-2"></div>
                                    <div class="pwd-strength-bar" id="pwd-bar-3"></div>
                                    <div class="pwd-strength-bar" id="pwd-bar-4"></div>
                                </div>
                            </div>
                        </div>

                        <!-- Confirm New Password -->
                        <div>
                            <label class="mb-label text-xs" for="pass-confirm">Konfirmasi Kata Sandi Baru <span class="text-red-500">*</span></label>
                            <div class="mb-input-group">
                                <span class="mb-input-addon"><i class="bi bi-shield-check"></i></span>
                                <input type="password" name="confirm_password" id="pass-confirm" class="mb-input" minlength="8" required placeholder="Ulangi kata sandi baru">
                                <button type="button" class="mb-btn mb-btn-outline px-3 toggle-password-visibility" data-target="pass-confirm" title="Tampilkan / Sembunyikan">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                            <div id="pwd-match-feedback" class="text-xs mt-1">
                                <span class="text-ink-muted"><i class="bi bi-dot"></i> Ketik ulang kata sandi baru untuk mencocokkan.</span>
                            </div>
                        </div>
                    </div>

                    <!-- Password Requirement Checklist -->
                    <div class="pwd-requirement-list mb-5">
                        <div class="pwd-req-item" id="req-len">
                            <i class="bi bi-circle"></i> Minimal 8 Karakter
                        </div>
                        <div class="pwd-req-item" id="req-case">
                            <i class="bi bi-circle"></i> Huruf Besar &amp; Huruf Kecil
                        </div>
                        <div class="pwd-req-item" id="req-num">
                            <i class="bi bi-circle"></i> Setidaknya 1 Angka (0-9)
                        </div>
                        <div class="pwd-req-item" id="req-sym">
                            <i class="bi bi-circle"></i> Karakter Spesial / Simbol (!@#$)
                        </div>
                    </div>

                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pt-4 border-t border-line">
                        <span class="text-ink-muted text-xs">
                            <i class="bi bi-shield-exclamation mr-1"></i> Setelah diperbarui, Anda tidak perlu login ulang pada sesi ini.
                        </span>
                        <button type="submit" class="mb-btn mb-btn-brand px-5 rounded-full" id="btn-save-password">
                            <i class="bi bi-lock-fill"></i> Perbarui Kata Sandi
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- TAB 3: SESI & AUDIT LOG -->
    <div class="report-tab-content mb-tab-pane hidden" id="tab-session">
        <div class="settings-section-card mb-6">
            <div class="settings-section-header">
                <div>
                    <h3 class="settings-section-title mb-1">Informasi Perangkat &amp; Sesi Aktif</h3>
                    <p class="settings-section-subtitle mb-0">Status sesi koneksi browser yang sedang digunakan untuk mengakses sistem gudang saat ini.</p>
                </div>
                <span class="badge-soft badge-soft-success px-2.5 py-1 text-xs">
                    <span class="badge-dot dot-success"></span> Sesi Aktif (Online)
                </span>
            </div>
            <div class="p-6">
                <div class="diag-metric-grid mb-5">
                    <div class="diag-metric-box">
                        <span class="diag-metric-lbl">Alamat IP Klien</span>
                        <span class="diag-metric-val"><?= html_escape($client_session['ip_address'] ?? '127.0.0.1'); ?></span>
                    </div>
                    <div class="diag-metric-box">
                        <span class="diag-metric-lbl">Status Hak Akses</span>
                        <span class="diag-metric-val uppercase !text-red-500"><?= html_escape($user['role'] ?? 'OPERATOR'); ?></span>
                    </div>
                    <div class="diag-metric-box">
                        <span class="diag-metric-lbl">Pembaruan Profil Terakhir</span>
                        <span class="diag-metric-val text-[0.82rem]"><?= date('d M Y, H:i', strtotime($stats['last_updated'])); ?> WIB</span>
                    </div>
                    <div class="diag-metric-box">
                        <span class="diag-metric-lbl">Protokol Keamanan</span>
                        <span class="diag-metric-val !text-emerald-500">CSRF Token Valid</span>
                    </div>
                </div>

                <div class="p-4 rounded-xl mb-5 bg-raised border border-line">
                    <div class="flex items-start gap-3">
                        <i class="bi bi-browser-chrome text-2xl text-ink-muted shrink-0"></i>
                        <div class="text-xs min-w-0">
                            <div class="font-bold mb-0.5 text-ink">Identifikasi Peramban (User Agent)</div>
                            <div class="text-ink-muted font-mono break-all text-[0.74rem]">
                                <?= html_escape($client_session['user_agent'] ?? '-'); ?>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pt-2">
                    <span class="text-ink-muted text-xs">
                        <i class="bi bi-shield-lock mr-1"></i> Jika merasa akun diakses pihak lain, segera perbarui kata sandi Anda.
                    </span>
                    <form action="<?= site_url('logout'); ?>" method="POST" class="m-0">
                        <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                        <button type="submit" class="mb-btn mb-btn-sm mb-btn-outline-danger px-4 rounded-full" onclick="sessionStorage.removeItem('mb_tab_auth');">
                            <i class="bi bi-box-arrow-right"></i> Keluar dari Sesi Ini
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const tabButtons = document.querySelectorAll('.report-tab-btn');
    const tabContents = document.querySelectorAll('.report-tab-content');
    const mobileDropdown = document.getElementById('mobile-profile-tab-dropdown');

    function switchProfileTab(targetId) {
        tabButtons.forEach(btn => {
            const isMatch = btn.getAttribute('data-tab') === targetId;
            btn.classList.toggle('active', isMatch);
            if (isMatch) {
                btn.scrollIntoView({ behavior: 'smooth', inline: 'center', block: 'nearest' });
            }
        });

        tabContents.forEach(content => {
            if (content.id === targetId) {
                content.classList.remove('hidden');
                content.classList.add('active');
            } else {
                content.classList.add('hidden');
                content.classList.remove('active');
            }
        });

        if (mobileDropdown && mobileDropdown.value !== targetId) {
            mobileDropdown.value = targetId;
        }

        if (window.history && window.history.replaceState) {
            window.history.replaceState(null, null, '#' + targetId);
        }
    }

    tabButtons.forEach(btn => {
        btn.addEventListener('click', function() {
            switchProfileTab(this.getAttribute('data-tab'));
        });
    });

    if (mobileDropdown) {
        mobileDropdown.addEventListener('change', function() {
            switchProfileTab(this.value);
        });
    }

    const initialHash = window.location.hash.replace('#', '');
    if (initialHash && document.getElementById(initialHash)) {
        switchProfileTab(initialHash);
    }

    // Avatar Selection, Preview, and Deletion Handling
    const avatarInput = document.getElementById('avatar-input');
    const avatarPreviewImg = document.getElementById('avatar-preview-img');
    const avatarPreviewFallback = document.getElementById('avatar-preview-fallback');
    const deleteAvatarFlag = document.getElementById('delete-avatar-flag');
    const btnRemoveAvatar = document.getElementById('btn-remove-avatar');
    const stagedAvatarBanner = document.getElementById('staged-avatar-banner');
    const btnCancelAvatarStage = document.getElementById('btn-cancel-avatar-stage');

    let originalAvatarSrc = avatarPreviewImg ? avatarPreviewImg.getAttribute('src') : '';
    let hadOriginalAvatar = Boolean(originalAvatarSrc && !avatarPreviewImg.classList.contains('hidden'));

    if (avatarInput) {
        avatarInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (!file) return;

            if (file.size > 2 * 1024 * 1024) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Ukuran Berkas Terlalu Besar',
                    text: 'Ukuran foto maksimal adalah 2MB. Silakan pilih foto dengan resolusi lebih kecil.'
                });
                avatarInput.value = '';
                return;
            }

            const reader = new FileReader();
            reader.onload = function(evt) {
                avatarPreviewImg.src = evt.target.result;
                avatarPreviewImg.classList.remove('hidden');
                if (avatarPreviewFallback) avatarPreviewFallback.classList.add('hidden');

                deleteAvatarFlag.value = '0';
                if (btnRemoveAvatar) btnRemoveAvatar.classList.remove('hidden');
                if (stagedAvatarBanner) stagedAvatarBanner.classList.remove('hidden');
            };
            reader.readAsDataURL(file);
        });
    }

    if (btnCancelAvatarStage) {
        btnCancelAvatarStage.addEventListener('click', function() {
            avatarInput.value = '';
            deleteAvatarFlag.value = '0';
            stagedAvatarBanner.classList.add('hidden');

            if (hadOriginalAvatar && originalAvatarSrc) {
                avatarPreviewImg.src = originalAvatarSrc;
                avatarPreviewImg.classList.remove('hidden');
                if (avatarPreviewFallback) avatarPreviewFallback.classList.add('hidden');
                if (btnRemoveAvatar) btnRemoveAvatar.classList.remove('hidden');
            } else {
                avatarPreviewImg.src = '';
                avatarPreviewImg.classList.add('hidden');
                if (avatarPreviewFallback) avatarPreviewFallback.classList.remove('hidden');
                if (btnRemoveAvatar) btnRemoveAvatar.classList.add('hidden');
            }
        });
    }

    if (btnRemoveAvatar) {
        btnRemoveAvatar.addEventListener('click', function() {
            Swal.fire({
                title: 'Hapus Foto Avatar?',
                text: 'Foto profil akan dihapus dan diganti dengan inisial nama Anda.',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Ya, Hapus',
                cancelButtonText: 'Batal',
                confirmButtonColor: '#dc2626'
            }).then((result) => {
                if (result.isConfirmed) {
                    avatarInput.value = '';
                    deleteAvatarFlag.value = '1';
                    avatarPreviewImg.src = '';
                    avatarPreviewImg.classList.add('hidden');
                    if (avatarPreviewFallback) avatarPreviewFallback.classList.remove('hidden');
                    btnRemoveAvatar.classList.add('hidden');
                    if (stagedAvatarBanner) stagedAvatarBanner.classList.add('hidden');
                }
            });
        });
    }

    // Profile Information Form Submission (AJAX)
    const profileForm = document.getElementById('profile-form');
    if (profileForm) {
        profileForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const btn = document.getElementById('btn-save-profile');
            const originalText = btn.innerHTML;
            btn.disabled = true;
            btn.innerHTML = '<span class="mb-spinner mr-1.5"></span> Menyimpan...';

            const formData = new FormData(this);
            formData.append(window.CSRF_TOKEN_NAME, window.CSRF_HASH);

            fetch(window.BASE_URL + 'api/profile/update', {
                method: 'POST',
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
                body: formData
            })
            .then(res => res.json())
            .then(res => {
                btn.disabled = false;
                btn.innerHTML = originalText;
                if (res.status) {
                    const heroName = document.getElementById('hero-display-name');
                    const heroEmailSpan = document.querySelector('#hero-display-email span');
                    if (heroName && res.data.name) heroName.textContent = res.data.name;
                    if (heroEmailSpan && res.data.email) heroEmailSpan.textContent = res.data.email;

                    if (res.data.avatar_url) {
                        hadOriginalAvatar = true;
                        originalAvatarSrc = res.data.avatar_url;
                    } else if (deleteAvatarFlag.value === '1') {
                        hadOriginalAvatar = false;
                        originalAvatarSrc = '';
                    }

                    if (stagedAvatarBanner) stagedAvatarBanner.classList.add('hidden');

                    Swal.fire({
                        icon: 'success',
                        title: 'Profil Diperbarui',
                        text: res.message || 'Perubahan profil berhasil disimpan.',
                        timer: 2000,
                        showConfirmButton: false
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal Menyimpan',
                        text: res.message || 'Terjadi kesalahan saat menyimpan profil.'
                    });
                }
            })
            .catch(() => {
                btn.disabled = false;
                btn.innerHTML = originalText;
                Swal.fire({
                    icon: 'error',
                    title: 'Kesalahan Sistem',
                    text: 'Tidak dapat menghubungi server.'
                });
            });
        });
    }

    // Password Visibility Toggles
    document.querySelectorAll('.toggle-password-visibility').forEach(btn => {
        btn.addEventListener('click', function() {
            const targetId = this.getAttribute('data-target');
            const targetInput = document.getElementById(targetId);
            if (!targetInput) return;

            const icon = this.querySelector('i');
            if (targetInput.type === 'password') {
                targetInput.type = 'text';
                icon.className = 'bi bi-eye-slash';
            } else {
                targetInput.type = 'password';
                icon.className = 'bi bi-eye';
            }
        });
    });

    // Password Strength Meter
    const passNew = document.getElementById('pass-new');
    const passConfirm = document.getElementById('pass-confirm');
    const strengthLabel = document.getElementById('pwd-strength-label');
    const bar1 = document.getElementById('pwd-bar-1');
    const bar2 = document.getElementById('pwd-bar-2');
    const bar3 = document.getElementById('pwd-bar-3');
    const bar4 = document.getElementById('pwd-bar-4');

    const reqLen = document.getElementById('req-len');
    const reqCase = document.getElementById('req-case');
    const reqNum = document.getElementById('req-num');
    const reqSym = document.getElementById('req-sym');
    const matchFeedback = document.getElementById('pwd-match-feedback');

    const evaluatePassword = () => {
        const val = passNew.value;
        const confVal = passConfirm.value;

        const hasLen = val.length >= 8;
        const hasCase = /[A-Z]/.test(val) && /[a-z]/.test(val);
        const hasNum = /[0-9]/.test(val);
        const hasSym = /[^A-Za-z0-9]/.test(val);

        const updateReq = (el, isMet) => {
            if (!el) return;
            if (isMet) {
                el.classList.add('met');
                el.querySelector('i').className = 'bi bi-check-circle-fill text-emerald-500';
            } else {
                el.classList.remove('met');
                el.querySelector('i').className = 'bi bi-circle text-ink-muted';
            }
        };

        updateReq(reqLen, hasLen);
        updateReq(reqCase, hasCase);
        updateReq(reqNum, hasNum);
        updateReq(reqSym, hasSym);

        const score = [hasLen, hasCase, hasNum, hasSym].filter(Boolean).length;

        [bar1, bar2, bar3, bar4].forEach(b => {
            if (b) b.className = 'pwd-strength-bar';
        });

        if (val.length === 0) {
            strengthLabel.textContent = 'Belum Diisi';
            strengthLabel.style.color = 'var(--mb-text-muted)';
        } else if (score <= 1) {
            strengthLabel.textContent = 'Lemah';
            strengthLabel.style.color = '#ef4444';
            if (bar1) bar1.classList.add('weak');
        } else if (score === 2) {
            strengthLabel.textContent = 'Cukup';
            strengthLabel.style.color = '#f59e0b';
            if (bar1) bar1.classList.add('fair');
            if (bar2) bar2.classList.add('fair');
        } else if (score === 3) {
            strengthLabel.textContent = 'Baik';
            strengthLabel.style.color = '#3b82f6';
            if (bar1) bar1.classList.add('good');
            if (bar2) bar2.classList.add('good');
            if (bar3) bar3.classList.add('good');
        } else {
            strengthLabel.textContent = 'Sangat Kuat';
            strengthLabel.style.color = '#10b981';
            [bar1, bar2, bar3, bar4].forEach(b => {
                if (b) b.classList.add('strong');
            });
        }

        if (confVal.length > 0) {
            if (val === confVal) {
                matchFeedback.innerHTML = '<span class="text-emerald-500 font-semibold"><i class="bi bi-check-circle-fill mr-1"></i> Konfirmasi kata sandi cocok.</span>';
            } else {
                matchFeedback.innerHTML = '<span class="text-red-500 font-semibold"><i class="bi bi-exclamation-triangle-fill mr-1"></i> Kata sandi belum cocok.</span>';
            }
        } else {
            matchFeedback.innerHTML = '<span class="text-ink-muted"><i class="bi bi-dot"></i> Ketik ulang kata sandi baru untuk mencocokkan.</span>';
        }
    };

    if (passNew) passNew.addEventListener('input', evaluatePassword);
    if (passConfirm) passConfirm.addEventListener('input', evaluatePassword);

    // Password Form Submission
    const passwordForm = document.getElementById('password-form');
    if (passwordForm) {
        passwordForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const nVal = passNew.value;
            const cVal = passConfirm.value;

            if (nVal !== cVal) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Kata Sandi Tidak Cocok',
                    text: 'Pastikan kata sandi baru dan konfirmasi yang Anda ketikkan identik.'
                });
                return;
            }

            if (nVal.length < 8) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Kata Sandi Terlalu Pendek',
                    text: 'Kata sandi minimal harus terdiri dari 8 karakter.'
                });
                return;
            }

            const btn = document.getElementById('btn-save-password');
            const originalText = btn.innerHTML;
            btn.disabled = true;
            btn.innerHTML = '<span class="mb-spinner mr-1.5"></span> Memperbarui...';

            const formData = new FormData(this);
            formData.append(window.CSRF_TOKEN_NAME, window.CSRF_HASH);

            fetch(window.BASE_URL + 'api/profile/password', {
                method: 'POST',
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
                body: formData
            })
            .then(res => res.json())
            .then(res => {
                btn.disabled = false;
                btn.innerHTML = originalText;
                if (res.status) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Kata Sandi Diperbarui',
                        text: res.message || 'Kredensial kata sandi berhasil diperbarui.',
                        timer: 2000,
                        showConfirmButton: false
                    });
                    passwordForm.reset();
                    evaluatePassword();
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal Memperbarui',
                        text: res.message || 'Kata sandi saat ini tidak sesuai.'
                    });
                }
            })
            .catch(() => {
                btn.disabled = false;
                btn.innerHTML = originalText;
                Swal.fire({
                    icon: 'error',
                    title: 'Kesalahan Sistem',
                    text: 'Gagal memproses pembaruan kata sandi.'
                });
            });
        });
    }
});
</script>
