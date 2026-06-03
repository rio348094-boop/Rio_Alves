<?php

class Complaint_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    // Get all complaints
    public function get_all_complaints($limit = NULL, $offset = NULL) {
        $query = $this->db->select('comp.*, c.name as customer_name, js.job_number, s.name as assigned_staff')
                          ->from('complaints comp')
                          ->join('customers c', 'c.id = comp.customer_id')
                          ->join('job_sheets js', 'js.id = comp.job_sheet_id', 'left')
                          ->join('staff s', 's.id = comp.assigned_to', 'left')
                          ->order_by('comp.created_at', 'DESC');
        
        if ($limit) {
            $query->limit($limit, $offset);
        }
        
        return $query->get()->result();
    }

    // Get complaint by ID
    public function get_complaint_by_id($complaint_id) {
        return $this->db->select('comp.*, c.name as customer_name, js.job_number, s.name as assigned_staff')
                        ->from('complaints comp')
                        ->join('customers c', 'c.id = comp.customer_id')
                        ->join('job_sheets js', 'js.id = comp.job_sheet_id', 'left')
                        ->join('staff s', 's.id = comp.assigned_to', 'left')
                        ->where('comp.id', $complaint_id)
                        ->get()->row();
    }

    // Create complaint
    public function create_complaint($data) {
        $this->db->insert('complaints', $data);
        return $this->db->insert_id();
    }

    // Update complaint
    public function update_complaint($complaint_id, $data) {
        return $this->db->where('id', $complaint_id)
                        ->update('complaints', $data);
    }

    // Get open complaints
    public function get_open_complaints() {
        return $this->db->select('*')
                        ->from('complaints')
                        ->where_in('status', ['Open', 'In Progress'])
                        ->order_by('priority', 'DESC')
                        ->get()->result();
    }

    // Get next complaint number
    public function get_next_complaint_number() {
        $this->db->select_max('id');
        $result = $this->db->get('complaints')->row();
        $next_number = ($result->id ? $result->id + 1 : 1);
        return 'COMP-' . str_pad($next_number, 5, '0', STR_PAD_LEFT);
    }
}
