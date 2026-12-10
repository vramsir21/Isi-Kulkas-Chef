<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Resep extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->require_login();
        $this->load->model(array('M_Bahan', 'M_Belanja'));
        $this->load->helper('recipe_recommender');
    }

    public function index()
    {
        $user_id = $this->get_current_user_id();
        $bahan_aktif = $this->M_Bahan->get_active_for_recipes($user_id);

        $expiring_items = array();
        foreach ($bahan_aktif as $b)
        {
            $sisa = hitung_hari_kedaluwarsa($b->tanggal_kedaluwarsa);
            if ($sisa !== null && $sisa >= 0 && $sisa <= 2)
            {
                $expiring_items[] = $b;
            }
        }

        $filters = array(
            'mode' => trim((string)$this->input->get('mode', true)) ?: 'semua',
            'q' => trim((string)$this->input->get('q', true)),
        );

        $recipes = recommend_recipes_from_fridge($bahan_aktif, $filters);

        $data = array(
            'title' => 'Rekomendasi Resep',
            'bahan_aktif' => $bahan_aktif,
            'expiring_items' => $expiring_items,
            'recipes' => $recipes,
            'filters' => $filters,
            'ai_configured' => (defined('AI_API_KEY') && trim((string)AI_API_KEY) !== ''),
        );
        $this->render_page('resep/index', $data);
    }

    public function tambah_belanja()
    {
        $this->require_post();

        $items = $this->input->post('items', true);
        if (!is_array($items) || empty($items))
        {
            $this->session->set_flashdata('flash_error', 'Tidak ada bahan yang dipilih untuk dimasukkan ke daftar belanja.');
            redirect('resep');
            return;
        }

        $user_id = $this->get_current_user_id();
        $now = time();
        $added = 0;

        $this->db->trans_start();
        foreach ($items as $item_name)
        {
            $clean_name = trim((string)$item_name);
            if ($clean_name === '')
            {
                continue;
            }

            $this->db->from('tb_daftar_belanja');
            $this->db->where('tb_daftar_belanja.user_id', $user_id);
            $this->db->where('tb_daftar_belanja.nama_item', $clean_name);
            $this->db->where('tb_daftar_belanja.status', 'belum');
            $this->db->where('tb_daftar_belanja.deleted_at IS NULL', null, false);
            $exists = (int)$this->db->count_all_results();

            if ($exists === 0)
            {
                $this->db->insert('tb_daftar_belanja', array(
                    'user_id' => $user_id,
                    'bahan_id' => null,
                    'nama_item' => $clean_name,
                    'jumlah_beli' => 1.00,
                    'satuan' => 'pcs',
                    'prioritas' => 'sedang',
                    'status' => 'belum',
                    'catatan' => 'Ditambahkan dari rekomendasi resep',
                    'created_at' => $now,
                    'created_by' => $user_id,
                ));
                $added++;
            }
        }
        $this->db->trans_complete();

        if ($this->db->trans_status() === false)
        {
            $this->session->set_flashdata('flash_error', 'Gagal menambahkan bahan ke daftar belanja.');
        }
        else
        {
            $this->session->set_flashdata('flash_success', $added . ' bahan kurang ditambahkan ke daftar belanja.');
        }

        redirect('resep');
    }

    public function ai_saran()
    {
        $this->require_post();
        $user_id = $this->get_current_user_id();
        $bahan_aktif = $this->M_Bahan->get_active_for_recipes($user_id);
        $preferensi = trim((string)$this->input->post('preferensi', true));

        $result = request_ai_recipe_suggestions($bahan_aktif, $preferensi);
        $this->output_json($result['status'], $result['message'], $result);
    }
}
