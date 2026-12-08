<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<div class="max-w-3xl mx-auto">
    <div class="flex items-center justify-between gap-3 mb-6">
        <div>
            <h2 class="text-xl sm:text-2xl font-bold mb-1 text-ink">Tambah Barang Baru</h2>
            <p class="text-ink-muted text-xs sm:text-sm mb-0">Lengkapi informasi barang untuk dimasukkan ke katalog inventaris gudang.</p>
        </div>
        <a href="<?= site_url('produk'); ?>" class="mb-btn mb-btn-sm mb-btn-outline">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="mb-card p-6">
        <?= form_open('produk/store'); ?>
            <div class="grid grid-cols-1 md:grid-cols-12 gap-4">
                <div class="md:col-span-8">
                    <label class="mb-label">Nama Barang <span class="text-red-500">*</span></label>
                    <input type="text" name="nama_produk" class="mb-input" placeholder="Contoh: Kertas HVS A4 80gr" required autofocus>
                </div>
                <div class="md:col-span-4">
                    <label class="mb-label">Kode SKU <span class="text-red-500">*</span></label>
                    <div class="mb-input-group">
                        <input type="text" name="sku" id="sku-input" class="mb-input" value="<?= $sku_prefix . strtoupper(substr(uniqid(), -6)); ?>" required>
                        <button type="button" class="mb-btn mb-btn-outline px-2.5" onclick="generateSku()" title="Acak Kode SKU"><i class="bi bi-arrow-clockwise"></i></button>
                    </div>
                </div>
                <div class="md:col-span-6">
                    <label class="mb-label">Kategori <span class="text-red-500">*</span></label>
                    <select name="kategori_id" class="mb-select" required>
                        <option value="">-- Pilih Kategori --</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= $cat['id']; ?>"><?= html_escape($cat['nama_kategori']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="md:col-span-6">
                    <label class="mb-label">Pemasok / Vendor</label>
                    <select name="pemasok_id" class="mb-select">
                        <option value="">-- Tanpa Pemasok Tetap --</option>
                        <?php foreach ($suppliers as $sup): ?>
                            <option value="<?= $sup['id']; ?>"><?= html_escape($sup['nama_pemasok']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="md:col-span-6">
                    <label class="mb-label">Stok Fisik Awal</label>
                    <input type="number" name="stok_awal" class="mb-input" min="0" value="0">
                    <div class="text-xs text-ink-muted mt-1">Dapat diisi 0 jika barang belum tersedia di gudang.</div>
                </div>
                <div class="md:col-span-6">
                    <label class="mb-label">Ambang Batas Minimal Stok <span class="text-red-500">*</span></label>
                    <input type="number" name="stok_minimal" class="mb-input" min="0" value="<?= $default_min_stock; ?>" required>
                    <div class="text-xs text-ink-muted mt-1">Peringatan otomatis muncul jika stok di bawah angka ini.</div>
                </div>
                <div class="md:col-span-12">
                    <label class="mb-label">Deskripsi / Spesifikasi Tambahan</label>
                    <textarea name="deskripsi" class="mb-textarea" rows="3" placeholder="Informasi dimensi, berat, atau penempatan rak..."></textarea>
                </div>
                <div class="md:col-span-12 flex flex-col sm:flex-row justify-end gap-2 pt-4 border-t border-line mt-1">
                    <a href="<?= site_url('produk'); ?>" class="mb-btn mb-btn-outline order-2 sm:order-1">Batal</a>
                    <button type="submit" class="mb-btn mb-btn-brand px-5 order-1 sm:order-2">
                        <i class="bi bi-save"></i> Simpan Barang
                    </button>
                </div>
            </div>
        <?= form_close(); ?>
    </div>
</div>

<script>
function generateSku() {
    const prefix = '<?= $sku_prefix; ?>';
    const rand = Math.random().toString(36).substring(2, 8).toUpperCase();
    document.getElementById('sku-input').value = prefix + rand;
}
</script>
