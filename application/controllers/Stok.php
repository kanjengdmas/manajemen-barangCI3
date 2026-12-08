<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Stok extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model(['Stok_model', 'Produk_model', 'Batch_model']);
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

        $data = [
            'page_title' => 'Pencatatan Stok Masuk',
            'active_menu' => 'stok_masuk',
            'products' => $this->Produk_model->get_all([], 'nama_produk ASC'),
            'prefill_produk_id' => $prefillProdukId,
            'prefill_batch_id' => $prefillBatchId,
            'user_prefs' => $this->preference->get_user_preferences($this->current_user['id'])
        ];
        $this->render('stok/masuk', $data);
    }

    /**
     * Parse single-item or multi-item POST inputs into normalized item list
     */
    protected function parse_mutation_items() {
        $rawProduk = $this->input->post('produk_id');
        $rawBatch = $this->input->post('batch_id');
        $rawJumlah = $this->input->post('jumlah');

        $items = [];
        if (is_array($rawProduk)) {
            $count = count($rawProduk);
            for ($i = 0; $i < $count; $i++) {
                $pid = (int)($rawProduk[$i] ?? 0);
                $bid = !empty($rawBatch[$i]) ? (int)$rawBatch[$i] : null;
                $qty = (int)($rawJumlah[$i] ?? 0);
                if ($pid > 0 || $qty > 0) {
                    $items[] = [
                        'produk_id' => $pid,
                        'batch_id' => $bid,
                        'jumlah' => $qty
                    ];
                }
            }
        } else {
            $pid = (int)$rawProduk;
            $bid = !empty($rawBatch) ? (int)$rawBatch : null;
            $qty = (int)$rawJumlah;
            if ($pid > 0 || $qty > 0) {
                $items[] = [
                    'produk_id' => $pid,
                    'batch_id' => $bid,
                    'jumlah' => $qty
                ];
            }
        }

        return $items;
    }

    public function masuk_store() {
        $items = $this->parse_mutation_items();
        if (empty($items)) {
            $msg = 'Silakan pilih minimal 1 produk beserta jumlah masuk yang valid.';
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
            $msg = 'Stok masuk berhasil dicatat (' . $result['count'] . ' item, total +' . number_format($result['total_qty']) . ' unit · No: ' . $result['no_dokumen'] . ').';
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
            'scan_mode' => $this->input->post('scan_mode') ?: 'manual'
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
}
