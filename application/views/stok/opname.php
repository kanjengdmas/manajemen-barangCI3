<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
    <div>
        <h3 class="fw-bold mb-1" style="color: var(--mb-text-primary);">Stock Opname (Penyesuaian Stok)</h3>
        <p class="text-muted small mb-0">
            Cocokkan stok fisik hasil penghitungan gudang dengan catatan sistem secara akurat dan tercatat.
        </p>
    </div>
    <a href="<?= site_url('stok'); ?>" class="btn btn-sm btn-outline-secondary d-inline-flex align-items-center gap-1 align-self-start align-self-sm-auto flex-shrink-0">
        <i class="bi bi-arrow-left"></i> Kembali ke Mutasi
    </a>
</div>

<div class="row g-4">
    <div class="col-12 col-lg-8">
        <div class="mb-card p-4">
            <?= form_open('stok/opname_store', ['id' => 'form-opname', 'class' => 'needs-validation']); ?>
                <input type="hidden" name="scan_mode" value="manual">

                <div class="mb-3">
                    <label for="produk-select" class="form-label fw-semibold">
                        Pilih Produk / Barang <span class="text-danger">*</span>
                    </label>
                    <select name="produk_id" id="produk-select" class="form-select" required>
                        <option value="">-- Pilih Produk yang Diopname --</option>
                        <?php
                        $preselectId = $selected_produk_id ?? ($this->input->get('produk_id') ?? '');
                        foreach (($products ?? []) as $p):
                        ?>
                            <option
                                value="<?= $p['id']; ?>"
                                data-stock="<?= (int)$p['stok']; ?>"
                                data-satuan="unit"
                                <?= ((string)$preselectId === (string)$p['id']) ? 'selected' : ''; ?>
                            >
                                <?= html_escape($p['nama_produk']); ?> (SKU: <?= html_escape($p['sku']); ?>) — Stok Sistem: <?= number_format((int)$p['stok']); ?> unit
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="batch-select" class="form-label fw-semibold">
                        Batch / Lokasi Kardus <span class="text-muted small fw-normal">(Opsional — disarankan untuk opname per batch)</span>
                    </label>
                    <select name="batch_id" id="batch-select" class="form-select">
                        <option value="">-- Sesuaikan Total Stok Produk (Tanpa Batch Spesifik) --</option>
                    </select>
                    <div class="form-text text-muted small" id="batch-helper">
                        Pilih produk terlebih dahulu untuk memuat seluruh batch (termasuk batch berstok 0).
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-12 col-sm-4">
                        <label class="form-label fw-semibold text-muted small">Stok Sistem Saat Ini</label>
                        <div
                            class="form-control fw-bold tabular-nums"
                            id="display-stok-sistem"
                            style="background-color: var(--mb-card-raised); border-color: var(--mb-border); color: var(--mb-text-primary);"
                        >-</div>
                    </div>
                    <div class="col-12 col-sm-4">
                        <label for="stok-fisik-input" class="form-label fw-semibold">
                            Stok Fisik (Hasil Hitung) <span class="text-danger">*</span>
                        </label>
                        <input
                            type="number"
                            name="stok_fisik"
                            id="stok-fisik-input"
                            class="form-control fw-semibold tabular-nums"
                            min="0"
                            step="1"
                            required
                            placeholder="Contoh: 25"
                        >
                    </div>
                    <div class="col-12 col-sm-4">
                        <label class="form-label fw-semibold text-muted small">Selisih Penyesuaian</label>
                        <div
                            class="form-control fw-bold tabular-nums"
                            id="display-selisih"
                            style="background-color: var(--mb-card-raised); border-color: var(--mb-border); color: var(--mb-text-primary);"
                        >-</div>
                    </div>
                </div>

                <div id="opname-warning" class="alert alert-warning py-2 px-3 small d-none mb-3" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-1"></i>
                    <span id="opname-warning-text"></span>
                </div>

                <div class="mb-4">
                    <label for="catatan-input" class="form-label fw-semibold">
                        Keterangan / Alasan Penyesuaian
                    </label>
                    <textarea
                        name="catatan"
                        id="catatan-input"
                        rows="3"
                        class="form-control"
                        placeholder="Misal: Hasil hitung fisik rak A2, ditemukan 2 unit rusak / selisih hitung..."
                    ></textarea>
                </div>

                <div class="d-flex flex-wrap gap-2 pt-3 border-top" style="border-color: var(--mb-border) !important;">
                    <button type="submit" id="btn-submit-opname" class="btn btn-warning fw-semibold px-4 text-dark">
                        <i class="bi bi-clipboard2-check me-1"></i> Simpan Hasil Stock Opname
                    </button>
                    <a href="<?= site_url('stok'); ?>" class="btn btn-outline-secondary px-3">Batal</a>
                </div>
            <?= form_close(); ?>
        </div>
    </div>

    <div class="col-12 col-lg-4">
        <div class="mb-card p-4 h-100">
            <h6 class="fw-bold d-flex align-items-center gap-2 mb-3" style="color: var(--mb-text-primary);">
                <i class="bi bi-info-circle text-warning"></i> Panduan Stock Opname
            </h6>
            <ul class="small text-muted ps-3 mb-3 d-flex flex-column gap-2">
                <li>Pilih produk dan (jika ada) batch kardus yang dihitung di rak fisik.</li>
                <li>Masukkan jumlah <strong style="color: var(--mb-text-primary);">stok fisik</strong> sebenarnya hasil pengecekan gudang.</li>
                <li>Sistem otomatis menghitung selisih (<code>fisik - sistem</code>) dan mencatat riwayat dengan tipe <strong style="color: var(--mb-text-primary);">Penyesuaian</strong>.</li>
                <li>Selisih <strong style="color: var(--mb-text-primary);">0</strong> tetap dicatat sebagai bukti audit bahwa stok sistem telah sesuai fisik.</li>
            </ul>
            <div class="p-3 rounded small" style="background-color: var(--mb-card-raised); border: 1px solid var(--mb-border);">
                <div class="fw-semibold mb-1" style="color: var(--mb-text-primary);">Validasi Otomatis:</div>
                <div class="text-muted">• Stok fisik tidak boleh kurang dari 0.</div>
                <div class="text-muted">• Jika memilih batch, stok fisik tidak boleh melebihi kapasitas kardus batch.</div>
                <div class="text-muted">• Perubahan menyinkronkan total stok produk &amp; ringkasan stok secara atomik.</div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const prodSelect = document.getElementById('produk-select');
    const batchSelect = document.getElementById('batch-select');
    const batchHelper = document.getElementById('batch-helper');
    const fisikInput = document.getElementById('stok-fisik-input');
    const sistemBox = document.getElementById('display-stok-sistem');
    const selisihBox = document.getElementById('display-selisih');
    const warningBox = document.getElementById('opname-warning');
    const warningText = document.getElementById('opname-warning-text');
    const submitBtn = document.getElementById('btn-submit-opname');

    function setSelisihStyle(colorClass) {
        selisihBox.className = `form-control fw-bold tabular-nums ${colorClass}`;
        selisihBox.style.backgroundColor = 'var(--mb-card-raised)';
        selisihBox.style.borderColor = 'var(--mb-border)';
    }

    function getActiveState() {
        const prodOpt = prodSelect.options[prodSelect.selectedIndex];
        const batchOpt = batchSelect.options[batchSelect.selectedIndex];
        if (!prodOpt || !prodOpt.value) {
            return { hasSelection: false, stokSistem: null, satuan: 'unit', kapasitas: null };
        }
        const satuan = prodOpt.dataset.satuan || 'unit';
        if (batchOpt && batchOpt.value) {
            const batchStock = parseInt(batchOpt.dataset.stock ?? '0', 10);
            const kapasitas = parseInt(batchOpt.dataset.kapasitas ?? '0', 10);
            return { hasSelection: true, stokSistem: batchStock, satuan, kapasitas: kapasitas > 0 ? kapasitas : null };
        }
        return { hasSelection: true, stokSistem: parseInt(prodOpt.dataset.stock ?? '0', 10), satuan, kapasitas: null };
    }

    function updateSummary() {
        const state = getActiveState();
        warningBox.classList.add('d-none');
        submitBtn.disabled = false;

        if (!state.hasSelection) {
            sistemBox.textContent = '-';
            selisihBox.textContent = '-';
            setSelisihStyle('text-muted');
            return;
        }

        sistemBox.textContent = `${state.stokSistem.toLocaleString('id-ID')} ${state.satuan}`;

        const rawFisik = fisikInput.value.trim();
        if (rawFisik === '') {
            selisihBox.textContent = '-';
            setSelisihStyle('text-muted');
            return;
        }

        const fisik = parseInt(rawFisik, 10);
        if (Number.isNaN(fisik) || fisik < 0) {
            selisihBox.textContent = 'Tidak valid';
            setSelisihStyle('text-danger');
            return;
        }

        const selisih = fisik - state.stokSistem;
        if (selisih > 0) {
            selisihBox.textContent = `+${selisih.toLocaleString('id-ID')} ${state.satuan}`;
            setSelisihStyle('text-success');
        } else if (selisih < 0) {
            selisihBox.textContent = `${selisih.toLocaleString('id-ID')} ${state.satuan}`;
            setSelisihStyle('text-danger');
        } else {
            selisihBox.textContent = `0 ${state.satuan} (Sesuai)`;
            setSelisihStyle('text-secondary');
        }

        if (state.kapasitas !== null && fisik > state.kapasitas) {
            warningText.textContent = `Stok fisik (${fisik}) melebihi kapasitas batch (${state.kapasitas}).`;
            warningBox.classList.remove('d-none');
            submitBtn.disabled = true;
        }
    }

    async function loadBatches(prodId) {
        batchSelect.innerHTML = '<option value="">-- Sesuaikan Total Stok Produk (Tanpa Batch Spesifik) --</option>';
        if (!prodId) {
            batchHelper.textContent = 'Pilih produk terlebih dahulu untuk memuat seluruh batch (termasuk batch berstok 0).';
            updateSummary();
            return;
        }

        batchHelper.textContent = 'Memuat daftar batch...';
        try {
            const baseUrl = window.BASE_URL || '<?= base_url(); ?>';
            const res = await fetch(`${baseUrl}api/batch/recommendations?produk_id=${encodeURIComponent(prodId)}&all=1`);
            const json = await res.json();
            const rows = (json && json.status && Array.isArray(json.data)) ? json.data : [];

            if (rows.length === 0) {
                batchHelper.textContent = 'Produk ini belum memiliki batch kardus; opname akan menyesuaikan total stok produk.';
            } else {
                rows.forEach((b) => {
                    const opt = document.createElement('option');
                    opt.value = b.id;
                    opt.dataset.stock = b.stok_saat_ini ?? 0;
                    opt.dataset.kapasitas = b.kapasitas ?? 0;
                    const loc = b.lokasi_rak ? ` • Rak ${b.lokasi_rak}` : '';
                    const capText = Number(b.kapasitas) > 0 ? `/${b.kapasitas}` : '';
                    opt.textContent = `${b.nomor_batch} — Sistem: ${b.stok_saat_ini}${capText} unit${loc}`;
                    batchSelect.appendChild(opt);
                });
                batchHelper.textContent = `Ditemukan ${rows.length} batch (FIFO). Pilih batch jika menghitung kardus tertentu.`;
            }
        } catch (err) {
            batchHelper.textContent = 'Gagal memuat daftar batch. Opname tetap bisa dilakukan pada level produk.';
        }
        updateSummary();
    }

    prodSelect.addEventListener('change', () => {
        loadBatches(prodSelect.value);
    });
    batchSelect.addEventListener('change', updateSummary);
    fisikInput.addEventListener('input', updateSummary);

    if (prodSelect.value) {
        loadBatches(prodSelect.value);
    }
});
</script>
