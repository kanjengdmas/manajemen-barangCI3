<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<div class="max-w-3xl mx-auto">
    <div class="flex items-center justify-between gap-3 mb-6">
        <div>
            <h2 class="text-xl sm:text-2xl font-bold mb-1 text-ink">Edit Barang</h2>
            <p class="text-ink-muted text-xs sm:text-sm mb-0">Perbarui spesifikasi barang <strong class="text-ink"><?= html_escape($product['nama_produk']); ?></strong>.</p>
        </div>
        <a href="<?= site_url('produk'); ?>" class="mb-btn mb-btn-sm mb-btn-outline">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="mb-card p-6">
        <?= form_open('produk/update/' . $product['id']); ?>
            <div class="grid grid-cols-1 md:grid-cols-12 gap-4">
                <div class="md:col-span-8">
                    <label class="mb-label">Nama Barang <span class="text-red-500">*</span></label>
                    <input type="text" name="nama_produk" class="mb-input" value="<?= html_escape($product['nama_produk']); ?>" required>
                </div>
                <div class="md:col-span-4">
                    <label class="mb-label">Kode SKU <span class="text-red-500">*</span></label>
                    <input type="text" name="sku" class="mb-input" value="<?= html_escape($product['sku']); ?>" required>
                </div>
                <div class="md:col-span-6">
                    <label class="mb-label">Kategori <span class="text-red-500">*</span></label>
                    <select name="kategori_id" class="mb-select" required>
                        <option value="">-- Pilih Kategori --</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= $cat['id']; ?>" <?= $cat['id'] == $product['kategori_id'] ? 'selected' : ''; ?>>
                                <?= html_escape($cat['nama_kategori']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="md:col-span-6">
                    <label class="mb-label">Pemasok / Vendor</label>
                    <select name="pemasok_id" class="mb-select">
                        <option value="">-- Tanpa Pemasok Tetap --</option>
                        <?php foreach ($suppliers as $sup): ?>
                            <option value="<?= $sup['id']; ?>" <?= $sup['id'] == $product['pemasok_id'] ? 'selected' : ''; ?>>
                                <?= html_escape($sup['nama_pemasok']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="md:col-span-6">
                    <label class="mb-label">Stok Fisik Saat Ini</label>
                    <input type="number" class="mb-input" value="<?= $product['stok']; ?>" readonly disabled>
                    <div class="text-xs text-ink-muted mt-1">Perubahan stok fisik dilakukan melalui menu Transaksi Stok Masuk/Keluar.</div>
                </div>
                <div class="md:col-span-6">
                    <label class="mb-label">Ambang Batas Minimal Stok <span class="text-red-500">*</span></label>
                    <input type="number" name="stok_minimal" class="mb-input" min="0" value="<?= $product['stok_minimal']; ?>" required>
                </div>
                <div class="md:col-span-12">
                    <label class="mb-label">Deskripsi / Spesifikasi Tambahan</label>
                    <textarea name="deskripsi" class="mb-textarea" rows="3"><?= html_escape($product['deskripsi']); ?></textarea>
                </div>
                <div class="md:col-span-12 flex flex-col sm:flex-row justify-end gap-2 pt-4 border-t border-line mt-1">
                    <a href="<?= site_url('produk'); ?>" class="mb-btn mb-btn-outline order-2 sm:order-1">Batal</a>
                    <button type="submit" class="mb-btn mb-btn-brand px-5 order-1 sm:order-2">
                        <i class="bi bi-save"></i> Perbarui Barang
                    </button>
                </div>
            </div>
        <?= form_close(); ?>
    </div>
</div>
