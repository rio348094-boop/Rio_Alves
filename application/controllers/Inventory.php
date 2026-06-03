<?php

class Inventory extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Inventory_model');
    }

    public function index() {
        $data['inventory'] = $this->Inventory_model->get_all_inventory();
        
        $this->load->view('templates/header');
        $this->load->view('inventory/list', $data);
        $this->load->view('templates/footer');
    }

    public function add() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = array(
                'part_code' => $this->input->post('part_code'),
                'part_name' => $this->input->post('part_name'),
                'description' => $this->input->post('description'),
                'category' => $this->input->post('category'),
                'quantity_in_stock' => $this->input->post('quantity_in_stock'),
                'minimum_stock_level' => $this->input->post('minimum_stock_level'),
                'maximum_stock_level' => $this->input->post('maximum_stock_level'),
                'unit_cost' => $this->input->post('unit_cost'),
                'selling_price' => $this->input->post('selling_price')
            );
            
            $id = $this->Inventory_model->create_inventory($data);
            
            if ($id) {
                $this->session->set_flashdata('success', 'Inventory item added');
                redirect('inventory');
            }
        }
        
        $this->load->view('templates/header');
        $this->load->view('inventory/add');
        $this->load->view('templates/footer');
    }

    public function low_stock() {
        $data['inventory'] = $this->Inventory_model->get_low_stock_items();
        
        $this->load->view('templates/header');
        $this->load->view('inventory/low_stock', $data);
        $this->load->view('templates/footer');
    }
}
