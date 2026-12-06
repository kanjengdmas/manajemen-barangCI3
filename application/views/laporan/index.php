<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<!-- Page Header -->
<div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-3 mb-6">
    <div>
        <div class="flex flex-wrap items-center gap-2 mb-1">
            <h2 class="text-xl sm:text-2xl font-bold mb-0 text-ink tracking-[-0.01em]">
                <i class="bi bi-file-earmark-bar-graph text-red-500 mr-2"></i>Pusat Ekspor &amp; Laporan Inventaris
            </h2>
            <span class="badge-soft badge-soft-danger px-2.5 py-0.5 text-[0.7rem]">
                Enterprise Reporting
            </span>
        </div>
        <p class="text-ink-muted text-xs sm:text-sm mb-0">
            Generate, pratinjau data interaktif, dan ekspor laporan mutasi, master katalog produk, lot kardus, serta arsip data sistem.
        </p>
    </div>
    <div class="flex flex-wrap items-center gap-2">
        <a href="<?= site_url('stok'); ?>" class="mb-btn mb-btn-sm mb-btn-outline px-3 py-1.5 flex-1 sm:flex-none text-[0.78rem]">
            <i class="bi bi-clock-history"></i>
            <span>Log Mutasi</span>
        </a>
        <a href="<?= site_url('pengaturan'); ?>" class="mb-btn mb-btn-sm mb-btn-outline px-3 py-1.5 flex-1 sm:flex-none text-[0.78rem]">
            <i class="bi bi-building"></i>
            <span>Profil Kop Surat</span>
        </a>
    </div>
</div>

<!-- Top Telemetry Row -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
    <div>
        <div class="report-stat-card">
            <div class="report-stat-icon text-blue-500" style="background-color: var(--mb-info-subtle);">
                <i class="bi bi-arrow-left-right"></i>
            </div>
            <div>
                <div class="text-ink-muted text-xs font-semibold uppercase tracking-[0.03em]">
                    Total Mutasi Tercatat
                </div>
                <div class="text-2xl font-bold mb-0 text-ink tabular-nums">
                    <?= number_format($stats['total_transactions'] ?? 0); ?>
                </div>
                <div class="text-ink-muted text-[0.72rem] mt-0.5">
                    <span class="text-emerald-500 font-semibold"><i class="bi bi-arrow-down-left"></i> Masuk: <?= number_format($stats['total_masuk'] ?? 0); ?></span>
                    <span class="mx-1 text-ink-secondary">•</span>
                    <span class="text-red-500 font-semibold"><i class="bi bi-arrow-up-right"></i> Keluar: <?= number_format($stats['total_keluar'] ?? 0); ?></span>
                </div>
            </div>
        </div>
    </div>
    <div>
        <div class="report-stat-card">
            <div class="report-stat-icon text-emerald-500" style="background-color: var(--mb-success-subtle);">
                <i class="bi bi-box-seam"></i>
            </div>
            <div>
                <div class="text-ink-muted text-xs font-semibold uppercase tracking-[0.03em]">
                    Katalog Master Produk
                </div>
                <div class="text-2xl font-bold mb-0 text-ink tabular-nums">
                    <?= number_format($stats['total_products'] ?? 0); ?> <span class="text-sm font-normal text-ink-muted">Item</span>
                </div>
                <div class="text-ink-muted text-[0.72rem] mt-0.5">
                    Akumulasi Fisik: <strong class="text-blue-500 font-semibold"><?= number_format($stats['total_stock'] ?? 0); ?> Unit</strong> di Gudang
                </div>
            </div>
        </div>
    </div>
    <div>
        <div class="report-stat-card">
            <div class="report-stat-icon text-sky-500" style="background-color: rgba(14, 165, 233, 0.12);">
                <i class="bi bi-layers"></i>
            </div>
            <div>
                <div class="text-ink-muted text-xs font-semibold uppercase tracking-[0.03em]">
                    Lot Batch &amp; Lokasi Rak
                </div>
                <div class="text-2xl font-bold mb-0 text-ink tabular-nums">
                    <?= number_format($stats['total_batches'] ?? 0); ?> <span class="text-sm font-normal text-ink-muted">Batch</span>
                </div>
                <div class="text-ink-muted text-[0.72rem] mt-0.5">
                    Pelacakan tanggal masuk (FIFO) dan penempatan rak fisik
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Mobile Quick Tab Selector (Smartphones & Tablets < 768px) -->
<div class="md:hidden mb-3">
    <label class="block text-[0.68rem] font-bold text-ink-muted uppercase tracking-[0.05em] mb-1">
        <i class="bi bi-segmented-nav mr-1 text-red-500"></i> Kategori Laporan &amp; Data:
    </label>
    <div class="mb-input-group shadow-sm">
        <span class="mb-input-addon !text-red-500">
            <i class="bi bi-file-earmark-bar-graph"></i>
        </span>
        <select class="mb-select font-semibold text-[0.85rem]" id="mobile-report-tab-dropdown">
            <option value="tab-mutasi" selected>🔄 Laporan Mutasi Stok</option>
            <option value="tab-produk">📦 Katalog Master Produk</option>
            <option value="tab-batch">🏷️ Lot Batch &amp; Lokasi Rak</option>
            <option value="tab-backup">💾 Cadangan Basis Data</option>
        </select>
    </div>
