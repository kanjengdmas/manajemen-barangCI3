<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Qc_model extends MY_Model {

    protected $table = 'qc_inspeksi';

    /**
     * Generate sequential QC inspection document number: QC/YYYY/MM/0001
     */
    public function generate_qc_number($timestamp = null) {
        $ts = $timestamp ? strtotime($timestamp) : time();
        $basePrefix = 'QC/' . date('Y/m', $ts) . '/';

        $this->db->select('no_qc');
        $this->db->from($this->table);
        $this->db->like('no_qc', $basePrefix, 'after');
        $this->db->order_by('no_qc', 'DESC');
        $this->db->limit(1);
        $last = $this->db->get()->row_array();

        $nextSeq = 1;
        if ($last && !empty($last['no_qc'])) {
            $parts = explode('/', $last['no_qc']);
            $lastNum = (int)end($parts);
            if ($lastNum > 0) {
                $nextSeq = $lastNum + 1;
            }
        }

        return $basePrefix . str_pad($nextSeq, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Get all QC inspections with product, batch, supplier, and operator relations
     */
    public function get_all_with_relations($filters = []) {
        $this->db->select('qc_inspeksi.*, produk.nama_produk, produk.sku, batch.nomor_batch, batch.lokasi_rak, pemasok.nama_pemasok, users.name as user_name');
        $this->db->from($this->table);
        $this->db->join('produk', 'produk.id = qc_inspeksi.produk_id', 'left');
        $this->db->join('batch', 'batch.id = qc_inspeksi.batch_id', 'left');
        $this->db->join('pemasok', 'pemasok.id = qc_inspeksi.pemasok_id', 'left');
        $this->db->join('users', 'users.id = qc_inspeksi.user_id', 'left');

        if (!empty($filters['hasil'])) {
            $this->db->where('qc_inspeksi.hasil', $filters['hasil']);
        }

        $this->db->order_by('qc_inspeksi.tanggal', 'DESC');
        $this->db->order_by('qc_inspeksi.id', 'DESC');
        return $this->db->get()->result_array();
    }

    /**
     * Record standalone multi-item Quality Check (QC) on existing warehouse inventory.
     * - Good units remain in warehouse stock untouched.
     * - Defective units are atomically deducted from sellable stock (and batch stock).
     * - Defective units marked for 'retur' automatically generate grouped Surat Retur (RTR/...) per supplier.
     */
    public function record_qc_multi(array $items, array $meta = []) {
        if (empty($items)) {
            return ['status' => false, 'message' => 'Minimal harus ada 1 barang untuk dilakukan Quality Check (QC).'];
        }

        $this->db->trans_start();

        $tanggal = $meta['tanggal'] ?? date('Y-m-d H:i:s');
        $userId = $meta['user_id'] ?? null;
        $catatanUmum = trim((string)($meta['catatan'] ?? ''));

        $this->load->model(['Produk_model', 'Retur_model']);

        // 1. Validate rows and aggregate cumulative defective deductions per product & per batch
        $validatedRows = [];
        $defectByProduct = [];
        $defectByBatch = [];

        foreach ($items as $idx => $item) {
            $rowNum = $idx + 1;
            $produkId = (int)($item['produk_id'] ?? 0);
            $batchId = !empty($item['batch_id']) ? (int)$item['batch_id'] : null;
            $qtyDiperiksa = (int)($item['jumlah_diperiksa'] ?? 0);
            $qtyCacat = max(0, (int)($item['jumlah_cacat'] ?? 0));
            $tindakan = strtolower(trim((string)($item['tindakan_cacat'] ?? 'retur')));
            $alasan = trim((string)($item['alasan_cacat'] ?? ''));
            $inputPemasokId = !empty($item['pemasok_id']) ? (int)$item['pemasok_id'] : null;

            if ($produkId <= 0 || $qtyDiperiksa <= 0) {
                $this->db->trans_rollback();
                return ['status' => false, 'message' => 'Baris QC #' . $rowNum . ': pilih barang dan jumlah diperiksa minimal 1 unit.'];
            }

            if ($qtyCacat > $qtyDiperiksa) {
                $this->db->trans_rollback();
                return ['status' => false, 'message' => 'Baris QC #' . $rowNum . ': jumlah cacat (' . $qtyCacat . ') tidak boleh melebihi jumlah yang diperiksa (' . $qtyDiperiksa . ').'];
            }

            $produk = $this->db->get_where('produk', ['id' => $produkId])->row_array();
            if (!$produk) {
                $this->db->trans_rollback();
                return ['status' => false, 'message' => 'Barang pada baris QC #' . $rowNum . ' tidak ditemukan.'];
            }

            if ($qtyDiperiksa > (int)$produk['stok']) {
                $this->db->trans_rollback();
                return ['status' => false, 'message' => 'Baris QC #' . $rowNum . ' ("' . $produk['nama_produk'] . '"): jumlah diperiksa (' . $qtyDiperiksa . ') melebihi stok di gudang (' . (int)$produk['stok'] . ' unit).'];
            }

            $batch = null;
            if ($batchId !== null) {
                $batch = $this->db->get_where('batch', ['id' => $batchId])->row_array();
                if (!$batch || (int)$batch['produk_id'] !== $produkId) {
                    $this->db->trans_rollback();
                    return ['status' => false, 'message' => 'Batch pada baris QC #' . $rowNum . ' tidak sesuai dengan barang yang dipilih.'];
                }
                if ($qtyDiperiksa > (int)$batch['stok_saat_ini']) {
                    $this->db->trans_rollback();
                    return ['status' => false, 'message' => 'Baris QC #' . $rowNum . ': jumlah diperiksa (' . $qtyDiperiksa . ') melebihi sisa stok batch ' . $batch['nomor_batch'] . ' (' . (int)$batch['stok_saat_ini'] . ' unit).'];
                }
            }

            $pemasokId = $inputPemasokId ?: (!empty($produk['pemasok_id']) ? (int)$produk['pemasok_id'] : null);
            $pemasok = $pemasokId ? $this->db->get_where('pemasok', ['id' => $pemasokId])->row_array() : null;

            if ($qtyCacat > 0 && $tindakan === 'retur') {
                if (!$pemasok) {
                    $this->db->trans_rollback();
                    return ['status' => false, 'message' => 'Baris QC #' . $rowNum . ' ("' . $produk['nama_produk'] . '"): pilih supplier tujuan retur untuk barang cacat.'];
                }
                if ($alasan === '') {
                    $alasan = 'Barang ditemukan cacat / rusak saat inspeksi Quality Check (QC) gudang.';
                }
            } elseif ($qtyCacat > 0 && $alasan === '') {
                $alasan = 'Barang cacat / afkir ditemukan saat inspeksi Quality Check (QC) gudang.';
            }

            if ($qtyCacat > 0) {
                $defectByProduct[$produkId] = ($defectByProduct[$produkId] ?? 0) + $qtyCacat;
                if ($batchId !== null) {
                    $defectByBatch[$batchId] = ($defectByBatch[$batchId] ?? 0) + $qtyCacat;
                }
            }

            $validatedRows[] = [
                'produk' => $produk,
                'produk_id' => $produkId,
                'batch_id' => $batchId,
                'jumlah_diperiksa' => $qtyDiperiksa,
                'jumlah_baik' => $qtyDiperiksa - $qtyCacat,
                'jumlah_cacat' => $qtyCacat,
                'tindakan_cacat' => ($qtyCacat > 0) ? ($tindakan === 'retur' ? 'retur' : 'karantina') : 'lolos',
                'pemasok_id' => $pemasok ? (int)$pemasok['id'] : null,
                'nama_pemasok' => $pemasok ? $pemasok['nama_pemasok'] : null,
                'alasan_cacat' => $alasan
            ];
        }

        // 2. Cumulative anti-minus stock verification for defective deductions
        foreach ($defectByProduct as $pid => $totalDef) {
            $produk = $this->db->get_where('produk', ['id' => $pid])->row_array();
            if (!$produk || (int)$produk['stok'] < $totalDef) {
                $this->db->trans_rollback();
                return ['status' => false, 'message' => 'Total unit cacat melebihi stok tersedia untuk "' . ($produk['nama_produk'] ?? 'Barang') . '".'];
            }
        }
        foreach ($defectByBatch as $bid => $totalDef) {
            $batch = $this->db->get_where('batch', ['id' => $bid])->row_array();
            if (!$batch || (int)$batch['stok_saat_ini'] < $totalDef) {
                $this->db->trans_rollback();
                return ['status' => false, 'message' => 'Total unit cacat melebihi sisa stok batch ' . ($batch['nomor_batch'] ?? '') . '.'];
            }
        }

        // 3. Assign document numbers (1 QC number + 1 RTR number per distinct supplier)
        $noQc = $this->generate_qc_number($tanggal);
        $returNumberBySupplier = [];
        $returDocsList = [];

        foreach ($validatedRows as $row) {
            if ($row['jumlah_cacat'] > 0 && $row['tindakan_cacat'] === 'retur' && $row['pemasok_id'] !== null) {
                $sid = $row['pemasok_id'];
                if (!isset($returNumberBySupplier[$sid])) {
                    if (empty($returDocsList)) {
                        $rtrNum = $this->Retur_model->generate_retur_number($tanggal);
                    } else {
                        $prevParts = explode('/', end($returDocsList));
                        $nextSeq = ((int)end($prevParts)) + 1;
                        $rtrNum = $prevParts[0] . '/' . $prevParts[1] . '/' . $prevParts[2] . '/' . str_pad($nextSeq, 4, '0', STR_PAD_LEFT);
                    }
                    $returNumberBySupplier[$sid] = $rtrNum;
                    $returDocsList[] = $rtrNum;
                }
            }
        }

        // 4. Persist QC records, deduct defective stock, create Retur Supplier & audit logs
        $qcIds = [];
        $returIds = [];
        $totalDiperiksa = 0;
        $totalBaik = 0;
        $totalCacat = 0;
        $totalRetur = 0;
        $touchedProdukIds = [];

        foreach ($validatedRows as $row) {
            $pid = $row['produk_id'];
            $bid = $row['batch_id'];
            $qtyCacat = $row['jumlah_cacat'];

            $hasil = 'lolos';
            $noRetur = null;
            if ($qtyCacat > 0) {
                if ($row['tindakan_cacat'] === 'retur') {
                    $hasil = 'cacat_retur';
                    $noRetur = $returNumberBySupplier[$row['pemasok_id']];
                } else {
                    $hasil = 'cacat_karantina';
                }
            }

            $noteCombined = trim(($row['alasan_cacat'] !== '' ? $row['alasan_cacat'] : 'Seluruh unit lolos pengecekan fisik QC.') . ($catatanUmum !== '' ? ' | ' . $catatanUmum : ''));

            $this->db->insert($this->table, [
                'no_qc' => $noQc,
                'produk_id' => $pid,
                'batch_id' => $bid,
                'pemasok_id' => $row['pemasok_id'],
                'user_id' => $userId,
                'jumlah_diperiksa' => $row['jumlah_diperiksa'],
                'jumlah_baik' => $row['jumlah_baik'],
                'jumlah_cacat' => $qtyCacat,
                'hasil' => $hasil,
                'no_retur' => $noRetur,
                'catatan_qc' => $noteCombined,
                'tanggal' => $tanggal,
                'created_at' => $tanggal
            ]);
            $qcIds[] = $this->db->insert_id();

            $totalDiperiksa += $row['jumlah_diperiksa'];
            $totalBaik += $row['jumlah_baik'];
            $totalCacat += $qtyCacat;

            if ($qtyCacat > 0) {
                // Deduct defective units from existing sellable inventory
                $this->db->where('id', $pid);
                $this->db->set('stok', 'stok - ' . $qtyCacat, false);
                $this->db->update('produk');

                if ($bid !== null) {
                    $this->db->where('id', $bid);
                    $this->db->set('stok_saat_ini', 'stok_saat_ini - ' . $qtyCacat, false);
                    $this->db->update('batch');
                }
                $touchedProdukIds[$pid] = true;

                if ($hasil === 'cacat_retur') {
                    $this->db->insert('retur_supplier', [
                        'no_retur' => $noRetur,
                        'no_dokumen_masuk' => $noQc,
                        'produk_id' => $pid,
                        'batch_id' => $bid,
                        'pemasok_id' => $row['pemasok_id'],
                        'user_id' => $userId,
                        'jumlah_cacat' => $qtyCacat,
                        'alasan_cacat' => $row['alasan_cacat'],
                        'status' => 'diproses',
                        'tanggal' => $tanggal,
                        'created_at' => $tanggal,
                        'updated_at' => $tanggal
                    ]);
                    $returIds[] = $this->db->insert_id();
                    $totalRetur += $qtyCacat;

                    $this->db->insert('stok_transaksi', [
                        'no_dokumen' => $noRetur,
                        'produk_id' => $pid,
                        'batch_id' => $bid,
                        'user_id' => $userId,
                        'tipe' => 'retur',
                        'jumlah' => $qtyCacat,
                        'catatan' => 'Retur QC (' . $noQc . ') ke ' . ($row['nama_pemasok'] ?? 'Supplier') . ': ' . $row['alasan_cacat'],
                        'scan_mode' => 'manual',
                        'tanggal' => $tanggal
                    ]);
                } else {
                    $this->db->insert('stok_transaksi', [
                        'no_dokumen' => $noQc,
                        'produk_id' => $pid,
                        'batch_id' => $bid,
                        'user_id' => $userId,
                        'tipe' => 'penyesuaian',
                        'jumlah' => -$qtyCacat,
                        'catatan' => 'QC Karantina / Afkir (' . $noQc . '): ' . $row['alasan_cacat'],
                        'scan_mode' => 'manual',
                        'tanggal' => $tanggal
                    ]);
                }
            }
        }

        foreach (array_keys($touchedProdukIds) as $pid) {
            $this->Produk_model->sync_sisa_stok($pid);
        }

        $this->db->trans_complete();

        if ($this->db->trans_status()) {
            return [
                'status' => true,
                'no_qc' => $noQc,
                'qc_ids' => $qcIds,
                'count' => count($qcIds),
                'total_diperiksa' => $totalDiperiksa,
                'total_baik' => $totalBaik,
                'total_cacat' => $totalCacat,
                'total_retur' => $totalRetur,
                'retur_docs' => $returDocsList,
                'retur_ids' => $returIds
            ];
        }

        return ['status' => false, 'message' => 'Terjadi kesalahan sistem saat menyimpan hasil Quality Check (QC).'];
    }
}
