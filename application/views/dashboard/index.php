<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<!-- Page Header / Context -->
<div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-3 mb-6">
    <div>
        <h2 class="text-xl sm:text-2xl font-bold mb-1 text-ink tracking-[-0.01em]">
            Dashboard Gudang &amp; Inventaris
        </h2>
        <p class="text-ink-muted text-xs sm:text-sm mb-0">
            Ikhtisar status persediaan, arus barang real-time, dan peringatan dini batch operasional.
        </p>
    </div>
    <div class="flex items-center gap-2 flex-wrap">
        <a href="<?= site_url('stok/masuk'); ?>" class="mb-btn mb-btn-sm mb-btn-outline-success px-3 py-1.5">
            <i class="bi bi-arrow-down-left"></i> Stok Masuk
        </a>
        <a href="<?= site_url('stok/keluar'); ?>" class="mb-btn mb-btn-sm mb-btn-outline-danger px-3 py-1.5">
            <i class="bi bi-arrow-up-right"></i> Stok Keluar
        </a>
        <a href="<?= site_url('scan'); ?>" class="mb-btn mb-btn-sm mb-btn-brand px-3 py-1.5 shadow-sm">
            <i class="bi bi-qr-code-scan"></i> Scan QR
        </a>
    </div>
</div>

<!-- 1. Four Key Performance Indicator Stat Cards (2x2 Grid on Mobile, 4 Cols on Desktop) -->
<div class="grid grid-cols-2 xl:grid-cols-4 gap-2 md:gap-4 lg:gap-6 mb-6">
    <!-- Stat 1: Total Produk -->
    <div>
        <div class="mb-card stat-card">
            <div>
                <div class="stat-card-top">
                    <div class="min-w-0">
                        <div class="stat-label">Total Barang</div>
                        <div class="stat-value" id="stat-total-produk" data-stock-value="<?= number_format($stats['total_produk']); ?>">
                            <?= number_format($stats['total_produk']); ?>
                        </div>
                    </div>
                    <div class="stat-icon primary">
                        <i class="bi bi-box"></i>
                    </div>
                </div>
            </div>
            <div class="stat-footer">
                <span>Terdaftar di gudang</span>
                <span class="stat-badge neutral tabular-nums"><?= $stats['total_kategori']; ?> Kategori</span>
            </div>
        </div>
    </div>

    <!-- Stat 2: Total Stok Unit -->
    <div>
        <div class="mb-card stat-card">
            <div>
                <div class="stat-card-top">
                    <div class="min-w-0">
                        <div class="stat-label">Total Stok Fisik</div>
                        <div class="stat-value" id="stat-total-stok" data-stock-value="<?= number_format($stats['total_stok']); ?>">
                            <?= number_format($stats['total_stok']); ?>
                        </div>
                    </div>
                    <div class="stat-icon success">
                        <i class="bi bi-layers"></i>
                    </div>
                </div>
            </div>
            <div class="stat-footer">
                <span>Unit siap sedia</span>
                <span class="stat-badge safe tabular-nums"><?= $stats['total_batch']; ?> Batch Lot</span>
            </div>
        </div>
    </div>

    <!-- Stat 3: Stok Menipis -->
    <div>
        <div class="mb-card stat-card">
            <div>
                <div class="stat-card-top">
                    <div class="min-w-0">
                        <div class="stat-label">Stok Menipis</div>
                        <div class="stat-value <?= $stats['produk_stok_menipis'] > 0 ? '!text-amber-500' : ''; ?>" id="stat-stok-menipis" data-stock-value="<?= number_format($stats['produk_stok_menipis']); ?>">
                            <?= number_format($stats['produk_stok_menipis']); ?>
                        </div>
                    </div>
                    <div class="stat-icon warning">
                        <i class="bi bi-exclamation-triangle"></i>
                    </div>
                </div>
            </div>
            <div class="stat-footer">
                <span>Batas minimum</span>
                <span class="stat-badge <?= $stats['produk_stok_menipis'] > 0 ? 'alert' : 'safe'; ?>">
                    <?= $stats['produk_stok_menipis'] > 0 ? 'Perlu Restock' : 'Aman'; ?>
                </span>
            </div>
        </div>
    </div>

    <!-- Stat 4: Stok Habis -->
    <div>
        <div class="mb-card stat-card">
            <div>
                <div class="stat-card-top">
                    <div class="min-w-0">
                        <div class="stat-label">Stok Habis (0)</div>
                        <div class="stat-value <?= $stats['produk_stok_habis'] > 0 ? '!text-red-500' : ''; ?>" id="stat-stok-habis" data-stock-value="<?= number_format($stats['produk_stok_habis']); ?>">
                            <?= number_format($stats['produk_stok_habis']); ?>
                        </div>
                    </div>
                    <div class="stat-icon danger">
                        <i class="bi bi-x-octagon"></i>
                    </div>
                </div>
            </div>
            <div class="stat-footer">
                <span>Kekosongan unit</span>
                <span class="stat-badge <?= $stats['produk_stok_habis'] > 0 ? 'alert' : 'safe'; ?>">
                    <?= $stats['produk_stok_habis'] > 0 ? 'Kritis' : 'Nol Masalah'; ?>
                </span>
            </div>
        </div>
    </div>
