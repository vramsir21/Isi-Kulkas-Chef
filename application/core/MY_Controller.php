<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class MY_Controller extends CI_Controller
{
    protected $current_user_id = 0;

    public function __construct()
    {
        parent::__construct();

        if (!headers_sent())
        {
            header_remove('X-Powered-By');
        }
    }

    public function render_page($content_view, array $view_data = array())
    {
        $view_data['content_view'] = $content_view;
        $view_data['app_name'] = defined('APP_NAME') ? APP_NAME : 'Isi Kulkas Chef';

        if (!isset($view_data['current_user']) && isset($this->ion_auth) && $this->ion_auth->logged_in() === true)
        {
            $view_data['current_user'] = $this->ion_auth->user()->row();
        }

        $this->load->view('inc/header', $view_data);
        $this->load->view($content_view, $view_data);
        $this->load->view('inc/footer', $view_data);
    }

    public function output_json($status = true, $message = '', $data = array())
    {
        $payload = array(
            'status' => (bool)$status,
            'message' => (string)$message,
            'data' => $data,
        );

        $this->output
            ->set_content_type('application/json', 'utf-8')
            ->set_output(json_encode($payload, JSON_UNESCAPED_UNICODE));
    }

    protected function require_login($redirect_to = 'auth/login')
    {
        if (!isset($this->ion_auth))
        {
            $this->load->library('ion_auth');
        }

        if ($this->ion_auth->logged_in() === false)
        {
            if ($this->input->is_ajax_request())
            {
                $this->output->set_status_header(401);
                $this->output_json(false, 'Sesi berakhir. Silakan masuk kembali.');
                exit;
            }

            redirect($redirect_to);
            exit;
        }

        $this->current_user_id = (int)$this->ion_auth->get_user_id();
    }

    protected function require_group($groups, $error_message = 'Anda tidak memiliki hak akses ke halaman ini.')
    {
        $this->require_login();

        if ($this->ion_auth->in_group($groups) === false)
        {
            if ($this->input->is_ajax_request())
            {
                $this->output->set_status_header(403);
                $this->output_json(false, $error_message);
                exit;
            }

            show_error($error_message, 403, 'Akses Ditolak');
            exit;
        }
    }

    protected function require_post()
    {
        if (strtolower($this->input->method()) !== 'post')
        {
            show_404();
            exit;
        }
    }

    protected function get_current_user_id()
    {
        if ($this->current_user_id > 0)
        {
            return $this->current_user_id;
        }

        if (isset($this->ion_auth) && $this->ion_auth->logged_in() === true)
        {
            $this->current_user_id = (int)$this->ion_auth->get_user_id();
        }

        return $this->current_user_id;
    }

    protected function resolve_actor_display_name()
    {
        if (!isset($this->ion_auth))
        {
            return 'Pengguna';
        }

        $user = $this->ion_auth->user()->row();
        if (!empty($user))
        {
            $full_name = trim((string)$user->first_name . ' ' . (string)$user->last_name);
            if ($full_name !== '')
            {
                return format_title_text($full_name);
            }
            if (!empty($user->username))
            {
                return format_title_text($user->username);
            }
        }

        return 'Pengguna';
    }
}
