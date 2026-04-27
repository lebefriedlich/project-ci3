<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class MY_Controller extends CI_Controller {

    public function __construct() {
        parent::__construct();
        
        // Skip auth check for Auth controller
        if ($this->router->fetch_class() != 'auth') {
            if (!$this->session->userdata('user_id')) {
                redirect('auth/login');
            }
        }
    }

    protected function render($view, $data = []) {
        $this->load->view('layout/header', $data);
        $this->load->view('layout/sidebar', $data);
        $this->load->view($view, $data);
        $this->load->view('layout/footer', $data);
    }
    
    protected function admin_only() {
        if ($this->session->userdata('role') != 'admin') {
            show_error('Access Denied', 403);
        }
    }
}
