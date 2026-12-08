<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Create_qc_inspeksi_table extends CI_Migration {

    public function up()
    {
        $this->db->query("
            CREATE TABLE IF NOT EXISTS `qc_inspeksi` (
                `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                `no_qc` VARCHAR(60) NOT NULL,
                `produk_id` INT UNSIGNED NOT NULL,
                `batch_id` INT UNSIGNED NULL DEFAULT NULL,
                `pemasok_id` INT UNSIGNED NULL DEFAULT NULL,
                `user_id` INT UNSIGNED NULL DEFAULT NULL,
                `jumlah_diperiksa` INT NOT NULL,
                `jumlah_baik` INT NOT NULL DEFAULT 0,
                `jumlah_cacat` INT NOT NULL DEFAULT 0,
                `hasil` ENUM('lolos', 'cacat_retur', 'cacat_karantina') NOT NULL DEFAULT 'lolos',
                `no_retur` VARCHAR(60) NULL DEFAULT NULL,
                `catatan_qc` TEXT NULL DEFAULT NULL,
                `tanggal` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                INDEX `idx_qc_no_qc` (`no_qc`),
                INDEX `idx_qc_produk` (`produk_id`),
                INDEX `idx_qc_hasil` (`hasil`),
                INDEX `idx_qc_no_retur` (`no_retur`),
                CONSTRAINT `fk_qc_produk` FOREIGN KEY (`produk_id`)
                    REFERENCES `produk` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
                CONSTRAINT `fk_qc_batch` FOREIGN KEY (`batch_id`)
                    REFERENCES `batch` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
                CONSTRAINT `fk_qc_pemasok` FOREIGN KEY (`pemasok_id`)
                    REFERENCES `pemasok` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
                CONSTRAINT `fk_qc_user` FOREIGN KEY (`user_id`)
                    REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ");
    }

    public function down()
    {
        $this->db->query("DROP TABLE IF EXISTS `qc_inspeksi`");
    }
}
