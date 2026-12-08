<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Stok_model extends MY_Model {

    protected $table = 'stok_transaksi';

    /**
     * Get recent activities with relations
     */
    public function get_recent_activities($limit = 10)
    {
        $this->db->select('st.*, p.nama_produk, p.sku, u.name as user_name, u.avatar as user_avatar, b.nomor_batch, b.lokasi_rak');
        $this->db->from($this->table . ' st');
        $this->db->join('produk p', 'p.id = st.produk_id', 'left');
        $this->db->join('users u', 'u.id = st.user_id', 'left');
        $this->db->join('batch b', 'b.id = st.batch_id', 'left');
        $this->db->order_by('st.tanggal', 'DESC');
        $this->db->order_by('st.id', 'DESC');
        $this->db->limit($limit);

        return $this->db->get()->result_array();
    }

    /**
     * Get stock movement aggregated by day or month
     * @param string $days '7d'|'7' | '30d'|'30' | '6m' | '12m'
     */
    public function get_movement_data($days = '7d')
    {
        $isMonthly = in_array($days, ['6m', '12m', '6', '12']);

        if ($isMonthly) {
            $numMonths = ($days === '12m' || $days === '12') ? 12 : 6;
            return $this->get_monthly_movement($numMonths);
        } else {
            $numDays = ($days === '30d' || $days === '30') ? 30 : 7;
            return $this->get_daily_movement($numDays);
        }
    }

    /**
     * Daily movement aggregation
     */
    protected function get_daily_movement($numDays = 7)
    {
        $labels = [];
        $dateKeys = [];
        $masukMap = [];
        $keluarMap = [];

        for ($i = $numDays - 1; $i >= 0; $i--) {
            $d = date('Y-m-d', strtotime("-{$i} days"));
            $dateKeys[] = $d;
            $labels[] = date('d M', strtotime($d));
            $masukMap[$d] = 0;
            $keluarMap[$d] = 0;
        }

        $startDate = $dateKeys[0] . ' 00:00:00';
        $endDate = end($dateKeys) . ' 23:59:59';

        $this->db->select('DATE(tanggal) as tgl, tipe, SUM(jumlah) as total');
        $this->db->from($this->table);
        $this->db->where('tanggal >=', $startDate);
        $this->db->where('tanggal <=', $endDate);
        $this->db->group_by('DATE(tanggal), tipe');
        $results = $this->db->get()->result_array();

        foreach ($results as $row) {
            $tgl = $row['tgl'];
            if (isset($masukMap[$tgl]) && $row['tipe'] === 'masuk') {
                $masukMap[$tgl] = (int) $row['total'];
            }
            if (isset($keluarMap[$tgl]) && $row['tipe'] === 'keluar') {
                $keluarMap[$tgl] = (int) $row['total'];
            }
        }

        $masukData = array_values($masukMap);
        $keluarData = array_values($keluarMap);

        $todayStr = date('Y-m-d');
        $todayIn = $masukMap[$todayStr] ?? 0;
        $todayOut = $keluarMap[$todayStr] ?? 0;

        return [
            'days' => $labels,
            'masuk' => $masukData,
            'keluar' => $keluarData,
            'today_in' => $todayIn,
            'today_out' => $todayOut,
            'total_in' => array_sum($masukData),
            'total_out' => array_sum($keluarData),
            'period' => $numDays . 'd'
        ];
    }

    /**
     * Monthly movement aggregation (6m / 12m)
     */
    protected function get_monthly_movement($numMonths = 6)
    {
        $labels = [];
        $monthKeys = [];
        $masukMap = [];
        $keluarMap = [];

        for ($i = $numMonths - 1; $i >= 0; $i--) {
            $mKey = date('Y-m', strtotime("-{$i} months"));
            $monthKeys[] = $mKey;
            $labels[] = date('M Y', strtotime($mKey . '-01'));
            $masukMap[$mKey] = 0;
            $keluarMap[$mKey] = 0;
        }

        $startMonth = $monthKeys[0] . '-01 00:00:00';

        $this->db->select("DATE_FORMAT(tanggal, '%Y-%m') as ym, tipe, SUM(jumlah) as total");
        $this->db->from($this->table);
        $this->db->where('tanggal >=', $startMonth);
        $this->db->group_by("DATE_FORMAT(tanggal, '%Y-%m'), tipe");
        $results = $this->db->get()->result_array();

        foreach ($results as $row) {
            $ym = $row['ym'];
            if (isset($masukMap[$ym]) && $row['tipe'] === 'masuk') {
                $masukMap[$ym] = (int) $row['total'];
            }
            if (isset($keluarMap[$ym]) && $row['tipe'] === 'keluar') {
                $keluarMap[$ym] = (int) $row['total'];
            }
        }

        $masukData = array_values($masukMap);
        $keluarData = array_values($keluarMap);

        $thisMonthStr = date('Y-m');
        $todayIn = $masukMap[$thisMonthStr] ?? 0;
        $todayOut = $keluarMap[$thisMonthStr] ?? 0;

        return [
            'days' => $labels,
            'masuk' => $masukData,
            'keluar' => $keluarData,
            'today_in' => $todayIn,
            'today_out' => $todayOut,
            'total_in' => array_sum($masukData),
            'total_out' => array_sum($keluarData),
            'period' => $numMonths . 'm'
        ];
    }

    /**
     * Get transaction history with joined metadata
     */
    public function get_history($filters = [], $limit = null, $offset = null) {
        $this->db->select('stok_transaksi.*, produk.nama_produk, produk.sku, batch.nomor_batch, users.name as user_name');
        $this->db->from($this->table);
        $this->db->join('produk', 'produk.id = stok_transaksi.produk_id', 'left');
        $this->db->join('batch', 'batch.id = stok_transaksi.batch_id', 'left');
        $this->db->join('users', 'users.id = stok_transaksi.user_id', 'left');

        if (!empty($filters['produk_id'])) {
            $this->db->where('stok_transaksi.produk_id', $filters['produk_id']);
        }
        if (!empty($filters['batch_id'])) {
            $this->db->where('stok_transaksi.batch_id', $filters['batch_id']);
        }
        if (!empty($filters['tipe'])) {
            $this->db->where('stok_transaksi.tipe', $filters['tipe']);
        }
        if (!empty($filters['start_date'])) {
            $this->db->where('DATE(stok_transaksi.tanggal) >=', $filters['start_date']);
        }
        if (!empty($filters['end_date'])) {
            $this->db->where('DATE(stok_transaksi.tanggal) <=', $filters['end_date']);
        }

        $this->db->order_by('stok_transaksi.tanggal', 'DESC');
        $this->db->order_by('stok_transaksi.id', 'DESC');
        if ($limit !== null) {
            $this->db->limit($limit, $offset);
        }

        return $this->db->get()->result_array();
    }

    /**
     * Generate sequential document number per transaction type & month
     * masuk -> GRN/YYYY/MM/0001, keluar -> SJ/YYYY/MM/0001, penyesuaian -> BAO/YYYY/MM/0001
     */
    public function generate_doc_number($tipe = 'keluar', $timestamp = null) {
        $ts = $timestamp ? strtotime($timestamp) : time();
        $tipeLower = strtolower((string)$tipe);
        $prefixMap = [
            'masuk' => 'GRN',
            'keluar' => 'SJ',
            'penyesuaian' => 'BAO',
            'retur' => 'RTR'
        ];
        $prefix = $prefixMap[$tipeLower] ?? 'BUKTI';
        $ym = date('Y/m', $ts);
        $basePrefix = $prefix . '/' . $ym . '/';

        $this->db->select('no_dokumen');
        $this->db->from($this->table);
        $this->db->like('no_dokumen', $basePrefix, 'after');
        $this->db->order_by('no_dokumen', 'DESC');
        $this->db->limit(1);
        $last = $this->db->get()->row_array();

        $nextSeq = 1;
        if ($last && !empty($last['no_dokumen'])) {
            $parts = explode('/', $last['no_dokumen']);
            $lastNum = (int)end($parts);
            if ($lastNum > 0) {
                $nextSeq = $lastNum + 1;
            }
        }

        return $basePrefix . str_pad($nextSeq, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Get single transaction details for receipt/delivery slip
     */
    public function get_transaction_detail($id) {
        $this->db->select('stok_transaksi.*, produk.nama_produk, produk.sku, batch.nomor_batch, batch.lokasi_rak, users.name as user_name');
        $this->db->from($this->table);
        $this->db->join('produk', 'produk.id = stok_transaksi.produk_id', 'left');
        $this->db->join('batch', 'batch.id = stok_transaksi.batch_id', 'left');
        $this->db->join('users', 'users.id = stok_transaksi.user_id', 'left');
        $this->db->where('stok_transaksi.id', $id);
        return $this->db->get()->row_array();
    }

    /**
     * Get all transactions belonging to a single document number (multi-item Surat Jalan / GRN)
     */
    public function get_transactions_by_doc($noDokumen) {
        $noDokumen = trim((string)$noDokumen);
        if ($noDokumen === '') {
            return [];
        }

        $this->db->select('stok_transaksi.*, produk.nama_produk, produk.sku, batch.nomor_batch, batch.lokasi_rak, users.name as user_name');
        $this->db->from($this->table);
        $this->db->join('produk', 'produk.id = stok_transaksi.produk_id', 'left');
        $this->db->join('batch', 'batch.id = stok_transaksi.batch_id', 'left');
        $this->db->join('users', 'users.id = stok_transaksi.user_id', 'left');
        $this->db->where('stok_transaksi.no_dokumen', $noDokumen);
        $this->db->order_by('stok_transaksi.id', 'ASC');
        return $this->db->get()->result_array();
    }

    /**
     * Get multiple transactions by an array of IDs (for manual combined printing)
     */
    public function get_transactions_by_ids(array $ids) {
        $cleanIds = array_values(array_unique(array_filter(array_map('intval', $ids), function ($v) {
            return $v > 0;
        })));

        if (empty($cleanIds)) {
            return [];
        }

        $this->db->select('stok_transaksi.*, produk.nama_produk, produk.sku, batch.nomor_batch, batch.lokasi_rak, users.name as user_name');
        $this->db->from($this->table);
        $this->db->join('produk', 'produk.id = stok_transaksi.produk_id', 'left');
        $this->db->join('batch', 'batch.id = stok_transaksi.batch_id', 'left');
        $this->db->join('users', 'users.id = stok_transaksi.user_id', 'left');
        $this->db->where_in('stok_transaksi.id', $cleanIds);
        $this->db->order_by('stok_transaksi.id', 'ASC');
        return $this->db->get()->result_array();
    }

    /**
     * Record multi-item stock in (masuk) atomically with inbound QC inspection
     * and automatic supplier return (retur_supplier + Surat Retur) for defective goods.
     */
    public function record_masuk_multi(array $items, array $meta = []) {
        if (empty($items)) {
            return ['status' => false, 'message' => 'Minimal harus ada 1 item barang untuk dicatat.'];
        }

        $this->db->trans_start();

        $tanggal = $meta['tanggal'] ?? date('Y-m-d H:i:s');
        $userId = $meta['user_id'] ?? null;
        $catatanUmum = trim((string)($meta['catatan'] ?? ''));
        $scanMode = $meta['scan_mode'] ?? 'manual';

        $this->load->model(['Produk_model', 'Retur_model']);

        // Pre-validate all rows and classify good vs defective quantities
        $validatedRows = [];
        $hasAnyGoodQty = false;

        foreach ($items as $idx => $item) {
            $rowNum = $idx + 1;
            $produkId = (int)($item['produk_id'] ?? 0);
            $batchId = !empty($item['batch_id']) ? (int)$item['batch_id'] : null;
            $jumlahBaik = (int)($item['jumlah'] ?? 0);
            $kondisi = strtolower(trim((string)($item['kondisi'] ?? 'baik')));
            $jumlahCacat = ($kondisi === 'cacat') ? max(0, (int)($item['jumlah_cacat'] ?? 0)) : 0;
            $tindakanCacat = strtolower(trim((string)($item['tindakan_cacat'] ?? 'retur')));
            $alasanCacat = trim((string)($item['alasan_cacat'] ?? ''));
            $inputPemasokId = !empty($item['pemasok_id']) ? (int)$item['pemasok_id'] : null;

            if ($produkId <= 0) {
                $this->db->trans_rollback();
                return ['status' => false, 'message' => 'Baris barang #' . $rowNum . ': pilih barang terlebih dahulu.'];
            }

            if ($jumlahBaik < 0 || $jumlahCacat < 0 || ($jumlahBaik + $jumlahCacat) <= 0) {
                $this->db->trans_rollback();
                return ['status' => false, 'message' => 'Baris barang #' . $rowNum . ': jumlah layak masuk atau jumlah cacat minimal 1 unit.'];
            }

            if ($kondisi === 'cacat' && $jumlahCacat <= 0) {
                $this->db->trans_rollback();
                return ['status' => false, 'message' => 'Baris barang #' . $rowNum . ': masukkan jumlah barang cacat (minimal 1 unit).'];
            }

            $produk = $this->db->get_where('produk', ['id' => $produkId])->row_array();
            if (!$produk) {
                $this->db->trans_rollback();
                return ['status' => false, 'message' => 'Barang pada baris #' . $rowNum . ' tidak ditemukan.'];
            }

            if ($batchId !== null) {
                $batch = $this->db->get_where('batch', ['id' => $batchId])->row_array();
                if (!$batch || (int)$batch['produk_id'] !== $produkId) {
                    $this->db->trans_rollback();
                    return ['status' => false, 'message' => 'Batch pada baris #' . $rowNum . ' tidak sesuai dengan barang yang dipilih.'];
                }
            }

            $pemasokId = $inputPemasokId ?: (!empty($produk['pemasok_id']) ? (int)$produk['pemasok_id'] : null);
            $pemasok = $pemasokId ? $this->db->get_where('pemasok', ['id' => $pemasokId])->row_array() : null;

            if ($jumlahCacat > 0 && $tindakanCacat === 'retur') {
                if (!$pemasok) {
                    $this->db->trans_rollback();
                    return [
                        'status' => false,
                        'message' => 'Baris #' . $rowNum . ' ("' . $produk['nama_produk'] . '"): pilih supplier tujuan retur untuk barang cacat.'
                    ];
                }
                if ($alasanCacat === '') {
                    $alasanCacat = 'Barang ditemukan cacat / rusak saat pengecekan QC penerimaan gudang.';
                }
            }

            if ($jumlahBaik > 0) {
                $hasAnyGoodQty = true;
            }

            $validatedRows[] = [
                'produk' => $produk,
                'produk_id' => $produkId,
                'batch_id' => $batchId,
                'jumlah_baik' => $jumlahBaik,
                'jumlah_cacat' => $jumlahCacat,
                'tindakan_cacat' => $tindakanCacat,
                'pemasok_id' => $pemasok ? (int)$pemasok['id'] : null,
                'nama_pemasok' => $pemasok ? $pemasok['nama_pemasok'] : null,
                'alasan_cacat' => $alasanCacat
            ];
        }

        // Generate GRN document number if any sellable stock enters warehouse
        $noDokumen = $hasAnyGoodQty
            ? (!empty($meta['no_dokumen']) ? $meta['no_dokumen'] : $this->generate_doc_number('masuk', $tanggal))
            : null;

        // Pre-assign one sequential RTR number per distinct supplier in this inbound shipment
        $returNumberBySupplier = [];
        $returDocsList = [];
        foreach ($validatedRows as $row) {
            if ($row['jumlah_cacat'] > 0 && $row['tindakan_cacat'] === 'retur' && $row['pemasok_id'] !== null) {
                $sid = $row['pemasok_id'];
                if (!isset($returNumberBySupplier[$sid])) {
                    // Ensure sequential unique number even when multiple suppliers exist in same submit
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

        $insertedIds = [];
        $returIds = [];
        $totalGoodQty = 0;
        $totalReturQty = 0;
        $totalTolakQty = 0;
        $touchedProdukIds = [];

        foreach ($validatedRows as $row) {
            $produkId = $row['produk_id'];
            $batchId = $row['batch_id'];
            $jumlahBaik = $row['jumlah_baik'];
            $jumlahCacat = $row['jumlah_cacat'];

            // 1. Record sellable stock in (masuk)
            if ($jumlahBaik > 0) {
                $noteParts = [];
                if ($catatanUmum !== '') {
                    $noteParts[] = $catatanUmum;
                }
                if ($jumlahCacat > 0) {
                    if ($row['tindakan_cacat'] === 'retur') {
                        $rtrNo = $returNumberBySupplier[$row['pemasok_id']] ?? '';
                        $noteParts[] = '[QC: ' . $jumlahBaik . ' baik diterima, ' . $jumlahCacat . ' cacat diretur ke ' . ($row['nama_pemasok'] ?? 'Supplier') . ' (' . $rtrNo . ')]';
                    } else {
                        $noteParts[] = '[QC: ' . $jumlahBaik . ' baik diterima, ' . $jumlahCacat . ' cacat ditolak/karantina' . ($row['alasan_cacat'] !== '' ? ' — ' . $row['alasan_cacat'] : '') . ']';
                    }
                } else {
                    $noteParts[] = '[QC: Lolos Baik]';
                }

                $txData = [
                    'no_dokumen' => $noDokumen,
                    'produk_id' => $produkId,
                    'batch_id' => $batchId,
                    'user_id' => $userId,
                    'tipe' => 'masuk',
                    'jumlah' => $jumlahBaik,
                    'catatan' => implode(' ', $noteParts),
                    'scan_mode' => $scanMode,
                    'tanggal' => $tanggal
                ];
                $this->db->insert($this->table, $txData);
                $insertedIds[] = $this->db->insert_id();
                $totalGoodQty += $jumlahBaik;

                $this->db->where('id', $produkId);
                $this->db->set('stok', 'stok + ' . $jumlahBaik, false);
                $this->db->update('produk');

                if ($batchId !== null) {
                    $this->db->where('id', $batchId);
                    $this->db->set('stok_saat_ini', 'stok_saat_ini + ' . $jumlahBaik, false);
                    $this->db->update('batch');
                }

                $touchedProdukIds[$produkId] = true;
            }

            // 2. Record defective items returned to supplier (does NOT increase warehouse stock)
            if ($jumlahCacat > 0 && $row['tindakan_cacat'] === 'retur' && $row['pemasok_id'] !== null) {
                $noRetur = $returNumberBySupplier[$row['pemasok_id']];

                $this->db->insert('retur_supplier', [
                    'no_retur' => $noRetur,
                    'no_dokumen_masuk' => $noDokumen,
                    'produk_id' => $produkId,
                    'batch_id' => $batchId,
                    'pemasok_id' => $row['pemasok_id'],
                    'user_id' => $userId,
                    'jumlah_cacat' => $jumlahCacat,
                    'alasan_cacat' => $row['alasan_cacat'],
                    'status' => 'diproses',
                    'tanggal' => $tanggal,
                    'created_at' => $tanggal,
                    'updated_at' => $tanggal
                ]);
                $returIds[] = $this->db->insert_id();
                $totalReturQty += $jumlahCacat;

                // Also log audit entry in stok_transaksi with tipe='retur' (stock unchanged)
                $returNote = 'Retur QC ke ' . ($row['nama_pemasok'] ?? 'Supplier') . ': ' . $row['alasan_cacat'];
                if ($noDokumen) {
                    $returNote .= ' (Ref: ' . $noDokumen . ')';
                }
                $this->db->insert($this->table, [
                    'no_dokumen' => $noRetur,
                    'produk_id' => $produkId,
                    'batch_id' => $batchId,
                    'user_id' => $userId,
                    'tipe' => 'retur',
                    'jumlah' => $jumlahCacat,
                    'catatan' => $returNote,
                    'scan_mode' => $scanMode,
                    'tanggal' => $tanggal
                ]);
            } elseif ($jumlahCacat > 0) {
                $totalTolakQty += $jumlahCacat;
            }
        }

        foreach (array_keys($touchedProdukIds) as $pid) {
            $this->Produk_model->sync_sisa_stok($pid);
        }

        $this->db->trans_complete();

        if ($this->db->trans_status()) {
            return [
                'status' => true,
                'id' => $insertedIds[0] ?? null,
                'ids' => $insertedIds,
                'no_dokumen' => $noDokumen,
                'count' => count($insertedIds),
                'total_qty' => $totalGoodQty,
                'retur_docs' => $returDocsList,
                'retur_ids' => $returIds,
                'total_retur_qty' => $totalReturQty,
                'total_tolak_qty' => $totalTolakQty
            ];
        }

        return ['status' => false, 'message' => 'Terjadi kesalahan sistem saat menyimpan transaksi stok masuk & QC.'];
    }

    /**
     * Record multi-item stock out (keluar) atomically under one Surat Jalan document number.
     * Enforces STRICT FIFO (rejects newer batch if an older batch still has remaining stock)
     * and cumulative anti-minus protection across duplicate products/batches in the same cart.
     */
    public function record_keluar_multi(array $items, array $meta = []) {
        if (empty($items)) {
            return ['status' => false, 'message' => 'Minimal harus ada 1 item barang untuk dikeluarkan.'];
        }

        $enforceFifo = isset($meta['enforce_fifo']) ? (bool)$meta['enforce_fifo'] : true;

        $this->db->trans_start();

        // 1. Validate all rows & aggregate cumulative totals per product and per batch
        $prodTotals = [];
        $batchTotals = [];
        $normalized = [];

        foreach ($items as $idx => $item) {
            $produkId = (int)($item['produk_id'] ?? 0);
            $batchId = !empty($item['batch_id']) ? (int)$item['batch_id'] : null;
            $jumlah = (int)($item['jumlah'] ?? 0);

            if ($produkId <= 0 || $jumlah <= 0) {
                $this->db->trans_rollback();
                return ['status' => false, 'message' => 'Baris barang #' . ($idx + 1) . ' tidak valid (barang dan jumlah minimal 1).'];
            }

            $prodTotals[$produkId] = ($prodTotals[$produkId] ?? 0) + $jumlah;
            if ($batchId !== null) {
                $batchTotals[$batchId] = ($batchTotals[$batchId] ?? 0) + $jumlah;
            }

            $normalized[] = [
                'produk_id' => $produkId,
                'batch_id' => $batchId,
                'jumlah' => $jumlah
            ];
        }

        // 2. Check product stock availability cumulatively & cache product records
        $productMap = [];
        foreach ($prodTotals as $pid => $reqTotal) {
            $produk = $this->db->get_where('produk', ['id' => $pid])->row_array();
            if (!$produk) {
                $this->db->trans_rollback();
                return ['status' => false, 'message' => 'Salah satu barang yang dipilih tidak ditemukan.'];
            }
            if ((int)$produk['stok'] < $reqTotal) {
                $this->db->trans_rollback();
                return [
                    'status' => false,
                    'message' => 'Stok "' . $produk['nama_produk'] . '" tidak mencukupi (diminta: ' . $reqTotal . ' unit, tersedia: ' . (int)$produk['stok'] . ' unit).'
                ];
            }
            $productMap[$pid] = $produk;
        }

        // 3. Check batch ownership & cumulative stock availability
        $batchMap = [];
        foreach ($normalized as $idx => $row) {
            if ($row['batch_id'] !== null) {
                if (!isset($batchMap[$row['batch_id']])) {
                    $batch = $this->db->get_where('batch', ['id' => $row['batch_id']])->row_array();
                    if (!$batch || (int)$batch['produk_id'] !== $row['produk_id']) {
                        $this->db->trans_rollback();
                        return ['status' => false, 'message' => 'Batch pada baris #' . ($idx + 1) . ' tidak valid atau tidak cocok dengan barangnya.'];
                    }
                    $batchMap[$row['batch_id']] = $batch;
                }
                $batch = $batchMap[$row['batch_id']];
                $reqBatch = $batchTotals[$row['batch_id']];
                if ((int)$batch['stok_saat_ini'] < $reqBatch) {
                    $this->db->trans_rollback();
                    return [
                        'status' => false,
                        'message' => 'Stok pada batch ' . $batch['nomor_batch'] . ' tidak mencukupi (diminta: ' . $reqBatch . ' unit, sisa: ' . (int)$batch['stok_saat_ini'] . ' unit).'
                    ];
                }
            }
        }

        // 4. STRICT FIFO ENFORCEMENT (Sequential simulation across cart rows)
        if ($enforceFifo) {
            $fifoBatchesByProduct = [];
            $simBatchStock = [];

            foreach (array_keys($prodTotals) as $pid) {
                $activeBatches = $this->db
                    ->where('produk_id', $pid)
                    ->where('stok_saat_ini >', 0)
                    ->order_by('tanggal_masuk', 'ASC')
                    ->order_by('id', 'ASC')
                    ->get('batch')
                    ->result_array();

                $fifoBatchesByProduct[$pid] = $activeBatches;
                foreach ($activeBatches as $b) {
                    $simBatchStock[(int)$b['id']] = (int)$b['stok_saat_ini'];
                }
            }

            foreach ($normalized as $idx => $row) {
                $pid = $row['produk_id'];
                $activeList = $fifoBatchesByProduct[$pid] ?? [];
                if (empty($activeList)) {
                    // Product has no active tracked batches (loose/free stock) -> allowed
                    continue;
                }

                // Find the current oldest batch that still has simulated remaining stock > 0
                $oldestBatch = null;
                foreach ($activeList as $candidate) {
                    if (($simBatchStock[(int)$candidate['id']] ?? 0) > 0) {
                        $oldestBatch = $candidate;
                        break;
                    }
                }

                if ($oldestBatch === null) {
                    continue;
                }

                $prodName = $productMap[$pid]['nama_produk'] ?? 'Barang';
                $oldestRemain = $simBatchStock[(int)$oldestBatch['id']];
                $oldestDate = !empty($oldestBatch['tanggal_masuk']) ? $oldestBatch['tanggal_masuk'] : '-';
                $oldestRak = !empty($oldestBatch['lokasi_rak']) ? ' · Rak ' . $oldestBatch['lokasi_rak'] : '';

                // Reject if user bypassed batch selection when older tracked batch exists
                if ($row['batch_id'] === null) {
                    $this->db->trans_rollback();
                    return [
                        'status' => false,
                        'code' => 'FIFO_VIOLATION',
                        'message' => 'Gagal (Wajib FIFO)! Untuk "' . $prodName . '", Anda wajib mengeluarkan batch yang lebih dulu masuk: ' . $oldestBatch['nomor_batch'] . ' (Masuk: ' . $oldestDate . ', Sisa: ' . $oldestRemain . ' unit' . $oldestRak . ').'
                    ];
                }

                $selectedBatch = $batchMap[$row['batch_id']];
                $isNewerDate = strcmp((string)$selectedBatch['tanggal_masuk'], (string)$oldestBatch['tanggal_masuk']) > 0;
                $isSameDateNewerId = ((string)$selectedBatch['tanggal_masuk'] === (string)$oldestBatch['tanggal_masuk']) && ((int)$selectedBatch['id'] > (int)$oldestBatch['id']);

                if ($isNewerDate || $isSameDateNewerId) {
                    $selDate = !empty($selectedBatch['tanggal_masuk']) ? $selectedBatch['tanggal_masuk'] : '-';
                    $this->db->trans_rollback();
                    return [
                        'status' => false,
                        'code' => 'FIFO_VIOLATION',
                        'message' => 'Transaksi DITOLAK (Pelanggaran FIFO)! Barang baru pada batch ' . $selectedBatch['nomor_batch'] . ' (Masuk: ' . $selDate . ') tidak boleh dikeluarkan karena batch lebih lama ' . $oldestBatch['nomor_batch'] . ' (Masuk: ' . $oldestDate . ', Sisa: ' . $oldestRemain . ' unit' . $oldestRak . ') masih tersedia. Prioritaskan barang yang lebih dulu masuk!'
                    ];
                }

                // Deduct from simulated stock so exhausting oldest batch unlocks the next batch in same cart
                $simBatchStock[(int)$row['batch_id']] -= $row['jumlah'];
            }
        }

        // 5. Execute insertions & deductions atomically under one no_dokumen
        $tanggal = $meta['tanggal'] ?? date('Y-m-d H:i:s');
        $noDokumen = !empty($meta['no_dokumen']) ? $meta['no_dokumen'] : $this->generate_doc_number('keluar', $tanggal);
        $userId = $meta['user_id'] ?? null;
        $catatan = $meta['catatan'] ?? null;
        $scanMode = $meta['scan_mode'] ?? 'manual';

        $this->load->model('Produk_model');
        $insertedIds = [];
        $totalQty = 0;

        foreach ($normalized as $row) {
            if ($row['batch_id'] !== null) {
                $this->db->where('id', $row['batch_id']);
                $this->db->set('stok_saat_ini', 'stok_saat_ini - ' . $row['jumlah'], false);
                $this->db->update('batch');
            }

            $txData = [
                'no_dokumen' => $noDokumen,
                'produk_id' => $row['produk_id'],
                'batch_id' => $row['batch_id'],
                'user_id' => $userId,
                'tipe' => 'keluar',
                'jumlah' => $row['jumlah'],
                'catatan' => $catatan,
                'scan_mode' => $scanMode,
                'tanggal' => $tanggal
            ];
            $this->db->insert($this->table, $txData);
            $insertedIds[] = $this->db->insert_id();
            $totalQty += $row['jumlah'];

            $this->db->where('id', $row['produk_id']);
            $this->db->set('stok', 'stok - ' . $row['jumlah'], false);
            $this->db->update('produk');
        }

        foreach (array_keys($prodTotals) as $pid) {
            $this->Produk_model->sync_sisa_stok($pid);
        }

        $this->db->trans_complete();

        if ($this->db->trans_status()) {
            return [
                'status' => true,
                'id' => $insertedIds[0] ?? null,
                'ids' => $insertedIds,
                'no_dokumen' => $noDokumen,
                'count' => count($insertedIds),
                'total_qty' => $totalQty
            ];
        }

        return ['status' => false, 'message' => 'Terjadi kesalahan sistem saat memproses mutasi keluar.'];
    }

    /**
     * Record single stock in (masuk) atomically (backward-compatible wrapper)
     */
    public function record_masuk($data) {
        $result = $this->record_masuk_multi([[
            'produk_id' => $data['produk_id'] ?? 0,
            'batch_id' => $data['batch_id'] ?? null,
            'jumlah' => $data['jumlah'] ?? 0
        ]], $data);

        return $result['status'] ? $result['id'] : false;
    }

    /**
     * Record single stock out (keluar) with anti-minus protection (backward-compatible wrapper)
     */
    public function record_keluar($data) {
        return $this->record_keluar_multi([[
            'produk_id' => $data['produk_id'] ?? 0,
            'batch_id' => $data['batch_id'] ?? null,
            'jumlah' => $data['jumlah'] ?? 0
        ]], $data);
    }

    /**
     * Record stock opname (penyesuaian) atomically
     */
    public function record_opname($data) {
        $this->db->trans_start();

        $produkId = (int)($data['produk_id'] ?? 0);
        $batchId = !empty($data['batch_id']) ? (int)$data['batch_id'] : null;
        $stokFisik = (int)($data['stok_fisik'] ?? -1);

        if ($stokFisik < 0) {
            $this->db->trans_rollback();
            return ['status' => false, 'message' => 'Jumlah stok fisik tidak boleh kurang dari 0.'];
        }

        $produk = $this->db->get_where('produk', ['id' => $produkId])->row_array();
        if (!$produk) {
            $this->db->trans_rollback();
            return ['status' => false, 'message' => 'Produk tidak ditemukan.'];
        }

        if ($batchId !== null) {
            $batch = $this->db->get_where('batch', ['id' => $batchId])->row_array();
            if (!$batch || (int)$batch['produk_id'] !== $produkId) {
                $this->db->trans_rollback();
                return ['status' => false, 'message' => 'Batch tidak ditemukan atau tidak sesuai dengan produk yang dipilih.'];
            }

            if ((int)$batch['kapasitas'] > 0 && $stokFisik > (int)$batch['kapasitas']) {
                $this->db->trans_rollback();
                return ['status' => false, 'message' => 'Stok fisik melebihi kapasitas maksimal batch (' . (int)$batch['kapasitas'] . ' unit).'];
            }

            $stokSistem = (int)$batch['stok_saat_ini'];
            $selisih = $stokFisik - $stokSistem;
            $stokProdukBaru = (int)$produk['stok'] + $selisih;

            if ($stokProdukBaru < 0) {
                $this->db->trans_rollback();
                return ['status' => false, 'message' => 'Penyesuaian ditolak karena total stok produk akan menjadi minus.'];
            }

            $this->db->where('id', $batchId);
            $this->db->update('batch', ['stok_saat_ini' => $stokFisik]);
        } else {
            $stokSistem = (int)$produk['stok'];
            $selisih = $stokFisik - $stokSistem;
            $stokProdukBaru = $stokFisik;
        }

        $noteInput = trim((string)($data['catatan'] ?? ''));
        $baseNote = 'Opname (Sistem: ' . $stokSistem . ' -> Fisik: ' . $stokFisik . ')';
        $catatan = $noteInput !== '' ? $baseNote . ' — ' . $noteInput : $baseNote;

        $tanggal = $data['tanggal'] ?? date('Y-m-d H:i:s');
        $noDokumen = !empty($data['no_dokumen']) ? $data['no_dokumen'] : $this->generate_doc_number('penyesuaian', $tanggal);

        $txData = [
            'no_dokumen' => $noDokumen,
            'produk_id' => $produkId,
            'batch_id' => $batchId,
            'user_id' => $data['user_id'],
            'tipe' => 'penyesuaian',
            'jumlah' => $selisih,
            'catatan' => $catatan,
            'scan_mode' => $data['scan_mode'] ?? 'manual',
            'tanggal' => $tanggal
        ];
        $this->db->insert($this->table, $txData);
        $txId = $this->db->insert_id();

        $this->db->where('id', $produkId);
        $this->db->update('produk', ['stok' => $stokProdukBaru]);

        $this->load->model('Produk_model');
        $this->Produk_model->sync_sisa_stok($produkId);

        $this->db->trans_complete();

        if ($this->db->trans_status()) {
            return [
                'status' => true,
                'id' => $txId,
                'stok_sistem' => $stokSistem,
                'stok_fisik' => $stokFisik,
                'selisih' => $selisih
            ];
        }

        return ['status' => false, 'message' => 'Terjadi kesalahan sistem saat memproses stock opname.'];
    }
}
