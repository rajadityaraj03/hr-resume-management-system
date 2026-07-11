<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Staff extends MY_Controller {
    
    public function __construct() {
        parent::__construct();
        $this->load->library('Role_filter');
        $this->role_filter->check_role(['super_admin', 'hr_admin']);
        $this->load->model('Staff_model');
        $this->load->library('form_validation');
    }
    
    public function index() {
        $data['staff'] = $this->Staff_model->get_all_staff();
        $data['title'] = 'Staff Management';
        
        $this->load->view('admin/header', $data);
        $this->load->view('staff/list', $data);
        $this->load->view('admin/footer');
    }
    
    public function create() {
        $this->form_validation->set_rules('first_name', 'First Name', 'required');
        $this->form_validation->set_rules('last_name', 'Last Name', 'required');
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email|is_unique[staff.email]');
        
        if ($this->form_validation->run() === TRUE) {
            $staff_data = array(
                'employee_id' => $this->input->post('employee_id'),
                'first_name' => $this->input->post('first_name'),
                'last_name' => $this->input->post('last_name'),
                'email' => $this->input->post('email'),
                'phone' => $this->input->post('phone'),
                'department' => $this->input->post('department'),
                'position' => $this->input->post('position'),
                'hire_date' => $this->input->post('hire_date'),
                'salary' => $this->input->post('salary'),
                'address' => $this->input->post('address'),
                'city' => $this->input->post('city'),
                'state' => $this->input->post('state'),
                'zip_code' => $this->input->post('zip_code'),
                'country' => $this->input->post('country'),
                'created_by' => $this->session->userdata('user_id')
            );
            
            $staff_id = $this->Staff_model->create_staff($staff_data);
            
            if ($staff_id) {
                $this->session->set_flashdata('success', 'Staff member added successfully');
                redirect('staff');
            }
        }
        
        $data['title'] = 'Add New Staff';
        $this->load->view('admin/header', $data);
        $this->load->view('staff/create', $data);
        $this->load->view('admin/footer');
    }
    
    public function edit($id) {
        $this->form_validation->set_rules('first_name', 'First Name', 'required');
        $this->form_validation->set_rules('last_name', 'Last Name', 'required');
        
        if ($this->form_validation->run() === TRUE) {
            $staff_data = array(
                'employee_id' => $this->input->post('employee_id'),
                'first_name' => $this->input->post('first_name'),
                'last_name' => $this->input->post('last_name'),
                'phone' => $this->input->post('phone'),
                'department' => $this->input->post('department'),
                'position' => $this->input->post('position'),
                'hire_date' => $this->input->post('hire_date'),
                'salary' => $this->input->post('salary'),
                'address' => $this->input->post('address'),
                'city' => $this->input->post('city'),
                'state' => $this->input->post('state'),
                'zip_code' => $this->input->post('zip_code'),
                'country' => $this->input->post('country')
            );
            
            $this->Staff_model->update_staff($id, $staff_data);
            $this->session->set_flashdata('success', 'Staff member updated successfully');
            redirect('staff');
        }
        
        $data['staff'] = $this->Staff_model->get_staff($id);
        $data['title'] = 'Edit Staff';
        
        $this->load->view('admin/header', $data);
        $this->load->view('staff/edit', $data);
        $this->load->view('admin/footer');
    }
    
    public function delete($id) {
        $this->Staff_model->delete_staff($id);
        $this->session->set_flashdata('success', 'Staff member deleted successfully');
        redirect('staff');
    }
    
    public function view($id) {
        $data['staff'] = $this->Staff_model->get_staff($id);
        $data['title'] = 'View Staff';
        
        $this->load->view('admin/header', $data);
        $this->load->view('staff/view', $data);
        $this->load->view('admin/footer');
    }
}