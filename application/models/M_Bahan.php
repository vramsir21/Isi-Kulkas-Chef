<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_Bahan extends CI_Model
{
    public function get_all_by_user($user_id, array $filters = array())
    {
        $this->db->select('b.*, k.nama AS nama_kategori, k.warna AS warna_kategori');
        $this->db->from('tb_bahan b');
        $this->db->join('tb_kategori_bahan k', 'k.id = b.kategori_id AND k.deleted_at IS NULL', 'left');
        $this->db->where('b.user_id', (int)$user_id);
        $this->db->where('b.deleted_at IS NULL', null, false);

        if (!empty($filters['kategori_id']))
        {
            $this->db->where('b.kategori_id', (int)$filters['kategori_id']);
        }

        if (!empty($filters['lokasi_simpan']))
        {
            $this->db->where('b.lokasi_simpan', $filters['lokasi_simpan']);
        }

        if (!empty($filters['status']))
        {
            $today = date('Y-m-d');
            $limit_soon = date('Y-m-d', strtotime('+2 days'));

            if ($filters['status'] === 'segera')
            {
                $this->db->where('b.stok >', 0);
                $this->db->where('b.tanggal_kedaluwarsa >=', $today);
                $this->db->where('b.tanggal_kedaluwarsa <=', $limit_soon);
            }
            elseif ($filters['status'] === 'kedaluwarsa')
            {
                $this->db->where('b.stok >', 0);
                $this->db->where('b.tanggal_kedaluwarsa <', $today);
            }
            elseif ($filters['status'] === 'menipis')
            {
                $this->db->where('b.stok <= b.stok_minimum', null, false);
            }
        }

        $this->db->order_by('b.tanggal_kedaluwarsa IS NULL', 'ASC', false);
        $this->db->order_by('b.tanggal_kedaluwarsa', 'ASC');
        $this->db->order_by('b.nama', 'ASC');
        return $this->db->get()->result();
    }

    public function get_by_id_and_user($id, $user_id)
    {
        $this->db->select('b.*, k.nama AS nama_kategori, k.warna AS warna_kategori');
        $this->db->from('tb_bahan b');
        $this->db->join('tb_kategori_bahan k', 'k.id = b.kategori_id AND k.deleted_at IS NULL', 'left');
        $this->db->where('b.id', (int)$id);
        $this->db->where('b.user_id', (int)$user_id);
        $this->db->where('b.deleted_at IS NULL', null, false);
        return $this->db->get()->row();
    }

    public function get_active_for_recipes($user_id)
    {
        $today = date('Y-m-d');
        $this->db->select('b.*, k.nama AS nama_kategori');
        $this->db->from('tb_bahan b');
        $this->db->join('tb_kategori_bahan k', 'k.id = b.kategori_id AND k.deleted_at IS NULL', 'left');
        $this->db->where('b.user_id', (int)$user_id);
        $this->db->where('b.deleted_at IS NULL', null, false);
        $this->db->where('b.stok >', 0);
        $this->db->group_start();
        $this->db->where('b.tanggal_kedaluwarsa IS NULL', null, false);
        $this->db->or_where('b.tanggal_kedaluwarsa >=', $today);
        $this->db->group_end();
        $this->db->order_by('b.tanggal_kedaluwarsa IS NULL', 'ASC', false);
        $this->db->order_by('b.tanggal_kedaluwarsa', 'ASC');
        return $this->db->get()->result();
    }

    public function create_with_initial_stock($user_id, array $data)
    {
        $uid = (int)$user_id;
        $now = time();
        $stok_awal = (float)$data['stok'];

        $this->db->trans_start();

        $payload = array(
            'user_id' => $uid,
            'kategori_id' => (int)$data['kategori_id'],
            'nama' => $data['nama'],
            'stok' => $stok_awal,
            'satuan' => $data['satuan'],
            'stok_minimum' => (float)$data['stok_minimum'],
            'tanggal_kedaluwarsa' => !empty($data['tanggal_kedaluwarsa']) ? $data['tanggal_kedaluwarsa'] : null,
            'lokasi_simpan' => $data['lokasi_simpan'],
            'foto_path' => !empty($data['foto_path']) ? $data['foto_path'] : null,
            'catatan' => $data['catatan'],
            'created_at' => $now,
            'created_by' => $uid,
        );
        $this->db->insert('tb_bahan', $payload);
        $bahan_id = $this->db->insert_id();

        if ($bahan_id > 0 && $stok_awal > 0)
        {
            $this->db->insert('tb_stok_mutasi', array(
                'user_id' => $uid,
                'bahan_id' => $bahan_id,
                'jenis' => 'masuk',
                'jumlah' => $stok_awal,
                'stok_sebelum' => 0.00,
                'stok_sesudah' => $stok_awal,
                'catatan' => 'Stok awal pendaftaran bahan',
                'created_at' => $now,
                'created_by' => $uid,
            ));
        }

        $this->db->trans_complete();

        if ($this->db->trans_status() === false)
        {
            return false;
        }

        return $bahan_id;
    }

    public function update($id, $user_id, array $data)
    {
        $uid = (int)$user_id;
        $payload = array(
            'kategori_id' => (int)$data['kategori_id'],
            'nama' => $data['nama'],
            'satuan' => $data['satuan'],
            'stok_minimum' => (float)$data['stok_minimum'],
            'tanggal_kedaluwarsa' => !empty($data['tanggal_kedaluwarsa']) ? $data['tanggal_kedaluwarsa'] : null,
            'lokasi_simpan' => $data['lokasi_simpan'],
            'catatan' => $data['catatan'],
            'updated_at' => time(),
            'updated_by' => $uid,
        );

        if (array_key_exists('foto_path', $data))
        {
            $payload['foto_path'] = $data['foto_path'];
        }

        $this->db->where('tb_bahan.id', (int)$id);
        $this->db->where('tb_bahan.user_id', $uid);
        $this->db->where('tb_bahan.deleted_at IS NULL', null, false);
        return $this->db->update('tb_bahan', $payload);
    }

    public function soft_delete($id, $user_id)
    {
        $uid = (int)$user_id;
        $this->db->where('tb_bahan.id', (int)$id);
        $this->db->where('tb_bahan.user_id', $uid);
        $this->db->where('tb_bahan.deleted_at IS NULL', null, false);
        return $this->db->update('tb_bahan', array(
            'deleted_at' => time(),
            'deleted_by' => $uid,
        ));
    }
}
