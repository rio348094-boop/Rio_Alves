<?php

class Vehicle_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    // Get all vehicles
    public function get_all_vehicles($limit = NULL, $offset = NULL) {
        $query = $this->db->select('vehicles.*, customers.name as customer_name')
                          ->from('vehicles')
                          ->join('customers', 'customers.id = vehicles.customer_id')
                          ->where('vehicles.status', 'Active')
                          ->order_by('vehicles.created_at', 'DESC');
        
        if ($limit) {
            $query->limit($limit, $offset);
        }
        
        return $query->get()->result();
    }

    // Get vehicle by ID
    public function get_vehicle_by_id($vehicle_id) {
        return $this->db->select('vehicles.*, customers.name as customer_name, customers.phone')
                        ->from('vehicles')
                        ->join('customers', 'customers.id = vehicles.customer_id')
                        ->where('vehicles.id', $vehicle_id)
                        ->get()->row();
    }

    // Get vehicle by registration
    public function get_vehicle_by_registration($registration_number) {
        return $this->db->select('*')
                        ->from('vehicles')
                        ->where('registration_number', $registration_number)
                        ->get()->row();
    }

    // Create new vehicle
    public function create_vehicle($data) {
        $this->db->insert('vehicles', $data);
        return $this->db->insert_id();
    }

    // Update vehicle
    public function update_vehicle($vehicle_id, $data) {
        return $this->db->where('id', $vehicle_id)
                        ->update('vehicles', $data);
    }

    // Get vehicles by customer
    public function get_vehicles_by_customer($customer_id) {
        return $this->db->select('*')
                        ->from('vehicles')
                        ->where('customer_id', $customer_id)
                        ->get()->result();
    }
}
