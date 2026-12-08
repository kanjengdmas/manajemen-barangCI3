<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Add_retur_supplier_and_qc extends CI_Migration {

    public function up()
    {
        // 1. Extend stok_transaksi.tipe enum to include 'retur'
        $this->db->query("
            ALTER TABLE `stok_transaksi`
            MODIFY COLUMN `tipe` ENUM('masuk', 'keluar', 'penyesuaian', 'retur') NOT NULL
        ");

        // 2. Create retur_supplier table for defective inbound QC returns
        $this->db->query("
            CREATE TABLE IF NOT EXISTS `retur_supplier` (
                `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                `no_retur` VARCHAR(60) NOT NULL,
                `no_dokumen_masuk` VARCHAR(60) NULL DEFAULT NULL,
                `produk_id` INT UNSIGNED NOT NULL,
                `batch_id` INT UNSIGNED NULL DEFAULT NULL,
                `pemasok_id` INT UNSIGNED NULL DEFAULT NULL,
                `user_id` INT UNSIGNED NULL DEFAULT NULL,
                `jumlah_cacat` INT NOT NULL,
                `alasan_cacat` TEXT NOT NULL,
                `status` ENUM('diproses', 'dikembalikan', 'selesai') NOT NULL DEFAULT 'diproses',
                `tanggal` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                `updated_at` DATETIME NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                INDEX `idx_retur_no_retur` (`no_retur`),
                INDEX `idx_retur_pemasok` (`pemasok_id`),
                INDEX `idx_retur_produk` (`produk_id`),
                INDEX `idx_retur_status` (`status`),
                CONSTRAINT `fk_retur_produk` FOREIGN KEY (`produk_id`)
                    REFERENCES `produk` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
                CONSTRAINT `fk_retur_batch` FOREIGN KEY (`batch_id`)
                    REFERENCES `batch` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
                CONSTRAINT `fk_retur_pemasok` FOREIGN KEY (`pemasok_id`)
                    REFERENCES `pemasok` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
                CONSTRAINT `fk_retur_user` FOREIGN KEY (`user_id`)
                    REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ");
    }

    public function down()
    {
        $this->db->query("DROP TABLE IF EXISTS `retur_supplier`");
        $this->db->query("
            ALTER TABLE `stok_transaksi`
            MODIFY COLUMN `tipe` ENUM('masuk', 'keluar', 'penyesuaian') NOT NULL
        ");
    }
}
