<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<div class="max-w-xl mx-auto">
    <div class="flex items-center justify-between gap-3 mb-6">
        <div>
            <h2 class="text-xl sm:text-2xl font-bold mb-1 text-ink">Tambah Kategori</h2>
            <p class="text-ink-muted text-xs sm:text-sm mb-0">Buat klasifikasi kelompok baru untuk barang inventaris.</p>
        </div>
        <a href="<?= site_url('kategori'); ?>" class="mb-btn mb-btn-sm mb-btn-outline">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="mb-card p-6">
        <?= form_open('kategori/store'); ?>
            <div class="space-y-4">
                <div>
                    <label class="mb-label">Nama Kategori <span class="text-red-500">*</span></label>
                    <input type="text" name="nama_kategori" class="mb-input" placeholder="Contoh: Elektronik, ATK, Bahan Baku" required autofocus>
                </div>
                <div>
                    <label class="mb-label">Deskripsi</label>
                    <textarea name="deskripsi" class="mb-textarea" rows="3" placeholder="Keterangan singkat mengenai kategori ini..."></textarea>
                </div>
                <div class="flex flex-col sm:flex-row justify-end gap-2 pt-4 border-t border-line">
                    <a href="<?= site_url('kategori'); ?>" class="mb-btn mb-btn-outline order-2 sm:order-1">Batal</a>
                    <button type="submit" class="mb-btn mb-btn-brand px-5 order-1 sm:order-2">
                        <i class="bi bi-save"></i> Simpan Kategori
                    </button>
                </div>
            </div>
        <?= form_close(); ?>
    </div>
</div>
