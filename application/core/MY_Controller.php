<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class MY_Controller extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
        
        // Load auth helper
        $this->load->helper('auth');
        
        // Check if user is logged in (for all controllers except Auth)
        if (!$this->is_auth_controller()) {
            $this->check_login();
        }
    }
    
    private function is_auth_controller() {
        $controller = $this->router->fetch_class();
        return ($controller == 'auth');
    }
    
    protected function check_login() {
        if (!$this->session->userdata('logged_in')) {
            redirect('auth/login');
        }
    }
    
    protected function check_role($allowed_roles) {
        $this->check_login();
        
        $user_role = $this->session->userdata('role');
        
        if (!in_array($user_role, $allowed_roles)) {
            $this->session->set_flashdata('error', 'Access denied!');
            redirect('admin/dashboard');
        }
    }
}