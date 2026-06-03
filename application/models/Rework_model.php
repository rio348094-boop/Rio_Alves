<?php

class Rework_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    // Get all reworks
    public function get_all_rework($limit = NULL, $offset = NULL) {
        $query = $this->db->select('rw.*, js.job_number, comp.complaint_number, s.name as assigned_staff')
                          ->from('rework rw')
                          ->join('job_sheets js', 'js.id = rw.original_job_id')
                          ->join('complaints comp', 'comp.id = rw.complaint_id', 'left')
                          ->join('staff s', 's.id = rw.assigned_staff_id', 'left')
                          ->order_by('rw.created_at', 'DESC');
        
        if ($limit) {
            $query->limit($limit, $offset);
        }
        
        return $query->get()->result();
    }

    // Get rework by ID
    public function get_rework_by_id($rework_id) {
        return $this->db->select('rw.*, js.job_number, comp.complaint_number, s.name as assigned_staff')
                        ->from('rework rw')
                        ->join('job_sheets js', 'js.id = rw.original_job_id')
                        ->join('complaints comp', 'comp.id = rw.complaint_id', 'left')
                        ->join('staff s', 's.id = rw.assigned_staff_id', 'left')
                        ->where('rw.id', $rework_id)
                        ->get()->row();
    }

    // Create rework
    public function create_rework($data) {
        $this->db->insert('rework', $data);
        return $this->db->insert_id();
    }

    // Update rework
    public function update_rework($rework_id, $data) {
        return $this->db->where('id', $rework_id)
                        ->update('rework', $data);
    }

    // Get next rework number
    public function get_next_rework_number() {
        $this->db->select_max('id');
        $result = $this->db->get('rework')->row();
        $next_number = ($result->id ? $result->id + 1 : 1);
        return 'RW-' . str_pad($next_number, 5, '0', STR_PAD_LEFT);
    }
}
