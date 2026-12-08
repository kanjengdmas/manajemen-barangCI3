<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Stok extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model(['Stok_model', 'Produk_model', 'Batch_model', 'Pemasok_model', 'Retur_model']);
    }

    public function index() {
        $data = [
            'page_title' => 'Riwayat Mutasi Keluar & Masuk',
            'active_menu' => 'stok',
            'products' => $this->Produk_model->get_all([], 'nama_produk ASC')
        ];
        $this->render('stok/index', $data);
    }

    public function masuk() {
        $prefillProdukId = (int)$this->input->get('produk_id');
        $prefillBatchId = (int)$this->input->get('batch_id');
        if ($prefillBatchId > 0 && $prefillProdukId <= 0) {
            $batch = $this->Batch_model->get_by_id($prefillBatchId);
            if ($batch) {
                $prefillProdukId = (int)$batch['produk_id'];
            }
        }

        $this->db->select('produk.*, pemasok.nama_pemasok, pemasok.kontak as kontak_pemasok');
        $this->db->from('produk');
        $this->db->join('pemasok', 'pemasok.id = produk.pemasok_id', 'left');
        $this->db->order_by('produk.nama_produk', 'ASC');
        $products = $this->db->get()->result_array();

        $data = [
            'page_title' => 'Pencatatan Stok Masuk',
            'active_menu' => 'stok_masuk',
            'products' => $products,
            'suppliers' => $this->Pemasok_model->get_all([], 'nama_pemasok ASC'),
            'prefill_produk_id' => $prefillProdukId,
            'prefill_batch_id' => $prefillBatchId,
            'user_prefs' => $this->preference->get_user_preferences($this->current_user['id'])
        ];
        $this->render('stok/masuk', $data);
    }

    /**
     * Parse single-item or multi-item POST inputs into normalized item list (supports QC fields)
     */
    protected function parse_mutation_items() {
        $rawProduk = $this->input->post('produk_id');
        $rawBatch = $this->input->post('batch_id');
        $rawJumlah = $this->input->post('jumlah');
        $rawKondisi = $this->input->post('kondisi');
        $rawJumlahCacat = $this->input->post('jumlah_cacat');
        $rawTindakanCacat = $this->input->post('tindakan_cacat');
        $rawPemasok = $this->input->post('pemasok_id');
        $rawAlasanCacat = $this->input->post('alasan_cacat', TRUE);

        $items = [];
        if (is_array($rawProduk)) {
            $count = count($rawProduk);
            for ($i = 0; $i < $count; $i++) {
                $pid = (int)($rawProduk[$i] ?? 0);
                $bid = !empty($rawBatch[$i]) ? (int)$rawBatch[$i] : null;
                $qty = (int)($rawJumlah[$i] ?? 0);
                $kondisi = is_array($rawKondisi) ? ($rawKondisi[$i] ?? 'baik') : 'baik';
                $qtyCacat = is_array($rawJumlahCacat) ? (int)($rawJumlahCacat[$i] ?? 0) : 0;
                $tindakan = is_array($rawTindakanCacat) ? ($rawTindakanCacat[$i] ?? 'retur') : 'retur';
                $pemasokId = (is_array($rawPemasok) && !empty($rawPemasok[$i])) ? (int)$rawPemasok[$i] : null;
                $alasan = is_array($rawAlasanCacat) ? ($rawAlasanCacat[$i] ?? '') : '';

                if ($pid > 0 || $qty > 0 || $qtyCacat > 0) {
                    $items[] = [
                        'produk_id' => $pid,
                        'batch_id' => $bid,
                        'jumlah' => $qty,
                        'kondisi' => $kondisi,
                        'jumlah_cacat' => $qtyCacat,
                        'tindakan_cacat' => $tindakan,
                        'pemasok_id' => $pemasokId,
                        'alasan_cacat' => $alasan
                    ];
                }
            }
        } else {
            $pid = (int)$rawProduk;
            $bid = !empty($rawBatch) ? (int)$rawBatch : null;
            $qty = (int)$rawJumlah;
            $kondisi = is_string($rawKondisi) ? $rawKondisi : 'baik';
            $qtyCacat = is_numeric($rawJumlahCacat) ? (int)$rawJumlahCacat : 0;
            $tindakan = is_string($rawTindakanCacat) ? $rawTindakanCacat : 'retur';
            $pemasokId = !empty($rawPemasok) ? (int)$rawPemasok : null;
            $alasan = is_string($rawAlasanCacat) ? $rawAlasanCacat : '';

            if ($pid > 0 || $qty > 0 || $qtyCacat > 0) {
                $items[] = [
                    'produk_id' => $pid,
                    'batch_id' => $bid,
                    'jumlah' => $qty,
                    'kondisi' => $kondisi,
                    'jumlah_cacat' => $qtyCacat,
                    'tindakan_cacat' => $tindakan,
                    'pemasok_id' => $pemasokId,
                    'alasan_cacat' => $alasan
                ];
            }
        }

        return $items;
    }

    public function masuk_store() {
        $items = $this->parse_mutation_items();
        if (empty($items)) {
            $msg = 'Silakan pilih minimal 1 barang beserta jumlah masuk atau jumlah cacat yang valid.';
            if ($this->input->is_ajax_request()) {
                $this->json_response(['status' => false, 'message' => $msg], 422);
            }
            $this->session->set_flashdata('error', $msg);
            redirect('stok/masuk');
        }

        $result = $this->Stok_model->record_masuk_multi($items, [
            'user_id' => $this->current_user['id'],
            'catatan' => $this->input->post('catatan', TRUE),
            'scan_mode' => $this->input->post('scan_mode') ?: 'manual'
        ]);

        if ($result['status']) {
            $msgParts = [];
            if ($result['total_qty'] > 0) {
                $msgParts[] = 'Stok layak masuk: +' . number_format($result['total_qty']) . ' unit (' . $result['count'] . ' item · ' . $result['no_dokumen'] . ')';
            }
            if (!empty($result['retur_docs'])) {
                $msgParts[] = 'Retur barang cacat ke supplier: ' . number_format($result['total_retur_qty']) . ' unit (' . implode(', ', $result['retur_docs']) . ')';
                $this->session->set_flashdata('last_retur_docs', $result['retur_docs']);
            }
            if (($result['total_tolak_qty'] ?? 0) > 0) {
                $msgParts[] = 'Barang cacat ditolak/karantina: ' . number_format($result['total_tolak_qty']) . ' unit';
            }
            $msg = 'Proses penerimaan & QC berhasil! ' . implode(' | ', $msgParts) . '.';

            if ($this->input->is_ajax_request()) {
                $this->json_response([
                    'status' => true,
                    'message' => $msg,
                    'id' => $result['id'],
                    'ids' => $result['ids'],
                    'no_dokumen' => $result['no_dokumen'],
                    'retur_docs' => $result['retur_docs'],
                    'retur_ids' => $result['retur_ids']
                ]);
            }
            $this->session->set_flashdata('success', $msg);
            redirect(!empty($result['retur_docs']) ? 'stok/retur' : 'stok');
        }

        if ($this->input->is_ajax_request()) {
            $this->json_response(['status' => false, 'message' => $result['message']], 422);
        }
        $this->session->set_flashdata('error', $result['message']);
        redirect('stok/masuk');
    }

    public function keluar() {
        $prefillProdukId = (int)$this->input->get('produk_id');
        $prefillBatchId = (int)$this->input->get('batch_id');
        if ($prefillBatchId > 0 && $prefillProdukId <= 0) {
            $batch = $this->Batch_model->get_by_id($prefillBatchId);
            if ($batch) {
                $prefillProdukId = (int)$batch['produk_id'];
            }
        }

        $data = [
            'page_title' => 'Pencatatan Stok Keluar (FIFO)',
            'active_menu' => 'stok_keluar',
            'products' => $this->Produk_model->get_all(['stok >' => 0], 'nama_produk ASC'),
            'prefill_produk_id' => $prefillProdukId,
            'prefill_batch_id' => $prefillBatchId,
            'fifo_policy' => (bool)$this->preference->get('fifo_policy', true),
            'user_prefs' => $this->preference->get_user_preferences($this->current_user['id'])
        ];
        $this->render('stok/keluar', $data);
    }

    public function keluar_store() {
        $items = $this->parse_mutation_items();
        if (empty($items)) {
            $msg = 'Silakan pilih minimal 1 produk beserta jumlah keluar yang valid.';
            if ($this->input->is_ajax_request()) {
                $this->json_response(['status' => false, 'message' => $msg], 422);
            }
            $this->session->set_flashdata('error', $msg);
            redirect('stok/keluar');
        }

        $result = $this->Stok_model->record_keluar_multi($items, [
            'user_id' => $this->current_user['id'],
            'catatan' => $this->input->post('catatan', TRUE),
            'scan_mode' => $this->input->post('scan_mode') ?: 'manual',
            'enforce_fifo' => true
        ]);

        if ($result['status']) {
            $msg = 'Stok keluar berhasil dicatat (' . $result['count'] . ' item, total -' . number_format($result['total_qty']) . ' unit · No: ' . $result['no_dokumen'] . ').';
            if ($this->input->is_ajax_request()) {
                $this->json_response([
                    'status' => true,
                    'message' => $msg,
                    'id' => $result['id'],
                    'ids' => $result['ids'],
                    'no_dokumen' => $result['no_dokumen']
                ]);
            }
            $this->session->set_flashdata('success', $msg);
            redirect('stok');
        }

        if ($this->input->is_ajax_request()) {
            $this->json_response(['status' => false, 'message' => $result['message']], 422);
        }
        $this->session->set_flashdata('error', $result['message']);
        redirect('stok/keluar');
    }

    /**
     * Halaman Stock Opname (pencocokan stok sistem vs fisik)
     */
    public function opname() {
        $data = [
            'page_title' => 'Stock Opname & Penyesuaian Stok',
            'active_menu' => 'stok_opname',
            'products' => $this->Produk_model->get_all([], 'nama_produk ASC'),
            'user_prefs' => $this->preference->get_user_preferences($this->current_user['id'])
        ];
        $this->render('stok/opname', $data);
    }

    /**
     * Proses simpan hasil Stock Opname
     */
    public function opname_store() {
        $this->form_validation->set_rules('produk_id', 'Produk', 'required|numeric');
        $this->form_validation->set_rules('stok_fisik', 'Stok Fisik', 'required|integer|greater_than_equal_to[0]');

        if ($this->form_validation->run() === FALSE) {
            if ($this->input->is_ajax_request()) {
                $this->json_response(['status' => false, 'message' => validation_errors(' ', ' ')], 422);
            }
            $this->session->set_flashdata('error', validation_errors(' ', ' '));
            redirect('stok/opname');
        }

        $result = $this->Stok_model->record_opname([
            'produk_id' => $this->input->post('produk_id'),
            'batch_id' => $this->input->post('batch_id') ? $this->input->post('batch_id') : null,
            'user_id' => $this->current_user['id'],
            'stok_fisik' => (int)$this->input->post('stok_fisik'),
            'catatan' => $this->input->post('catatan', TRUE),
            'scan_mode' => $this->input->post('scan_mode') ?? 'manual'
        ]);

        if ($result['status']) {
            $selisihText = ($result['selisih'] > 0 ? '+' : '') . $result['selisih'];
            $msg = 'Stock opname berhasil disimpan (Selisih: ' . $selisihText . ' unit).';
            if ($this->input->is_ajax_request()) {
                $this->json_response([
                    'status' => true,
                    'message' => $msg,
                    'id' => $result['id'],
                    'selisih' => $result['selisih']
                ]);
            }
            $this->session->set_flashdata('success', $msg);
            redirect('stok');
        }

        if ($this->input->is_ajax_request()) {
            $this->json_response(['status' => false, 'message' => $result['message']], 422);
        }
        $this->session->set_flashdata('error', $result['message']);
        redirect('stok/opname');
    }

    /**
     * Bukti Serah Terima / Surat Jalan / GRN (Single, Grouped by no_dokumen, or Manual Multi-ID)
     */
    public function bukti($id = null) {
        $items = [];
        $isManualCombined = false;

        $idsParam = trim((string)$this->input->get('ids'));
        $docParam = trim((string)$this->input->get('doc'));

        if ($idsParam !== '') {
            $idList = explode(',', $idsParam);
            $items = $this->Stok_model->get_transactions_by_ids($idList);
            $isManualCombined = (count($items) > 1);
        } elseif ($docParam !== '') {
            $items = $this->Stok_model->get_transactions_by_doc($docParam);
        } elseif ($id !== null) {
            $single = $this->Stok_model->get_transaction_detail((int)$id);
            if ($single) {
                if (!empty($single['no_dokumen'])) {
                    $items = $this->Stok_model->get_transactions_by_doc($single['no_dokumen']);
                } else {
                    $items = [$single];
                }
            }
        }

        if (empty($items)) {
            show_404();
        }

        // If user clicked print on a 'retur' row in Riwayat Mutasi, render official Surat Retur Supplier
        if (!$isManualCombined && strtolower((string)($items[0]['tipe'] ?? '')) === 'retur' && !empty($items[0]['no_dokumen'])) {
            redirect('stok/surat_retur?doc=' . urlencode($items[0]['no_dokumen']), 'location', 302);
            return;
        }

        $primary = $items[0];
        $uniqueDocs = array_values(array_unique(array_filter(array_column($items, 'no_dokumen'))));
        if (count($uniqueDocs) === 1 && !$isManualCombined) {
            $refNumber = $uniqueDocs[0];
        } elseif (count($uniqueDocs) === 1 && $isManualCombined && count($items) === count($this->Stok_model->get_transactions_by_doc($uniqueDocs[0]))) {
            $refNumber = $uniqueDocs[0];
        } elseif ($isManualCombined || count($items) > 1) {
            $refYear = !empty($primary['tanggal']) ? date('Y', strtotime($primary['tanggal'])) : date('Y');
            $refMonth = !empty($primary['tanggal']) ? date('m', strtotime($primary['tanggal'])) : date('m');
            $refNumber = 'GAB/' . $refYear . '/' . $refMonth . '/' . str_pad((int)$primary['id'], 4, '0', STR_PAD_LEFT);
        } else {
            $refYear = !empty($primary['tanggal']) ? date('Y', strtotime($primary['tanggal'])) : date('Y');
            $refMonth = !empty($primary['tanggal']) ? date('m', strtotime($primary['tanggal'])) : date('m');
            $refNumber = !empty($primary['no_dokumen'])
                ? $primary['no_dokumen']
                : ('BUKTI/' . $refYear . '/' . $refMonth . '/' . str_pad((int)$primary['id'], 4, '0', STR_PAD_LEFT));
        }

        $data = [
            'page_title' => 'Bukti Mutasi ' . $refNumber,
            'tx' => $primary,
            'items' => $items,
            'ref_number' => $refNumber,
            'is_manual_combined' => $isManualCombined,
            'company' => get_company_profile(),
            'printed_at' => format_date_by_preference(date('Y-m-d H:i:s'), null, true)
        ];

        $this->load->view('stok/bukti', $data);
    }

    /**
     * Redirect legacy /stok/retur to standalone Quality Check (QC) & Retur Supplier module
     */
    public function retur() {
        redirect('qc?tab=retur', 'location', 302);
    }

    /**
     * Update status retur supplier (diproses -> dikembalikan -> selesai)
     */
    public function retur_status() {
        $noRetur = trim((string)$this->input->post('no_retur', TRUE));
        $status = trim((string)$this->input->post('status', TRUE));

        if ($noRetur === '' || !in_array($status, ['diproses', 'dikembalikan', 'selesai'], true)) {
            $this->session->set_flashdata('error', 'Status retur tidak valid.');
            redirect('stok/retur');
        }

        $this->Retur_model->update_status_by_doc($noRetur, $status);
        $this->session->set_flashdata('success', 'Status dokumen retur ' . $noRetur . ' diperbarui menjadi ' . strtoupper($status) . '.');
        redirect('stok/retur');
    }

    /**
     * Cetak Surat Retur Barang Cacat ke Supplier (RTR/YYYY/MM/XXXX)
     */
    public function surat_retur($id = null) {
        $items = [];
        $docParam = trim((string)$this->input->get('doc'));

        if ($docParam !== '') {
            $items = $this->Retur_model->get_by_no_retur($docParam);
        } elseif ($id !== null) {
            $single = $this->Retur_model->get_detail((int)$id);
            if ($single && !empty($single['no_retur'])) {
                $items = $this->Retur_model->get_by_no_retur($single['no_retur']);
            }
        }

        if (empty($items)) {
            show_404();
        }

        $primary = $items[0];
        $data = [
            'page_title' => 'Surat Retur Barang Cacat ' . $primary['no_retur'],
            'retur' => $primary,
            'items' => $items,
            'company' => get_company_profile(),
            'printed_at' => format_date_by_preference(date('Y-m-d H:i:s'), null, true)
        ];

        $this->load->view('stok/surat_retur', $data);
    }
}
