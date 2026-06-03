<?php

class Tools_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    // Get all tools & equipment
    public function get_all_tools($limit = NULL, $offset = NULL) {
        $query = $this->db->select('te.*, s.name as assigned_staff')
                          ->from('tools_equipment te')
                          ->join('staff s', 's.id = te.assigned_to', 'left')
                          ->where('te.status !=', 'Retired')
                          ->order_by('te.equipment_name', 'ASC');
        
        if ($limit) {
            $query->limit($limit, $offset);
        }
        
        return $query->get()->result();
    }

    // Get tool by ID
    public function get_tool_by_id($tool_id) {
        return $this->db->select('*')
                        ->from('tools_equipment')
                        ->where('id', $tool_id)
                        ->get()->row();
    }

    // Create tool
    public function create_tool($data) {
        $this->db->insert('tools_equipment', $data);
        return $this->db->insert_id();
    }

    // Update tool
    public function update_tool($tool_id, $data) {
        return $this->db->where('id', $tool_id)
                        ->update('tools_equipment', $data);
    }

    // Get tools due for maintenance
    public function get_tools_due_for_maintenance() {
        return $this->db->select('*')
                        ->from('tools_equipment')
                        ->where('next_maintenance_date <=', 'NOW()', FALSE)
                        ->where('status !=', 'Retired')
                        ->get()->result();
    }

    // Record maintenance
    public function record_maintenance($data) {
        return $this->db->insert('tools_maintenance', $data);
    }

    // Get maintenance history
    public function get_maintenance_history($tool_id) {
        return $this->db->select('*')
                        ->from('tools_maintenance')
                        ->where('equipment_id', $tool_id)
                        ->order_by('maintenance_date', 'DESC')
                        ->get()->result();
    }
}
