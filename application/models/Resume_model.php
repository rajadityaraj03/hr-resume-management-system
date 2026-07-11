<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Resume_model extends CI_Model {
    
    public function get_all_resumes() {
        $this->db->order_by('created_at', 'DESC');
        return $this->db->get('resume_parse')->result();
    }
    
    public function get_resumes_by_staff($staff_id) {
        $this->db->where('staff_id', $staff_id);
        $this->db->order_by('upload_date', 'DESC');
        return $this->db->get('resumes')->result();
    }
    
    public function get_resume($id) {
        return $this->db->get_where('resume_parse', array('id' => $id))->row();
    }
    
    public function save_resume($data) {
        return $this->db->insert('resumes', $data);
    }
    
    public function delete_resume($id) {
        $this->db->where('id', $id);
        return $this->db->delete('resume_parse');
    }
    
    public function update_resume($id, $data) {
        $this->db->where('id', $id);
        return $this->db->update('resume_parse', $data);
    }
}