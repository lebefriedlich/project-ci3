<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('task_model');
    }

    public function index() {
        $user_id = ($this->session->userdata('role') == 'admin') ? null : $this->session->userdata('user_id');
        $data['stats'] = $this->task_model->get_stats($user_id);
        $data['title'] = 'Dashboard';
        $this->render('dashboard/index', $data);
    }
}
