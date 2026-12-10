<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_Kategori extends CI_Model
{
    public function get_all_by_user($user_id)
    {
        $this->db->select('k.*, COUNT(b.id) AS total_bahan');
        $this->db->from('tb_kategori_bahan k');
        $this->db->join('tb_bahan b', 'b.kategori_id = k.id AND b.deleted_at IS NULL', 'left');
        $this->db->where('k.user_id', (int)$user_id);
        $this->db->where('k.deleted_at IS NULL', null, false);
        $this->db->group_by('k.id');
        $this->db->order_by('k.nama', 'ASC');
        return $this->db->get()->result();
    }

    public function get_by_id_and_user($id, $user_id)
    {
        $this->db->from('tb_kategori_bahan');
        $this->db->where('tb_kategori_bahan.id', (int)$id);
        $this->db->where('tb_kategori_bahan.user_id', (int)$user_id);
        $this->db->where('tb_kategori_bahan.deleted_at IS NULL', null, false);
        return $this->db->get()->row();
    }

    public function insert($user_id, array $data)
    {
        $uid = (int)$user_id;
        $payload = array(
            'user_id' => $uid,
            'nama' => $data['nama'],
            'deskripsi' => $data['deskripsi'],
            'warna' => $data['warna'],
            'created_at' => time(),
            'created_by' => $uid,
        );
        $this->db->insert('tb_kategori_bahan', $payload);
        return $this->db->insert_id();
    }

    public function update($id, $user_id, array $data)
    {
        $uid = (int)$user_id;
        $payload = array(
            'nama' => $data['nama'],
            'deskripsi' => $data['deskripsi'],
            'warna' => $data['warna'],
            'updated_at' => time(),
            'updated_by' => $uid,
        );
        $this->db->where('tb_kategori_bahan.id', (int)$id);
        $this->db->where('tb_kategori_bahan.user_id', $uid);
        $this->db->where('tb_kategori_bahan.deleted_at IS NULL', null, false);
        return $this->db->update('tb_kategori_bahan', $payload);
    }

    public function count_active_bahan($kategori_id, $user_id)
    {
        $this->db->from('tb_bahan');
        $this->db->where('tb_bahan.kategori_id', (int)$kategori_id);
        $this->db->where('tb_bahan.user_id', (int)$user_id);
        $this->db->where('tb_bahan.deleted_at IS NULL', null, false);
        return (int)$this->db->count_all_results();
    }

    public function soft_delete($id, $user_id)
    {
        $uid = (int)$user_id;
        $this->db->where('tb_kategori_bahan.id', (int)$id);
        $this->db->where('tb_kategori_bahan.user_id', $uid);
        $this->db->where('tb_kategori_bahan.deleted_at IS NULL', null, false);
        return $this->db->update('tb_kategori_bahan', array(
            'deleted_at' => time(),
            'deleted_by' => $uid,
        ));
    }
}
