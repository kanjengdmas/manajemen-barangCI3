<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pengguna extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->require_admin('Akses ditolak. Manajemen Pengguna & Hak Akses hanya tersedia untuk Administrator.');
        $this->load->model(['User_model', 'Stok_model']);
    }

    public function index() {
        $users = $this->User_model->get_all([], 'FIELD(role, "admin", "petugas"), id ASC');
        $adminCount = 0;
        $petugasCount = 0;

        foreach ($users as &$u) {
            unset($u['password']);
            $u['total_transaksi'] = $this->Stok_model->count(['user_id' => $u['id']]);
            if (strtolower($u['role']) === 'admin') {
                $adminCount++;
            } else {
                $petugasCount++;
            }
        }
        unset($u);

        $data = [
            'page_title' => 'Manajemen Pengguna & Hak Akses (RBAC)',
            'active_menu' => 'pengguna',
            'users' => $users,
            'stats' => [
                'total' => count($users),
                'admin' => $adminCount,
                'petugas' => $petugasCount
            ]
        ];
        $this->render('pengguna/index', $data);
    }

    public function store() {
        $this->form_validation->set_rules('name', 'Nama Lengkap', 'trim|required|max_length[150]');
        $this->form_validation->set_rules('email', 'Email', 'trim|required|valid_email|max_length[150]|is_unique[users.email]');
        $this->form_validation->set_rules('role', 'Peran (Role)', 'trim|required|in_list[admin,petugas]');
        $this->form_validation->set_rules('password', 'Kata Sandi', 'required|min_length[6]');

        if ($this->form_validation->run() === FALSE) {
            $this->session->set_flashdata('error', validation_errors(' ', ' '));
            redirect('pengguna');
        }

        $this->User_model->insert([
            'name' => $this->input->post('name', TRUE),
            'email' => strtolower(trim($this->input->post('email', TRUE))),
            'role' => $this->input->post('role', TRUE),
            'password' => password_hash($this->input->post('password'), PASSWORD_BCRYPT),
            'avatar' => null,
            'total_login' => 0,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ]);

        $this->session->set_flashdata('success', 'Akun pengguna baru berhasil ditambahkan.');
        redirect('pengguna');
    }

    public function update($id) {
        $target = $this->User_model->get_by_id($id);
        if (!$target) {
            show_404();
        }

        $email = strtolower(trim((string)$this->input->post('email', TRUE)));
        $role = strtolower(trim((string)$this->input->post('role', TRUE)));
        $newPassword = (string)$this->input->post('password');

        $this->form_validation->set_rules('name', 'Nama Lengkap', 'trim|required|max_length[150]');
        $this->form_validation->set_rules('role', 'Peran (Role)', 'trim|required|in_list[admin,petugas]');
        if ($email !== strtolower($target['email'])) {
            $this->form_validation->set_rules('email', 'Email', 'trim|required|valid_email|max_length[150]|is_unique[users.email]');
        } else {
            $this->form_validation->set_rules('email', 'Email', 'trim|required|valid_email|max_length[150]');
        }

        if ($newPassword !== '') {
            $this->form_validation->set_rules('password', 'Kata Sandi Baru', 'min_length[6]');
        }

        if ($this->form_validation->run() === FALSE) {
            $this->session->set_flashdata('error', validation_errors(' ', ' '));
            redirect('pengguna');
        }

        // Guard: prevent self-demotion from admin to petugas
        if ((int)$target['id'] === (int)$this->current_user['id'] && $role !== 'admin') {
            $this->session->set_flashdata('error', 'Anda tidak dapat menurunkan peran akun Anda sendiri dari Administrator.');
            redirect('pengguna');
        }

        // Guard: ensure at least 1 admin always remains
        if (strtolower($target['role']) === 'admin' && $role !== 'admin') {
            $remainingAdmins = $this->User_model->count(['role' => 'admin']);
            if ($remainingAdmins <= 1) {
                $this->session->set_flashdata('error', 'Minimal harus ada satu akun Administrator aktif di dalam sistem.');
                redirect('pengguna');
            }
        }

        $updateData = [
            'name' => $this->input->post('name', TRUE),
            'email' => $email,
            'role' => $role,
            'updated_at' => date('Y-m-d H:i:s')
        ];

        if ($newPassword !== '') {
            $updateData['password'] = password_hash($newPassword, PASSWORD_BCRYPT);
        }

        $this->User_model->update($id, $updateData);

        if ((int)$target['id'] === (int)$this->current_user['id']) {
            $this->session->set_userdata([
                'user_name' => $updateData['name'],
                'user_email' => $updateData['email'],
                'user_role' => $updateData['role']
            ]);
        }

        $this->session->set_flashdata('success', 'Data pengguna berhasil diperbarui.');
        redirect('pengguna');
    }

    public function delete($id) {
        $target = $this->User_model->get_by_id($id);
        if (!$target) {
            $this->session->set_flashdata('error', 'Akun pengguna tidak ditemukan.');
            redirect('pengguna');
        }

        // Guard: prevent deleting self
        if ((int)$target['id'] === (int)$this->current_user['id']) {
            $this->session->set_flashdata('error', 'Anda tidak dapat menghapus akun yang sedang aktif digunakan.');
            redirect('pengguna');
        }

        // Guard: ensure at least 1 admin remains
        if (strtolower($target['role']) === 'admin') {
            $remainingAdmins = $this->User_model->count(['role' => 'admin']);
            if ($remainingAdmins <= 1) {
                $this->session->set_flashdata('error', 'Akun Administrator terakhir tidak dapat dihapus.');
                redirect('pengguna');
            }
        }

        if (!empty($target['avatar']) && file_exists(FCPATH . 'uploads/avatar/' . $target['avatar'])) {
            @unlink(FCPATH . 'uploads/avatar/' . $target['avatar']);
        }

        $this->User_model->delete($id);
        $this->session->set_flashdata('success', 'Akun pengguna berhasil dihapus.');
        redirect('pengguna');
    }
}