</div>

<!-- Report Navigation Tabs -->
<div class="report-tabs-container mb-6">
    <button type="button" class="report-tab-btn active" data-tab="tab-mutasi">
        <i class="bi bi-clock-history"></i> Laporan Mutasi Stok
    </button>
    <button type="button" class="report-tab-btn" data-tab="tab-produk">
        <i class="bi bi-boxes"></i> Katalog Master Produk
    </button>
    <button type="button" class="report-tab-btn" data-tab="tab-batch">
        <i class="bi bi-layers"></i> Lot Batch &amp; Lokasi Rak
    </button>
    <button type="button" class="report-tab-btn" data-tab="tab-backup">
        <i class="bi bi-database-down"></i> Cadangan Basis Data
    </button>
</div>

<!-- TAB 1: Laporan Mutasi Stok -->
<div class="report-tab-content mb-tab-pane active" id="tab-mutasi">
    <div class="grid grid-cols-1 xl:grid-cols-12 gap-6 mb-6">
        <!-- Filter Card -->
        <div class="xl:col-span-7">
            <div class="mb-card h-full p-6">
                <div class="flex items-center justify-between mb-4 pb-3 border-b border-line">
                    <div>
                        <h5 class="font-bold mb-0 text-ink text-base">
                            <i class="bi bi-funnel text-red-500 mr-1.5"></i> Kriteria Filter Mutasi Stok
                        </h5>
                        <p class="text-ink-muted text-xs mb-0 mt-0.5">
                            Tentukan parameter rentang tanggal, jenis mutasi, dan item spesifik yang ingin dilaporkan.
                        </p>
                    </div>
                    <button type="button" class="text-ink-muted hover:text-ink text-xs font-medium bg-transparent border-0" id="btn-reset-filter" title="Reset ke Default">
                        <i class="bi bi-arrow-counterclockwise"></i> Reset
                    </button>
                </div>

                <!-- Quick Date Presets -->
                <div class="mb-4">
                    <label class="block font-semibold text-xs mb-1.5 text-ink-secondary">
                        Pilihan Cepat Rentang Waktu:
                    </label>
                    <div class="report-date-presets" id="date-range-presets">
                        <button type="button" class="report-preset-pill" data-range="today">Hari Ini</button>
                        <button type="button" class="report-preset-pill" data-range="7d">7 Hari Terakhir</button>
                        <button type="button" class="report-preset-pill active" data-range="month">Bulan Ini</button>
                        <button type="button" class="report-preset-pill" data-range="last_month">Bulan Lalu</button>
                        <button type="button" class="report-preset-pill" data-range="year">Tahun Ini</button>
                        <button type="button" class="report-preset-pill" data-range="all">Semua Waktu</button>
                    </div>
                </div>

                <form id="report-filter-form" onsubmit="return false;">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="mb-label text-xs text-ink-secondary">Tanggal Mulai</label>
                            <div class="mb-input-group">
                                <span class="mb-input-addon"><i class="bi bi-calendar-event"></i></span>
                                <input type="date" name="start_date" id="rep-start-date" class="mb-input mb-input-sm" value="<?= date('Y-m-01'); ?>">
                            </div>
                        </div>
                        <div>
                            <label class="mb-label text-xs text-ink-secondary">Tanggal Selesai</label>
                            <div class="mb-input-group">
                                <span class="mb-input-addon"><i class="bi bi-calendar-check"></i></span>
                                <input type="date" name="end_date" id="rep-end-date" class="mb-input mb-input-sm" value="<?= date('Y-m-d'); ?>">
                            </div>
                        </div>
                        <div>
                            <label class="mb-label text-xs text-ink-secondary">Spesifik Produk</label>
                            <select name="produk_id" id="rep-product" class="mb-select mb-select-sm">
                                <option value="">-- Seluruh Katalog Produk --</option>
                                <?php foreach ($products as $p): ?>
                                    <option value="<?= $p['id']; ?>">
                                        <?= html_escape($p['nama_produk']); ?> (<?= html_escape($p['sku']); ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div>
                            <label class="mb-label text-xs text-ink-secondary">Arah Pergerakan Mutasi</label>
                            <select name="tipe" id="rep-type" class="mb-select mb-select-sm">
                                <option value="">-- Semua Mutasi (Masuk, Keluar, Opname) --</option>
                                <option value="masuk">Hanya Stok Masuk (IN)</option>
                                <option value="keluar">Hanya Stok Keluar (OUT)</option>
                                <option value="penyesuaian">Hanya Stock Opname (Penyesuaian)</option>
                            </select>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Format Cards Sisi Kanan -->
        <div class="xl:col-span-5">
            <div class="flex flex-col gap-4 h-full">
                <!-- Card Excel -->
                <div class="export-format-card format-excel">
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <div class="export-format-icon text-emerald-500" style="background-color: var(--mb-success-subtle);">
                                <i class="bi bi-file-earmark-excel"></i>
                            </div>
                            <span class="badge-soft badge-soft-success px-2.5 py-0.5 text-[0.68rem]">
                                Spreadsheet Native
                            </span>
                        </div>
                        <h4 class="export-format-title">Ekspor Excel (.xlsx / .xls)</h4>
                        <p class="export-format-desc">
                            Format tabel resmi terstruktur murni XML/HTML tanpa ketergantungan Composer. Kompatibel penuh dengan Microsoft Excel, WPS Office, dan Google Sheets.
                        </p>
                        <div class="export-format-meta">
                            <span class="report-live-badge"><i class="bi bi-table"></i> 9 Kolom Standar</span>
                            <span class="report-live-badge"><i class="bi bi-lightning-charge"></i> Siap Olah Data</span>
                        </div>
                    </div>
                    <button type="button" class="mb-btn mb-btn-success w-full py-2 text-[0.82rem]" onclick="exportMutasi('excel')">
                        <i class="bi bi-download"></i>
                        <span>Unduh File Excel Mutasi</span>
                    </button>
                </div>

                <!-- Card PDF -->
                <div class="export-format-card format-pdf">
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <div class="export-format-icon text-red-500" style="background-color: var(--mb-danger-subtle);">
                                <i class="bi bi-file-earmark-pdf"></i>
                            </div>
                            <span class="badge-soft badge-soft-danger px-2.5 py-0.5 text-[0.68rem]">
                                Siap Cetak A4
                            </span>
                        </div>
                        <h4 class="export-format-title">Cetak Dokumen PDF Resmi</h4>
                        <p class="export-format-desc">
                            Dokumen resmi berformat A4 Lanskap lengkap dengan kop surat badan usaha dinamis dan blok legalitas tanda tangan 3 pihak (Pengirim, Petugas, Kepala Gudang).
                        </p>
                        <div class="export-format-meta">
                            <span class="report-live-badge"><i class="bi bi-printer"></i> A4 Lanskap</span>
                            <span class="report-live-badge"><i class="bi bi-pen"></i> Tanda Tangan 3 Pihak</span>
                        </div>
                    </div>
                    <button type="button" class="mb-btn mb-btn-brand w-full py-2 text-[0.82rem]" onclick="exportMutasi('pdf')">
                        <i class="bi bi-printer"></i>
                        <span>Buka &amp; Cetak PDF Resmi</span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Live Preview Table Card -->
    <div class="table-card mb-6">
        <div class="table-toolbar flex-wrap gap-3">
            <div>
                <div class="flex items-center gap-2">
                    <h3 class="mb-card-title text-[0.95rem]">
                        <i class="bi bi-eye text-blue-500 mr-1.5"></i> Pratinjau Sampel Data Terfilter
                    </h3>
                    <span class="badge-soft badge-soft-secondary text-[0.68rem] px-2 py-0.5" id="preview-badge-status">
                        Memuat data...
                    </span>
                </div>
                <p class="text-ink-muted text-[0.75rem] mb-0 mt-0.5">
                    Pratinjau langsung 10 baris pertama yang sesuai kriteria filter di atas sebelum proses ekspor dijalankan.
                </p>
            </div>
            <div class="flex items-center gap-2 ml-auto">
                <button type="button" class="mb-btn mb-btn-sm mb-btn-outline px-3 py-1.5 text-[0.76rem]" onclick="fetchPreviewData()">
                    <i class="bi bi-arrow-clockwise"></i>
                    <span>Segarkan Preview</span>
                </button>
            </div>
        </div>

        <div class="table-scroll-container" style="max-height: 340px;">
            <table class="table-modern" id="report-preview-table">
                <thead>
                    <tr>
                        <th style="width: 50px;" class="!text-center">No</th>
                        <th style="width: 140px;">Waktu Transaksi</th>
                        <th class="!text-center" style="width: 100px;">Arah</th>
                        <th>Nama Produk &amp; SKU</th>
                        <th style="width: 140px;">Nomor Lot / Batch</th>
                        <th class="!text-right" style="width: 110px;">Jumlah</th>
                        <th style="width: 150px;">Petugas</th>
                        <th>Catatan</th>
                    </tr>
                </thead>
                <tbody id="report-preview-tbody">
                    <tr>
                        <td colspan="8" class="text-center py-6 text-ink-muted">
                            <span class="mb-spinner text-ink-secondary mr-2" role="status"></span>
                            <span>Menghubungi server dan menyiapkan data pratinjau...</span>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- TAB 2: Katalog Master Produk -->
<div class="report-tab-content mb-tab-pane hidden" id="tab-produk">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-7">
            <div class="mb-card p-6 h-full">
                <h5 class="font-bold mb-1 text-ink text-base">
                    <i class="bi bi-box-seam text-emerald-500 mr-1.5"></i> Parameter Katalog Master Produk
                </h5>
                <p class="text-ink-muted text-xs mb-4">
                    Ekspor seluruh daftar inventaris barang aktif, nomor kode SKU, kategori, pemasok, posisi stok fisik, dan status batas minimum.
                </p>

                <div class="max-w-md mb-5">
                    <label class="mb-label text-xs text-ink-secondary">Filter Berdasarkan Kategori</label>
                    <select id="prod-rep-category" class="mb-select mb-select-sm">
                        <option value="">-- Seluruh Kategori Barang (Semua) --</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= $cat['id']; ?>"><?= html_escape($cat['nama_kategori']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="p-4 rounded-xl mb-5 bg-raised border border-line">
                    <div class="font-semibold text-xs mb-2 text-ink">
                        <i class="bi bi-info-circle text-blue-500 mr-1"></i> Informasi Kolom Ekspor Produk:
                    </div>
                    <ul class="text-ink-muted text-xs mb-0 pl-4 list-disc space-y-1">
                        <li><strong class="text-ink">Nama Produk &amp; SKU:</strong> Identifikasi unik barang master.</li>
                        <li><strong class="text-ink">Kategori &amp; Pemasok:</strong> Klasifikasi jenis dan vendor asal penyedia.</li>
                        <li><strong class="text-ink">Stok Fisik &amp; Stok Minimal:</strong> Kuantitas unit aktual saat diekspor.</li>
                        <li><strong class="text-ink">Status Otomatis:</strong> Label kondisi stok (<em>Aman</em>, <em>Menipis</em>, atau <em>Habis/Kosong</em>).</li>
                    </ul>
                </div>

                <button type="button" class="mb-btn mb-btn-success px-5 py-2 text-[0.82rem]" onclick="exportProduk()">
                    <i class="bi bi-file-earmark-excel"></i>
                    <span>Unduh Katalog Master Produk (.xlsx)</span>
                </button>
            </div>
        </div>

        <div class="lg:col-span-5">
            <div class="mb-card p-6 h-full">
                <h5 class="font-bold mb-4 text-ink text-base">
                    <i class="bi bi-check2-circle text-emerald-500 mr-1.5"></i> Standar Ekspor Produk
                </h5>
                <div class="space-y-4">
                    <div class="flex items-start gap-3">
                        <div class="p-2 rounded-lg text-emerald-500 shrink-0" style="background-color: var(--mb-success-subtle);">
                            <i class="bi bi-file-earmark-spreadsheet text-lg"></i>
                        </div>
                        <div>
                            <div class="font-semibold text-xs text-ink">Audit Stok Siap Pakai</div>
                            <div class="text-ink-muted text-xs mt-0.5">File spreadsheet langsung dapat dicetak atau digunakan tim gudang untuk <em>stock opname</em> berkala.</div>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <div class="p-2 rounded-lg text-blue-500 shrink-0" style="background-color: var(--mb-info-subtle);">
                            <i class="bi bi-sort-alpha-down text-lg"></i>
                        </div>
                        <div>
                            <div class="font-semibold text-xs text-ink">Urutan Alfabet A-Z</div>
                            <div class="text-ink-muted text-xs mt-0.5">Data otomatis terurut rapi memudahkan pencarian fisik di rak gudang.</div>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <div class="p-2 rounded-lg text-red-500 shrink-0" style="background-color: var(--mb-danger-subtle);">
                            <i class="bi bi-exclamation-triangle text-lg"></i>
                        </div>
                        <div>
                            <div class="font-semibold text-xs text-ink">Deteksi Stok Menipis Instan</div>
                            <div class="text-ink-muted text-xs mt-0.5">Kolom status memberikan indikasi jelas untuk barang yang perlu segera di-restock.</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- TAB 3: Lot Batch & Lokasi Rak -->
<div class="report-tab-content mb-tab-pane hidden" id="tab-batch">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-7">
            <div class="mb-card p-6 h-full">
                <h5 class="font-bold mb-1 text-ink text-base">
                    <i class="bi bi-layers text-sky-500 mr-1.5"></i> Laporan Lot Kardus &amp; Lokasi Rak
                </h5>
                <p class="text-ink-muted text-xs mb-4">
                    Ekspor pelacakan lot/batch kardus spesifik, kapasitas wadah, sisa unit, tanggal kedatangan (FIFO), dan kode lokasi rak penyimpanan.
                </p>

                <div class="p-4 rounded-xl mb-5 bg-raised border border-line">
                    <div class="font-semibold text-xs mb-2 text-ink">
                        <i class="bi bi-info-circle text-sky-500 mr-1"></i> Rincian Data Pelacakan Lot:
                    </div>
                    <ul class="text-ink-muted text-xs mb-0 pl-4 list-disc space-y-1">
                        <li><strong class="text-ink">Nomor Batch / Lot:</strong> Nomor identifikasi kardus/lot produk.</li>
                        <li><strong class="text-ink">Kapasitas &amp; Sisa Unit:</strong> Akurasi kuantitas yang tersisa di dalam wadah kardus.</li>
                        <li><strong class="text-ink">Lokasi Rak Fisik:</strong> Penempatan rak penyimpanan fisik (misal: <em>RAK-A-01</em>).</li>
                        <li><strong class="text-ink">Antrean Kedatangan FIFO:</strong> Pemantauan tanggal masuk untuk rotasi pengeluaran barang First In, First Out.</li>
                    </ul>
                </div>

                <button type="button" class="mb-btn mb-btn-success px-5 py-2 text-[0.82rem]" onclick="exportBatch()">
                    <i class="bi bi-file-earmark-excel"></i>
                    <span>Unduh Laporan Batch &amp; Lokasi Rak (.xlsx)</span>
                </button>
            </div>
        </div>

        <div class="lg:col-span-5">
            <div class="mb-card p-6 h-full">
                <h5 class="font-bold mb-4 text-ink text-base">
                    <i class="bi bi-shield-check text-sky-500 mr-1.5"></i> Keunggulan Pelacakan Batch
                </h5>
                <div class="space-y-4">
                    <div class="flex items-start gap-3">
                        <div class="p-2 rounded-lg text-sky-500 shrink-0" style="background-color: rgba(14, 165, 233, 0.12);">
                            <i class="bi bi-qr-code-scan text-lg"></i>
                        </div>
                        <div>
                            <div class="font-semibold text-xs text-ink">Konektivitas QR Code Kardus</div>
                            <div class="text-ink-muted text-xs mt-0.5">Setiap nomor lot batch memiliki QR unik yang dapat dicetak menjadi stiker fisik melalui tabel master Batch.</div>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <div class="p-2 rounded-lg text-red-500 shrink-0" style="background-color: var(--mb-danger-subtle);">
                            <i class="bi bi-clock-history text-lg"></i>
                        </div>
                        <div>
                            <div class="font-semibold text-xs text-ink">Prioritas Pengeluaran FIFO</div>
                            <div class="text-ink-muted text-xs mt-0.5">Mendukung analisa lot kardus yang masuk paling awal untuk dikeluarkan terlebih dahulu agar perputaran barang optimal.</div>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <div class="p-2 rounded-lg bg-raised text-ink-secondary shrink-0 border border-line">
                            <i class="bi bi-geo-alt text-lg"></i>
                        </div>
                        <div>
                            <div class="font-semibold text-xs text-ink">Manajemen Ruang Rak</div>
                            <div class="text-ink-muted text-xs mt-0.5">Mengetahui secara persis lokasi baris rak untuk mempercepat proses picking operator.</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- TAB 4: Cadangan Basis Data -->
<div class="report-tab-content mb-tab-pane hidden" id="tab-backup">
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
        <!-- Card Backup SQL -->
        <div class="export-format-card format-database h-full">
            <div>
                <div class="flex items-center justify-between mb-2">
                    <div class="export-format-icon text-blue-500" style="background-color: var(--mb-info-subtle);">
                        <i class="bi bi-database-down"></i>
                    </div>
                    <span class="badge-soft badge-soft-primary px-2.5 py-0.5 text-[0.68rem]">
                        MySQL / MariaDB
                    </span>
                </div>
                <h4 class="export-format-title">Cadangkan Database (.sql)</h4>
                <p class="export-format-desc">
                    Ekspor seluruh struktur tabel (<code class="font-mono">CREATE TABLE</code>) dan data (<code class="font-mono">INSERT INTO</code>) dalam berkas SQL dump 1-klik, siap di-restore ke phpMyAdmin XAMPP.
                </p>
                <div class="export-format-meta">
                    <span class="report-live-badge"><i class="bi bi-file-code"></i> Format .sql murni</span>
                    <span class="report-live-badge"><i class="bi bi-shield-check"></i> Siap Restore</span>
                </div>
            </div>
            <a href="<?= site_url('api/settings/backup-sql'); ?>" class="mb-btn mb-btn-primary w-full py-2 text-[0.82rem]">
                <i class="bi bi-download"></i>
                <span>Unduh Cadangan SQL Script</span>
            </a>
        </div>

        <!-- Card Snapshot JSON -->
        <div class="export-format-card h-full" style="border-top: 3px solid #0284c7;">
            <div>
                <div class="flex items-center justify-between mb-2">
                    <div class="export-format-icon text-sky-500" style="background-color: rgba(14, 165, 233, 0.12);">
                        <i class="bi bi-filetype-json"></i>
                    </div>
                    <span class="badge-soft badge-soft-info px-2.5 py-0.5 text-[0.68rem]">
                        JSON Snapshot
                    </span>
                </div>
                <h4 class="export-format-title">Snapshot Data Aplikasi (.json)</h4>
                <p class="export-format-desc">
                    Arsip objek terstruktur yang memuat seluruh entitas master produk, batch kardus, kategori, pemasok, dan catatan riwayat mutasi stok.
                </p>
                <div class="export-format-meta">
                    <span class="report-live-badge"><i class="bi bi-code-slash"></i> Format JSON</span>
                    <span class="report-live-badge"><i class="bi bi-archive"></i> Arsip Interoperabilitas</span>
                </div>
            </div>
            <a href="<?= site_url('api/settings/backup'); ?>" class="mb-btn mb-btn-outline-info w-full py-2 text-[0.82rem]">
                <i class="bi bi-download"></i>
                <span>Unduh Snapshot JSON</span>
            </a>
        </div>

        <!-- Card Pembersihan Cache -->
        <div class="export-format-card h-full md:col-span-2 xl:col-span-1" style="border-top: 3px solid #eab308;">
            <div>
                <div class="flex items-center justify-between mb-2">
                    <div class="export-format-icon text-amber-500" style="background-color: var(--mb-warning-subtle);">
                        <i class="bi bi-trash3"></i>
                    </div>
                    <span class="badge-soft badge-soft-warning px-2.5 py-0.5 text-[0.68rem]">
                        Server Maintenance
                    </span>
                </div>
                <h4 class="export-format-title">Pembersihan Cache Server</h4>
                <p class="export-format-desc">
                    Kosongkan seluruh cache query dan cache aplikasi di server untuk menyegarkan performa tanpa menghapus preferensi atau data inventaris.
                </p>
                <div class="export-format-meta">
                    <span class="report-live-badge"><i class="bi bi-speedometer2"></i> Percepat Respon</span>
                    <span class="report-live-badge"><i class="bi bi-safe"></i> Data Aman</span>
                </div>
            </div>
            <button type="button" class="mb-btn mb-btn-outline-warning w-full py-2 text-[0.82rem]" onclick="clearServerCache()">
                <i class="bi bi-stars"></i>
                <span>Kosongkan Cache Server</span>
            </button>
        </div>
    </div>
</div>

<!-- JavaScript Logic -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    initReportTabs();
    initDatePresets();
    initFilterChangeListeners();
    fetchPreviewData();
});

