<?php
defined('BASEPATH') OR exit('No direct script access allowed');
use Smalot\PdfParser\Parser;

class Resume_parse extends MY_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Resume_parse_model');
        $this->load->model('Resume_model');
        $this->load->helper(['form', 'url']);
    }

    public function index()
    {
        $data['title'] = 'Upload Resume';
        
        $this->load->view('admin/header', $data);
        $this->load->view('resume_form');
        $this->load->view('admin/footer');
    }
    
    public function manually()
    {
        $data['title'] = 'Add Resume';
        
        $resume = $this->Resume_model->get_resume($id);

        $education = json_decode($resume->education, true);
        $experience = json_decode($resume->experience, true);
        
        $data['education']  = $education ?: [];
        $data['experience'] = $experience ?: [];
        
        $this->load->view('admin/header', $data);
        $this->load->view('resume_form_manually');
        $this->load->view('admin/footer');
    }

    public function process()
    {
        if (empty($_FILES['resume']['name'])) {
            show_error('No file uploaded');
        }
    
        /* Upload config */
        $uploadPath = FCPATH . 'uploads/';
        if (!is_dir($uploadPath)) {
            mkdir($uploadPath, 0775, true);
        }
    
        if (!is_writable($uploadPath)) {
            show_error('Upload directory is not writable');
        }
    
        $fileName = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', $_FILES['resume']['name']);
        $filePath = $uploadPath . $fileName;
    
        if (!move_uploaded_file($_FILES['resume']['tmp_name'], $filePath)) {
            show_error('File upload failed');
        }
    
        /* ✅ PDF TEXT EXTRACTION (NO EXEC) */
        try {
            $parser = new Parser();
            $pdf = $parser->parseFile($filePath);
            $resumeText = $pdf->getText();
        } catch (Exception $e) {
            log_message('error', 'PDF parsing error: ' . $e->getMessage());
            show_error('Unable to read PDF');
        }
    
        if (empty(trim($resumeText))) {
            show_error('PDF contains no readable text (possibly scanned)');
        }
    
        /* AI Parsing */
        $parsedData = $this->parseWithAI($resumeText);
    
        /* Save to DB */
        $resume_id = $this->Resume_parse_model->saveResume($parsedData, $resumeText);
        
        if ($resume_id) {
            $this->session->set_flashdata('success', 'Resume uploaded successfully');
            redirect('resume_parse/edit/'.$resume_id);
        } else {
            $this->session->set_flashdata('error', 'Failed to save resume');
        }

    }


    private function parseWithAI($resumeText)
    {
        $apiKey = "sk-95430c5c0c3c43b3a81649e556799329";

        $payload = [
            "model" => "deepseek-chat",
            "messages" => [
                [
                    "role" => "system",
                    "content" => "You are a resume parser. Return ONLY valid JSON. No explanations."
                ],
                [
                    "role" => "user",
                    "content" => "Extract the following fields from this resume and return STRICT JSON only:
        {
          \"name\": \"\",
          \"email\": \"\",
          \"phone\": \"\",
          \"address\": \"\",
          \"skills\": [],
          \"experience\": [],
          \"education\": []
        }

        Resume text:
        $resumeText"
                ]
            ],
            "temperature" => 0
        ];

        $ch = curl_init("https://api.deepseek.com/chat/completions");
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_HTTPHEADER => [
                "Authorization: Bearer $apiKey",
                "Content-Type: application/json"
            ],
            CURLOPT_POSTFIELDS => json_encode($payload)
        ]);

        $response = curl_exec($ch);
        curl_close($ch);

        $result = json_decode($response, true);
        $json = $result['choices'][0]['message']['content'] ?? '';

        $json = preg_replace('/```json|```/', '', $json);
        $data = json_decode($json, true);

        if (!$data) {
            show_error('AI parsing failed');
        }

        return $data;
    }
    
     /* =========================
       SAVE MANUAL RESUME
    ==========================*/
     public function save_manual()
    {
        $resume_id = $this->Resume_parse_model->insert_resume($this->input->post());

        if ($resume_id) {
            $this->session->set_flashdata('success', 'Resume uploaded successfully');
             redirect('resume_parse/edit/'.$resume_id);
        } else {
            $this->session->set_flashdata('error','Unable to save resume');
            redirect('resume_parse/add');
        }
    }

    /* =========================
       EDIT FORM
    ========================== */
    public function edit($id)
    {
        
        $data['title']  = 'Edit Resume';
        
        $data['resume']     = $this->Resume_parse_model->get_resume($id);
        $data['education']  = $this->Resume_parse_model->get_education($id);
        $data['experience'] = $this->Resume_parse_model->get_experience($id);
        
        // echo "<pre>"; print_r($data['experience']);
        // die("kkkk");
        
        $this->load->view('admin/header', $data);
        $this->load->view('resume_form_manually', $data);
        $this->load->view('admin/footer');
    }

    /* =========================
       UPDATE RESUME
    ========================== */
    public function update($id)
    {
        // echo '<pre>'; print_r($this->input->post()); exit;
        
        $updated = $this->Resume_parse_model->update_resume($id, $this->input->post());

        if ($updated) {
            $this->session->set_flashdata('success','Resume updated successfully');
        } else {
            $this->session->set_flashdata('error','Update failed');
        }

        // redirect('resume_parse/edit/'.$id);
        redirect('resume/talent_pool');
    }
    
    
     public function fetch_cities()
    {
        $search = $this->input->get('q'); // Select2 sends `q`

        $this->db->like('city_name', $search);
        $query = $this->db->get('cities')->result();

        $data = [];
        foreach ($query as $row) {
            $data[] = [
                'id'   => $row->city_name,
                'text' => $row->city_name
            ];
        }

        echo json_encode($data);
    }
    
    // NEW: Fetch state by city
    public function fetch_state_by_city()
    {
        $city = $this->input->post('city');

        $this->db->where('city_name', $city);
        $row = $this->db->get('cities')->row();

        echo json_encode([
            'state' => $row ? $row->state_name : ''
        ]);
    }
    
    // NEW: Fetch only state
    public function fetch_states()
    {
        $q = $this->input->get('q');
    
        $this->db->distinct();
        $this->db->select('state_name');
        $this->db->like('state_name', $q);
        $states = $this->db->get('cities')->result();
    
        $result = [];
    
        foreach ($states as $s) {
            $result[] = [
                'id' => $s->state_name,
                'text' => $s->state_name
            ];
        }
    
        echo json_encode($result);
    }

    

}
