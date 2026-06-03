<?php

class Customer_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    // Get all customers
    public function get_all_customers($limit = NULL, $offset = NULL) {
        $query = $this->db->select('*')
                          ->from('customers')
                          ->where('status', 'Active')
                          ->order_by('created_at', 'DESC');
        
        if ($limit) {
            $query->limit($limit, $offset);
        }
        
        return $query->get()->result();
    }

    // Get total customers count
    public function get_customers_count() {
        return $this->db->select('COUNT(*) as count')
                        ->from('customers')
                        ->where('status', 'Active')
                        ->get()->row()->count;
    }

    // Get customer by ID
    public function get_customer_by_id($customer_id) {
        return $this->db->select('*')
                        ->from('customers')
                        ->where('id', $customer_id)
                        ->get()->row();
    }

    // Create new customer
    public function create_customer($data) {
        $this->db->insert('customers', $data);
        return $this->db->insert_id();
    }

    // Update customer
    public function update_customer($customer_id, $data) {
        return $this->db->where('id', $customer_id)
                        ->update('customers', $data);
    }

    // Delete customer
    public function delete_customer($customer_id) {
        return $this->db->where('id', $customer_id)
                        ->delete('customers');
    }

    // Get customer vehicles
    public function get_customer_vehicles($customer_id) {
        return $this->db->select('*')
                        ->from('vehicles')
                        ->where('customer_id', $customer_id)
                        ->where('status', 'Active')
                        ->get()->result();
    }

    // Search customers
    public function search_customers($search_term) {
        return $this->db->select('*')
                        ->from('customers')
                        ->where('name LIKE', '%' . $search_term . '%')
                        ->or_where('email LIKE', '%' . $search_term . '%')
                        ->or_where('phone LIKE', '%' . $search_term . '%')
                        ->get()->result();
    }
}