function initReportTabs() {
    const tabs = document.querySelectorAll('.report-tab-btn');
    const contents = document.querySelectorAll('.report-tab-content');
    const mobileDropdown = document.getElementById('mobile-report-tab-dropdown');

    function switchReportTab(target) {
        tabs.forEach(t => {
            const isMatch = t.dataset.tab === target;
            t.classList.toggle('active', isMatch);
            if (isMatch) {
                t.scrollIntoView({ behavior: 'smooth', inline: 'center', block: 'nearest' });
            }
        });

        contents.forEach(c => {
            if (c.id === target) {
                c.classList.remove('hidden');
                c.classList.add('active');
            } else {
                c.classList.add('hidden');
                c.classList.remove('active');
            }
        });

        if (mobileDropdown && mobileDropdown.value !== target) {
            mobileDropdown.value = target;
        }

        if (window.history && window.history.replaceState) {
            window.history.replaceState(null, null, '#' + target);
        }
    }

    tabs.forEach(btn => {
        btn.addEventListener('click', function() {
            switchReportTab(this.dataset.tab);
        });
    });

    if (mobileDropdown) {
        mobileDropdown.addEventListener('change', function() {
            switchReportTab(this.value);
        });
    }

    const hash = window.location.hash.replace('#', '');
    if (hash && document.getElementById(hash)) {
        switchReportTab(hash);
    }
}

