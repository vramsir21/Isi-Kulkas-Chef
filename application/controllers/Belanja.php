<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Belanja extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->require_login();
        $this->load->model(array('M_Belanja', 'M_Bahan'));
    }

    public function index()
    {
        $user_id = $this->get_current_user_id();
        $records = $this->M_Belanja->get_all_by_user($user_id);

        $belum_count = 0;
        $dibeli_count = 0;
        foreach ($records as $row)
        {
            if ($row->status === 'belum')
            {
                $belum_count++;
            }
            else
            {
                $dibeli_count++;
            }
        }

        $data = array(
            'title' => 'Daftar Belanja',
            'records' => $records,
            'belum_count' => $belum_count,
            'dibeli_count' => $dibeli_count,
        );
        $this->render_page('belanja/index', $data);
    }

    public function tambah()
    {
        $user_id = $this->get_current_user_id();
        $data = array(
            'title' => 'Tambah Item Belanja',
            'mode' => 'add',
            'record' => null,
            'bahan_list' => $this->M_Bahan->get_all_by_user($user_id),
            'form_action' => base_url('belanja/simpan'),
        );
        $this->render_page('belanja/form', $data);
    }

    public function simpan()
    {
        $this->require_post();

        $this->form_validation->set_rules('nama_item', 'Nama Item', 'trim|required|max_length[150]');
        $this->form_validation->set_rules('jumlah_beli', 'Jumlah Beli', 'trim|required|numeric|greater_than[0]');
        $this->form_validation->set_rules('satuan', 'Satuan', 'trim|required|max_length[30]');
        $this->form_validation->set_rules('prioritas', 'Prioritas', 'trim|required|in_list[tinggi,sedang,rendah]');
        $this->form_validation->set_rules('catatan', 'Catatan', 'trim|max_length[500]');

        if ($this->form_validation->run() === false)
        {
            $this->session->set_flashdata('flash_error', trim(strip_tags(validation_errors())));
            redirect('belanja/tambah');
            return;
        }

        $user_id = $this->get_current_user_id();
        $bahan_id = (int)$this->input->post('bahan_id', true);
        if ($bahan_id > 0)
        {
            $bahan = $this->M_Bahan->get_by_id_and_user($bahan_id, $user_id);
            if ($bahan === null)
            {
                show_error('Bahan terkait tidak valid.', 403, 'Akses Ditolak');
                return;
            }
        }

        $payload = array(
            'bahan_id' => $bahan_id > 0 ? $bahan_id : null,
            'nama_item' => trim((string)$this->input->post('nama_item', true)),
            'jumlah_beli' => (float)$this->input->post('jumlah_beli', true),
            'satuan' => trim((string)$this->input->post('satuan', true)),
            'prioritas' => trim((string)$this->input->post('prioritas', true)),
            'catatan' => trim((string)$this->input->post('catatan', true)),
        );

        $this->M_Belanja->insert($user_id, $payload);
        $this->session->set_flashdata('flash_success', 'Item berhasil ditambahkan ke daftar belanja.');
        redirect('belanja');
    }

    public function edit($hash_id = null)
    {
        $id = decode_id($hash_id);
        if ($id === false)
        {
            show_404();
            return;
        }

        $user_id = $this->get_current_user_id();
        $record = $this->M_Belanja->get_by_id_and_user($id, $user_id);
        if ($record === null)
        {
            show_error('Item belanja tidak ditemukan atau Anda tidak berhak mengaksesnya.', 403, 'Akses Ditolak');
            return;
        }

        $data = array(
            'title' => 'Edit Item Belanja',
            'mode' => 'edit',
            'record' => $record,
            'bahan_list' => $this->M_Bahan->get_all_by_user($user_id),
            'form_action' => base_url('belanja/update/' . encode_id($record->id)),
        );
        $this->render_page('belanja/form', $data);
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
        $record = $this->M_Belanja->get_by_id_and_user($id, $user_id);
        if ($record === null)
        {
            show_error('Item belanja tidak ditemukan atau Anda tidak berhak mengaksesnya.', 403, 'Akses Ditolak');
            return;
        }

        $this->form_validation->set_rules('nama_item', 'Nama Item', 'trim|required|max_length[150]');
        $this->form_validation->set_rules('jumlah_beli', 'Jumlah Beli', 'trim|required|numeric|greater_than[0]');
        $this->form_validation->set_rules('satuan', 'Satuan', 'trim|required|max_length[30]');
        $this->form_validation->set_rules('prioritas', 'Prioritas', 'trim|required|in_list[tinggi,sedang,rendah]');
        $this->form_validation->set_rules('catatan', 'Catatan', 'trim|max_length[500]');

        if ($this->form_validation->run() === false)
        {
            $this->session->set_flashdata('flash_error', trim(strip_tags(validation_errors())));
            redirect('belanja/edit/' . encode_id($id));
            return;
        }

        $bahan_id = (int)$this->input->post('bahan_id', true);
        if ($bahan_id > 0)
        {
            $bahan = $this->M_Bahan->get_by_id_and_user($bahan_id, $user_id);
            if ($bahan === null)
            {
                show_error('Bahan terkait tidak valid.', 403, 'Akses Ditolak');
                return;
            }
        }

        $payload = array(
            'bahan_id' => $bahan_id > 0 ? $bahan_id : null,
            'nama_item' => trim((string)$this->input->post('nama_item', true)),
            'jumlah_beli' => (float)$this->input->post('jumlah_beli', true),
            'satuan' => trim((string)$this->input->post('satuan', true)),
            'prioritas' => trim((string)$this->input->post('prioritas', true)),
            'catatan' => trim((string)$this->input->post('catatan', true)),
        );

        $this->M_Belanja->update($id, $user_id, $payload);
        $this->session->set_flashdata('flash_success', 'Item daftar belanja berhasil diperbarui.');
        redirect('belanja');
    }

    public function status($hash_id = null)
    {
        $this->require_post();
        $id = decode_id($hash_id);
        if ($id === false)
        {
            show_404();
            return;
        }

        $restock = ((string)$this->input->post('restock', true) === '1');
        $result = $this->M_Belanja->toggle_status($id, $this->get_current_user_id(), $restock);

        if ($result['status'] === true)
        {
            $this->session->set_flashdata('flash_success', $result['message']);
        }
        else
        {
            $this->session->set_flashdata('flash_error', $result['message']);
        }

        redirect('belanja');
    }

    public function generate_otomatis()
    {
        $this->require_post();
        $added = $this->M_Belanja->generate_from_low_stock($this->get_current_user_id());

        if ($added === false)
        {
            $this->session->set_flashdata('flash_error', 'Gagal memproses daftar belanja otomatis.');
        }
        elseif ($added === 0)
        {
            $this->session->set_flashdata('flash_success', 'Semua bahan dengan stok menipis sudah ada di daftar belanja aktif.');
        }
        else
        {
            $this->session->set_flashdata('flash_success', $added . ' item stok menipis/habis ditambahkan ke daftar belanja.');
        }

        redirect('belanja');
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
        $record = $this->M_Belanja->get_by_id_and_user($id, $user_id);
        if ($record === null)
        {
            show_error('Item belanja tidak ditemukan atau Anda tidak berhak menghapusnya.', 403, 'Akses Ditolak');
            return;
        }

        $this->M_Belanja->soft_delete($id, $user_id);
        $this->session->set_flashdata('flash_success', 'Item belanja berhasil dihapus.');
        redirect('belanja');
    }
}
