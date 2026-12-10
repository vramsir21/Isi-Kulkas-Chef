<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Mutasi extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->require_login();
        $this->load->model(array('M_Mutasi', 'M_Bahan'));
    }

    public function index()
    {
        $user_id = $this->get_current_user_id();
        $data = array(
            'title' => 'Riwayat Mutasi Stok',
            'records' => $this->M_Mutasi->get_all_by_user($user_id),
        );
        $this->render_page('mutasi/index', $data);
    }

    public function tambah()
    {
        $user_id = $this->get_current_user_id();
        $selected_hash = $this->input->get('bahan', true);
        $selected_bahan_id = $selected_hash ? decode_id($selected_hash) : false;

        $data = array(
            'title' => 'Catat Mutasi Stok',
            'bahan_list' => $this->M_Bahan->get_all_by_user($user_id),
            'selected_bahan_id' => $selected_bahan_id !== false ? $selected_bahan_id : 0,
            'form_action' => base_url('mutasi/simpan'),
        );
        $this->render_page('mutasi/form', $data);
    }

    public function simpan()
    {
        $this->require_post();

        $this->form_validation->set_rules('bahan_id', 'Bahan Makanan', 'trim|required|integer|greater_than[0]');
        $this->form_validation->set_rules('jenis', 'Jenis Mutasi', 'trim|required|in_list[masuk,keluar,pakai]');
        $this->form_validation->set_rules('jumlah', 'Jumlah', 'trim|required|numeric|greater_than[0]');
        $this->form_validation->set_rules('catatan', 'Catatan', 'trim|max_length[500]');

        if ($this->form_validation->run() === false)
        {
            $this->session->set_flashdata('flash_error', trim(strip_tags(validation_errors())));
            redirect('mutasi/tambah');
            return;
        }

        $user_id = $this->get_current_user_id();
        $bahan_id = (int)$this->input->post('bahan_id', true);
        $jenis = trim((string)$this->input->post('jenis', true));
        $jumlah = (float)$this->input->post('jumlah', true);
        $catatan = trim((string)$this->input->post('catatan', true));

        $result = $this->M_Mutasi->create_mutasi($user_id, $bahan_id, $jenis, $jumlah, $catatan);
        if ($result['status'] === true)
        {
            $this->session->set_flashdata('flash_success', $result['message']);
            redirect('mutasi');
            return;
        }

        $this->session->set_flashdata('flash_error', $result['message']);
        redirect('mutasi/tambah?bahan=' . encode_id($bahan_id));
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

        $result = $this->M_Mutasi->soft_delete_with_revert($id, $this->get_current_user_id());
        if ($result['status'] === true)
        {
            $this->session->set_flashdata('flash_success', $result['message']);
        }
        else
        {
            $this->session->set_flashdata('flash_error', $result['message']);
        }

        redirect('mutasi');
    }
}
