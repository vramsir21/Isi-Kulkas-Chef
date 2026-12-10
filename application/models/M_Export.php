<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_Export extends CI_Model
{
    public function get_bahan_records($user_id)
    {
        $this->db->select('b.*, k.nama AS nama_kategori');
        $this->db->from('tb_bahan b');
        $this->db->join('tb_kategori_bahan k', 'k.id = b.kategori_id AND k.deleted_at IS NULL', 'left');
        $this->db->where('b.user_id', (int)$user_id);
        $this->db->where('b.deleted_at IS NULL', null, false);
        $this->db->order_by('b.tanggal_kedaluwarsa IS NULL', 'ASC', false);
        $this->db->order_by('b.tanggal_kedaluwarsa', 'ASC');
        $this->db->order_by('b.nama', 'ASC');
        return $this->db->get()->result();
    }

    public function get_belanja_records($user_id)
    {
        $this->db->from('tb_daftar_belanja');
        $this->db->where('tb_daftar_belanja.user_id', (int)$user_id);
        $this->db->where('tb_daftar_belanja.deleted_at IS NULL', null, false);
        $this->db->order_by("FIELD(status, 'belum', 'dibeli')", 'ASC', false);
        $this->db->order_by("FIELD(prioritas, 'tinggi', 'sedang', 'rendah')", 'ASC', false);
        return $this->db->get()->result();
    }
}
