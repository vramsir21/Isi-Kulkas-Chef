<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kategori extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->require_login();
        $this->load->model('M_Kategori');
    }

    public function index()
    {
        $user_id = $this->get_current_user_id();
        $data = array(
            'title' => 'Kategori Bahan',
            'records' => $this->M_Kategori->get_all_by_user($user_id),
        );
        $this->render_page('kategori/index', $data);
    }

    public function tambah()
    {
        $data = array(
            'title' => 'Tambah Kategori Bahan',
            'mode' => 'add',
            'record' => null,
            'form_action' => base_url('kategori/simpan'),
        );
        $this->render_page('kategori/form', $data);
    }

    public function simpan()
    {
        $this->require_post();

        $this->form_validation->set_rules('nama', 'Nama Kategori', 'trim|required|max_length[100]');
        $this->form_validation->set_rules('deskripsi', 'Deskripsi', 'trim|max_length[255]');
        $this->form_validation->set_rules('warna', 'Warna Label', 'trim|required|max_length[20]');

        if ($this->form_validation->run() === false)
        {
            $this->session->set_flashdata('flash_error', trim(strip_tags(validation_errors())));
            redirect('kategori/tambah');
            return;
        }

        $warna = (string)$this->input->post('warna', true);
        if (!preg_match('/^#[0-9a-fA-F]{6}$/', $warna))
        {
            $warna = '#15803d';
        }

        $payload = array(
            'nama' => trim((string)$this->input->post('nama', true)),
            'deskripsi' => trim((string)$this->input->post('deskripsi', true)),
            'warna' => $warna,
        );

        $this->M_Kategori->insert($this->get_current_user_id(), $payload);
        $this->session->set_flashdata('flash_success', 'Kategori bahan berhasil ditambahkan.');
        redirect('kategori');
    }

    public function edit($hash_id = null)
    {
        $id = decode_id($hash_id);
        if ($id === false)
        {
            show_404();
            return;
        }

        $record = $this->M_Kategori->get_by_id_and_user($id, $this->get_current_user_id());
        if ($record === null)
        {
            show_error('Kategori tidak ditemukan atau Anda tidak berhak mengaksesnya.', 403, 'Akses Ditolak');
            return;
        }

        $data = array(
            'title' => 'Edit Kategori Bahan',
            'mode' => 'edit',
            'record' => $record,
            'form_action' => base_url('kategori/update/' . encode_id($record->id)),
        );
        $this->render_page('kategori/form', $data);
    }

    public function update($hash_id = null)
    {
        $this->require_post();
        $id = decode_id($hash_id);
        if ($id === false)
        {
            show_404();
            return;
        }

        $user_id = $this->get_current_user_id();
        $record = $this->M_Kategori->get_by_id_and_user($id, $user_id);
        if ($record === null)
        {
            show_error('Kategori tidak ditemukan atau Anda tidak berhak mengaksesnya.', 403, 'Akses Ditolak');
            return;
        }

        $this->form_validation->set_rules('nama', 'Nama Kategori', 'trim|required|max_length[100]');
        $this->form_validation->set_rules('deskripsi', 'Deskripsi', 'trim|max_length[255]');
        $this->form_validation->set_rules('warna', 'Warna Label', 'trim|required|max_length[20]');

        if ($this->form_validation->run() === false)
        {
            $this->session->set_flashdata('flash_error', trim(strip_tags(validation_errors())));
            redirect('kategori/edit/' . encode_id($id));
            return;
        }

        $warna = (string)$this->input->post('warna', true);
        if (!preg_match('/^#[0-9a-fA-F]{6}$/', $warna))
        {
            $warna = '#15803d';
        }

        $payload = array(
            'nama' => trim((string)$this->input->post('nama', true)),
            'deskripsi' => trim((string)$this->input->post('deskripsi', true)),
            'warna' => $warna,
        );

        $this->M_Kategori->update($id, $user_id, $payload);
        $this->session->set_flashdata('flash_success', 'Kategori bahan berhasil diperbarui.');
        redirect('kategori');
    }

    public function hapus($hash_id = null)
    {
        $this->require_post();
        $id = decode_id($hash_id);
        if ($id === false)
        {
            show_404();
            return;
        }

        $user_id = $this->get_current_user_id();
        $record = $this->M_Kategori->get_by_id_and_user($id, $user_id);
        if ($record === null)
        {
            show_error('Kategori tidak ditemukan atau Anda tidak berhak menghapusnya.', 403, 'Akses Ditolak');
            return;
        }

        if ($this->M_Kategori->count_active_bahan($id, $user_id) > 0)
        {
            $this->session->set_flashdata('flash_error', 'Kategori masih digunakan oleh bahan kulkas aktif. Pindahkan atau hapus bahan terlebih dahulu.');
            redirect('kategori');
            return;
        }

        $this->M_Kategori->soft_delete($id, $user_id);
        $this->session->set_flashdata('flash_success', 'Kategori bahan berhasil dihapus.');
        redirect('kategori');
    }
}
