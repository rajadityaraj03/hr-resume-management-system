<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Resume_parse_model extends CI_Model {

    public function saveResume($data, $rawText)
    {
        /* ---------- MASTER TABLE INSERT ---------- */
        $master = [
            'name'       => $data['name'] ?? '',
            'email'      => $data['email'] ?? '',
            'phone'      => $data['phone'] ?? '',
            'address'    => $data['address'] ?? '',
            'skills'     => json_encode($data['skills'] ?? []),
            // 'education'   => json_encode($data['education'] ?? []),
            // 'experience'   => json_encode($data['experience'] ?? []),
            // 'raw_text'   => $rawText,
            'created_at' => date('Y-m-d H:i:s')
        ];
    
        $this->db->insert('resume_parse', $master);
    
        /* ✅ GET LAST INSERT ID */
        $resume_id = $this->db->insert_id();
    
        if (!$resume_id) return false;
    
        /* ---------- EDUCATION INSERT ---------- */
        if (!empty($data['education'])) {
        
            foreach ($data['education'] as $edu) {
        
                // ✅ CASE 1: If education is string
                if (is_string($edu)) {
        
                    $education = [
                        'resume_id' => $resume_id,
                        'degree'    => $edu,
                        'institution'   => '',
                        'year'      => ''
                    ];
        
                    $this->db->insert('resume_education', $education);
                }
        
                // ✅ CASE 2: If education is structured array
                elseif (is_array($edu)) {
        
                    if (empty($edu['degree'])) continue;
        
                    $education = [
                        'resume_id' => $resume_id,
                        'degree'    => $edu['degree'] ?? '',
                        'institution'   => $edu['institution'] ?? '',
                        'year'      => $edu['year'] ?? ''
                    ];
        
                    $this->db->insert('resume_education', $education);
                }
            }
        }

    
        /* ---------- EXPERIENCE INSERT ---------- */
        if (!empty($data['experience'])) {
        
            foreach ($data['experience'] as $exp) {
        
                // ✅ CASE 1: If experience is string
                if (is_string($exp)) {
        
                    $experience = [
                        'resume_id' => $resume_id,
                        'company'   => '',
                        'title'     => '',
                        'period'      => $exp,
                        'description'  => ''
                    ];
        
                    $this->db->insert('resume_experience', $experience);
                }
        
                // ✅ CASE 2: Structured format
                elseif (is_array($exp)) {
        
                    $experience = [
                        'resume_id' => $resume_id,
                        'company'   => $exp['company'] ?? '',
                        'title'      => $exp['title'] ?? '',
                        'period'  => $exp['period'] ?? '',
                        'description' => $exp['description'] ?? ''
                    ];
        
                    $this->db->insert('resume_experience', $experience);
                }
            }
        }

    
        return $resume_id;
    }

    
   protected $table = 'resume_parse';
 
   public function insert($data)
    {
        return $this->db->insert($this->table, $data);
    }

    public function getAll()
    {
        return $this->db->order_by('id','DESC')->get($this->table)->result();
    }

    public function getById($id)
    {
        return $this->db->where('id',$id)->get($this->table)->row();
    }

    public function update($id, $data)
    {
        return $this->db->where('id',$id)->update($this->table, $data);
    }
    
    public function insert_resume($post)
    {
        $this->db->trans_start();

        /* MASTER */
        $resumeData = [
            'name'       => $this->input->post('name'),
            'phone'      => $this->input->post('phone'),
            'whatsapp_no'      => $this->input->post('whatsapp_no'),
            'email'      => $this->input->post('email'),
            'address'    => $this->input->post('address'),
            'skills'     => json_encode(explode(',', $this->input->post('skills'))),
            'city'  => $this->input->post('city'),
            'state'  => $this->input->post('state'),
            'pincode'  => $this->input->post('pincode'),
            // 'education'  => $this->input->post('education'),
            'total_experience' => $this->input->post('total_experience'),
            'qualification' => $this->input->post('qualification'),
            'communication_skill' => $this->input->post('communication_skill'),
            'current_ctc'  => $this->input->post('current_ctc'),
            'current_designation'  => $this->input->post('current_designation'),
            'expected_salary' => $this->input->post('expected_salary'),
            'notice_period' => $this->input->post('notice_period'),
            'remarks' => $this->input->post('remarks'),
            'sources' => $this->input->post('sources'),
            'department' => $this->input->post('department'),
            'position'   => $this->input->post('position'),
            'status'     => 'manual'
        ];

        $this->db->insert('resume_parse', $resumeData);
        $resume_id = $this->db->insert_id();

        /* EDUCATION */
        if (!empty($post['education'])) {
            foreach ($post['education'] as $edu) {
                if (empty($edu['degree'])) continue;

                $this->db->insert('resume_education', [
                    'resume_id'  => $resume_id,
                    'degree'     => $edu['degree'],
                    'institution'=> $edu['institution'],
                    'year'       => $edu['year']
                ]);
            }
        }

        /* EXPERIENCE */
        if (!empty($post['experience'])) {
            foreach ($post['experience'] as $exp) {
                if (empty($exp['title'])) continue;

                $this->db->insert('resume_experience', [
                    'resume_id'   => $resume_id,
                    'title'       => $exp['title'],
                    'company'     => $exp['company'],
                    'period'      => $exp['period'],
                    'description' => $exp['description']
                ]);
            }
        }

        $this->db->trans_complete();
        return $resume_id;
    }

    /* =========================
       UPDATE RESUME (RESET CHILD)
    ========================== */
    public function update_resume($id, $post)
    {
        $this->db->trans_start();

        /* MASTER */
        $this->db->where('id', $id)->update('resume_parse', [
            'name'       => $this->input->post('name'),
            'phone'      => $this->input->post('phone'),
            'whatsapp_no'      => $this->input->post('whatsapp_no'),
            'email'      => $this->input->post('email'),
            'address'    => $this->input->post('address'),
            'skills'     => json_encode(explode(',', $this->input->post('skills'))),
            'city'  => $this->input->post('city'),
            'state'  => $this->input->post('state'),
            'pincode'  => $this->input->post('pincode'),
            // 'education'  => $this->input->post('education'),
            'total_experience' => $this->input->post('total_experience'),
            'qualification' => $this->input->post('qualification'),
            'communication_skill' => $this->input->post('communication_skill'),
            'current_ctc'  => $this->input->post('current_ctc'),
            'current_designation'  => $this->input->post('current_designation'),
            'expected_salary' => $this->input->post('expected_salary'),
            'notice_period' => $this->input->post('notice_period'),
            'remarks' => $this->input->post('remarks'),
            'sources' => $this->input->post('sources'),
            'department' => $this->input->post('department'),
            'position'   => $this->input->post('position'),
            'status'     => 'manual'
        ]);

        /* RESET EDUCATION */
        $this->db->where('resume_id', $id)->delete('resume_education');

        if (!empty($post['education'])) {
            foreach ($post['education'] as $edu) {
                if (empty($edu['degree'])) continue;

                $this->db->insert('resume_education', [
                    'resume_id'  => $id,
                    'degree'     => $edu['degree'],
                    'institution'=> $edu['institution'],
                    'year'       => $edu['year']
                ]);
            }
        }

        /* RESET EXPERIENCE */
        $this->db->where('resume_id', $id)->delete('resume_experience');

        if (!empty($post['experience'])) {
            foreach ($post['experience'] as $exp) {
                // if (empty($exp['title'])) continue;

                $this->db->insert('resume_experience', [
                    'resume_id'   => $id,
                    'title'       => $exp['title'],
                    'company'     => $exp['company'],
                    'period'      => $exp['period'],
                    'description' => $exp['description']
                ]);
            }
        }

        $this->db->trans_complete();
        return true;
    }

    /* =========================
       FETCH METHODS
    ========================== */
    public function get_resume($id)
    {
        return $this->db->get_where('resume_parse', ['id' => $id])->row();
    }

    public function get_education($id)
    {
        return $this->db->get_where('resume_education', ['resume_id' => $id])->result();
    }

    public function get_experience($id)
    {
        return $this->db->get_where('resume_experience', ['resume_id' => $id])->result();
    }


    public function get_filtered($f)
    {
        if (!empty($f['keyword'])) {
            $this->db->like('name', $f['keyword']);
        }
    
        if (!empty($f['city'])) {
            $this->db->like('city', $f['city']);
        }
        
        if (!empty($f['state'])) {
            $this->db->like('state', $f['state']);
        }
        
        if (!empty($f['designation'])) {
            $this->db->like('current_designation', $f['designation']);
        }
    
        if (!empty($f['skills'])) {
            $this->db->like('skills', $f['skills']);
        }
        
        if (!empty($f['pincode'])) {
            $this->db->like('pincode', $f['pincode']);
        }
        
        if (!empty($f['ctc'])) {
            $this->db->like('current_ctc', $f['ctc']);
        }
    
        if (!empty($f['experience'])) {
            $this->db->where('experience >=', $f['experience']);
        }
    
        
        $this->db->order_by('id', 'DESC');
    
        return $this->db->get('resume_parse')->result_array();
    }
    
    public function count_all()
    {
        return $this->db->count_all('resume_parse');
    }
    
    public function count_filtered($f)
    {
        if (!empty($f['status'])) {
            $this->db->where('status', $f['status']);
        }
    
        if (!empty($f['city'])) {
            $this->db->like('city', $f['city']);
        }
    
        if (!empty($f['state'])) {
            $this->db->like('state', $f['state']);
        }
    
        if (!empty($f['designation'])) {
            $this->db->like('designation', $f['designation']);
        }
    
        if (!empty($f['skills'])) {
            $this->db->like('skills', $f['skills']);
        }
        
        if (!empty($f['pincode'])) {
            $this->db->like('pincode', $f['pincode']);
        }
        
        if (!empty($f['ctc'])) {
            $this->db->like('current_ctc', $f['ctc']);
        }
    
        if (!empty($f['experience'])) {
            $this->db->where('experience >=', $f['experience']);
        }
    
        return $this->db->count_all_results('resumes');
    }
}
