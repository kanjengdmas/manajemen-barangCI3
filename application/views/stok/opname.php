<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<div class="flex flex-col sm:flex-row justify-between sm:items-center gap-3 mb-6">
    <div>
        <h3 class="text-xl sm:text-2xl font-bold mb-1 text-ink">Stock Opname (Penyesuaian Stok)</h3>
        <p class="text-ink-muted text-xs sm:text-sm mb-0">
            Cocokkan stok fisik hasil penghitungan gudang dengan catatan sistem secara akurat dan tercatat.
        </p>
    </div>
    <a href="<?= site_url('stok'); ?>" class="mb-btn mb-btn-sm mb-btn-outline self-start sm:self-auto shrink-0">
        <i class="bi bi-arrow-left"></i> Kembali ke Mutasi
    </a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    <div class="lg:col-span-8">
        <div class="mb-card p-6">
            <?= form_open('stok/opname_store', ['id' => 'form-opname', 'class' => 'needs-validation']); ?>
                <input type="hidden" name="scan_mode" value="manual">

                <div class="mb-4">
                    <label for="produk-select" class="mb-label">
                        Pilih Produk / Barang <span class="text-red-500">*</span>
                    </label>
                    <select name="produk_id" id="produk-select" class="mb-select" required>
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

                <div class="mb-4">
                    <label for="batch-select" class="mb-label">
                        Batch / Lokasi Kardus <span class="text-ink-muted text-xs font-normal">(Opsional — disarankan untuk opname per batch)</span>
                    </label>
                    <select name="batch_id" id="batch-select" class="mb-select">
                        <option value="">-- Sesuaikan Total Stok Produk (Tanpa Batch Spesifik) --</option>
                    </select>
                    <div class="text-xs text-ink-muted mt-1" id="batch-helper">
                        Pilih produk terlebih dahulu untuk memuat seluruh batch (termasuk batch berstok 0).
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-4">
                    <div>
                        <label class="mb-label text-ink-muted text-xs">Stok Sistem Saat Ini</label>
                        <div class="mb-input font-bold tabular-nums bg-raised text-ink" id="display-stok-sistem">-</div>
                    </div>
                    <div>
                        <label for="stok-fisik-input" class="mb-label">
                            Stok Fisik (Hasil Hitung) <span class="text-red-500">*</span>
                        </label>
                        <input
                            type="number"
                            name="stok_fisik"
                            id="stok-fisik-input"
                            class="mb-input font-semibold tabular-nums"
                            min="0"
                            step="1"
                            required
                            placeholder="Contoh: 25"
                        >
                    </div>
                    <div>
                        <label class="mb-label text-ink-muted text-xs">Selisih Penyesuaian</label>
                        <div class="mb-input font-bold tabular-nums bg-raised text-ink" id="display-selisih">-</div>
                    </div>
                </div>

                <div id="opname-warning" class="mb-alert mb-alert-warning py-2 px-3 text-xs hidden mb-4" role="alert">
                    <i class="bi bi-exclamation-triangle-fill shrink-0"></i>
                    <span id="opname-warning-text"></span>
                </div>

                <div class="mb-5">
                    <label for="catatan-input" class="mb-label">
                        Keterangan / Alasan Penyesuaian
                    </label>
                    <textarea
                        name="catatan"
                        id="catatan-input"
                        rows="3"
                        class="mb-textarea"
                        placeholder="Misal: Hasil hitung fisik rak A2, ditemukan 2 unit rusak / selisih hitung..."
                    ></textarea>
                </div>

                <div class="flex flex-wrap gap-2 pt-4 border-t border-line">
                    <button type="submit" id="btn-submit-opname" class="mb-btn mb-btn-warning px-5">
                        <i class="bi bi-clipboard2-check mr-1"></i> Simpan Hasil Stock Opname
                    </button>
                    <a href="<?= site_url('stok'); ?>" class="mb-btn mb-btn-outline px-4">Batal</a>
                </div>
            <?= form_close(); ?>
        </div>
    </div>

    <div class="lg:col-span-4">
        <div class="mb-card p-6 h-full">
            <h6 class="font-bold flex items-center gap-2 mb-3 text-ink text-sm">
                <i class="bi bi-info-circle text-amber-500"></i> Panduan Stock Opname
            </h6>
            <ul class="text-xs text-ink-muted pl-4 mb-4 flex flex-col gap-2 list-disc">
                <li>Pilih produk dan (jika ada) batch kardus yang dihitung di rak fisik.</li>
                <li>Masukkan jumlah <strong class="text-ink">stok fisik</strong> sebenarnya hasil pengecekan gudang.</li>
                <li>Sistem otomatis menghitung selisih (<code class="font-mono text-red-500">fisik - sistem</code>) dan mencatat riwayat dengan tipe <strong class="text-ink">Penyesuaian</strong>.</li>
                <li>Selisih <strong class="text-ink">0</strong> tetap dicatat sebagai bukti audit bahwa stok sistem telah sesuai fisik.</li>
            </ul>
            <div class="p-3.5 rounded-lg text-xs bg-raised border border-line space-y-1">
                <div class="font-semibold mb-1 text-ink">Validasi Otomatis:</div>
                <div class="text-ink-muted">• Stok fisik tidak boleh kurang dari 0.</div>
                <div class="text-ink-muted">• Jika memilih batch, stok fisik tidak boleh melebihi kapasitas kardus batch.</div>
                <div class="text-ink-muted">• Perubahan menyinkronkan total stok produk &amp; ringkasan stok secara atomik.</div>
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
        selisihBox.className = `mb-input font-bold tabular-nums bg-raised ${colorClass}`;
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
        warningBox.classList.add('hidden');
        submitBtn.disabled = false;

        if (!state.hasSelection) {
            sistemBox.textContent = '-';
            selisihBox.textContent = '-';
            setSelisihStyle('text-ink-muted');
            return;
        }

        sistemBox.textContent = `${state.stokSistem.toLocaleString('id-ID')} ${state.satuan}`;

        const rawFisik = fisikInput.value.trim();
        if (rawFisik === '') {
            selisihBox.textContent = '-';
            setSelisihStyle('text-ink-muted');
            return;
        }

        const fisik = parseInt(rawFisik, 10);
        if (Number.isNaN(fisik) || fisik < 0) {
            selisihBox.textContent = 'Tidak valid';
            setSelisihStyle('!text-red-500');
            return;
        }

        const selisih = fisik - state.stokSistem;
        if (selisih > 0) {
            selisihBox.textContent = `+${selisih.toLocaleString('id-ID')} ${state.satuan}`;
            setSelisihStyle('!text-emerald-500');
        } else if (selisih < 0) {
            selisihBox.textContent = `${selisih.toLocaleString('id-ID')} ${state.satuan}`;
            setSelisihStyle('!text-red-500');
        } else {
            selisihBox.textContent = `0 ${state.satuan} (Sesuai)`;
            setSelisihStyle('text-ink-secondary');
        }

        if (state.kapasitas !== null && fisik > state.kapasitas) {
            warningText.textContent = `Stok fisik (${fisik}) melebihi kapasitas batch (${state.kapasitas}).`;
            warningBox.classList.remove('hidden');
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
