<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Resume extends MY_Controller {
    
    public function __construct() {
        parent::__construct();
        $this->load->library('Role_filter');
        $this->role_filter->check_role(['super_admin', 'hr_admin']);
        $this->load->model('Resume_model');
        $this->load->model('Resume_parse_model');
        $this->load->model('Staff_model');
        $this->load->library('upload');
    }
    
    public function index($staff_id = null) {
        if ($staff_id) {
            $data['resumes'] = $this->Resume_model->get_resumes_by_staff($staff_id);
            $data['staff'] = $this->Staff_model->get_staff($staff_id);
        } else {
            $data['resumes'] = $this->Resume_model->get_all_resumes();
        }
        
        $data['title'] = 'Resume Management';
        
        $this->load->view('admin/header', $data);
        $this->load->view('resume/list', $data);
        $this->load->view('admin/footer');
    }
    
    public function upload($staff_id) {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $config['upload_path'] = './uploads/resumes/';
            $config['allowed_types'] = 'pdf|doc|docx';
            $config['max_size'] = 2048; // 2MB
            $config['encrypt_name'] = TRUE;
            
            $this->upload->initialize($config);
            
            if ($this->upload->do_upload('resume_file')) {
                $upload_data = $this->upload->data();
                
                $resume_data = array(
                    'staff_id' => $staff_id,
                    'file_name' => $upload_data['file_name'],
                    'original_name' => $upload_data['orig_name'],
                    'file_path' => $upload_data['full_path'],
                    'file_size' => $upload_data['file_size'],
                    'file_type' => $upload_data['file_type'],
                    'uploaded_by' => $this->session->userdata('user_id')
                );
                
                $this->Resume_model->save_resume($resume_data);
                $this->session->set_flashdata('success', 'Resume uploaded successfully');
                redirect('resume/index/' . $staff_id);
            } else {
                $this->session->set_flashdata('error', $this->upload->display_errors());
            }
        }
        
        $data['staff'] = $this->Staff_model->get_staff($staff_id);
        $data['title'] = 'Upload Resume';
        
        $this->load->view('admin/header', $data);
        $this->load->view('admin/sidebar');
        $this->load->view('resume/upload', $data);
        $this->load->view('admin/footer');
    }
    
    public function download($id) {
        $resume = $this->Resume_model->get_resume($id);
        
        if ($resume && file_exists($resume->file_path)) {
            $this->load->helper('download');
            force_download($resume->original_name, file_get_contents($resume->file_path));
        } else {
            $this->session->set_flashdata('error', 'File not found');
            redirect('resume');
        }
    }
    
    public function delete($id) {
        $resume = $this->Resume_model->get_resume($id);
        
        if ($resume) {
            if (file_exists($resume->file_path)) {
                unlink($resume->file_path);
            }
            
            $this->Resume_model->delete_resume($id);
            $this->session->set_flashdata('success', 'Resume deleted successfully');
        }
        
        redirect('resume');
    }

    public function view($id) {
        $data['resume_data'] = $this->Resume_model->get_resume($id);
        $data['title'] = 'View Resume';

        // echo $this->db->last_query(); 
        // echo "<pre>"; print_r($data);
        
        $this->load->view('admin/header', $data);
        $this->load->view('resume/view', $data);
        $this->load->view('admin/footer');
    }
    
    public function edit($id) {
        $this->form_validation->set_rules('department', 'Department', 'required');
        $this->form_validation->set_rules('position', 'Position', 'required');
        $this->form_validation->set_rules('status', 'Status', 'required');
        
        if ($this->form_validation->run() === TRUE) {
            $resume_data = array(
                // 'employee_id' => $this->input->post('employee_id'),
                'department' => $this->input->post('department'),
                'position' => $this->input->post('position'),
                'status' => $this->input->post('status')
            );
            
            $this->Resume_model->update_resume($id, $resume_data);
            // echo $this->db->last_query();
            // die("okkk");
            $this->session->set_flashdata('success', 'Resume updated successfully');
            redirect('resume');
        }
        
        $data['resume_data'] = $this->Resume_model->get_resume($id);
        $data['title'] = 'Edit Resume';
        
        $this->load->view('admin/header', $data);
        $this->load->view('resume/edit', $data);
        $this->load->view('admin/footer');
    }
 
    public function talent_pool()
    {
        $data['title'] = 'Resume Management';
        
        $filters = $this->input->post();
        
        $resume = $this->Resume_model->get_resume($id);
        
        $data['total_results']    = $this->Resume_parse_model->count_all();
        $data['filtered_results'] = $this->Resume_parse_model->count_filtered($filters);
        
        $this->load->view('admin/header', $data);
        $this->load->view('resume/talent_pool');
        $this->load->view('admin/footer');
    }
    
    public function fetch_list()
    {
        $filters = $this->input->post(NULL, true); 
    
        $resumes = $this->Resume_parse_model->get_filtered($filters);
    
        if (!is_array($resumes)) {
            $resumes = [];
        }
        
        foreach ($resumes as &$resume) {
        
            if (!isset($resume['id'])) continue;
        
            $id = $resume['id'];
        
            $resume['education'] =
                $this->Resume_parse_model->get_education($id) ?? [];
        
            $resume['experience'] =
                $this->Resume_parse_model->get_experience($id) ?? [];
        }
        unset($resume);
        
        $data['resumes'] = $resumes;
        
        $this->load->view('resume/_card', $data);
    }
    
    public function preview($id)
    {
        $data['resume']     = $this->Resume_parse_model->get_resume($id);
        $data['education']  = $this->Resume_parse_model->get_education($id);
        $data['experience'] = $this->Resume_parse_model->get_experience($id);
    
        $this->load->view('resume/_preview', $data);
    }

}