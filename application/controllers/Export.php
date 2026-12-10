<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Export extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->require_login();
        $this->load->model('M_Export');
    }

    public function index()
    {
        $user_id = $this->get_current_user_id();
        $data = array(
            'title' => 'Ekspor Laporan',
            'bahan_records' => $this->M_Export->get_bahan_records($user_id),
            'belanja_records' => $this->M_Export->get_belanja_records($user_id),
        );
        $this->render_page('export/index', $data);
    }

    public function excel()
    {
        $user_id = $this->get_current_user_id();
        $records = $this->M_Export->get_bahan_records($user_id);
        $filename = 'stok_kulkas_' . date('Ymd_His') . '.xls';

        header('Content-Type: application/vnd.ms-excel; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('X-Content-Type-Options: nosniff');
        header('Cache-Control: private, max-age=0');

        $data = array(
            'report_type' => 'bahan',
            'title' => 'Laporan Stok Bahan Kulkas',
            'records' => $records,
            'exported_at' => date('d-m-Y H:i:s'),
            'exported_by' => $this->resolve_actor_display_name(),
        );
        $this->load->view('export/template_excel', $data);
    }

    public function pdf()
    {
        $user_id = $this->get_current_user_id();
        $records = $this->M_Export->get_bahan_records($user_id);

        header('X-Content-Type-Options: nosniff');
        header('Cache-Control: private, max-age=0');

        $data = array(
            'report_type' => 'bahan',
            'title' => 'Laporan Stok Bahan Kulkas',
            'records' => $records,
            'printed_at' => date('d-m-Y H:i:s'),
            'printed_by' => $this->resolve_actor_display_name(),
        );
        $this->load->view('export/template_pdf', $data);
    }

    public function belanja_excel()
    {
        $user_id = $this->get_current_user_id();
        $records = $this->M_Export->get_belanja_records($user_id);
        $filename = 'daftar_belanja_' . date('Ymd_His') . '.xls';

        header('Content-Type: application/vnd.ms-excel; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('X-Content-Type-Options: nosniff');
        header('Cache-Control: private, max-age=0');

        $data = array(
            'report_type' => 'belanja',
            'title' => 'Laporan Daftar Belanja',
            'records' => $records,
            'exported_at' => date('d-m-Y H:i:s'),
            'exported_by' => $this->resolve_actor_display_name(),
        );
        $this->load->view('export/template_excel', $data);
    }

    public function belanja_pdf()
    {
        $user_id = $this->get_current_user_id();
        $records = $this->M_Export->get_belanja_records($user_id);

        header('X-Content-Type-Options: nosniff');
        header('Cache-Control: private, max-age=0');

        $data = array(
            'report_type' => 'belanja',
            'title' => 'Laporan Daftar Belanja',
            'records' => $records,
            'printed_at' => date('d-m-Y H:i:s'),
            'printed_by' => $this->resolve_actor_display_name(),
        );
        $this->load->view('export/template_pdf', $data);
    }
}
