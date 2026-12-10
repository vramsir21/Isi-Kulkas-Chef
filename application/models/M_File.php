<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_File extends CI_Model
{
    public function get_bahan_by_filename($filename, $user_id)
    {
        $this->db->from('tb_bahan');
        $this->db->where('tb_bahan.foto_path', (string)$filename);
        $this->db->where('tb_bahan.user_id', (int)$user_id);
        $this->db->where('tb_bahan.deleted_at IS NULL', null, false);
        return $this->db->get()->row();
    }
}
