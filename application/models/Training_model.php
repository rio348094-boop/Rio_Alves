<?php

class Training_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    // Get all training records
    public function get_all_training($limit = NULL, $offset = NULL) {
        $query = $this->db->select('st.*, s.name as staff_name')
                          ->from('staff_training st')
                          ->join('staff s', 's.id = st.staff_id')
                          ->order_by('st.created_at', 'DESC');
        
        if ($limit) {
            $query->limit($limit, $offset);
        }
        
        return $query->get()->result();
    }

    // Get training by ID
    public function get_training_by_id($training_id) {
        return $this->db->select('st.*, s.name as staff_name')
                        ->from('staff_training st')
                        ->join('staff s', 's.id = st.staff_id')
                        ->where('st.id', $training_id)
                        ->get()->row();
    }

    // Create training record
    public function create_training($data) {
        $this->db->insert('staff_training', $data);
        return $this->db->insert_id();
    }

    // Update training
    public function update_training($training_id, $data) {
        return $this->db->where('id', $training_id)
                        ->update('staff_training', $data);
    }

    // Get staff training records
    public function get_staff_training($staff_id) {
        return $this->db->select('*')
                        ->from('staff_training')
                        ->where('staff_id', $staff_id)
                        ->order_by('end_date', 'DESC')
                        ->get()->result();
    }

    // Get certifications due for renewal
    public function get_certifications_due_for_renewal() {
        return $this->db->select('st.*, s.name as staff_name')
                        ->from('staff_training st')
                        ->join('staff s', 's.id = st.staff_id')
                        ->where('st.renewal_date <=', 'DATE_ADD(NOW(), INTERVAL 30 DAY)', FALSE)
                        ->where('st.renewal_date >=', 'NOW()', FALSE)
                        ->get()->result();
    }
}
