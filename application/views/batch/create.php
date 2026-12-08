<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<div class="max-w-3xl mx-auto">
    <div class="flex items-center justify-between gap-3 mb-6">
        <div>
            <h2 class="text-xl sm:text-2xl font-bold mb-1 text-ink">Registrasi Batch Baru</h2>
            <p class="text-ink-muted text-xs sm:text-sm mb-0">Daftarkan lot barang fisik yang masuk gudang dengan penandaan tanggal dan QR.</p>
        </div>
        <a href="<?= site_url('batch'); ?>" class="mb-btn mb-btn-sm mb-btn-outline">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="mb-card p-6">
        <?= form_open('batch/store'); ?>
            <div class="grid grid-cols-1 md:grid-cols-12 gap-4">
                <div class="md:col-span-7">
                    <label class="mb-label">Barang Terkait <span class="text-red-500">*</span></label>
                    <select name="produk_id" class="mb-select" required>
                        <option value="">-- Pilih Barang --</option>
                        <?php foreach ($products as $p): ?>
                            <option value="<?= $p['id']; ?>"><?= html_escape($p['nama_produk']); ?> (SKU: <?= html_escape($p['sku']); ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="md:col-span-5">
                    <label class="mb-label">Nomor Lot / Batch <span class="text-red-500">*</span></label>
                    <div class="mb-input-group">
                        <input type="text" name="nomor_batch" id="batch-input" class="mb-input" value="<?= $lot_prefix . date('Ymd') . '-' . rand(100, 999); ?>" required>
                        <button type="button" class="mb-btn mb-btn-outline px-2.5" onclick="generateBatch()" title="Acak Nomor Batch"><i class="bi bi-arrow-clockwise"></i></button>
                    </div>
                </div>
                <div class="md:col-span-4">
                    <label class="mb-label">Jumlah Lot (Unit) <span class="text-red-500">*</span></label>
                    <input type="number" name="jumlah_awal" class="mb-input" min="1" value="50" required>
                </div>
                <div class="md:col-span-4">
                    <label class="mb-label">Tanggal Masuk (FIFO) <span class="text-red-500">*</span></label>
                    <input type="date" name="tanggal_masuk" class="mb-input" value="<?= date('Y-m-d'); ?>" required>
                </div>
                <div class="md:col-span-4">
                    <label class="mb-label">Lokasi Rak / Pallet</label>
                    <input type="text" name="lokasi_rak" class="mb-input" placeholder="Contoh: Rak A-02 / Pallet FO">
                </div>
                <div class="md:col-span-12 flex flex-col sm:flex-row justify-end gap-2 pt-4 border-t border-line mt-1">
                    <a href="<?= site_url('batch'); ?>" class="mb-btn mb-btn-outline order-2 sm:order-1">Batal</a>
                    <button type="submit" class="mb-btn mb-btn-brand px-5 order-1 sm:order-2">
                        <i class="bi bi-qr-code"></i> Registrasi &amp; Generate QR
                    </button>
                </div>
            </div>
        <?= form_close(); ?>
    </div>
</div>

<script>
function generateBatch() {
    const prefix = '<?= $lot_prefix; ?>';
    const dateStr = new Date().toISOString().slice(0, 10).replace(/-/g, '');
    const rand = Math.floor(100 + Math.random() * 900);
    document.getElementById('batch-input').value = prefix + dateStr + '-' + rand;
}
</script>
