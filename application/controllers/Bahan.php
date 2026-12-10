<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Bahan extends MY_Controller
{
    private $allowed_locations = array(
        'Chiller',
        'Freezer',
        'Laci Sayur',
        'Rak Pintu',
        'Pantry',
    );

    public function __construct()
    {
        parent::__construct();
        $this->require_login();
        $this->load->model(array('M_Bahan', 'M_Kategori', 'M_Mutasi'));
    }

    public function index()
    {
        $user_id = $this->get_current_user_id();
        $filters = array(
            'kategori_id' => $this->input->get('kategori', true) ? decode_id($this->input->get('kategori', true)) : 0,
            'lokasi_simpan' => trim((string)$this->input->get('lokasi', true)),
            'status' => trim((string)$this->input->get('status', true)),
        );

        $data = array(
            'title' => 'Bahan Makanan Kulkas',
            'records' => $this->M_Bahan->get_all_by_user($user_id, $filters),
            'kategori_list' => $this->M_Kategori->get_all_by_user($user_id),
            'lokasi_list' => $this->allowed_locations,
            'filters' => $filters,
            'selected_kategori_hash' => (string)$this->input->get('kategori', true),
        );
        $this->render_page('bahan/index', $data);
    }

    public function tambah()
    {
        $user_id = $this->get_current_user_id();
        $data = array(
            'title' => 'Tambah Bahan Makanan',
            'mode' => 'add',
            'record' => null,
            'kategori_list' => $this->M_Kategori->get_all_by_user($user_id),
            'lokasi_list' => $this->allowed_locations,
            'form_action' => base_url('bahan/simpan'),
        );
        $this->render_page('bahan/form', $data);
    }

    public function simpan()
    {
        $this->require_post();

        $this->form_validation->set_rules('nama', 'Nama Bahan', 'trim|required|max_length[150]');
        $this->form_validation->set_rules('kategori_id', 'Kategori', 'trim|required|integer|greater_than[0]');
        $this->form_validation->set_rules('stok', 'Stok Awal', 'trim|required|numeric|greater_than_equal_to[0]');
        $this->form_validation->set_rules('satuan', 'Satuan', 'trim|required|max_length[30]');
        $this->form_validation->set_rules('stok_minimum', 'Stok Minimum', 'trim|required|numeric|greater_than_equal_to[0]');
        $this->form_validation->set_rules('lokasi_simpan', 'Lokasi Simpan', 'trim|required');
        $this->form_validation->set_rules('tanggal_kedaluwarsa', 'Tanggal Kedaluwarsa', 'trim');
        $this->form_validation->set_rules('catatan', 'Catatan', 'trim|max_length[500]');

        if ($this->form_validation->run() === false)
        {
            $this->session->set_flashdata('flash_error', trim(strip_tags(validation_errors())));
            redirect('bahan/tambah');
            return;
        }

        $user_id = $this->get_current_user_id();
        $kategori_id = (int)$this->input->post('kategori_id', true);
        $kategori = $this->M_Kategori->get_by_id_and_user($kategori_id, $user_id);
        if ($kategori === null)
        {
            show_error('Kategori tidak valid atau bukan milik Anda.', 403, 'Akses Ditolak');
            return;
        }

        $lokasi = trim((string)$this->input->post('lokasi_simpan', true));
        if (!in_array($lokasi, $this->allowed_locations, true))
        {
            $lokasi = 'Chiller';
        }

        $tgl_exp = trim((string)$this->input->post('tanggal_kedaluwarsa', true));
        if ($tgl_exp !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $tgl_exp))
        {
            $this->session->set_flashdata('flash_error', 'Format tanggal kedaluwarsa harus YYYY-MM-DD.');
            redirect('bahan/tambah');
            return;
        }

        $upload_result = $this->handle_foto_upload();
        if ($upload_result['status'] === false)
        {
            $this->session->set_flashdata('flash_error', $upload_result['message']);
            redirect('bahan/tambah');
            return;
        }

        $payload = array(
            'kategori_id' => $kategori_id,
            'nama' => trim((string)$this->input->post('nama', true)),
            'stok' => (float)$this->input->post('stok', true),
            'satuan' => trim((string)$this->input->post('satuan', true)),
            'stok_minimum' => (float)$this->input->post('stok_minimum', true),
            'tanggal_kedaluwarsa' => $tgl_exp !== '' ? $tgl_exp : null,
            'lokasi_simpan' => $lokasi,
            'foto_path' => $upload_result['filename'],
            'catatan' => trim((string)$this->input->post('catatan', true)),
        );

        $bahan_id = $this->M_Bahan->create_with_initial_stock($user_id, $payload);
        if ($bahan_id === false)
        {
            if (!empty($upload_result['filename']))
            {
                @unlink(FCPATH . 'uploads/bahan/' . $upload_result['filename']);
            }
            $this->session->set_flashdata('flash_error', 'Gagal menyimpan bahan makanan.');
            redirect('bahan/tambah');
            return;
        }

        $this->session->set_flashdata('flash_success', 'Bahan makanan berhasil ditambahkan ke kulkas.');
        redirect('bahan');
    }

    public function detail($hash_id = null)
    {
        $id = decode_id($hash_id);
        if ($id === false)
        {
            show_404();
            return;
        }

        $user_id = $this->get_current_user_id();
        $record = $this->M_Bahan->get_by_id_and_user($id, $user_id);
        if ($record === null)
        {
            show_error('Bahan tidak ditemukan atau Anda tidak berhak mengaksesnya.', 403, 'Akses Ditolak');
            return;
        }

        $data = array(
            'title' => 'Detail Bahan: ' . format_title_text($record->nama),
            'record' => $record,
            'mutasi_list' => $this->M_Mutasi->get_all_by_user($user_id, $record->id),
        );
        $this->render_page('bahan/detail', $data);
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
        $record = $this->M_Bahan->get_by_id_and_user($id, $user_id);
        if ($record === null)
        {
            show_error('Bahan tidak ditemukan atau Anda tidak berhak mengaksesnya.', 403, 'Akses Ditolak');
            return;
        }

        $data = array(
            'title' => 'Edit Bahan Makanan',
            'mode' => 'edit',
            'record' => $record,
            'kategori_list' => $this->M_Kategori->get_all_by_user($user_id),
            'lokasi_list' => $this->allowed_locations,
            'form_action' => base_url('bahan/update/' . encode_id($record->id)),
        );
        $this->render_page('bahan/form', $data);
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
        $record = $this->M_Bahan->get_by_id_and_user($id, $user_id);
        if ($record === null)
        {
            show_error('Bahan tidak ditemukan atau Anda tidak berhak mengaksesnya.', 403, 'Akses Ditolak');
            return;
        }

        $this->form_validation->set_rules('nama', 'Nama Bahan', 'trim|required|max_length[150]');
        $this->form_validation->set_rules('kategori_id', 'Kategori', 'trim|required|integer|greater_than[0]');
        $this->form_validation->set_rules('satuan', 'Satuan', 'trim|required|max_length[30]');
        $this->form_validation->set_rules('stok_minimum', 'Stok Minimum', 'trim|required|numeric|greater_than_equal_to[0]');
        $this->form_validation->set_rules('lokasi_simpan', 'Lokasi Simpan', 'trim|required');
        $this->form_validation->set_rules('tanggal_kedaluwarsa', 'Tanggal Kedaluwarsa', 'trim');
        $this->form_validation->set_rules('catatan', 'Catatan', 'trim|max_length[500]');

        if ($this->form_validation->run() === false)
        {
            $this->session->set_flashdata('flash_error', trim(strip_tags(validation_errors())));
            redirect('bahan/edit/' . encode_id($id));
            return;
        }

        $kategori_id = (int)$this->input->post('kategori_id', true);
        $kategori = $this->M_Kategori->get_by_id_and_user($kategori_id, $user_id);
        if ($kategori === null)
        {
            show_error('Kategori tidak valid atau bukan milik Anda.', 403, 'Akses Ditolak');
            return;
        }

        $lokasi = trim((string)$this->input->post('lokasi_simpan', true));
        if (!in_array($lokasi, $this->allowed_locations, true))
        {
            $lokasi = 'Chiller';
        }

        $tgl_exp = trim((string)$this->input->post('tanggal_kedaluwarsa', true));
        if ($tgl_exp !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $tgl_exp))
        {
            $this->session->set_flashdata('flash_error', 'Format tanggal kedaluwarsa harus YYYY-MM-DD.');
            redirect('bahan/edit/' . encode_id($id));
            return;
        }

        $upload_result = $this->handle_foto_upload();
        if ($upload_result['status'] === false)
        {
            $this->session->set_flashdata('flash_error', $upload_result['message']);
            redirect('bahan/edit/' . encode_id($id));
            return;
        }

        $payload = array(
            'kategori_id' => $kategori_id,
            'nama' => trim((string)$this->input->post('nama', true)),
            'satuan' => trim((string)$this->input->post('satuan', true)),
            'stok_minimum' => (float)$this->input->post('stok_minimum', true),
            'tanggal_kedaluwarsa' => $tgl_exp !== '' ? $tgl_exp : null,
            'lokasi_simpan' => $lokasi,
            'catatan' => trim((string)$this->input->post('catatan', true)),
        );

        if (!empty($upload_result['filename']))
        {
            $payload['foto_path'] = $upload_result['filename'];
        }

        $updated = $this->M_Bahan->update($id, $user_id, $payload);
        if ($updated && !empty($upload_result['filename']) && !empty($record->foto_path))
        {
            $old_path = FCPATH . 'uploads/bahan/' . $record->foto_path;
            if (is_file($old_path))
            {
                @unlink($old_path);
            }
        }

        $this->session->set_flashdata('flash_success', 'Data bahan makanan berhasil diperbarui.');
        redirect('bahan');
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
        $record = $this->M_Bahan->get_by_id_and_user($id, $user_id);
        if ($record === null)
        {
            show_error('Bahan tidak ditemukan atau Anda tidak berhak menghapusnya.', 403, 'Akses Ditolak');
            return;
        }

        $this->M_Bahan->soft_delete($id, $user_id);
        $this->session->set_flashdata('flash_success', 'Bahan makanan berhasil dihapus.');
        redirect('bahan');
    }

    private function handle_foto_upload()
    {
        $upload_dir = FCPATH . 'uploads/bahan/';
        if (!is_dir($upload_dir))
        {
            mkdir($upload_dir, 0755, true);
        }

        $config = array(
            'upload_path' => $upload_dir,
            'allowed_types' => 'jpg|jpeg|png|webp',
            'max_size' => 2048,
            'encrypt_name' => true,
            'remove_spaces' => true,
        );

        $this->load->library('upload', $config);
        $this->upload->initialize($config);

        if ($this->upload->do_upload('foto') === false)
        {
            $err = trim(strip_tags($this->upload->display_errors('', '')));
            if (stripos($err, 'did not select a file') !== false || stripos($err, 'belum memilih') !== false)
            {
                return array('status' => true, 'filename' => null, 'message' => '');
            }

            return array('status' => false, 'filename' => null, 'message' => 'Upload foto gagal: ' . $err);
        }

        $upload_data = $this->upload->data();
        $file_name = $upload_data['file_name'];
        $full_path = $upload_data['full_path'];

        if (function_exists('mime_content_type'))
        {
            $mime = mime_content_type($full_path);
            $allowed_mimes = array('image/jpeg', 'image/png', 'image/webp');
            if (!in_array($mime, $allowed_mimes, true))
            {
                @unlink($full_path);
                return array('status' => false, 'filename' => null, 'message' => 'Tipe MIME berkas tidak diizinkan.');
            }
        }

        return array('status' => true, 'filename' => $file_name, 'message' => '');
    }
}
