<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin extends MY_Controller {
    
    public function __construct() {
        parent::__construct();
        $this->load->library('Role_filter');
        $this->role_filter->check_login();
        $this->load->model('Dashboard_model');
    }
    
    public function dashboard() {
        $data = array(
            'title' => 'Dashboard',
            'total_staff' => $this->Dashboard_model->get_total_staff(),
            'active_staff' => $this->Dashboard_model->get_active_staff(),
            'recent_staff' => $this->Dashboard_model->get_recent_staff(5),
            'total_resumes' => $this->Dashboard_model->get_total_resumes()
        );
        
        $this->load->view('admin/header', $data);
        $this->load->view('admin/dashboard', $data);
        $this->load->view('admin/footer');
    }
}