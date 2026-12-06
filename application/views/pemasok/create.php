<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<div class="max-w-xl mx-auto">
    <div class="flex items-center justify-between gap-3 mb-6">
        <div>
            <h2 class="text-xl sm:text-2xl font-bold mb-1 text-ink">Tambah Pemasok</h2>
            <p class="text-ink-muted text-xs sm:text-sm mb-0">Daftarkan vendor atau supplier baru pengirim barang ke gudang.</p>
        </div>
        <a href="<?= site_url('pemasok'); ?>" class="mb-btn mb-btn-sm mb-btn-outline">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="mb-card p-6">
        <?= form_open('pemasok/store'); ?>
            <div class="space-y-4">
                <div>
                    <label class="mb-label">Nama Pemasok / Badan Usaha <span class="text-red-500">*</span></label>
                    <input type="text" name="nama_pemasok" class="mb-input" placeholder="Contoh: PT. Sumber Makmur Perkasa" required autofocus>
                </div>
                <div>
                    <label class="mb-label">Nomor Telepon / Kontak <span class="text-red-500">*</span></label>
                    <input type="text" name="kontak" class="mb-input" placeholder="Contoh: 0812-3456-7890 / (021) 555-1234" required>
                </div>
                <div>
                    <label class="mb-label">Alamat Lengkap</label>
                    <textarea name="alamat" class="mb-textarea" rows="3" placeholder="Alamat kantor atau gudang suplai..."></textarea>
                </div>
                <div class="flex flex-col sm:flex-row justify-end gap-2 pt-4 border-t border-line">
                    <a href="<?= site_url('pemasok'); ?>" class="mb-btn mb-btn-outline order-2 sm:order-1">Batal</a>
                    <button type="submit" class="mb-btn mb-btn-brand px-5 order-1 sm:order-2">
                        <i class="bi bi-save"></i> Simpan Pemasok
                    </button>
                </div>
            </div>
        <?= form_close(); ?>
    </div>
</div>
