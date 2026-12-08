<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Retur_model extends MY_Model {

    protected $table = 'retur_supplier';

    /**
     * Generate sequential supplier return document number: RTR/YYYY/MM/0001
     */
    public function generate_retur_number($timestamp = null) {
        $ts = $timestamp ? strtotime($timestamp) : time();
        $basePrefix = 'RTR/' . date('Y/m', $ts) . '/';

        $this->db->select('no_retur');
        $this->db->from($this->table);
        $this->db->like('no_retur', $basePrefix, 'after');
        $this->db->order_by('no_retur', 'DESC');
        $this->db->limit(1);
        $last = $this->db->get()->row_array();

        $nextSeq = 1;
        if ($last && !empty($last['no_retur'])) {
            $parts = explode('/', $last['no_retur']);
            $lastNum = (int)end($parts);
            if ($lastNum > 0) {
                $nextSeq = $lastNum + 1;
            }
        }

        return $basePrefix . str_pad($nextSeq, 4, '0', STR_PAD_LEFT);
    }

    /**
     * List all supplier returns with product, batch, supplier, and operator metadata
     */
    public function get_all_with_relations($filters = []) {
        $this->db->select('retur_supplier.*, produk.nama_produk, produk.sku, batch.nomor_batch, batch.lokasi_rak, pemasok.nama_pemasok, pemasok.kontak as kontak_pemasok, pemasok.alamat as alamat_pemasok, users.name as user_name');
        $this->db->from($this->table);
        $this->db->join('produk', 'produk.id = retur_supplier.produk_id', 'left');
        $this->db->join('batch', 'batch.id = retur_supplier.batch_id', 'left');
        $this->db->join('pemasok', 'pemasok.id = retur_supplier.pemasok_id', 'left');
        $this->db->join('users', 'users.id = retur_supplier.user_id', 'left');

        if (!empty($filters['status'])) {
            $this->db->where('retur_supplier.status', $filters['status']);
        }
        if (!empty($filters['pemasok_id'])) {
            $this->db->where('retur_supplier.pemasok_id', (int)$filters['pemasok_id']);
        }

        $this->db->order_by('retur_supplier.tanggal', 'DESC');
        $this->db->order_by('retur_supplier.id', 'DESC');
        return $this->db->get()->result_array();
    }

    /**
     * Get single return row with full relations
     */
    public function get_detail($id) {
        $this->db->select('retur_supplier.*, produk.nama_produk, produk.sku, batch.nomor_batch, batch.lokasi_rak, pemasok.nama_pemasok, pemasok.kontak as kontak_pemasok, pemasok.alamat as alamat_pemasok, users.name as user_name');
        $this->db->from($this->table);
        $this->db->join('produk', 'produk.id = retur_supplier.produk_id', 'left');
        $this->db->join('batch', 'batch.id = retur_supplier.batch_id', 'left');
        $this->db->join('pemasok', 'pemasok.id = retur_supplier.pemasok_id', 'left');
        $this->db->join('users', 'users.id = retur_supplier.user_id', 'left');
        $this->db->where('retur_supplier.id', (int)$id);
        return $this->db->get()->row_array();
    }

    /**
     * Get all return items sharing one no_retur (for printable Surat Retur)
     */
    public function get_by_no_retur($noRetur) {
        $noRetur = trim((string)$noRetur);
        if ($noRetur === '') {
            return [];
        }

        $this->db->select('retur_supplier.*, produk.nama_produk, produk.sku, batch.nomor_batch, batch.lokasi_rak, pemasok.nama_pemasok, pemasok.kontak as kontak_pemasok, pemasok.alamat as alamat_pemasok, users.name as user_name');
        $this->db->from($this->table);
        $this->db->join('produk', 'produk.id = retur_supplier.produk_id', 'left');
        $this->db->join('batch', 'batch.id = retur_supplier.batch_id', 'left');
        $this->db->join('pemasok', 'pemasok.id = retur_supplier.pemasok_id', 'left');
        $this->db->join('users', 'users.id = retur_supplier.user_id', 'left');
        $this->db->where('retur_supplier.no_retur', $noRetur);
        $this->db->order_by('retur_supplier.id', 'ASC');
        return $this->db->get()->result_array();
    }

    /**
     * Update status of all items under a return document number
     */
    public function update_status_by_doc($noRetur, $status) {
        $allowed = ['diproses', 'dikembalikan', 'selesai'];
        if (!in_array($status, $allowed, true)) {
            return false;
        }
        $this->db->where('no_retur', $noRetur);
        return $this->db->update($this->table, [
            'status' => $status,
            'updated_at' => date('Y-m-d H:i:s')
        ]);
    }
}
