<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_Mutasi extends CI_Model
{
    public function get_all_by_user($user_id, $bahan_id = null)
    {
        $this->db->select('m.*, b.nama AS nama_bahan, b.satuan');
        $this->db->from('tb_stok_mutasi m');
        $this->db->join('tb_bahan b', 'b.id = m.bahan_id', 'left');
        $this->db->where('m.user_id', (int)$user_id);
        $this->db->where('m.deleted_at IS NULL', null, false);

        if ($bahan_id !== null && (int)$bahan_id > 0)
        {
            $this->db->where('m.bahan_id', (int)$bahan_id);
        }

        $this->db->order_by('m.created_at', 'DESC');
        $this->db->order_by('m.id', 'DESC');
        return $this->db->get()->result();
    }

    public function get_by_id_and_user($id, $user_id)
    {
        $this->db->from('tb_stok_mutasi');
        $this->db->where('tb_stok_mutasi.id', (int)$id);
        $this->db->where('tb_stok_mutasi.user_id', (int)$user_id);
        $this->db->where('tb_stok_mutasi.deleted_at IS NULL', null, false);
        return $this->db->get()->row();
    }

    public function create_mutasi($user_id, $bahan_id, $jenis, $jumlah, $catatan = '')
    {
        $uid = (int)$user_id;
        $bid = (int)$bahan_id;
        $qty = (float)$jumlah;
        $now = time();

        if ($qty <= 0)
        {
            return array('status' => false, 'message' => 'Jumlah mutasi harus lebih besar dari 0.');
        }

        $this->db->trans_start();

        $this->db->from('tb_bahan');
        $this->db->where('tb_bahan.id', $bid);
        $this->db->where('tb_bahan.user_id', $uid);
        $this->db->where('tb_bahan.deleted_at IS NULL', null, false);
        $bahan = $this->db->get()->row();

        if ($bahan === null)
        {
            $this->db->trans_complete();
            return array('status' => false, 'message' => 'Bahan tidak ditemukan atau bukan milik Anda.');
        }

        $stok_sebelum = (float)$bahan->stok;
        if ($jenis === 'masuk')
        {
            $stok_sesudah = $stok_sebelum + $qty;
        }
        else
        {
            if ($qty > $stok_sebelum)
            {
                $this->db->trans_complete();
                return array('status' => false, 'message' => 'Stok tidak mencukupi. Stok saat ini: ' . format_qty($stok_sebelum) . ' ' . $bahan->satuan . '.');
            }
            $stok_sesudah = $stok_sebelum - $qty;
        }

        $this->db->where('tb_bahan.id', $bid);
        $this->db->where('tb_bahan.user_id', $uid);
        $this->db->update('tb_bahan', array(
            'stok' => $stok_sesudah,
            'updated_at' => $now,
            'updated_by' => $uid,
        ));

        $this->db->insert('tb_stok_mutasi', array(
            'user_id' => $uid,
            'bahan_id' => $bid,
            'jenis' => $jenis,
            'jumlah' => $qty,
            'stok_sebelum' => $stok_sebelum,
            'stok_sesudah' => $stok_sesudah,
            'catatan' => $catatan,
            'created_at' => $now,
            'created_by' => $uid,
        ));

        $this->db->trans_complete();

        if ($this->db->trans_status() === false)
        {
            return array('status' => false, 'message' => 'Gagal menyimpan mutasi stok.');
        }

        return array('status' => true, 'message' => 'Mutasi stok berhasil dicatat.');
    }

    public function soft_delete_with_revert($id, $user_id)
    {
        $uid = (int)$user_id;
        $mid = (int)$id;
        $now = time();

        $this->db->trans_start();

        $mutasi = $this->get_by_id_and_user($mid, $uid);
        if ($mutasi === null)
        {
            $this->db->trans_complete();
            return array('status' => false, 'message' => 'Data mutasi tidak ditemukan.');
        }

        $this->db->from('tb_bahan');
        $this->db->where('tb_bahan.id', (int)$mutasi->bahan_id);
        $this->db->where('tb_bahan.user_id', $uid);
        $this->db->where('tb_bahan.deleted_at IS NULL', null, false);
        $bahan = $this->db->get()->row();

        if ($bahan !== null)
        {
            $stok_baru = (float)$bahan->stok;
            if ($mutasi->jenis === 'masuk')
            {
                $stok_baru -= (float)$mutasi->jumlah;
                if ($stok_baru < 0)
                {
                    $this->db->trans_complete();
                    return array('status' => false, 'message' => 'Mutasi masuk tidak dapat dibatalkan karena stok sudah terpakai.');
                }
            }
            else
            {
                $stok_baru += (float)$mutasi->jumlah;
            }

            $this->db->where('tb_bahan.id', (int)$bahan->id);
            $this->db->where('tb_bahan.user_id', $uid);
            $this->db->update('tb_bahan', array(
                'stok' => $stok_baru,
                'updated_at' => $now,
                'updated_by' => $uid,
            ));
        }

        $this->db->where('tb_stok_mutasi.id', $mid);
        $this->db->where('tb_stok_mutasi.user_id', $uid);
        $this->db->update('tb_stok_mutasi', array(
            'deleted_at' => $now,
            'deleted_by' => $uid,
        ));

        $this->db->trans_complete();

        if ($this->db->trans_status() === false)
        {
            return array('status' => false, 'message' => 'Gagal membatalkan mutasi stok.');
        }

        return array('status' => true, 'message' => 'Mutasi stok berhasil dihapus dan stok dikembalikan.');
    }
}
