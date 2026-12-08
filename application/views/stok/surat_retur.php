<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php
$items = (!empty($items) && is_array($items)) ? $items : [$retur];
$primary = $items[0];
$itemCount = count($items);

$noRetur = $primary['no_retur'] ?? 'RTR/0000';
$noGrnAsal = $primary['no_dokumen_masuk'] ?? null;
$tglRetur = format_date_by_preference($primary['tanggal'] ?? date('Y-m-d H:i:s'), null, true);
$statusRetur = strtoupper($primary['status'] ?? 'DIPROSES');

$namaSupplier = $primary['nama_pemasok'] ?? 'Supplier / Pemasok Terkait';
$kontakSupplier = $primary['kontak_pemasok'] ?? '-';
$alamatSupplier = $primary['alamat_pemasok'] ?? '-';

$totalCacat = 0;
foreach ($items as $it) {
    $totalCacat += (int)($it['jumlah_cacat'] ?? 0);
}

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
    <title><?= html_escape($page_title ?? 'Surat Retur Barang Cacat'); ?></title>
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
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Inter', 'Segoe UI', system-ui, -apple-system, sans-serif;
            background-color: #f1f5f9;
            color: var(--text-primary);
            padding: 24px 16px 48px;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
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
        .print-toolbar .toolbar-actions { display: flex; align-items: center; gap: 8px; }
        .btn-action {
            display: inline-flex; align-items: center; gap: 6px;
            padding: 8px 14px; border-radius: 8px; font-size: 0.84rem;
            font-weight: 600; text-decoration: none; cursor: pointer;
            border: 1px solid transparent; transition: all 0.15s ease;
        }
        .btn-print { background: var(--brand); color: #ffffff; }
        .btn-print:hover { background: var(--brand-dark); }
        .btn-back { background: #ffffff; color: var(--text-primary); border-color: var(--border); }
        .btn-back:hover { background: var(--surface); }

        .receipt-sheet {
            max-width: 780px;
            margin: 0 auto;
            background: #ffffff;
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 36px 40px;
            box-shadow: 0 8px 28px rgba(15, 23, 42, 0.06);
        }
        .letterhead {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 20px;
            padding-bottom: 18px;
            border-bottom: 2.5px solid var(--brand);
        }
        .company-name {
            font-size: 1.45rem; font-weight: 800; color: var(--brand);
            letter-spacing: -0.02em; text-transform: uppercase; line-height: 1.2; margin-bottom: 4px;
        }
        .company-tagline { font-size: 0.86rem; font-weight: 600; color: #334155; margin-bottom: 8px; }
        .company-meta { font-size: 0.78rem; color: var(--text-muted); line-height: 1.6; }
        .company-meta i { color: #64748b; margin-right: 4px; }
        .brand-mark {
            width: 54px; height: 54px; border-radius: 12px;
            background: var(--brand); color: #ffffff;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.65rem; flex-shrink: 0;
        }
        .doc-header { text-align: center; margin: 22px 0 18px; }
        .doc-title {
            font-size: 1.12rem; font-weight: 800; letter-spacing: 0.04em;
            text-transform: uppercase; color: var(--brand-dark); margin-bottom: 4px;
        }
        .doc-ref { font-size: 0.82rem; color: var(--text-muted); font-variant-numeric: tabular-nums; }

        .info-two-col {
            display: grid;
            grid-template-columns: 1.15fr 1fr;
            gap: 14px;
            margin-bottom: 20px;
        }
        .info-box {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 13px 16px;
            font-size: 0.81rem;
        }
        .info-box-title {
            font-size: 0.7rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: var(--brand);
            margin-bottom: 6px;
        }
        .supplier-name { font-size: 0.94rem; font-weight: 800; color: var(--text-primary); margin-bottom: 4px; }
        .info-line { color: var(--text-secondary); line-height: 1.5; }
        .meta-row {
            display: flex; justify-content: space-between; gap: 8px;
            padding: 3px 0; font-size: 0.8rem;
        }
        .meta-row span:first-child { color: var(--text-muted); }
        .meta-row span:last-child { font-weight: 700; color: var(--text-primary); text-align: right; }

        .detail-table {
            width: 100%; border-collapse: collapse; margin-bottom: 18px; font-size: 0.83rem;
        }
        .detail-table th {
            background: #fef2f2; color: #991b1b; font-weight: 700; font-size: 0.73rem;
            text-transform: uppercase; letter-spacing: 0.04em; padding: 10px 10px;
            border-top: 1px solid #fecaca; border-bottom: 1.5px solid #fca5a5; text-align: left;
        }
        .detail-table td {
            padding: 11px 10px; border-bottom: 1px solid var(--border); vertical-align: top;
        }
        .mono-chip {
            display: inline-block; font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            font-size: 0.76rem; background: #f1f5f9; border: 1px solid var(--border);
            border-radius: 6px; padding: 2px 7px; color: #334155;
        }
        .qty-retur {
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            font-size: 0.98rem; font-weight: 800; color: #b91c1c; font-variant-numeric: tabular-nums;
        }
        .statement-box {
            background: #fffbeb;
            border: 1px dashed #f59e0b;
            border-radius: 8px;
            padding: 12px 14px;
            margin-bottom: 24px;
            font-size: 0.8rem;
            color: #78350f;
            line-height: 1.55;
        }
        .statement-box strong { display: block; margin-bottom: 2px; color: #92400e; text-transform: uppercase; font-size: 0.73rem; letter-spacing: 0.04em; }

        .signature-grid {
            display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px;
            margin-top: 26px; text-align: center;
        }
        .sig-box { display: flex; flex-direction: column; align-items: center; }
        .sig-role { font-size: 0.8rem; font-weight: 600; color: var(--text-secondary); margin-bottom: 58px; }
        .sig-line { width: 85%; border-top: 1px solid #334155; padding-top: 6px; }
        .sig-name { font-size: 0.86rem; font-weight: 700; color: var(--text-primary); }
        .sig-title { font-size: 0.74rem; color: var(--text-muted); margin-top: 2px; }

        .doc-footer {
            margin-top: 28px; padding-top: 12px; border-top: 1px solid var(--border);
            display: flex; justify-content: space-between; align-items: center; gap: 12px;
            font-size: 0.73rem; color: var(--text-muted);
        }

        @media (max-width: 640px) {
            .receipt-sheet { padding: 22px 18px; }
            .info-two-col { grid-template-columns: 1fr; }
            .signature-grid { grid-template-columns: 1fr; gap: 28px; }
            .doc-footer { flex-direction: column; text-align: center; }
        }
        @media print {
            @page { size: A4 portrait; margin: 12mm; }
            body { background: #ffffff; padding: 0; }
            .print-toolbar { display: none !important; }
            .receipt-sheet { border: none; border-radius: 0; box-shadow: none; padding: 0; max-width: 100%; }
        }
    </style>
</head>
<body>

    <div class="print-toolbar">
        <div class="toolbar-info">
            <i class="bi bi-arrow-return-left text-danger"></i>
            <span>Pratinjau Cetak <strong>Surat Retur Supplier <?= html_escape($noRetur); ?></strong></span>
        </div>
        <div class="toolbar-actions">
            <a href="<?= site_url('qc?tab=retur'); ?>" class="btn-action btn-back">
                <i class="bi bi-arrow-left"></i> Kembali ke QC &amp; Retur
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
                <i class="bi bi-arrow-return-left"></i>
            </div>
        </div>

        <!-- Judul Surat Retur -->
        <div class="doc-header">
            <div class="doc-title">SURAT RETUR BARANG CACAT / PENGEMBALIAN KE PEMASOK</div>
            <div class="doc-ref">
                No. Surat Retur: <strong><?= html_escape($noRetur); ?></strong>
                &nbsp;&middot;&nbsp;
                Tanggal QC: <strong><?= html_escape($tglRetur); ?></strong>
            </div>
        </div>

        <!-- Supplier Tujuan & Info Dokumen -->
        <div class="info-two-col">
            <div class="info-box">
                <div class="info-box-title"><i class="bi bi-truck"></i> Kepada Yth. Pemasok / Supplier</div>
                <div class="supplier-name"><?= html_escape($namaSupplier); ?></div>
                <div class="info-line"><i class="bi bi-telephone"></i> <?= html_escape($kontakSupplier); ?></div>
                <div class="info-line"><i class="bi bi-geo-alt"></i> <?= html_escape($alamatSupplier); ?></div>
            </div>
            <div class="info-box">
                <div class="info-box-title"><i class="bi bi-file-earmark-text"></i> Referensi Dokumen QC</div>
                <div class="meta-row"><span>Nomor Retur</span><span style="font-family:monospace;"><?= html_escape($noRetur); ?></span></div>
                <div class="meta-row"><span>Ref. Dokumen QC</span><span style="font-family:monospace;"><?= html_escape($noGrnAsal ?: '-'); ?></span></div>
                <div class="meta-row"><span>Petugas QC</span><span><?= html_escape($primary['user_name'] ?? 'Petugas Gudang'); ?></span></div>
                <div class="meta-row"><span>Status Retur</span><span><?= html_escape($statusRetur); ?></span></div>
            </div>
        </div>

        <!-- Tabel Rincian Barang Cacat -->
        <table class="detail-table">
            <thead>
                <tr>
                    <th style="width: 38px; text-align: center;">No</th>
                    <th>Nama Barang &amp; SKU</th>
                    <th style="width: 120px;">Lot / Batch</th>
                    <th>Temuan Kerusakan (Hasil QC)</th>
                    <th style="width: 100px; text-align: right;">Jml Retur</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; foreach ($items as $it): ?>
                    <tr>
                        <td style="text-align: center; color: #64748b; font-weight: 600;"><?= $no++; ?></td>
                        <td>
                            <div style="font-weight: 700; color: #0f172a; margin-bottom: 3px;"><?= html_escape($it['nama_produk'] ?? '-'); ?></div>
                            <span class="mono-chip"><?= html_escape($it['sku'] ?? '-'); ?></span>
                        </td>
                        <td>
                            <?php if (!empty($it['nomor_batch'])): ?>
                                <span class="mono-chip"><?= html_escape($it['nomor_batch']); ?></span>
                            <?php else: ?>
                                <span style="color: #94a3b8;">-</span>
                            <?php endif; ?>
                        </td>
                        <td style="color: #334155;">
                            <?= nl2br(html_escape($it['alasan_cacat'] ?? '-')); ?>
                        </td>
                        <td style="text-align: right;">
                            <span class="qty-retur"><?= number_format((int)($it['jumlah_cacat'] ?? 0)); ?></span>
                            <span style="font-size: 0.74rem; color: #64748b;">unit</span>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr style="background: #fef2f2;">
                    <td colspan="4" style="font-weight: 800; color: #991b1b; text-align: right; border-top: 1.5px solid #fca5a5;">
                        Total Barang Cacat Diretur (<?= $itemCount; ?> jenis barang):
                    </td>
                    <td style="text-align: right; border-top: 1.5px solid #fca5a5;">
                        <span class="qty-retur"><?= number_format($totalCacat); ?></span>
                        <span style="font-size: 0.74rem; color: #64748b;">unit</span>
                    </td>
                </tr>
            </tfoot>
        </table>

        <!-- Pernyataan Pengembalian -->
        <div class="statement-box">
            <strong>Keterangan Resmi Pengembalian (QC Rejection Notice):</strong>
            Barang-barang tercantum di atas dinyatakan <strong>tidak lolos pengecekan kualitas (Quality Check / QC)</strong> sehingga <strong>telah dikeluarkan dari stok persediaan layak pakai</strong> dan dikembalikan kepada pemasok terkait untuk proses penggantian barang baru atau penyesuaian nota/tagihan (<em>credit note</em>).
        </div>

        <!-- Blok 3 Tanda Tangan -->
        <div class="signature-grid">
            <div class="sig-box">
                <div class="sig-role">Diserahkan Oleh,</div>
                <div class="sig-line">
                    <div class="sig-name"><?= html_escape($primary['user_name'] ?? '( ____________________ )'); ?></div>
                    <div class="sig-title">Petugas QC / Gudang</div>
                </div>
            </div>
            <div class="sig-box">
                <div class="sig-role">Diterima Oleh,</div>
                <div class="sig-line">
                    <div class="sig-name">( ____________________ )</div>
                    <div class="sig-title">Kurir / Perwakilan Supplier</div>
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

        <div class="doc-footer">
            <span><?= html_escape($footerNote); ?></span>
            <span>Dicetak: <?= html_escape($printed_at ?? date('d/m/Y H:i')); ?></span>
        </div>
    </div>

</body>
</html>
