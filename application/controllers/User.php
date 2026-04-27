<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->admin_only();
        $this->load->model('user_model');
    }

    public function index() {
        $data['users'] = $this->user_model->get_all();
        $data['title'] = 'User Management';
        $this->render('user/index', $data);
    }

    public function store() {
        $this->form_validation->set_rules('name', 'Name', 'required');
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email|is_unique[users.email]');
        $this->form_validation->set_rules('password', 'Password', 'required|min_length[6]');
        $this->form_validation->set_rules('role', 'Role', 'required');

        if ($this->form_validation->run() == FALSE) {
            $this->output->set_content_type('application/json')->set_output(json_encode([
                'status' => 'error',
                'message' => validation_errors()
            ]));
        } else {
            $data = [
                'name' => $this->input->post('name'),
                'email' => $this->input->post('email'),
                'password' => $this->input->post('password'),
                'role' => $this->input->post('role')
            ];
            $this->user_model->insert($data);
            $this->output->set_content_type('application/json')->set_output(json_encode([
                'status' => 'success',
                'message' => 'User created successfully'
            ]));
        }
    }

    public function edit($id) {
        $user = $this->user_model->get_by_id($id);
        echo json_encode($user);
    }

    public function update() {
        $id = $this->input->post('id');
        $this->form_validation->set_rules('name', 'Name', 'required');
        $this->form_validation->set_rules('role', 'Role', 'required');
        
        if ($this->form_validation->run() == FALSE) {
            $this->output->set_content_type('application/json')->set_output(json_encode([
                'status' => 'error',
                'message' => validation_errors()
            ]));
        } else {
            $data = [
                'name' => $this->input->post('name'),
                'role' => $this->input->post('role')
            ];
            if ($this->input->post('password')) {
                $data['password'] = $this->input->post('password');
            }
            $this->user_model->update($id, $data);
            $this->output->set_content_type('application/json')->set_output(json_encode([
                'status' => 'success',
                'message' => 'User updated successfully'
            ]));
        }
    }

    public function delete($id) {
        $this->user_model->delete($id);
        $this->output->set_content_type('application/json')->set_output(json_encode([
            'status' => 'success',
            'message' => 'User deleted successfully'
        ]));
    }
}
