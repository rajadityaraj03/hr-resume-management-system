<?php
class Role_filter {
    protected $CI;
    
    public function __construct() {
        $this->CI =& get_instance();
    }
    
    public function check_login() {
        if (!$this->CI->session->userdata('logged_in')) {
            redirect('auth/login');
        }
    }
    
    public function check_role($allowed_roles = array()) {
        $this->check_login();
        
        $user_role = $this->CI->session->userdata('role');
        
        if (!in_array($user_role, $allowed_roles)) {
            $this->CI->session->set_flashdata('error', 'Access denied!');
            redirect('admin/dashboard');
        }
    }
}