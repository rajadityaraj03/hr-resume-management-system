<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Staff_model extends CI_Model {
    
    public function get_all_staff() {
        $this->db->order_by('created_at', 'DESC');
        return $this->db->get('staff')->result();
    }
    
    public function get_staff($id) {
        return $this->db->get_where('staff', array('id' => $id))->row();
    }
    
    public function create_staff($data) {
        $this->db->insert('staff', $data);
        return $this->db->insert_id();
    }
    
    public function update_staff($id, $data) {
        $this->db->where('id', $id);
        return $this->db->update('staff', $data);
    }
    
    public function delete_staff($id) {
        $this->db->where('id', $id);
        return $this->db->delete('staff');
    }
    
    public function get_active_staff() {
        $this->db->where('status', 'active');
        return $this->db->count_all_results('staff');
    }
}