function initDatePresets() {
    const presetPills = document.querySelectorAll('.report-preset-pill');
    const startInput = document.getElementById('rep-start-date');
    const endInput = document.getElementById('rep-end-date');

    presetPills.forEach(pill => {
        pill.addEventListener('click', function() {
            presetPills.forEach(p => p.classList.remove('active'));
            this.classList.add('active');

            const range = this.dataset.range;
            const now = new Date();

            let sDate = '';
            let eDate = formatDateYMD(now);

            if (range === 'today') {
                sDate = formatDateYMD(now);
                eDate = formatDateYMD(now);
            } else if (range === '7d') {
                const past7 = new Date();
                past7.setDate(now.getDate() - 6);
                sDate = formatDateYMD(past7);
            } else if (range === 'month') {
                const firstDay = new Date(now.getFullYear(), now.getMonth(), 1);
                sDate = formatDateYMD(firstDay);
            } else if (range === 'last_month') {
                const firstDayLastMonth = new Date(now.getFullYear(), now.getMonth() - 1, 1);
                const lastDayLastMonth = new Date(now.getFullYear(), now.getMonth(), 0);
                sDate = formatDateYMD(firstDayLastMonth);
                eDate = formatDateYMD(lastDayLastMonth);
            } else if (range === 'year') {
                const firstDayYear = new Date(now.getFullYear(), 0, 1);
                sDate = formatDateYMD(firstDayYear);
            } else if (range === 'all') {
                sDate = '';
                eDate = '';
            }

            startInput.value = sDate;
            endInput.value = eDate;
            fetchPreviewData();
        });
    });

    const btnReset = document.getElementById('btn-reset-filter');
    if (btnReset) {
        btnReset.addEventListener('click', function() {
            document.getElementById('rep-product').value = '';
            document.getElementById('rep-type').value = '';
            const now = new Date();
            startInput.value = formatDateYMD(new Date(now.getFullYear(), now.getMonth(), 1));
            endInput.value = formatDateYMD(now);

            presetPills.forEach(p => p.classList.remove('active'));
            const defaultMonth = document.querySelector('.report-preset-pill[data-range="month"]');
            if (defaultMonth) defaultMonth.classList.add('active');

            fetchPreviewData();
        });
    }
}

