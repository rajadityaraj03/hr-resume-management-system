<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_model extends CI_Model {
    
    public function authenticate($username, $password) {
        $this->db->where('username', $username);
        $this->db->or_where('email', $username);
        $this->db->where('status', 1);
        $query = $this->db->get('users');
        
        if ($query->num_rows() == 1) {
            $user = $query->row();
            
            // Verify password (assuming you've hashed passwords with password_hash())
            if (password_verify($password, $user->password)) {
                return $user;
            }
        }
        
        return false;
    }
    
    public function update_last_login($user_id) {
        $this->db->where('id', $user_id);
        $this->db->update('users', array('last_login' => date('Y-m-d H:i:s')));
    }
    
    public function get_user($id) {
        return $this->db->get_where('users', array('id' => $id))->row();
    }
}