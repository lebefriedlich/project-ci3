<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Task_model extends CI_Model {

    public function get_all($user_id = null, $search = null, $status = null) {
        $this->db->select('tasks.*, users.name as user_name');
        $this->db->from('tasks');
        $this->db->join('users', 'users.id = tasks.user_id', 'left');
        
        if (!empty($user_id)) {
            $this->db->where('tasks.user_id', intval($user_id));
        }
        
        if ($search) {
            $this->db->group_start();
            $this->db->like('tasks.title', $search);
            $this->db->or_like('tasks.description', $search);
            $this->db->group_end();
        }
        
        if ($status) {
            $this->db->where('tasks.status', $status);
        }
        
        $this->db->order_by('tasks.created_at', 'DESC');
        return $this->db->get()->result();
    }

    public function get_by_id($id) {
        return $this->db->get_where('tasks', ['id' => $id])->row();
    }

    public function insert($data) {
        return $this->db->insert('tasks', $data);
    }

    public function update($id, $data) {
        return $this->db->where('id', $id)->update('tasks', $data);
    }

    public function delete($id) {
        return $this->db->where('id', $id)->delete('tasks');
    }
    
    public function get_stats($user_id = null) {
        $this->db->from('tasks');
        if (!empty($user_id)) {
            $this->db->where('user_id', intval($user_id));
        }
        $total = $this->db->count_all_results('', FALSE);
        
        $this->db->where('status', 'done');
        $done = $this->db->count_all_results('', TRUE);
        
        return [
            'total' => $total,
            'done' => $done,
            'pending' => $total - $done
        ];
    }
}
