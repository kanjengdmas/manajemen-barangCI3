<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<div class="max-w-3xl mx-auto">
    <div class="flex items-center justify-between gap-3 mb-6">
        <div>
            <h2 class="text-xl sm:text-2xl font-bold mb-1 text-ink">Pencatatan Stok Masuk</h2>
            <p class="text-ink-muted text-xs sm:text-sm mb-0">Catat penambahan fisik barang yang diterima di gudang secara akurat.</p>
        </div>
        <a href="<?= site_url('stok'); ?>" class="mb-btn mb-btn-sm mb-btn-outline">
            <i class="bi bi-arrow-left"></i> Kembali ke Riwayat
        </a>
    </div>

    <div class="mb-card p-6">
        <?= form_open('stok/masuk_store'); ?>
            <input type="hidden" name="scan_mode" value="manual">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-4">
                <div class="md:col-span-12">
                    <label class="mb-label">Pilih Produk <span class="text-red-500">*</span></label>
                    <select name="produk_id" id="produk-select" class="mb-select" required onchange="onProductChange()">
                        <option value="">-- Pilih Barang / Produk --</option>
                        <?php foreach ($products as $p): ?>
                            <option value="<?= $p['id']; ?>" data-sku="<?= html_escape($p['sku']); ?>" data-stock="<?= $p['stok']; ?>">
                                <?= html_escape($p['nama_produk']); ?> (SKU: <?= html_escape($p['sku']); ?>) — Stok Saat Ini: <?= number_format($p['stok']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="md:col-span-7">
                    <label class="mb-label">Alokasi ke Lot / Batch Kardus</label>
                    <select name="batch_id" id="batch-select" class="mb-select">
                        <option value="">-- Tanpa Batch / Masuk ke Stok Bebas --</option>
                    </select>
                    <div class="text-xs text-ink-muted mt-1">Pilih batch jika barang diterima dengan kemasan lot teridentifikasi.</div>
                </div>

                <div class="md:col-span-5">
                    <label class="mb-label">Jumlah Masuk (Unit) <span class="text-red-500">*</span></label>
                    <input type="number" name="jumlah" class="mb-input" min="1" value="10" required>
                </div>

                <div class="md:col-span-12">
                    <label class="mb-label">Keterangan / Nomor Surat Jalan</label>
                    <textarea name="catatan" class="mb-textarea" rows="3" placeholder="Contoh: Penerimaan PO #9910 dari supplier PT. Sumber Makmur..."></textarea>
                </div>

                <div class="md:col-span-12 flex flex-col sm:flex-row justify-end gap-2 pt-4 border-t border-line mt-1">
                    <a href="<?= site_url('stok'); ?>" class="mb-btn mb-btn-outline order-2 sm:order-1">Batal</a>
                    <button type="submit" class="mb-btn mb-btn-success px-5 order-1 sm:order-2">
                        <i class="bi bi-check-lg"></i> Simpan Stok Masuk
                    </button>
                </div>
            </div>
        <?= form_close(); ?>
    </div>
</div>

<script>
function onProductChange() {
    const prodSelect = document.getElementById('produk-select');
    const batchSelect = document.getElementById('batch-select');
    const prodId = prodSelect.value;

    batchSelect.innerHTML = '<option value="">-- Memuat batch... --</option>';

    if (!prodId) {
        batchSelect.innerHTML = '<option value="">-- Tanpa Batch / Masuk ke Stok Bebas --</option>';
        return;
    }

    fetch(window.BASE_URL + 'api/batch/recommendations?produk_id=' + prodId)
        .then(res => res.json())
        .then(res => {
            let html = '<option value="">-- Tanpa Batch / Masuk ke Stok Bebas --</option>';
            if (res.status && res.data && res.data.length > 0) {
                res.data.forEach(b => {
                    html += `<option value="${b.id}">${b.nomor_batch} (Sisa saat ini: ${b.stok_saat_ini} unit)</option>`;
                });
            }
            batchSelect.innerHTML = html;
        })
        .catch(() => {
            batchSelect.innerHTML = '<option value="">-- Tanpa Batch / Masuk ke Stok Bebas --</option>';
        });
}
</script>
