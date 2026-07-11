<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard_model extends CI_Model {
    
    public function get_total_staff() {
        return $this->db->count_all('staff');
    }
    
    public function get_active_staff() {
        $this->db->where('status', 'active');
        return $this->db->count_all_results('staff');
    }
    
    public function get_recent_staff($limit = 5) {
        $this->db->order_by('created_at', 'DESC');
        $this->db->limit($limit);
        return $this->db->get('staff')->result();
    }
    
    public function get_total_resumes() {
        return $this->db->count_all('resumes');
    }
}