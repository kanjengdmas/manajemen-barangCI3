<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php
$tipeLower = isset($tx['tipe']) ? strtolower($tx['tipe']) : 'keluar';
$isMasuk   = ($tipeLower === 'masuk');
$isOpname  = ($tipeLower === 'penyesuaian');
$qtyVal    = (int)($tx['jumlah'] ?? 0);
$formattedQty = $isOpname
    ? ($qtyVal > 0 ? '+' : '') . number_format($qtyVal)
    : ($isMasuk ? '+' : '-') . number_format(abs($qtyVal));
$refYear   = !empty($tx['tanggal']) ? date('Y', strtotime($tx['tanggal'])) : date('Y');
$refMonth  = !empty($tx['tanggal']) ? date('m', strtotime($tx['tanggal'])) : date('m');
$refNumber = 'BUKTI/' . $refYear . '/' . $refMonth . '/' . str_pad((int)$tx['id'], 4, '0', STR_PAD_LEFT);
$txDate    = format_date_by_preference($tx['tanggal'] ?? date('Y-m-d H:i:s'), null, true);

$namaPerusahaan = $company['nama_perusahaan'] ?? 'PT. Gudang Solusi Indonesia';
$tagline        = $company['tagline'] ?? 'Sistem Pergudangan & Manajemen Inventaris Terpadu';
$alamat         = $company['alamat'] ?? '-';
$telepon        = $company['telepon'] ?? '-';
$email          = $company['email'] ?? '-';
$picName        = $company['pic_name'] ?? 'Kepala Gudang';
$picJabatan     = $company['pic_jabatan'] ?? 'Kepala Gudang & Operasional';
$footerNote     = $company['footer_note'] ?? 'Dokumen ini sah dan diterbitkan secara elektronik oleh Sistem Manajemen Barang.';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= html_escape($page_title ?? 'Bukti Serah Terima Barang'); ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        :root {
            --brand: #dc2626;
            --brand-dark: #b91c1c;
            --text-primary: #0f172a;
            --text-secondary: #475569;
            --text-muted: #64748b;
            --border: #e2e8f0;
            --surface: #f8fafc;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Inter', 'Segoe UI', system-ui, -apple-system, sans-serif;
            background-color: #f1f5f9;
            color: var(--text-primary);
            padding: 24px 16px 48px;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        /* Action Bar (hidden when printing) */
        .print-toolbar {
            max-width: 780px;
            margin: 0 auto 16px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            background: #ffffff;
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 10px 16px;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.05);
        }

        .print-toolbar .toolbar-info {
            font-size: 0.85rem;
            color: var(--text-secondary);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .print-toolbar .toolbar-actions {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .btn-action {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 14px;
            border-radius: 8px;
            font-size: 0.84rem;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            border: 1px solid transparent;
            transition: all 0.15s ease;
        }

        .btn-print {
            background: var(--brand);
            color: #ffffff;
        }
        .btn-print:hover {
            background: var(--brand-dark);
        }

        .btn-back {
            background: #ffffff;
            color: var(--text-primary);
            border-color: var(--border);
        }
        .btn-back:hover {
            background: var(--surface);
        }

        /* Paper Container */
        .receipt-sheet {
            max-width: 780px;
            margin: 0 auto;
            background: #ffffff;
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 36px 40px;
            box-shadow: 0 8px 28px rgba(15, 23, 42, 0.06);
        }

        /* Letterhead (matches Preview Kop Surat Resmi) */
        .letterhead {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 20px;
            padding-bottom: 18px;
            border-bottom: 2.5px solid var(--brand);
        }

        .company-name {
            font-size: 1.45rem;
            font-weight: 800;
            color: var(--brand);
            letter-spacing: -0.02em;
            text-transform: uppercase;
            line-height: 1.2;
            margin-bottom: 4px;
        }

        .company-tagline {
            font-size: 0.86rem;
            font-weight: 600;
            color: #334155;
            margin-bottom: 8px;
        }

        .company-meta {
            font-size: 0.78rem;
            color: var(--text-muted);
            line-height: 1.6;
        }

        .company-meta i {
            color: #64748b;
            margin-right: 4px;
        }

        .brand-mark {
            width: 54px;
            height: 54px;
            border-radius: 12px;
            background: var(--brand);
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.65rem;
            flex-shrink: 0;
        }

        /* Document Title */
        .doc-header {
            text-align: center;
            margin: 22px 0 20px;
        }

        .doc-title {
            font-size: 1.12rem;
            font-weight: 800;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            color: var(--text-primary);
            margin-bottom: 4px;
        }

        .doc-ref {
            font-size: 0.82rem;
            color: var(--text-muted);
            font-variant-numeric: tabular-nums;
        }

        /* Meta Summary Grid */
        .meta-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px 24px;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 14px 18px;
            margin-bottom: 20px;
            font-size: 0.83rem;
        }

        .meta-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
        }

        .meta-label {
            color: var(--text-muted);
            font-weight: 500;
        }

        .meta-value {
            color: var(--text-primary);
            font-weight: 600;
            text-align: right;
            font-variant-numeric: tabular-nums;
        }

        .badge-tipe {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 3px 10px;
            border-radius: 999px;
            font-size: 0.74rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.03em;
        }

        .badge-in {
            background: #dcfce7;
            color: #15803d;
        }

        .badge-out {
            background: #fee2e2;
            color: #b91c1c;
        }

        .badge-adjust {
            background: #fef3c7;
            color: #b45309;
        }

        /* Detail Table */
        .detail-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 18px;
            font-size: 0.84rem;
        }

        .detail-table th {
            background: #f8fafc;
            color: var(--text-secondary);
            font-weight: 700;
            font-size: 0.74rem;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            padding: 10px 12px;
            border-top: 1px solid var(--border);
            border-bottom: 1.5px solid #cbd5e1;
            text-align: left;
        }

        .detail-table td {
            padding: 12px;
            border-bottom: 1px solid var(--border);
            vertical-align: middle;
        }

        .mono-chip {
            display: inline-block;
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            font-size: 0.78rem;
            background: #f1f5f9;
            border: 1px solid var(--border);
            border-radius: 6px;
            padding: 2px 7px;
            color: #334155;
        }

        .qty-highlight {
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            font-size: 1rem;
            font-weight: 800;
            font-variant-numeric: tabular-nums;
        }

        .qty-in { color: #15803d; }
        .qty-out { color: #b91c1c; }
        .qty-adjust { color: #b45309; }

        /* Notes Box */
        .notes-box {
            border: 1px dashed #cbd5e1;
            border-radius: 8px;
            padding: 12px 14px;
            margin-bottom: 24px;
            font-size: 0.82rem;
            color: var(--text-secondary);
            line-height: 1.55;
        }

        .notes-box strong {
            color: var(--text-primary);
            display: block;
            margin-bottom: 3px;
            font-size: 0.76rem;
            text-transform: uppercase;
            letter-spacing: 0.04em;
        }

        /* 3-Party Signature Block */
        .signature-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-top: 28px;
            text-align: center;
        }

        .sig-box {
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .sig-role {
            font-size: 0.8rem;
            font-weight: 600;
            color: var(--text-secondary);
            margin-bottom: 58px;
        }

        .sig-line {
            width: 85%;
            border-top: 1px solid #334155;
            padding-top: 6px;
        }

        .sig-name {
            font-size: 0.86rem;
            font-weight: 700;
            color: var(--text-primary);
        }

        .sig-title {
            font-size: 0.74rem;
            color: var(--text-muted);
            margin-top: 2px;
        }

        /* Footer */
        .doc-footer {
            margin-top: 28px;
            padding-top: 12px;
            border-top: 1px solid var(--border);
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            font-size: 0.73rem;
            color: var(--text-muted);
        }

        @media (max-width: 600px) {
            .receipt-sheet { padding: 22px 18px; }
            .meta-grid { grid-template-columns: 1fr; }
            .signature-grid { grid-template-columns: 1fr; gap: 28px; }
            .doc-footer { flex-direction: column; text-align: center; }
        }

        @media print {
            @page {
                size: A4 portrait;
                margin: 12mm;
            }
            body {
                background: #ffffff;
                padding: 0;
            }
            .print-toolbar {
                display: none !important;
            }
            .receipt-sheet {
                border: none;
                border-radius: 0;
                box-shadow: none;
                padding: 0;
                max-width: 100%;
            }
        }
    </style>
</head>
<body>

    <div class="print-toolbar">
        <div class="toolbar-info">
            <i class="bi bi-file-earmark-check text-danger"></i>
            <span>Pratinjau Cetak Surat Bukti Transaksi <strong><?= html_escape($refNumber); ?></strong></span>
        </div>
        <div class="toolbar-actions">
            <a href="<?= site_url('stok'); ?>" class="btn-action btn-back">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
            <button type="button" class="btn-action btn-print" onclick="window.print()">
                <i class="bi bi-printer"></i> Cetak / Simpan PDF
            </button>
        </div>
    </div>

    <div class="receipt-sheet">
        <!-- Kop Surat Resmi -->
        <div class="letterhead">
            <div>
                <div class="company-name"><?= html_escape($namaPerusahaan); ?></div>
                <div class="company-tagline"><?= html_escape($tagline); ?></div>
                <div class="company-meta">
                    <div><i class="bi bi-geo-alt"></i><?= html_escape($alamat); ?></div>
                    <div>
                        <i class="bi bi-telephone"></i><?= html_escape($telepon); ?>
                        &nbsp;&middot;&nbsp;
                        <i class="bi bi-envelope"></i><?= html_escape($email); ?>
                    </div>
                </div>
            </div>
            <div class="brand-mark">
                <i class="bi bi-box-seam-fill"></i>
            </div>
        </div>

        <!-- Judul Dokumen -->
        <div class="doc-header">
            <div class="doc-title">
                <?= $isMasuk ? 'SURAT BUKTI PENERIMAAN BARANG' : ($isOpname ? 'BERITA ACARA PENYESUAIAN / STOCK OPNAME' : 'SURAT JALAN &amp; BUKTI SERAH TERIMA BARANG'); ?>
            </div>
            <div class="doc-ref">
                No: <strong><?= html_escape($refNumber); ?></strong> &nbsp;&middot;&nbsp; Tanggal Mutasi: <strong><?= html_escape($txDate); ?></strong>
            </div>
        </div>

        <!-- Ringkasan Transaksi -->
        <div class="meta-grid">
            <div class="meta-item">
                <span class="meta-label">Jenis Mutasi</span>
                <span class="meta-value">
                    <?php
                    $badgeCls = $isMasuk ? 'badge-in' : ($isOpname ? 'badge-adjust' : 'badge-out');
                    $badgeIcon = $isMasuk ? 'bi-arrow-down-left' : ($isOpname ? 'bi-clipboard2-check' : 'bi-arrow-up-right');
                    $badgeLabel = $isMasuk ? 'Stok Masuk (IN)' : ($isOpname ? 'Stock Opname (Penyesuaian)' : 'Stok Keluar (OUT)');
                    ?>
                    <span class="badge-tipe <?= $badgeCls; ?>">
                        <i class="bi <?= $badgeIcon; ?>"></i>
                        <?= $badgeLabel; ?>
                    </span>
                </span>
            </div>
            <div class="meta-item">
                <span class="meta-label">Operator Gudang</span>
                <span class="meta-value"><?= html_escape($tx['user_name'] ?? 'Administrator'); ?></span>
            </div>
            <div class="meta-item">
                <span class="meta-label">Metode Input</span>
                <span class="meta-value"><?= html_escape(strtoupper($tx['scan_mode'] ?? 'MANUAL')); ?></span>
            </div>
            <div class="meta-item">
                <span class="meta-label">Lokasi Rak Fisik</span>
                <span class="meta-value"><?= html_escape($tx['lokasi_rak'] ?? '-'); ?></span>
            </div>
        </div>

        <!-- Tabel Rincian Barang -->
        <table class="detail-table">
            <thead>
                <tr>
                    <th style="width: 44px; text-align: center;">No</th>
                    <th>Nama Barang / Material</th>
                    <th style="width: 130px;">Kode SKU</th>
                    <th style="width: 145px;">Lot / Batch</th>
                    <th style="width: 120px; text-align: right;">Kuantitas</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td style="text-align: center; color: #64748b; font-weight: 600;">1</td>
                    <td>
                        <div style="font-weight: 700; color: #0f172a;"><?= html_escape($tx['nama_produk'] ?? '-'); ?></div>
                    </td>
                    <td>
                        <span class="mono-chip"><?= html_escape($tx['sku'] ?? '-'); ?></span>
                    </td>
                    <td>
                        <?php if (!empty($tx['nomor_batch'])): ?>
                            <span class="mono-chip"><?= html_escape($tx['nomor_batch']); ?></span>
                        <?php else: ?>
                            <span style="color: #94a3b8;">-</span>
                        <?php endif; ?>
                    </td>
                    <td style="text-align: right;">
                        <?php
                        $qtyClass = $isMasuk ? 'qty-in' : ($isOpname ? ($qtyVal > 0 ? 'qty-in' : ($qtyVal < 0 ? 'qty-out' : 'qty-adjust')) : 'qty-out');
                        ?>
                        <span class="qty-highlight <?= $qtyClass; ?>">
                            <?= $formattedQty; ?>
                        </span>
                        <span style="font-size: 0.76rem; color: #64748b;">unit</span>
                    </td>
                </tr>
            </tbody>
        </table>

        <!-- Catatan Operasional -->
        <div class="notes-box">
            <strong>Catatan Operasional / Keterangan:</strong>
            <?= !empty($tx['catatan']) ? nl2br(html_escape($tx['catatan'])) : 'Barang inventaris telah diperiksa fisik dan dicatat dalam audit trail sistem manajemen persediaan.'; ?>
        </div>

        <!-- Blok Legalitas 3 Tanda Tangan -->
        <div class="signature-grid">
            <div class="sig-box">
                <div class="sig-role">Diserahkan Oleh,</div>
                <div class="sig-line">
                    <div class="sig-name">( ____________________ )</div>
                    <div class="sig-title"><?= $isMasuk ? 'Pengirim / Pemasok' : 'Petugas Gudang'; ?></div>
                </div>
            </div>
            <div class="sig-box">
                <div class="sig-role">Diterima Oleh,</div>
                <div class="sig-line">
                    <div class="sig-name">( ____________________ )</div>
                    <div class="sig-title"><?= $isMasuk ? 'Petugas Gudang' : 'Penerima / Divisi'; ?></div>
                </div>
            </div>
            <div class="sig-box">
                <div class="sig-role">Mengetahui,</div>
                <div class="sig-line">
                    <div class="sig-name"><?= html_escape($picName); ?></div>
                    <div class="sig-title"><?= html_escape($picJabatan); ?></div>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div class="doc-footer">
            <span><?= html_escape($footerNote); ?></span>
            <span>Dicetak: <?= html_escape($printed_at ?? date('d/m/Y H:i')); ?></span>
        </div>
    </div>

</body>
</html>
