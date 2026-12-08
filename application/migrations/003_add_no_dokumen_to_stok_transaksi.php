<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Add_no_dokumen_to_stok_transaksi extends CI_Migration {

    public function up()
    {
        if (!$this->db->field_exists('no_dokumen', 'stok_transaksi')) {
            $this->db->query("
                ALTER TABLE `stok_transaksi`
                ADD COLUMN `no_dokumen` VARCHAR(60) NULL DEFAULT NULL AFTER `id`,
                ADD INDEX `idx_stok_no_dokumen` (`no_dokumen`)
            ");
        }
    }

    public function down()
    {
        if ($this->db->field_exists('no_dokumen', 'stok_transaksi')) {
            $this->db->query("
                ALTER TABLE `stok_transaksi`
                DROP INDEX `idx_stok_no_dokumen`,
                DROP COLUMN `no_dokumen`
            ");
        }
    }
}
