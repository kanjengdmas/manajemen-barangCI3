<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<div class="max-w-3xl mx-auto">
    <div class="flex items-center justify-between gap-3 mb-6">
        <div>
            <h2 class="text-xl sm:text-2xl font-bold mb-1 text-ink">Pencatatan Stok Keluar (FEFO / FIFO)</h2>
            <p class="text-ink-muted text-xs sm:text-sm mb-0">Pengeluaran barang dari gudang dengan rekomendasi prioritas kadaluarsa.</p>
        </div>
        <a href="<?= site_url('stok'); ?>" class="mb-btn mb-btn-sm mb-btn-outline">
            <i class="bi bi-arrow-left"></i> Kembali ke Riwayat
        </a>
    </div>

    <div class="mb-card p-6">
        <?= form_open('stok/keluar_store'); ?>
            <input type="hidden" name="scan_mode" value="manual">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-4">
                <div class="md:col-span-12">
                    <label class="mb-label">Pilih Produk <span class="text-red-500">*</span></label>
                    <select name="produk_id" id="produk-select" class="mb-select" required onchange="onProductKeluarChange()">
                        <option value="">-- Pilih Barang / Produk --</option>
                        <?php foreach ($products as $p): ?>
                            <option value="<?= $p['id']; ?>" data-stock="<?= $p['stok']; ?>">
                                <?= html_escape($p['nama_produk']); ?> (SKU: <?= html_escape($p['sku']); ?>) — Tersedia: <?= number_format($p['stok']); ?> unit
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Rekomendasi Batch FIFO Alert -->
                <div class="md:col-span-12 hidden" id="fefo-recommendation-box">
                    <div class="rounded-xl p-4 border" style="background-color: var(--mb-warning-subtle); border-color: rgba(245, 158, 11, 0.3);">
                        <div class="flex items-center gap-2 mb-2">
                            <i class="bi bi-clock-history text-amber-500 text-lg"></i>
                            <span class="font-bold text-ink text-sm">Rekomendasi Pengeluaran Batch (FIFO)</span>
                        </div>
                        <div class="text-xs text-ink-secondary mb-2.5">
                            Sistem merekomendasikan batch yang masuk paling awal ke gudang (First In, First Out):
                        </div>
                        <div id="batch-recommendations-list" class="flex flex-wrap gap-2"></div>
                    </div>
                </div>

                <div class="md:col-span-7">
                    <label class="mb-label">Alokasi Pengurangan dari Batch</label>
                    <select name="batch_id" id="batch-select" class="mb-select">
                        <option value="">-- Tanpa Batch Spesifik / Stok Bebas --</option>
                    </select>
                    <div class="text-xs text-ink-muted mt-1">Pilih batch tertentu untuk mengurangi stok lot bersangkutan.</div>
                </div>

                <div class="md:col-span-5">
                    <label class="mb-label">Jumlah Keluar (Unit) <span class="text-red-500">*</span></label>
                    <input type="number" name="jumlah" id="jumlah-input" class="mb-input" min="1" value="1" required>
                    <div class="text-xs text-red-500 mt-1 hidden" id="stock-warning">Jumlah melebihi stok yang tersedia!</div>
                </div>

                <div class="md:col-span-12">
                    <label class="mb-label">Tujuan Pengeluaran / Catatan</label>
                    <textarea name="catatan" class="mb-textarea" rows="3" placeholder="Contoh: Distribusi order DO-1029 / Penjualan toko cabang..."></textarea>
                </div>

                <div class="md:col-span-12 flex flex-col sm:flex-row justify-end gap-2 pt-4 border-t border-line mt-1">
                    <a href="<?= site_url('stok'); ?>" class="mb-btn mb-btn-outline order-2 sm:order-1">Batal</a>
                    <button type="submit" id="btn-submit" class="mb-btn mb-btn-brand px-5 order-1 sm:order-2">
                        <i class="bi bi-box-arrow-up-right"></i> Simpan Stok Keluar
                    </button>
                </div>
            </div>
        <?= form_close(); ?>
    </div>
</div>

<script>
function onProductKeluarChange() {
    const prodSelect = document.getElementById('produk-select');
    const batchSelect = document.getElementById('batch-select');
    const recBox = document.getElementById('fefo-recommendation-box');
    const recList = document.getElementById('batch-recommendations-list');
    const prodId = prodSelect.value;

    batchSelect.innerHTML = '<option value="">-- Memuat batch... --</option>';
    recBox.classList.add('hidden');
    recList.innerHTML = '';

    if (!prodId) {
        batchSelect.innerHTML = '<option value="">-- Tanpa Batch Spesifik / Stok Bebas --</option>';
        return;
    }

    fetch(window.BASE_URL + 'api/batch/recommendations?produk_id=' + prodId)
        .then(res => res.json())
        .then(res => {
            let html = '<option value="">-- Tanpa Batch Spesifik / Stok Bebas --</option>';
            if (res.status && res.data && res.data.length > 0) {
                recBox.classList.remove('hidden');
                res.data.forEach((b, idx) => {
                    const isFirst = idx === 0;
                    const tglMasukStr = b.tanggal_masuk ? ' | Masuk: ' + b.tanggal_masuk : '';
                    html += `<option value="${b.id}" ${isFirst ? 'selected' : ''}>${b.nomor_batch} (Sisa: ${b.stok_saat_ini} unit${tglMasukStr}${b.lokasi_rak ? ' | Rak: ' + b.lokasi_rak : ''})</option>`;

                    const chip = document.createElement('button');
                    chip.type = 'button';
                    chip.className = `mb-btn mb-btn-sm ${isFirst ? 'mb-btn-danger' : 'mb-btn-outline-dark'} flex-col !items-start text-left`;
                    chip.innerHTML = `<div><span class="font-bold">${b.nomor_batch}</span> (${b.stok_saat_ini} unit)</div>${b.tanggal_masuk ? '<small class="block whitespace-nowrap opacity-80 font-normal">Masuk: ' + b.tanggal_masuk + (b.lokasi_rak ? ' · Rak: ' + b.lokasi_rak : '') + '</small>' : ''}`;
                    chip.onclick = function() {
                        batchSelect.value = b.id;
                        recList.querySelectorAll('button').forEach(btn => {
                            btn.classList.remove('mb-btn-danger');
                            btn.classList.add('mb-btn-outline-dark');
                        });
                        chip.classList.remove('mb-btn-outline-dark');
                        chip.classList.add('mb-btn-danger');
                    };
                    recList.appendChild(chip);
                });
            }
            batchSelect.innerHTML = html;
        })
        .catch(() => {
            batchSelect.innerHTML = '<option value="">-- Tanpa Batch Spesifik / Stok Bebas --</option>';
        });
}
</script>
