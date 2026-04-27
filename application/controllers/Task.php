<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Task extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('task_model');
        $this->load->model('user_model');
    }

    public function index() {
        $data['title'] = 'Task Management';
        $data['users'] = ($this->session->userdata('role') == 'admin') ? $this->user_model->get_all() : [];
        $this->render('task/index', $data);
    }

    public function get_data() {
        $user_id = ($this->session->userdata('role') == 'admin') ? null : $this->session->userdata('user_id');
        $search = $this->input->get('search');
        $status = $this->input->get('status');
        
        $tasks = $this->task_model->get_all($user_id, $search, $status);
        $this->output->set_content_type('application/json')->set_output(json_encode([
            'tasks' => $tasks
        ]));
    }

    public function store() {
        $this->form_validation->set_rules('title', 'Title', 'required');
        $this->form_validation->set_rules('deadline', 'Deadline', 'required');

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect('task');
        } else {
            $data = [
                'user_id' => ($this->session->userdata('role') == 'admin') ? $this->input->post('user_id') : $this->session->userdata('user_id'),
                'title' => $this->input->post('title'),
                'description' => $this->input->post('description'),
                'deadline' => $this->input->post('deadline'),
                'status' => 'pending'
            ];
            if ($this->task_model->insert($data)) {
                $this->session->set_flashdata('success', 'Task created successfully');
            } else {
                $error = $this->db->error();
                $this->session->set_flashdata('error', 'Database Error: ' . $error['message']);
            }
            redirect('task');
        }
    }

    public function edit($id) {
        $task = $this->task_model->get_by_id($id);
        echo json_encode($task);
    }

    public function update() {
        $id = $this->input->post('id');
        $this->form_validation->set_rules('title', 'Title', 'required');
        
        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect('task');
        } else {
            $data = [
                'title' => $this->input->post('title'),
                'description' => $this->input->post('description'),
                'deadline' => $this->input->post('deadline'),
                'status' => $this->input->post('status')
            ];
            if ($this->session->userdata('role') == 'admin') {
                $data['user_id'] = $this->input->post('user_id');
            }
            $this->task_model->update($id, $data);
            $this->session->set_flashdata('success', 'Task updated successfully');
            redirect('task');
        }
    }

    public function delete($id) {
        $this->task_model->delete($id);
        $this->session->set_flashdata('success', 'Task deleted successfully');
        redirect('task');
    }
}