</div>

<!-- 2. Charts Row: Stock Movement & Category Breakdown -->
<div class="grid grid-cols-1 xl:grid-cols-12 gap-4 lg:gap-6 mb-6">
    <!-- Main Movement Chart (8 cols) -->
    <div class="xl:col-span-8">
        <div class="mb-card h-full flex flex-col justify-between">
            <div>
                <div class="mb-card-header flex-col sm:flex-row !items-start sm:!items-center justify-between gap-2.5">
                    <div>
                        <h3 class="mb-card-title">
                            <i class="bi bi-bar-chart-steps text-red-500"></i> Arus Pergerakan Barang
                        </h3>
                        <p class="mb-card-subtitle">Volume perbandingan mutasi barang masuk vs barang keluar</p>
                    </div>

                    <!-- Dynamic Period Tabs -->
                    <div class="period-tabs w-full sm:w-auto justify-between sm:justify-start">
                        <button type="button" class="period-tab flex-1 sm:flex-none text-center active" data-period="7d">7 Hari</button>
                        <button type="button" class="period-tab flex-1 sm:flex-none text-center" data-period="30d">30 Hari</button>
                        <button type="button" class="period-tab flex-1 sm:flex-none text-center" data-period="6m">6 Bulan</button>
                        <button type="button" class="period-tab flex-1 sm:flex-none text-center" data-period="12m">1 Tahun</button>
                    </div>
                </div>

                <!-- Summary Badges in Selected Period -->
                <div class="flex flex-wrap items-center gap-2 sm:gap-3 mb-3 pb-3 border-b border-line-subtle">
                    <div class="flex items-center gap-1.5 sm:gap-2">
                        <span class="rounded-full bg-emerald-500 inline-block" style="width: 8px; height: 8px;"></span>
                        <span class="text-ink-muted text-xs">Total Masuk Periode Ini:</span>
                        <span id="period-total-in" class="tabular-nums font-bold text-emerald-500 text-sm">
                            <?= number_format($movement_data['total_in'] ?? 0); ?>
                        </span>
                        <span class="text-ink-muted text-xs">Unit</span>
                    </div>
                    <span class="text-ink-muted opacity-30 hidden sm:inline">|</span>
                    <div class="flex items-center gap-1.5 sm:gap-2">
                        <span class="rounded-full bg-red-500 inline-block" style="width: 8px; height: 8px;"></span>
                        <span class="text-ink-muted text-xs">Total Keluar Periode Ini:</span>
                        <span id="period-total-out" class="tabular-nums font-bold text-red-500 text-sm">
                            <?= number_format($movement_data['total_out'] ?? 0); ?>
                        </span>
                        <span class="text-ink-muted text-xs">Unit</span>
                    </div>
                </div>

                <!-- Canvas Chart -->
                <div class="dashboard-chart-box relative max-w-full" style="height: 280px;">
                    <canvas id="movementChartCanvas"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Category Distribution Doughnut Chart (4 cols) -->
    <div class="xl:col-span-4">
        <div class="mb-card h-full flex flex-col justify-between">
            <div>
                <div class="mb-card-header">
                    <div>
                        <h3 class="mb-card-title">
                            <i class="bi bi-pie-chart text-blue-500"></i> Stok Kategori
                        </h3>
                        <p class="mb-card-subtitle">Distribusi unit barang per kategori</p>
                    </div>
                    <a href="<?= site_url('kategori'); ?>" class="text-ink-muted hover:text-ink text-sm p-0 transition-colors" title="Kelola Kategori">
                        <i class="bi bi-arrow-right"></i>
                    </a>
                </div>

                <?php
                $colors = ['#dc2626', '#3b82f6', '#10b981', '#f59e0b', '#8b5cf6', '#06b6d4', '#ec4899', '#64748b'];
                $totalCategoryUnits = array_sum(array_column($category_distribution ?? [], 'total_stok'));
                ?>

                <!-- Donut Canvas Centered & Constrained -->
                <div class="flex justify-center items-center my-2 relative overflow-hidden max-w-full" style="height: 190px;">
                    <canvas id="kategoriChartCanvas" style="max-height: 190px; max-width: 220px;"></canvas>
                    <div class="donut-center-text">
                        <span id="donut-total-number" class="donut-center-number"><?= number_format($totalCategoryUnits); ?></span>
                        <span class="donut-center-label">Total Unit</span>
                    </div>
                </div>

                <!-- Custom Clean Legend List -->
                <div class="mt-3 pt-2 border-t border-line-subtle overflow-y-auto" style="max-height: 140px;">
                    <?php if (!empty($category_distribution)): ?>
                        <?php foreach ($category_distribution as $idx => $cat): ?>
                            <?php
                            $stok = (int) ($cat['total_stok'] ?? 0);
                            $pct = $totalCategoryUnits > 0 ? round(($stok / $totalCategoryUnits) * 100, 1) : 0;
                            $dotColor = $colors[$idx % count($colors)];
                            ?>
                            <div class="flex items-center justify-between py-1.5 text-ink-muted text-xs">
                                <div class="flex items-center gap-2 truncate min-w-0 max-w-[60%]">
                                    <span class="rounded-full shrink-0" style="width: 8px; height: 8px; background-color: <?= $dotColor; ?>;"></span>
                                    <span class="truncate text-ink"><?= html_escape($cat['nama_kategori']); ?></span>
                                </div>
                                <div class="tabular-nums font-mono shrink-0 text-right text-[0.76rem]">
                                    <strong class="text-ink"><?= number_format($stok); ?></strong> unit (<?= $pct; ?>%)
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="text-center py-3 text-ink-muted text-xs">Belum ada data kategori.</div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- 3. Operational Grid: Low Stock Table, FIFO Early Warning, & Quick Actions -->
<div class="grid grid-cols-1 lg:grid-cols-12 gap-4 lg:gap-6 mb-6">
    <!-- Low Stock Table (5 cols) -->
    <div class="lg:col-span-5">
        <div class="mb-card h-full">
            <div class="mb-card-header">
                <div>
                    <h3 class="mb-card-title">
                        <i class="bi bi-shield-exclamation text-amber-500"></i> Prioritas Restock
                    </h3>
                    <p class="mb-card-subtitle">Barang dengan sisa stok di bawah batas minimal</p>
                </div>
                <a href="<?= site_url('produk'); ?>" class="text-red-500 hover:text-red-600 font-semibold text-xs whitespace-nowrap">
                    Lihat Semua <i class="bi bi-chevron-right"></i>
                </a>
            </div>

            <!-- Desktop Table (Visible >= 768px) -->
            <div class="overflow-x-auto hidden md:block">
                <table class="table-modern table-compact">
                    <thead>
                        <tr>
                            <th class="!text-center" style="width: 32px;">No</th>
                            <th>Barang &amp; SKU</th>
                            <th class="!text-right" style="width: 54px;">Stok</th>
                            <th class="!text-right" style="width: 48px;">Min</th>
                            <th class="!text-center" style="width: 80px;">Status</th>
                        </tr>
                    </thead>
                    <tbody id="low-stock-tbody">
                        <?php if (!empty($low_stock_products)): ?>
                            <?php foreach ($low_stock_products as $idx => $p): ?>
                                <?php
                                $stok = (int) $p['stok'];
                                $minStok = (int) $p['stok_minimal'];
                                $isHabis = $stok <= 0;
                                ?>
                                <tr>
                                    <td class="text-ink-muted text-center tabular-nums font-semibold"><?= $idx + 1; ?></td>
                                    <td class="min-w-0 overflow-hidden">
                                        <div class="font-semibold truncate text-ink text-[0.83rem]" title="<?= html_escape($p['nama_produk']); ?>"><?= html_escape($p['nama_produk']); ?></div>
                                        <span class="sku-badge mt-0.5 text-[0.65rem] px-1.5 py-px">
                                            <?= html_escape($p['sku'] ?? '-'); ?>
                                        </span>
                                    </td>
                                    <td class="text-right">
                                        <span class="font-bold tabular-nums font-mono <?= $isHabis ? 'text-red-500' : 'text-amber-500'; ?>">
                                            <?= number_format($p['stok']); ?>
                                        </span>
                                    </td>
                                    <td class="text-right text-ink-muted tabular-nums font-mono text-[0.78rem]"><?= number_format($p['stok_minimal']); ?></td>
                                    <td class="text-center">
                                        <?php if ($isHabis): ?>
                                            <span class="badge-soft badge-soft-danger text-[0.65rem] px-1.5 py-0.5">
                                                <span class="badge-dot dot-danger"></span> Habis
                                            </span>
                                        <?php else: ?>
                                            <span class="badge-soft badge-soft-warning text-[0.65rem] px-1.5 py-0.5">
                                                <span class="badge-dot dot-warning"></span> Menipis
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="text-center py-6 text-ink-muted">
                                    <i class="bi bi-check-circle text-emerald-500 mr-1"></i> Semua stok produk dalam batas aman.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <!-- Mobile Card Feed (Visible < 768px) -->
            <div class="md:hidden p-1 sm:p-2 flex flex-col gap-2" id="low-stock-mobile-cards">
                <?php if (!empty($low_stock_products)): ?>
                    <?php foreach ($low_stock_products as $p): ?>
                        <?php
                        $stok = (int) $p['stok'];
                        $minStok = (int) $p['stok_minimal'];
                        $isHabis = $stok <= 0;
                        ?>
                        <div class="mobile-data-card p-3 mb-0">
                            <div class="flex items-start justify-between gap-2 mb-2">
                                <div class="min-w-0">
                                    <div class="font-bold truncate text-ink text-[0.88rem]">
                                        <?= html_escape($p['nama_produk']); ?>
                                    </div>
                                    <span class="sku-badge mt-1 text-[0.68rem] px-1.5 py-px">
                                        <i class="bi bi-upc-scan mr-0.5"></i> <?= html_escape($p['sku'] ?? '-'); ?>
                                    </span>
                                </div>
                                <span class="badge-soft <?= $isHabis ? 'badge-soft-danger' : 'badge-soft-warning'; ?> shrink-0">
                                    <span class="badge-dot <?= $isHabis ? 'dot-danger' : 'dot-warning'; ?>"></span> <?= $isHabis ? 'Habis' : 'Menipis'; ?>
                                </span>
                            </div>
                            <div class="flex items-center justify-between pt-2 border-t border-line-subtle">
                                <div class="text-xs text-ink-muted">
                                    Sisa: <strong class="tabular-nums font-mono <?= $isHabis ? 'text-red-500' : 'text-amber-500'; ?>"><?= number_format($p['stok']); ?></strong>
                                    <span class="opacity-60">/ min <?= number_format($p['stok_minimal']); ?></span>
                                </div>
                                <a href="<?= site_url('stok/masuk?produk_id=' . $p['id']); ?>" class="mb-btn mb-btn-sm mb-btn-outline-success py-1 px-2.5 text-[0.74rem]">
                                    <i class="bi bi-arrow-down-left"></i> Restock
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="text-center py-6 text-ink-muted text-xs">
                        <i class="bi bi-check-circle text-emerald-500 mr-1"></i> Semua stok produk dalam batas aman.
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- FIFO Priority Recommendation (4 cols) -->
    <div class="lg:col-span-4">
        <div class="mb-card h-full">
            <div class="mb-card-header">
                <div>
                    <h3 class="mb-card-title">
                        <i class="bi bi-clock-history text-red-500"></i> Prioritas FIFO
                    </h3>
                    <p class="mb-card-subtitle">First In, First Out (Antrean Keluar Tertua)</p>
                </div>
                <a href="<?= site_url('batch'); ?>" class="text-ink-muted hover:text-ink text-sm p-0 transition-colors" title="Kelola Lot Batch">
                    <i class="bi bi-arrow-right"></i>
                </a>
            </div>

            <div id="expiring-batches-container" class="card-scroll-container">
                <?php
                $fifoItems = !empty($fifo_batches) ? $fifo_batches : (!empty($expiring_batches) ? $expiring_batches : []);
                ?>
                <?php if (!empty($fifoItems)): ?>
                    <?php foreach ($fifoItems as $b): ?>
                        <?php $days = (int) ($b['days_in_warehouse'] ?? 0); ?>
                        <div class="p-2.5 mb-2 rounded-lg border border-line-subtle bg-raised flex items-center justify-between gap-2">
                            <div class="min-w-0 max-w-[65%]">
                                <div class="font-bold text-xs truncate text-ink" title="<?= html_escape($b['nama_produk']); ?>"><?= html_escape($b['nama_produk']); ?></div>
                                <div class="text-ink-muted text-xs tabular-nums font-mono truncate">
                                    <?= html_escape($b['nomor_batch']); ?> · Rak: <?= html_escape($b['lokasi_rak'] ?? '-'); ?>
                                </div>
                            </div>
                            <div class="text-right shrink-0">
                                <span class="badge-soft badge-soft-danger font-mono text-[0.7rem] px-2 py-0.5">
                                    <?= $days > 0 ? "{$days} hr di rak" : 'Hari ini'; ?>
                                </span>
                                <div class="text-ink-muted text-xs tabular-nums mt-0.5"><?= number_format($b['stok_saat_ini']); ?> unit</div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="text-center py-6 text-ink-muted">
                        <i class="bi bi-shield-check text-emerald-500 text-2xl block mb-1"></i>
                        <span class="text-xs">Belum ada antrean batch aktif.</span>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Quick Actions (3 cols) -->
    <div class="lg:col-span-3">
        <div class="mb-card h-full">
            <div class="mb-card-header">
                <div>
                    <h3 class="mb-card-title">
                        <i class="bi bi-lightning-charge text-red-500"></i> Aksi Cepat
                    </h3>
                    <p class="mb-card-subtitle">Pintasan operasional 1-klik</p>
                </div>
            </div>

            <div class="flex flex-col gap-2">
                <a href="<?= site_url('produk/create'); ?>" class="quick-action-btn py-2 px-2.5">
                    <div class="quick-action-icon text-red-500" style="background-color: var(--mb-brand-subtle);">
                        <i class="bi bi-plus-lg"></i>
                    </div>
                    <div class="min-w-0">
                        <div class="truncate">Tambah Barang</div>
                        <div class="text-ink-muted truncate text-[0.7rem] font-normal">Registrasi SKU barang baru</div>
                    </div>
                </a>

                <a href="<?= site_url('stok/masuk'); ?>" class="quick-action-btn py-2 px-2.5">
                    <div class="quick-action-icon text-emerald-500" style="background-color: var(--mb-success-subtle);">
                        <i class="bi bi-arrow-down-left"></i>
                    </div>
                    <div class="min-w-0">
                        <div class="truncate">Input Stok Masuk</div>
                        <div class="text-ink-muted truncate text-[0.7rem] font-normal">Penerimaan PO / Supplier</div>
                    </div>
                </a>

                <a href="<?= site_url('stok/keluar'); ?>" class="quick-action-btn py-2 px-2.5">
                    <div class="quick-action-icon text-red-500" style="background-color: var(--mb-danger-subtle);">
                        <i class="bi bi-arrow-up-right"></i>
                    </div>
                    <div class="min-w-0">
                        <div class="truncate">Input Stok Keluar</div>
                        <div class="text-ink-muted truncate text-[0.7rem] font-normal">Pengeluaran rekomendasi FIFO</div>
                    </div>
                </a>

                <a href="<?= site_url('kategori/create'); ?>" class="quick-action-btn py-2 px-2.5">
                    <div class="quick-action-icon text-blue-500" style="background-color: var(--mb-info-subtle);">
                        <i class="bi bi-tag"></i>
                    </div>
                    <div class="min-w-0">
                        <div class="truncate">Tambah Kategori</div>
                        <div class="text-ink-muted truncate text-[0.7rem] font-normal">Klasifikasi barang baru</div>
                    </div>
                </a>
            </div>
        </div>
    </div>
