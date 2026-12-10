<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Home extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->library('ion_auth');
    }

    public function index()
    {
        if ($this->ion_auth->logged_in() === true)
        {
            redirect('dashboard');
            return;
        }

        $data = array(
            'title' => 'Beranda',
            'app_name' => defined('APP_NAME') ? APP_NAME : 'Isi Kulkas Chef',
        );

        $this->load->view('public/index', $data);
    }
}
