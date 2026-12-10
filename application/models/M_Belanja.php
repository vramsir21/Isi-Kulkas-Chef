<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_Belanja extends CI_Model
{
    public function get_all_by_user($user_id)
    {
        $this->db->select('d.*, b.nama AS nama_bahan_terkait, b.stok AS stok_sekarang');
        $this->db->from('tb_daftar_belanja d');
        $this->db->join('tb_bahan b', 'b.id = d.bahan_id AND b.deleted_at IS NULL', 'left');
        $this->db->where('d.user_id', (int)$user_id);
        $this->db->where('d.deleted_at IS NULL', null, false);
        $this->db->order_by("FIELD(d.status, 'belum', 'dibeli')", 'ASC', false);
        $this->db->order_by("FIELD(d.prioritas, 'tinggi', 'sedang', 'rendah')", 'ASC', false);
        $this->db->order_by('d.id', 'DESC');
        return $this->db->get()->result();
    }

    public function get_by_id_and_user($id, $user_id)
    {
        $this->db->from('tb_daftar_belanja');
        $this->db->where('tb_daftar_belanja.id', (int)$id);
        $this->db->where('tb_daftar_belanja.user_id', (int)$user_id);
        $this->db->where('tb_daftar_belanja.deleted_at IS NULL', null, false);
        return $this->db->get()->row();
    }

    public function insert($user_id, array $data)
    {
        $uid = (int)$user_id;
        $payload = array(
            'user_id' => $uid,
            'bahan_id' => !empty($data['bahan_id']) ? (int)$data['bahan_id'] : null,
            'nama_item' => $data['nama_item'],
            'jumlah_beli' => (float)$data['jumlah_beli'],
            'satuan' => $data['satuan'],
            'prioritas' => $data['prioritas'],
            'status' => 'belum',
            'catatan' => $data['catatan'],
            'created_at' => time(),
            'created_by' => $uid,
        );
        $this->db->insert('tb_daftar_belanja', $payload);
        return $this->db->insert_id();
    }

    public function update($id, $user_id, array $data)
    {
        $uid = (int)$user_id;
        $payload = array(
            'bahan_id' => !empty($data['bahan_id']) ? (int)$data['bahan_id'] : null,
            'nama_item' => $data['nama_item'],
            'jumlah_beli' => (float)$data['jumlah_beli'],
            'satuan' => $data['satuan'],
            'prioritas' => $data['prioritas'],
            'catatan' => $data['catatan'],
            'updated_at' => time(),
            'updated_by' => $uid,
        );
        $this->db->where('tb_daftar_belanja.id', (int)$id);
        $this->db->where('tb_daftar_belanja.user_id', $uid);
        $this->db->where('tb_daftar_belanja.deleted_at IS NULL', null, false);
        return $this->db->update('tb_daftar_belanja', $payload);
    }

    public function generate_from_low_stock($user_id)
    {
        $uid = (int)$user_id;
        $now = time();

        $this->db->trans_start();

        $this->db->from('tb_bahan');
        $this->db->where('tb_bahan.user_id', $uid);
        $this->db->where('tb_bahan.deleted_at IS NULL', null, false);
        $this->db->where('tb_bahan.stok <= tb_bahan.stok_minimum', null, false);
        $low_items = $this->db->get()->result();

        $added = 0;
        foreach ($low_items as $bahan)
        {
            $this->db->from('tb_daftar_belanja');
            $this->db->where('tb_daftar_belanja.user_id', $uid);
            $this->db->where('tb_daftar_belanja.bahan_id', (int)$bahan->id);
            $this->db->where('tb_daftar_belanja.status', 'belum');
            $this->db->where('tb_daftar_belanja.deleted_at IS NULL', null, false);
            $exists = (int)$this->db->count_all_results();

            if ($exists === 0)
            {
                $target_qty = max(1, ceil(((float)$bahan->stok_minimum * 2) - (float)$bahan->stok));
                $prioritas = ((float)$bahan->stok <= 0) ? 'tinggi' : 'sedang';

                $this->db->insert('tb_daftar_belanja', array(
                    'user_id' => $uid,
                    'bahan_id' => (int)$bahan->id,
                    'nama_item' => $bahan->nama,
                    'jumlah_beli' => $target_qty,
                    'satuan' => $bahan->satuan,
                    'prioritas' => $prioritas,
                    'status' => 'belum',
                    'catatan' => 'Otomatis: stok ' . format_qty($bahan->stok) . ' / min ' . format_qty($bahan->stok_minimum),
                    'created_at' => $now,
                    'created_by' => $uid,
                ));
                $added++;
            }
        }

        $this->db->trans_complete();

        if ($this->db->trans_status() === false)
        {
            return false;
        }

        return $added;
    }

    public function toggle_status($id, $user_id, $restock = false)
    {
        $uid = (int)$user_id;
        $bid = (int)$id;
        $now = time();

        $this->db->trans_start();

        $item = $this->get_by_id_and_user($bid, $uid);
        if ($item === null)
        {
            $this->db->trans_complete();
            return array('status' => false, 'message' => 'Item belanja tidak ditemukan.');
        }

        $new_status = ($item->status === 'belum') ? 'dibeli' : 'belum';
        $this->db->where('tb_daftar_belanja.id', $bid);
        $this->db->where('tb_daftar_belanja.user_id', $uid);
        $this->db->update('tb_daftar_belanja', array(
            'status' => $new_status,
            'updated_at' => $now,
            'updated_by' => $uid,
        ));

        if ($new_status === 'dibeli' && $restock === true && !empty($item->bahan_id))
        {
            $this->db->from('tb_bahan');
            $this->db->where('tb_bahan.id', (int)$item->bahan_id);
            $this->db->where('tb_bahan.user_id', $uid);
            $this->db->where('tb_bahan.deleted_at IS NULL', null, false);
            $bahan = $this->db->get()->row();

            if ($bahan !== null)
            {
                $stok_sebelum = (float)$bahan->stok;
                $qty = (float)$item->jumlah_beli;
                $stok_sesudah = $stok_sebelum + $qty;

                $this->db->where('tb_bahan.id', (int)$bahan->id);
                $this->db->where('tb_bahan.user_id', $uid);
                $this->db->update('tb_bahan', array(
                    'stok' => $stok_sesudah,
                    'updated_at' => $now,
                    'updated_by' => $uid,
                ));

                $this->db->insert('tb_stok_mutasi', array(
                    'user_id' => $uid,
                    'bahan_id' => (int)$bahan->id,
                    'jenis' => 'masuk',
                    'jumlah' => $qty,
                    'stok_sebelum' => $stok_sebelum,
                    'stok_sesudah' => $stok_sesudah,
                    'catatan' => 'Restock otomatis dari daftar belanja',
                    'created_at' => $now,
                    'created_by' => $uid,
                ));
            }
        }

        $this->db->trans_complete();

        if ($this->db->trans_status() === false)
        {
            return array('status' => false, 'message' => 'Gagal memperbarui status belanja.');
        }

        return array('status' => true, 'message' => 'Status item belanja diperbarui menjadi ' . $new_status . '.');
    }

    public function soft_delete($id, $user_id)
    {
        $uid = (int)$user_id;
        $this->db->where('tb_daftar_belanja.id', (int)$id);
        $this->db->where('tb_daftar_belanja.user_id', $uid);
        $this->db->where('tb_daftar_belanja.deleted_at IS NULL', null, false);
        return $this->db->update('tb_daftar_belanja', array(
            'deleted_at' => time(),
            'deleted_by' => $uid,
        ));
    }
}