</div>

<!-- 4. Recent Stock Activity Log -->
<div class="table-card mb-6">
    <div class="table-toolbar flex-col sm:flex-row !items-start sm:!items-center justify-between gap-2.5">
        <div>
            <div class="flex items-center gap-2">
                <h3 class="mb-card-title text-[0.95rem]">
                    <i class="bi bi-clock-history text-red-500 mr-1.5"></i> Aktivitas Mutasi Terkini
                </h3>
                <span class="badge-soft badge-soft-secondary hidden sm:inline-flex items-center gap-1 text-[0.68rem] px-2 py-0.5" title="Tabel ini dilengkapi fitur scroll vertikal">
                    <i class="bi bi-arrows-vertical text-ink-muted"></i> Scrollable
                </span>
            </div>
            <p class="text-ink-muted text-[0.75rem] mb-0 mt-0.5">
                Catatan 15 transaksi pergerakan barang terakhir di gudang (scroll untuk melihat lebih banyak)
            </p>
        </div>

        <div class="flex items-center justify-between sm:justify-end gap-2 w-full sm:w-auto flex-wrap">
            <!-- Segmented Filter Pills -->
            <div class="dashboard-filter-pills flex-1 sm:flex-none" id="activity-type-filter">
                <button type="button" class="dashboard-filter-btn active" data-filter="all">
                    <span>Semua</span>
                    <span class="rounded-full px-1.5 py-0.5 text-[0.65rem] bg-raised text-ink-secondary border border-line" id="filter-count-all"><?= count($recent_activities ?? []); ?></span>
                </button>
                <button type="button" class="dashboard-filter-btn" data-filter="masuk">
                    <span class="badge-dot dot-success"></span>
                    <span>Masuk</span>
                </button>
                <button type="button" class="dashboard-filter-btn" data-filter="keluar">
                    <span class="badge-dot dot-danger"></span>
                    <span>Keluar</span>
                </button>
                <button type="button" class="dashboard-filter-btn" data-filter="penyesuaian">
                    <span class="badge-dot dot-warning"></span>
                    <span>Opname</span>
                </button>
            </div>

            <a href="<?= site_url('stok'); ?>" class="table-toolbar-action shrink-0" title="Lihat riwayat mutasi stok lengkap">
                <span>Riwayat Lengkap</span>
                <i class="bi bi-arrow-right action-arrow"></i>
            </a>
        </div>
    </div>

    <!-- Desktop Table View (>= 768px) -->
    <div class="table-scroll-container hidden md:block">
        <table class="table-modern" id="recent-activities-table">
            <thead>
                <tr>
                    <th style="width: 140px;">Waktu</th>
                    <th class="!text-center" style="width: 110px;">Tipe</th>
                    <th>Barang &amp; SKU</th>
                    <th style="width: 160px;">Batch / Lot</th>
                    <th class="!text-right" style="width: 120px;">Kuantitas</th>
                    <th style="width: 180px;">Petugas &amp; Catatan</th>
                </tr>
            </thead>
            <tbody id="recent-activities-tbody">
                <?php if (!empty($recent_activities)): ?>
                    <?php foreach ($recent_activities as $act): ?>
                        <?php
                        $isMasuk = $act['tipe'] === 'masuk';
                        $isOpname = $act['tipe'] === 'penyesuaian';
                        $qtyNum = (int)$act['jumlah'];
                        $formattedQty = $isOpname
                            ? ($qtyNum > 0 ? '+' : '') . number_format($qtyNum)
                            : ($isMasuk ? '+' : '-') . number_format(abs($qtyNum));
                        $qtyColor = $isOpname
                            ? ($qtyNum > 0 ? 'text-emerald-500' : ($qtyNum < 0 ? 'text-red-500' : 'text-ink-secondary'))
                            : ($isMasuk ? 'text-emerald-500' : 'text-red-500');
                        $timeObj = strtotime($act['tanggal']);
                        $timeDiff = time() - $timeObj;
                        if ($timeDiff < 60) {
                            $relativeTime = 'Baru saja';
                        } elseif ($timeDiff < 3600) {
                            $relativeTime = floor($timeDiff / 60) . ' mnt lalu';
                        } elseif ($timeDiff < 86400) {
                            $relativeTime = floor($timeDiff / 3600) . ' jam lalu';
                        } else {
                            $relativeTime = date('d M Y', $timeObj);
                        }

                        $userName = !empty($act['user_name']) ? $act['user_name'] : 'Petugas';
                        $words = explode(' ', trim($userName));
                        $initials = strtoupper(substr($words[0], 0, 1) . (isset($words[1]) ? substr($words[1], 0, 1) : ''));
                        ?>
                        <tr class="activity-row" data-type="<?= $act['tipe']; ?>">
                            <td>
                                <div class="font-semibold tabular-nums text-[0.82rem] text-ink">
                                    <?= date('d M Y', $timeObj); ?>
                                </div>
                                <div class="text-ink-muted tabular-nums flex items-center gap-1 text-[0.72rem]">
                                    <i class="bi bi-clock"></i> <?= date('H:i', $timeObj); ?>
                                    <span class="opacity-75">· <?= $relativeTime; ?></span>
                                </div>
                            </td>
                            <td class="text-center">
                                <?php if ($isMasuk): ?>
                                    <span class="badge-soft badge-soft-success">
                                        <span class="badge-dot dot-success"></span>
                                        <i class="bi bi-arrow-down-left"></i> Masuk
                                    </span>
                                <?php elseif ($isOpname): ?>
                                    <span class="badge-soft badge-soft-warning">
                                        <span class="badge-dot dot-warning"></span>
                                        <i class="bi bi-clipboard2-check"></i> Opname
                                    </span>
                                <?php else: ?>
                                    <span class="badge-soft badge-soft-danger">
                                        <span class="badge-dot dot-danger"></span>
                                        <i class="bi bi-arrow-up-right"></i> Keluar
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="font-semibold truncate max-w-[260px] text-ink text-[0.85rem]" title="<?= html_escape($act['nama_produk'] ?? 'Barang'); ?>">
                                    <?= html_escape($act['nama_produk'] ?? 'Barang'); ?>
                                </div>
                                <div class="mt-0.5">
                                    <span class="sku-badge text-[0.68rem] px-1.5 py-px">
                                        <i class="bi bi-upc-scan text-ink-muted text-[0.65rem]"></i>
                                        <?= html_escape($act['sku'] ?? '-'); ?>
                                    </span>
                                </div>
                            </td>
                            <td>
                                <?php if (!empty($act['nomor_batch'])): ?>
                                    <div class="sku-badge font-mono text-[0.72rem] px-2 py-0.5">
                                        <i class="bi bi-box-seam text-ink-muted text-[0.68rem]"></i>
                                        <?= html_escape($act['nomor_batch']); ?>
                                    </div>
                                    <?php if (!empty($act['lokasi_rak'])): ?>
                                        <div class="text-ink-muted mt-0.5 flex items-center gap-1 text-[0.68rem]">
                                            <i class="bi bi-geo-alt"></i> Rak: <?= html_escape($act['lokasi_rak']); ?>
                                        </div>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <span class="text-ink-muted text-[0.75rem]">Non-Batch</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-right">
                                <span class="font-bold tabular-nums font-mono <?= $qtyColor; ?> text-[0.92rem]">
                                    <?= $formattedQty; ?>
                                </span>
                                <span class="text-ink-muted text-[0.72rem]">unit</span>
                            </td>
                            <td>
                                <div class="flex items-center gap-1.5 mb-0.5">
                                    <div class="mini-avatar-initials" title="<?= html_escape($userName); ?>">
                                        <?= html_escape($initials); ?>
                                    </div>
                                    <span class="font-semibold truncate max-w-[130px] text-[0.8rem] text-ink">
                                        <?= html_escape($userName); ?>
                                    </span>
                                </div>
                                <div class="text-ink-muted truncate max-w-[160px] text-[0.72rem]" title="<?= html_escape($act['catatan'] ?? ''); ?>">
                                    <?= !empty($act['catatan']) ? html_escape($act['catatan']) : '<span class="opacity-50">Tanpa catatan</span>'; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr id="empty-activity-row">
                        <td colspan="6">
                            <div class="table-empty-state py-6">
                                <div class="table-empty-icon w-10 h-10 text-lg">
                                    <i class="bi bi-clock-history"></i>
                                </div>
                                <h6 class="font-bold mb-1 text-ink text-sm">Belum Ada Mutasi</h6>
                                <p class="text-ink-muted text-xs mb-0">Belum ada aktivitas transaksi mutasi barang tercatat.</p>
                            </div>
                        </td>
                    </tr>
                <?php endif; ?>
                <tr id="filter-empty-row" class="hidden">
                    <td colspan="6">
                        <div class="table-empty-state py-6">
                            <div class="table-empty-icon w-10 h-10 text-lg">
                                <i class="bi bi-funnel"></i>
                            </div>
                            <h6 class="font-bold mb-1 text-ink text-sm">Tidak Ditemukan</h6>
                            <p class="text-ink-muted text-xs mb-0">Tidak ada transaksi mutasi sesuai filter ini pada 15 aktivitas terakhir.</p>
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- Mobile Feed Activity Cards (< 768px) -->
    <div class="md:hidden p-2 sm:p-3 flex flex-col gap-2" id="recent-activities-mobile-cards">
        <?php if (!empty($recent_activities)): ?>
            <?php foreach ($recent_activities as $act): ?>
                <?php
                $isMasuk = $act['tipe'] === 'masuk';
                $isOpname = $act['tipe'] === 'penyesuaian';
                $qtyNum = (int)$act['jumlah'];
                $formattedQty = $isOpname
                    ? ($qtyNum > 0 ? '+' : '') . number_format($qtyNum)
                    : ($isMasuk ? '+' : '-') . number_format(abs($qtyNum));
                $timeObj = strtotime($act['tanggal']);

                $userName = !empty($act['user_name']) ? $act['user_name'] : 'Petugas';
                $iconClass = $isMasuk ? 'in' : ($isOpname ? 'bg-amber-500/15 text-amber-500 border border-amber-500/25' : 'out');
                $icon = $isMasuk ? 'bi-arrow-down-left' : ($isOpname ? 'bi-clipboard2-check' : 'bi-arrow-up-right');
                $qtyClass = $isOpname
                    ? ($qtyNum > 0 ? 'in' : ($qtyNum < 0 ? 'out' : 'bg-raised text-ink-secondary'))
                    : ($isMasuk ? 'in' : 'out');
                ?>
                <div class="mobile-mutation-card activity-card-item" data-type="<?= $act['tipe']; ?>">
                    <div class="mobile-mutation-icon <?= $iconClass; ?>">
                        <i class="bi <?= $icon; ?>"></i>
                    </div>
                    <div class="mobile-mutation-details">
                        <div class="mobile-mutation-prod"><?= html_escape($act['nama_produk'] ?? 'Barang'); ?></div>
                        <div class="mobile-mutation-meta">
                            <span class="badge-soft badge-soft-secondary font-mono text-[0.68rem]"><?= html_escape($act['sku'] ?? '-'); ?></span>
                            <?php if (!empty($act['nomor_batch'])): ?>
                                <span class="badge-soft badge-soft-warning font-mono text-[0.68rem]">Lot: <?= html_escape($act['nomor_batch']); ?></span>
                            <?php endif; ?>
                            <span>· <?= html_escape($userName); ?></span>
                        </div>
                        <?php if (!empty($act['catatan'])): ?>
                            <div class="text-ink-muted text-[0.72rem] mt-1 truncate">
                                <i class="bi bi-chat-left-text mr-1"></i><?= html_escape($act['catatan']); ?>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="mobile-mutation-qty">
                        <div class="mobile-qty-pill <?= $qtyClass; ?>"><?= $formattedQty; ?></div>
                        <div class="mobile-mutation-time tabular-nums text-ink-muted mt-0.5 text-[0.68rem]">
                            <?= date('H:i', $timeObj); ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="table-empty-state py-6 text-center">
                <div class="table-empty-icon mb-2">
                    <i class="bi bi-clock-history text-2xl text-ink-muted"></i>
                </div>
                <h6 class="font-bold mb-1 text-ink">Belum Ada Mutasi</h6>
                <p class="text-ink-muted text-xs mb-0">Belum ada aktivitas transaksi mutasi barang tercatat.</p>
            </div>
        <?php endif; ?>
        <div id="filter-empty-mobile" class="hidden table-empty-state py-6 text-center">
            <div class="table-empty-icon mb-2">
                <i class="bi bi-funnel text-2xl text-ink-muted"></i>
            </div>
            <h6 class="font-bold mb-1 text-ink">Tidak Ditemukan</h6>
            <p class="text-ink-muted text-xs mb-0">Tidak ada transaksi mutasi sesuai filter ini pada 15 aktivitas terakhir.</p>
        </div>
    </div>
</div>

<!-- Inline Configuration for Dashboard JS -->
<script>
    window.__INITIAL_MOVEMENT_DATA__ = <?= json_encode($movement_data); ?>;
    window.__INITIAL_CATEGORY_DATA__ = <?= json_encode($category_distribution); ?>;
    window.__AUTO_REFRESH_INTERVAL__ = <?= (int) ($settings['refresh_interval'] ?? 5); ?>;
    window.__AUTO_REFRESH_ENABLED__ = <?= ($settings['auto_refresh'] ?? '1') == '1' ? 'true' : 'false'; ?>;
</script>
<script src="<?= base_url('assets/js/dashboard.js?v=' . (file_exists(FCPATH . 'assets/js/dashboard.js') ? filemtime(FCPATH . 'assets/js/dashboard.js') : '3.0.0')); ?>"></script>