function formatDateYMD(d) {
    const year = d.getFullYear();
    const month = String(d.getMonth() + 1).padStart(2, '0');
    const day = String(d.getDate()).padStart(2, '0');
    return `${year}-${month}-${day}`;
}

function initFilterChangeListeners() {
    const inputs = ['rep-start-date', 'rep-end-date', 'rep-product', 'rep-type'];
    inputs.forEach(id => {
        const el = document.getElementById(id);
        if (el) {
            el.addEventListener('change', function() {
                if (id === 'rep-start-date' || id === 'rep-end-date') {
                    document.querySelectorAll('.report-preset-pill').forEach(p => p.classList.remove('active'));
                }
                fetchPreviewData();
            });
        }
    });
}

let previewDebounceTimer = null;
function fetchPreviewData() {
    clearTimeout(previewDebounceTimer);
    previewDebounceTimer = setTimeout(() => {
        const startDate = document.getElementById('rep-start-date').value;
        const endDate = document.getElementById('rep-end-date').value;
        const prodId = document.getElementById('rep-product').value;
        const type = document.getElementById('rep-type').value;

        const tbody = document.getElementById('report-preview-tbody');
        const badge = document.getElementById('preview-badge-status');

        if (badge) badge.textContent = 'Memperbarui preview...';

        const params = new URLSearchParams();
        if (startDate) params.append('start_date', startDate);
        if (endDate) params.append('end_date', endDate);
        if (prodId) params.append('produk_id', prodId);
        if (type) params.append('tipe', type);
        params.append('limit', '10');

        fetch(window.BASE_URL + 'api/stok/history?' + params.toString())
            .then(res => res.json())
            .then(res => {
                if (!res.status || !res.data || res.data.length === 0) {
                    tbody.innerHTML = `
                        <tr>
                            <td colspan="8" class="text-center py-6 text-ink-muted">
                                <i class="bi bi-inbox text-2xl block mb-1 opacity-50"></i>
                                Tidak ada data mutasi yang cocok dengan kriteria filter di atas.
                            </td>
                        </tr>
                    `;
                    if (badge) badge.textContent = '0 Data Ditemukan';
                    return;
                }

                if (badge) badge.textContent = `Menampilkan ${res.data.length} Sampel Teratas`;

                let html = '';
                res.data.forEach((item, index) => {
                    const isMasuk = item.tipe === 'masuk';
                    const isOpname = item.tipe === 'penyesuaian';
                    const badgeClass = isMasuk ? 'badge-soft-success' : (isOpname ? 'badge-soft-warning' : 'badge-soft-danger');
                    const qtyNum = Number(item.jumlah) || 0;
                    const formattedQty = isOpname
                        ? `${qtyNum > 0 ? '+' : ''}${qtyNum.toLocaleString()}`
                        : `${isMasuk ? '+' : '-'}${Math.abs(qtyNum).toLocaleString()}`;
                    const textClass = isOpname
                        ? (qtyNum > 0 ? 'text-emerald-500' : (qtyNum < 0 ? 'text-red-500' : 'text-ink-secondary'))
                        : (isMasuk ? 'text-emerald-500' : 'text-red-500');
                    const iconArrow = isMasuk ? 'bi-arrow-down-left' : (isOpname ? 'bi-clipboard2-check' : 'bi-arrow-up-right');

                    html += `
                        <tr>
                            <td class="text-center text-ink-muted text-xs">${index + 1}</td>
                            <td>
                                <div class="text-xs font-semibold whitespace-nowrap text-ink">
                                    ${escapeHtml(item.tanggal_formatted || item.tanggal)}
                                </div>
                            </td>
                            <td class="text-center">
                                <span class="badge-soft ${badgeClass} text-[0.68rem] px-2 py-0.5">
                                    <i class="bi ${iconArrow}"></i> ${escapeHtml(item.tipe.toUpperCase())}
                                </span>
                            </td>
                            <td>
                                <div class="font-semibold truncate max-w-[240px] text-ink" title="${escapeHtml(item.nama_produk || '-')}">
                                    ${escapeHtml(item.nama_produk || '-')}
                                </div>
                                <span class="sku-badge text-[0.65rem]">
                                    ${escapeHtml(item.sku || '-')}
                                </span>
                            </td>
                            <td>
                                <span class="badge-soft badge-soft-secondary text-[0.7rem]">
                                    ${escapeHtml(item.nomor_batch || '-')}
                                </span>
                            </td>
                            <td class="text-right">
                                <span class="font-bold tabular-nums ${textClass}">
                                    ${formattedQty}
                                </span>
                            </td>
                            <td>
                                <span class="text-xs text-ink-muted">${escapeHtml(item.user_name || '-')}</span>
                            </td>
                            <td>
                                <span class="text-xs text-ink-muted truncate inline-block max-w-[200px]" title="${escapeHtml(item.catatan || '-')}">
                                    ${escapeHtml(item.catatan || '-')}
                                </span>
                            </td>
                        </tr>
                    `;
                });
                tbody.innerHTML = html;
            })
            .catch(err => {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="8" class="text-center py-6 text-red-500">
                            <i class="bi bi-exclamation-triangle text-2xl block mb-1"></i>
                            Gagal memuat pratinjau data. Pastikan koneksi server aktif.
                        </td>
                    </tr>
                `;
                if (badge) badge.textContent = 'Gagal Memuat';
            });
    }, 250);
}

function escapeHtml(str) {
    if (!str) return '';
    return String(str)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');
}

function exportMutasi(format) {
    const startDate = document.getElementById('rep-start-date').value;
    const endDate = document.getElementById('rep-end-date').value;
    const prodId = document.getElementById('rep-product').value;
    const type = document.getElementById('rep-type').value;

    let baseUrl = window.BASE_URL + 'api/stok/export/' + format + '?';
    const params = new URLSearchParams();
    if (startDate) params.append('start_date', startDate);
    if (endDate) params.append('end_date', endDate);
    if (prodId) params.append('produk_id', prodId);
    if (type) params.append('tipe', type);

    window.open(baseUrl + params.toString(), '_blank');
}

function exportProduk() {
    const catId = document.getElementById('prod-rep-category').value;
    let baseUrl = window.BASE_URL + 'api/produk/export/excel?';
    const params = new URLSearchParams();
    if (catId) params.append('kategori_id', catId);
    window.open(baseUrl + params.toString(), '_blank');
}

function exportBatch() {
    window.open(window.BASE_URL + 'api/batch/export/excel', '_blank');
}

function clearServerCache() {
    Swal.fire({
        title: 'Kosongkan Cache Server?',
        text: 'Cache query dan cache aplikasi di server akan dihapus untuk menyegarkan data. Pengaturan dan basis data inventaris tetap aman.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#eab308',
        cancelButtonColor: '#6b7280',
        confirmButtonText: 'Ya, Kosongkan Cache',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            const formData = new FormData();
            formData.append(window.CSRF_TOKEN_NAME, window.CSRF_HASH);

            fetch(window.BASE_URL + 'api/settings/clear-cache', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(res => {
                if (res.status) {
                    Swal.fire({
                        title: 'Cache Dibersihkan!',
                        text: res.message || 'Cache aplikasi berhasil disegarkan.',
                        icon: 'success',
                        timer: 2000,
                        showConfirmButton: false
                    });
                } else {
                    Swal.fire('Gagal!', res.message || 'Gagal membersihkan cache server.', 'error');
                }
            })
            .catch(() => {
                Swal.fire('Error!', 'Terjadi kesalahan jaringan saat mengosongkan cache.', 'error');
            });
        }
    });
}
</script>
