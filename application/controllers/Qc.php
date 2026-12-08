<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Qc extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model(['Qc_model', 'Retur_model', 'Produk_model', 'Batch_model', 'Pemasok_model']);
    }

    /**
     * Halaman Terpadu Quality Check (QC) & Retur Barang Cacat ke Supplier
     */
    public function index() {
        $activeTab = $this->input->get('tab', TRUE) ?: 'inspeksi';
        if (!in_array($activeTab, ['inspeksi', 'retur', 'riwayat'], true)) {
            $activeTab = 'inspeksi';
        }

        $statusFilter = $this->input->get('status', TRUE);
        $pemasokFilter = $this->input->get('pemasok_id', TRUE);
        $hasilFilter = $this->input->get('hasil', TRUE);

        // Existing products with stock > 0 available for QC inspection
        $this->db->select('produk.*, pemasok.nama_pemasok, pemasok.kontak as kontak_pemasok');
        $this->db->from('produk');
        $this->db->join('pemasok', 'pemasok.id = produk.pemasok_id', 'left');
        $this->db->where('produk.stok >', 0);
        $this->db->order_by('produk.nama_produk', 'ASC');
        $products = $this->db->get()->result_array();

        $qcHistory = $this->Qc_model->get_all_with_relations(['hasil' => $hasilFilter]);
        $returns = $this->Retur_model->get_all_with_relations([
            'status' => $statusFilter,
            'pemasok_id' => $pemasokFilter
        ]);

        $docCounts = [];
        foreach ($returns as $r) {
            $doc = $r['no_retur'];
            $docCounts[$doc] = ($docCounts[$doc] ?? 0) + 1;
        }
        foreach ($returns as &$r) {
            $r['doc_item_count'] = $docCounts[$r['no_retur']] ?? 1;
        }
        unset($r);

        $totalLolos = $this->Qc_model->count(['hasil' => 'lolos']);
        $totalCacat = $this->Qc_model->count() - $totalLolos;
        $totalReturAktif = $this->db->where_in('status', ['diproses', 'dikembalikan'])->count_all_results('retur_supplier');

        $data = [
            'page_title' => 'Quality Check (QC) & Retur Supplier',
            'active_menu' => 'qc',
            'active_tab' => $activeTab,
            'products' => $products,
            'suppliers' => $this->Pemasok_model->get_all([], 'nama_pemasok ASC'),
            'qc_history' => $qcHistory,
            'returns' => $returns,
            'filter_status' => $statusFilter,
            'filter_pemasok' => $pemasokFilter,
            'filter_hasil' => $hasilFilter,
            'last_retur_docs' => $this->session->flashdata('last_retur_docs') ?: [],
            'stats' => [
                'total_qc' => $this->Qc_model->count(),
                'total_lolos' => $totalLolos,
                'total_cacat' => $totalCacat,
                'retur_aktif' => $totalReturAktif
            ]
        ];
        $this->render('qc/index', $data);
    }

    /**
     * Simpan hasil Inspeksi Quality Check (QC) multi-item
     */
    public function store() {
        $rawProduk = $this->input->post('produk_id');
        $rawBatch = $this->input->post('batch_id');
        $rawDiperiksa = $this->input->post('jumlah_diperiksa');
        $rawCacat = $this->input->post('jumlah_cacat');
        $rawTindakan = $this->input->post('tindakan_cacat');
        $rawPemasok = $this->input->post('pemasok_id');
        $rawAlasan = $this->input->post('alasan_cacat', TRUE);

        $items = [];
        if (is_array($rawProduk)) {
            $count = count($rawProduk);
            for ($i = 0; $i < $count; $i++) {
                $pid = (int)($rawProduk[$i] ?? 0);
                $qtyCheck = (int)($rawDiperiksa[$i] ?? 0);
                if ($pid > 0 || $qtyCheck > 0) {
                    $items[] = [
                        'produk_id' => $pid,
                        'batch_id' => !empty($rawBatch[$i]) ? (int)$rawBatch[$i] : null,
                        'jumlah_diperiksa' => $qtyCheck,
                        'jumlah_cacat' => (int)($rawCacat[$i] ?? 0),
                        'tindakan_cacat' => $rawTindakan[$i] ?? 'retur',
                        'pemasok_id' => !empty($rawPemasok[$i]) ? (int)$rawPemasok[$i] : null,
                        'alasan_cacat' => $rawAlasan[$i] ?? ''
                    ];
                }
            }
        }

        if (empty($items)) {
            $msg = 'Silakan pilih minimal 1 barang dan jumlah unit yang akan di-QC.';
            if ($this->input->is_ajax_request()) {
                $this->json_response(['status' => false, 'message' => $msg], 422);
            }
            $this->session->set_flashdata('error', $msg);
            redirect('qc');
        }

        $result = $this->Qc_model->record_qc_multi($items, [
            'user_id' => $this->current_user['id'],
            'catatan' => $this->input->post('catatan', TRUE)
        ]);

        if ($result['status']) {
            $parts = ['Inspeksi ' . $result['no_qc'] . ' selesai (' . number_format($result['total_diperiksa']) . ' unit diperiksa, ' . number_format($result['total_baik']) . ' baik)'];
            if ($result['total_cacat'] > 0) {
                $parts[] = number_format($result['total_cacat']) . ' unit cacat dikeluarkan dari stok layak';
            }
            if (!empty($result['retur_docs'])) {
                $parts[] = 'Surat Retur dibuat: ' . implode(', ', $result['retur_docs']);
                $this->session->set_flashdata('last_retur_docs', $result['retur_docs']);
            }
            $msg = implode(' | ', $parts) . '.';

            if ($this->input->is_ajax_request()) {
                $this->json_response([
                    'status' => true,
                    'message' => $msg,
                    'no_qc' => $result['no_qc'],
                    'retur_docs' => $result['retur_docs'],
                    'total_cacat' => $result['total_cacat']
                ]);
            }

            $this->session->set_flashdata('success', $msg);
            redirect(!empty($result['retur_docs']) ? 'qc?tab=retur' : 'qc?tab=riwayat');
        }

        if ($this->input->is_ajax_request()) {
            $this->json_response(['status' => false, 'message' => $result['message']], 422);
        }
        $this->session->set_flashdata('error', $result['message']);
        redirect('qc');
    }

    /**
     * Update status retur supplier (diproses -> dikembalikan -> selesai)
     */
    public function retur_status() {
        $noRetur = trim((string)$this->input->post('no_retur', TRUE));
        $status = trim((string)$this->input->post('status', TRUE));

        if ($noRetur === '' || !in_array($status, ['diproses', 'dikembalikan', 'selesai'], true)) {
            $this->session->set_flashdata('error', 'Status retur tidak valid.');
            redirect('qc?tab=retur');
        }

        $this->Retur_model->update_status_by_doc($noRetur, $status);
        $this->session->set_flashdata('success', 'Status dokumen retur ' . $noRetur . ' diperbarui menjadi ' . strtoupper($status) . '.');
        redirect('qc?tab=retur');
    }

    /**
     * Cetak Surat Retur Barang Cacat ke Supplier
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
