<?php

class JobSheet_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    // Get all job sheets
    public function get_all_job_sheets($limit = NULL, $offset = NULL) {
        $query = $this->db->select('js.*, c.name as customer_name, v.registration_number, s.name as staff_name')
                          ->from('job_sheets js')
                          ->join('customers c', 'c.id = js.customer_id')
                          ->join('vehicles v', 'v.id = js.vehicle_id')
                          ->join('staff s', 's.id = js.assigned_staff_id', 'left')
                          ->order_by('js.created_at', 'DESC');
        
        if ($limit) {
            $query->limit($limit, $offset);
        }
        
        return $query->get()->result();
    }

    // Get job sheet by ID
    public function get_job_sheet_by_id($job_id) {
        return $this->db->select('js.*, c.name as customer_name, v.registration_number, s.name as staff_name')
                        ->from('job_sheets js')
                        ->join('customers c', 'c.id = js.customer_id')
                        ->join('vehicles v', 'v.id = js.vehicle_id')
                        ->join('staff s', 's.id = js.assigned_staff_id', 'left')
                        ->where('js.id', $job_id)
                        ->get()->row();
    }

    // Create job sheet
    public function create_job_sheet($data) {
        $this->db->insert('job_sheets', $data);
        return $this->db->insert_id();
    }

    // Update job sheet
    public function update_job_sheet($job_id, $data) {
        return $this->db->where('id', $job_id)
                        ->update('job_sheets', $data);
    }

    // Get job items
    public function get_job_items($job_id) {
        return $this->db->select('*')
                        ->from('job_items')
                        ->where('job_sheet_id', $job_id)
                        ->get()->result();
    }

    // Add job item
    public function add_job_item($data) {
        return $this->db->insert('job_items', $data);
    }

    // Get jobs by status
    public function get_jobs_by_status($status) {
        return $this->db->select('*')
                        ->from('job_sheets')
                        ->where('status', $status)
                        ->order_by('created_at', 'DESC')
                        ->get()->result();
    }

    // Get jobs by assigned staff
    public function get_jobs_by_staff($staff_id) {
        return $this->db->select('*')
                        ->from('job_sheets')
                        ->where('assigned_staff_id', $staff_id)
                        ->where('status !=', 'Completed')
                        ->order_by('priority', 'DESC')
                        ->get()->result();
    }

    // Get next job number
    public function get_next_job_number() {
        $this->db->select_max('id');
        $result = $this->db->get('job_sheets')->row();
        $next_number = ($result->id ? $result->id + 1 : 1);
        return 'JOB-' . str_pad($next_number, 5, '0', STR_PAD_LEFT);
    }
}
