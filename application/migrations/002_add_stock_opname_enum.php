<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Add_stock_opname_enum extends CI_Migration {

    public function up()
    {
        $this->db->query("
            ALTER TABLE `stok_transaksi`
            MODIFY COLUMN `tipe` ENUM('masuk', 'keluar', 'penyesuaian') NOT NULL
        ");
    }

    public function down()
    {
        $this->db->query("
            ALTER TABLE `stok_transaksi`
            MODIFY COLUMN `tipe` ENUM('masuk', 'keluar') NOT NULL
        ");
    }
}
