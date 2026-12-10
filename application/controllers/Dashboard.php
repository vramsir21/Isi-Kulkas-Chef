<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->require_login();
        $this->load->model('M_Dashboard');
    }

    public function index()
    {
        $user_id = $this->get_current_user_id();
        $distribusi_kategori = $this->M_Dashboard->get_distribusi_kategori($user_id);
        $distribusi_lokasi = $this->M_Dashboard->get_distribusi_lokasi($user_id);

        $kat_labels = array();
        $kat_values = array();
        $kat_colors = array();
        foreach ($distribusi_kategori as $row)
        {
            $kat_labels[] = format_title_text($row->nama);
            $kat_values[] = (int)$row->total_item;
            $kat_colors[] = !empty($row->warna) ? $row->warna : '#15803d';
        }

        $lok_labels = array();
        $lok_values = array();
        foreach ($distribusi_lokasi as $row)
        {
            $lok_labels[] = format_title_text($row->lokasi_simpan);
            $lok_values[] = (int)$row->total_item;
        }

        $chart_payload = json_encode(array(
            'katLabels' => $kat_labels,
            'katValues' => $kat_values,
            'katColors' => $kat_colors,
            'lokLabels' => $lok_labels,
            'lokValues' => $lok_values,
        ), JSON_UNESCAPED_UNICODE);

        $inline_script = '<script>
(function() {
    if (typeof Chart === "undefined") { return; }
    var data = ' . $chart_payload . ';
    var ctxKat = document.getElementById("chartKategori");
    if (ctxKat && data.katLabels.length > 0) {
        new Chart(ctxKat, {
            type: "doughnut",
            data: {
                labels: data.katLabels,
                datasets: [{
                    data: data.katValues,
                    backgroundColor: data.katColors,
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: "bottom" }
                }
            }
        });
    }
    var ctxLok = document.getElementById("chartLokasi");
    if (ctxLok && data.lokLabels.length > 0) {
        new Chart(ctxLok, {
            type: "bar",
            data: {
                labels: data.lokLabels,
                datasets: [{
                    label: "Jumlah Bahan",
                    data: data.lokValues,
                    backgroundColor: "#0f172a",
                    borderRadius: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: { beginAtZero: true, ticks: { precision: 0 } }
                },
                plugins: {
                    legend: { display: false }
                }
            }
        });
    }
})();
</script>';

        $data = array(
            'title' => 'Dashboard Kulkas',
            'kpi' => $this->M_Dashboard->get_kpi_summary($user_id),
            'peringatan_exp' => $this->M_Dashboard->get_peringatan_kedaluwarsa($user_id),
            'stok_menipis' => $this->M_Dashboard->get_stok_menipis_list($user_id),
            'mutasi_terbaru' => $this->M_Dashboard->get_mutasi_terbaru($user_id),
            'load_chartjs' => true,
            'inline_page_script' => $inline_script,
        );

        $view_target = $this->ion_auth->in_group('admin') ? 'admin/index' : 'member/index';
        $this->render_page($view_target, $data);
    }
}
