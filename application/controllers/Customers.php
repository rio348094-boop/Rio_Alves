<?php

class Customers extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Customer_model');
        $this->load->model('Vehicle_model');
    }

    public function index() {
        $data['customers'] = $this->Customer_model->get_all_customers();
        
        $this->load->view('templates/header');
        $this->load->view('customers/list', $data);
        $this->load->view('templates/footer');
    }

    public function add() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = array(
                'name' => $this->input->post('name'),
                'email' => $this->input->post('email'),
                'phone' => $this->input->post('phone'),
                'address' => $this->input->post('address'),
                'city' => $this->input->post('city'),
                'state' => $this->input->post('state'),
                'zip_code' => $this->input->post('zip_code'),
                'customer_type' => $this->input->post('customer_type')
            );
            
            $id = $this->Customer_model->create_customer($data);
            
            if ($id) {
                $this->session->set_flashdata('success', 'Customer added successfully');
                redirect('customers');
            } else {
                $this->session->set_flashdata('error', 'Failed to add customer');
            }
        }
        
        $this->load->view('templates/header');
        $this->load->view('customers/add');
        $this->load->view('templates/footer');
    }

    public function edit($customer_id) {
        $data['customer'] = $this->Customer_model->get_customer_by_id($customer_id);
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $update_data = array(
                'name' => $this->input->post('name'),
                'email' => $this->input->post('email'),
                'phone' => $this->input->post('phone'),
                'address' => $this->input->post('address'),
                'city' => $this->input->post('city'),
                'state' => $this->input->post('state'),
                'zip_code' => $this->input->post('zip_code'),
                'customer_type' => $this->input->post('customer_type')
            );
            
            if ($this->Customer_model->update_customer($customer_id, $update_data)) {
                $this->session->set_flashdata('success', 'Customer updated successfully');
                redirect('customers');
            } else {
                $this->session->set_flashdata('error', 'Failed to update customer');
            }
        }
        
        $this->load->view('templates/header');
        $this->load->view('customers/edit', $data);
        $this->load->view('templates/footer');
    }

    public function view($customer_id) {
        $data['customer'] = $this->Customer_model->get_customer_by_id($customer_id);
        $data['vehicles'] = $this->Vehicle_model->get_vehicles_by_customer($customer_id);
        
        $this->load->view('templates/header');
        $this->load->view('customers/view', $data);
        $this->load->view('templates/footer');
    }

    public function search() {
        $search_term = $this->input->get('q');
        $data['customers'] = $this->Customer_model->search_customers($search_term);
        
        $this->load->view('templates/header');
        $this->load->view('customers/list', $data);
        $this->load->view('templates/footer');
    }
}
