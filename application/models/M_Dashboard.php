<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_Dashboard extends CI_Model
{
    public function get_kpi_summary($user_id)
    {
        $uid = (int)$user_id;
        $today = date('Y-m-d');
        $limit_soon = date('Y-m-d', strtotime('+2 days'));

        $this->db->from('tb_bahan');
        $this->db->where('tb_bahan.user_id', $uid);
        $this->db->where('tb_bahan.deleted_at IS NULL', null, false);
        $total_bahan = (int)$this->db->count_all_results();

        $this->db->from('tb_bahan');
        $this->db->where('tb_bahan.user_id', $uid);
        $this->db->where('tb_bahan.deleted_at IS NULL', null, false);
        $this->db->where('tb_bahan.stok >', 0);
        $this->db->where('tb_bahan.tanggal_kedaluwarsa >=', $today);
        $this->db->where('tb_bahan.tanggal_kedaluwarsa <=', $limit_soon);
        $segera_kedaluwarsa = (int)$this->db->count_all_results();

        $this->db->from('tb_bahan');
        $this->db->where('tb_bahan.user_id', $uid);
        $this->db->where('tb_bahan.deleted_at IS NULL', null, false);
        $this->db->where('tb_bahan.stok >', 0);
        $this->db->where('tb_bahan.tanggal_kedaluwarsa <', $today);
        $sudah_kedaluwarsa = (int)$this->db->count_all_results();

        $this->db->from('tb_bahan');
        $this->db->where('tb_bahan.user_id', $uid);
        $this->db->where('tb_bahan.deleted_at IS NULL', null, false);
        $this->db->where('tb_bahan.stok <= tb_bahan.stok_minimum', null, false);
        $stok_menipis = (int)$this->db->count_all_results();

        $this->db->from('tb_daftar_belanja');
        $this->db->where('tb_daftar_belanja.user_id', $uid);
        $this->db->where('tb_daftar_belanja.deleted_at IS NULL', null, false);
        $this->db->where('tb_daftar_belanja.status', 'belum');
        $belanja_aktif = (int)$this->db->count_all_results();

        return array(
            'total_bahan' => $total_bahan,
            'segera_kedaluwarsa' => $segera_kedaluwarsa,
            'sudah_kedaluwarsa' => $sudah_kedaluwarsa,
            'stok_menipis' => $stok_menipis,
            'belanja_aktif' => $belanja_aktif,
        );
    }

    public function get_distribusi_kategori($user_id)
    {
        $this->db->select('k.id, MAX(k.nama) AS nama, MAX(k.warna) AS warna, COUNT(b.id) AS total_item');
        $this->db->from('tb_kategori_bahan k');
        $this->db->join('tb_bahan b', 'b.kategori_id = k.id AND b.deleted_at IS NULL', 'left');
        $this->db->where('k.user_id', (int)$user_id);
        $this->db->where('k.deleted_at IS NULL', null, false);
        $this->db->group_by('k.id');
        $this->db->order_by('total_item', 'DESC');
        return $this->db->get()->result();
    }

    public function get_distribusi_lokasi($user_id)
    {
        $this->db->select('b.lokasi_simpan, COUNT(b.id) AS total_item');
        $this->db->from('tb_bahan b');
        $this->db->where('b.user_id', (int)$user_id);
        $this->db->where('b.deleted_at IS NULL', null, false);
        $this->db->group_by('b.lokasi_simpan');
        $this->db->order_by('total_item', 'DESC');
        return $this->db->get()->result();
    }

    public function get_peringatan_kedaluwarsa($user_id, $limit = 8)
    {
        $limit_soon = date('Y-m-d', strtotime('+2 days'));
        $this->db->select('b.*, k.nama AS nama_kategori');
        $this->db->from('tb_bahan b');
        $this->db->join('tb_kategori_bahan k', 'k.id = b.kategori_id AND k.deleted_at IS NULL', 'left');
        $this->db->where('b.user_id', (int)$user_id);
        $this->db->where('b.deleted_at IS NULL', null, false);
        $this->db->where('b.stok >', 0);
        $this->db->where('b.tanggal_kedaluwarsa IS NOT NULL', null, false);
        $this->db->where('b.tanggal_kedaluwarsa <=', $limit_soon);
        $this->db->order_by('b.tanggal_kedaluwarsa', 'ASC');
        $this->db->limit((int)$limit);
        return $this->db->get()->result();
    }

    public function get_stok_menipis_list($user_id, $limit = 8)
    {
        $this->db->select('b.*, k.nama AS nama_kategori');
        $this->db->from('tb_bahan b');
        $this->db->join('tb_kategori_bahan k', 'k.id = b.kategori_id AND k.deleted_at IS NULL', 'left');
        $this->db->where('b.user_id', (int)$user_id);
        $this->db->where('b.deleted_at IS NULL', null, false);
        $this->db->where('b.stok <= b.stok_minimum', null, false);
        $this->db->order_by('b.stok', 'ASC');
        $this->db->limit((int)$limit);
        return $this->db->get()->result();
    }

    public function get_mutasi_terbaru($user_id, $limit = 6)
    {
        $this->db->select('m.*, b.nama AS nama_bahan, b.satuan');
        $this->db->from('tb_stok_mutasi m');
        $this->db->join('tb_bahan b', 'b.id = m.bahan_id', 'left');
        $this->db->where('m.user_id', (int)$user_id);
        $this->db->where('m.deleted_at IS NULL', null, false);
        $this->db->order_by('m.created_at', 'DESC');
        $this->db->order_by('m.id', 'DESC');
        $this->db->limit((int)$limit);
        return $this->db->get()->result();
    }
}
