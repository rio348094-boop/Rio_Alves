<?php

class Inventory_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    // Get all inventory items
    public function get_all_inventory($limit = NULL, $offset = NULL) {
        $query = $this->db->select('*')
                          ->from('inventory')
                          ->where('status', 'Active')
                          ->order_by('part_name', 'ASC');
        
        if ($limit) {
            $query->limit($limit, $offset);
        }
        
        return $query->get()->result();
    }

    // Get inventory by ID
    public function get_inventory_by_id($inventory_id) {
        return $this->db->select('*')
                        ->from('inventory')
                        ->where('id', $inventory_id)
                        ->get()->row();
    }

    // Get inventory by part code
    public function get_inventory_by_code($part_code) {
        return $this->db->select('*')
                        ->from('inventory')
                        ->where('part_code', $part_code)
                        ->get()->row();
    }

    // Create inventory item
    public function create_inventory($data) {
        $this->db->insert('inventory', $data);
        return $this->db->insert_id();
    }

    // Update inventory
    public function update_inventory($inventory_id, $data) {
        return $this->db->where('id', $inventory_id)
                        ->update('inventory', $data);
    }

    // Update stock
    public function update_stock($inventory_id, $quantity) {
        $item = $this->get_inventory_by_id($inventory_id);
        $new_quantity = $item->quantity_in_stock + $quantity;
        
        return $this->db->where('id', $inventory_id)
                        ->update('inventory', ['quantity_in_stock' => $new_quantity]);
    }

    // Record transaction
    public function record_transaction($data) {
        return $this->db->insert('inventory_transactions', $data);
    }

    // Get low stock items
    public function get_low_stock_items() {
        return $this->db->select('*')
                        ->from('inventory')
                        ->where('quantity_in_stock <=', 'minimum_stock_level', FALSE)
                        ->where('status', 'Active')
                        ->get()->result();
    }

    // Get inventory by category
    public function get_inventory_by_category($category) {
        return $this->db->select('*')
                        ->from('inventory')
                        ->where('category', $category)
                        ->where('status', 'Active')
                        ->get()->result();
    }

    // Search inventory
    public function search_inventory($search_term) {
        return $this->db->select('*')
                        ->from('inventory')
                        ->where('part_code LIKE', '%' . $search_term . '%')
                        ->or_where('part_name LIKE', '%' . $search_term . '%')
                        ->get()->result();
    }
}
