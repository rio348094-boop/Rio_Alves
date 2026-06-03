<?php

class Staff_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    // Get all staff
    public function get_all_staff($limit = NULL, $offset = NULL) {
        $query = $this->db->select('*')
                          ->from('staff')
                          ->where('status', 'Active')
                          ->order_by('name', 'ASC');
        
        if ($limit) {
            $query->limit($limit, $offset);
        }
        
        return $query->get()->result();
    }

    // Get staff by ID
    public function get_staff_by_id($staff_id) {
        return $this->db->select('*')
                        ->from('staff')
                        ->where('id', $staff_id)
                        ->get()->row();
    }

    // Create staff
    public function create_staff($data) {
        $this->db->insert('staff', $data);
        return $this->db->insert_id();
    }

    // Update staff
    public function update_staff($staff_id, $data) {
        return $this->db->where('id', $staff_id)
                        ->update('staff', $data);
    }

    // Get staff by position
    public function get_staff_by_position($position) {
        return $this->db->select('*')
                        ->from('staff')
                        ->where('position', $position)
                        ->where('status', 'Active')
                        ->get()->result();
    }

    // Get technicians
    public function get_technicians() {
        return $this->db->select('*')
                        ->from('staff')
                        ->where('position', 'Technician')
                        ->or_where('position', 'Lead Technician')
                        ->where('status', 'Active')
                        ->get()->result();
    }
}
