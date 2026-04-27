<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Profile extends MY_Controller {

    public function __construct() {
        parent::__construct();
        if ($this->session->userdata('role') == 'admin') {
            redirect('dashboard');
        }
        $this->load->model('user_model');
    }

    public function index() {
        $data['title'] = 'My Profile';
        $data['user'] = $this->user_model->get_by_id($this->session->userdata('user_id'));
        $this->render('profile/index', $data);
    }

    public function update() {
        $id = $this->session->userdata('user_id');
        $user = $this->user_model->get_by_id($id);

        $this->form_validation->set_rules('name', 'Name', 'required');
        
        // Only check unique email if it changed
        if ($this->input->post('email') != $user->email) {
            $this->form_validation->set_rules('email', 'Email', 'required|valid_email|is_unique[users.email]');
        } else {
            $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
        }

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', validation_errors());
        } else {
            $data = [
                'name' => $this->input->post('name'),
                'email' => $this->input->post('email')
            ];

            if ($this->input->post('password')) {
                $data['password'] = $this->input->post('password');
            }

            $this->user_model->update($id, $data);
            
            // Update session data
            $this->session->set_userdata('name', $data['name']);
            $this->session->set_userdata('email', $data['email']);

            $this->session->set_flashdata('success', 'Profile updated successfully');
        }
        redirect('profile');
    }
}
