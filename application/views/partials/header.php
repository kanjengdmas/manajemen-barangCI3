<header class="app-header">
    <!-- Left: Mobile Toggle & Live Status Pill -->
    <div class="header-left">
        <button type="button" class="btn-icon-quiet lg:hidden" id="sidebar-toggle-btn" aria-label="Buka Menu Navigasi">
            <i class="bi bi-list text-xl"></i>
        </button>

        <!-- Live Auto-Refresh Indicator -->
        <div class="live-indicator <?= (isset($settings['auto_refresh']) && $settings['auto_refresh'] == '1') ? '' : 'inactive'; ?>" id="header-live-badge" title="Auto-refresh background polling aktif (<?= $settings['refresh_interval'] ?? 5; ?>m)">
            <span class="live-dot"></span>
            <span class="hidden sm:inline">LIVE</span>
            <span class="text-ink-muted hidden md:inline text-[0.7rem]">(<?= $settings['refresh_interval'] ?? 5; ?>m)</span>
            <span class="text-ink-muted mx-1 hidden sm:inline">·</span>
            <span id="header-last-updated" class="tabular-nums whitespace-nowrap text-[0.72rem]"><span class="hidden sm:inline">Pembaruan: </span><span id="header-live-seconds"><?= date('H:i:s'); ?></span></span>
        </div>

        <!-- Manual Refresh Button -->
        <button type="button" class="btn-icon-quiet" id="btn-manual-refresh" title="Pembaruan Data Instan" aria-label="Segarkan Data">
            <i class="bi bi-arrow-clockwise text-xl"></i>
        </button>
    </div>

    <!-- Right: Clock, Theme Switch, & User Profile -->
    <div class="header-right">
        <!-- Live Clock -->
        <div class="hidden xl:flex items-center text-ink-muted text-xs tabular-nums whitespace-nowrap" id="header-live-clock">
            <i class="bi bi-clock mr-1.5"></i> <?= date('D, d M Y · H:i:s'); ?> WIB
        </div>

        <!-- Theme Palette Dropdown -->
        <div class="mb-dropdown">
            <button type="button" class="btn-icon-quiet" id="theme-toggle-btn"
                    data-mb-dropdown-toggle aria-expanded="false"
                    title="Pilih Tema Warna Sistem" aria-label="Ganti Tema">
                <i class="bi bi-sun-fill text-xl text-amber-500" id="theme-toggle-icon" style="pointer-events: none;"></i>
            </button>
            <ul class="mb-dropdown-menu theme-palette-menu" aria-labelledby="theme-toggle-btn">
                <li class="px-2.5 py-1 uppercase font-bold text-[0.68rem] tracking-[0.5px] text-ink-muted">
                    <i class="bi bi-palette mr-1"></i> Palet Tema Sistem
                </li>
                <li><hr class="mb-dropdown-divider opacity-50"></li>
                <li>
                    <button type="button" class="theme-dropdown-option" data-theme-val="light">
                        <div class="flex items-center gap-2.5">
                            <span class="theme-swatch" style="background: #ffffff; border: 2px solid #cbd5e1;"></span>
                            <span>Mode Terang (Clean Slate)</span>
                        </div>
                        <i class="bi bi-check2 text-red-600 text-lg hidden theme-check-icon"></i>
                    </button>
                </li>
                <li>
                    <button type="button" class="theme-dropdown-option" data-theme-val="dark">
                        <div class="flex items-center gap-2.5">
                            <span class="theme-swatch" style="background: #090d16; border: 2px solid #334155;"></span>
                            <span>Mode Gelap (Deep Slate)</span>
                        </div>
                        <i class="bi bi-check2 text-red-600 text-lg hidden theme-check-icon"></i>
                    </button>
                </li>
                <li>
                    <button type="button" class="theme-dropdown-option" data-theme-val="sepia">
                        <div class="flex items-center gap-2.5">
                            <span class="theme-swatch" style="background: #f6f1e8; border: 2px solid #d5c7b3;"></span>
                            <span>Kertas Hangat (Sepia)</span>
                        </div>
                        <i class="bi bi-check2 text-red-600 text-lg hidden theme-check-icon"></i>
                    </button>
                </li>
                <li>
                    <button type="button" class="theme-dropdown-option" data-theme-val="navy">
                        <div class="flex items-center gap-2.5">
                            <span class="theme-swatch" style="background: #0b1329; border: 2px solid #38bdf8;"></span>
                            <span>Midnight Navy (Deep Blue)</span>
                        </div>
                        <i class="bi bi-check2 text-red-600 text-lg hidden theme-check-icon"></i>
                    </button>
                </li>
                <li>
                    <button type="button" class="theme-dropdown-option" data-theme-val="oled">
                        <div class="flex items-center gap-2.5">
                            <span class="theme-swatch" style="background: #000000; border: 2px solid #52525b;"></span>
                            <span>OLED Pure Black (High-Contrast)</span>
                        </div>
                        <i class="bi bi-check2 text-red-600 text-lg hidden theme-check-icon"></i>
                    </button>
                </li>
                <li>
                    <button type="button" class="theme-dropdown-option" data-theme-val="forest">
                        <div class="flex items-center gap-2.5">
                            <span class="theme-swatch" style="background: #071712; border: 2px solid #34d399;"></span>
                            <span>Forest Emerald (Sage Green)</span>
                        </div>
                        <i class="bi bi-check2 text-red-600 text-lg hidden theme-check-icon"></i>
                    </button>
                </li>
            </ul>
        </div>

        <div class="hidden sm:block w-px h-6 bg-line opacity-70 mx-1"></div>

        <!-- User Profile Dropdown -->
        <div class="mb-dropdown">
            <button class="p-1 flex items-center gap-2 bg-transparent border-0 text-ink rounded-lg hover:bg-surface-hover transition-colors" type="button" data-mb-dropdown-toggle aria-expanded="false">
                <div class="rounded-full flex items-center justify-center font-bold overflow-hidden shrink-0"
                     style="width: 34px; height: 34px; background-color: var(--mb-brand-subtle); color: var(--mb-brand); font-size: 0.85rem;">
                    <?php if (!empty($user['avatar']) && file_exists(FCPATH . 'uploads/avatar/' . $user['avatar'])): ?>
                        <img src="<?= base_url('uploads/avatar/' . $user['avatar']); ?>" alt="Avatar" class="w-full h-full object-cover rounded-full">
                    <?php else: ?>
                        <?= strtoupper(substr($user['name'] ?? 'A', 0, 1)); ?>
                    <?php endif; ?>
                </div>
                <div class="hidden md:block text-left leading-[1.2]">
                    <div class="font-bold text-xs truncate max-w-[130px] text-ink"><?= html_escape($user['name'] ?? 'Administrator'); ?></div>
                    <?php $headerIsAdmin = !empty($is_admin); ?>
                    <span class="inline-block rounded font-mono font-semibold text-[0.62rem] px-1.5 py-px border"
                          style="<?= $headerIsAdmin
                              ? 'background-color: var(--mb-danger-subtle); color: var(--mb-danger); border-color: var(--mb-brand-border);'
                              : 'background-color: var(--mb-info-subtle); color: #3b82f6; border-color: rgba(59, 130, 246, 0.3);'; ?>">
                        <?= strtoupper($user['role'] ?? 'PETUGAS'); ?>
                    </span>
                </div>
                <i class="bi bi-chevron-down text-[0.7rem] text-ink-muted hidden md:inline"></i>
            </button>
            <ul class="mb-dropdown-menu min-w-[210px]">
                <li class="px-3 py-2 border-b border-line-subtle mb-1">
                    <div class="font-bold text-xs text-ink"><?= html_escape($user['name'] ?? 'Administrator'); ?></div>
                    <div class="text-ink-muted text-xs truncate"><?= html_escape($user['email'] ?? 'admin@admin.com'); ?></div>
                </li>
                <li>
                    <a class="mb-dropdown-item text-xs" href="<?= site_url('profil'); ?>">
                        <i class="bi bi-person text-ink-muted"></i> Profil Saya
                    </a>
                </li>
                <?php if (!empty($is_admin)): ?>
                <li>
                    <a class="mb-dropdown-item text-xs" href="<?= site_url('pengguna'); ?>">
                        <i class="bi bi-people text-ink-muted"></i> Manajemen Pengguna
                    </a>
                </li>
                <li>
                    <a class="mb-dropdown-item text-xs" href="<?= site_url('pengaturan'); ?>">
                        <i class="bi bi-gear text-ink-muted"></i> Pengaturan Sistem
                    </a>
                </li>
                <?php endif; ?>
                <li><hr class="mb-dropdown-divider"></li>
                <li>
                    <form action="<?= site_url('logout'); ?>" method="POST" class="m-0 p-0">
                        <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                        <button type="submit" class="mb-dropdown-item text-xs text-red-600 hover:text-red-700" onclick="sessionStorage.removeItem('mb_tab_auth');">
                            <i class="bi bi-box-arrow-right"></i> Keluar Akun
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</header>
