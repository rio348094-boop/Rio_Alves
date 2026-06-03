<?php

class JobSheets extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('JobSheet_model');
        $this->load->model('Customer_model');
        $this->load->model('Vehicle_model');
        $this->load->model('Staff_model');
    }

    public function index() {
        $data['job_sheets'] = $this->JobSheet_model->get_all_job_sheets();
        
        $this->load->view('templates/header');
        $this->load->view('jobsheets/list', $data);
        $this->load->view('templates/footer');
    }

    public function add() {
        $data['customers'] = $this->Customer_model->get_all_customers();
        $data['staff'] = $this->Staff_model->get_technicians();
        $data['job_number'] = $this->JobSheet_model->get_next_job_number();
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $job_data = array(
                'job_number' => $this->input->post('job_number'),
                'customer_id' => $this->input->post('customer_id'),
                'vehicle_id' => $this->input->post('vehicle_id'),
                'job_date' => $this->input->post('job_date'),
                'description' => $this->input->post('description'),
                'status' => $this->input->post('status'),
                'priority' => $this->input->post('priority'),
                'assigned_staff_id' => $this->input->post('assigned_staff_id'),
                'estimated_cost' => $this->input->post('estimated_cost')
            );
            
            $id = $this->JobSheet_model->create_job_sheet($job_data);
            
            if ($id) {
                $this->session->set_flashdata('success', 'Job sheet created successfully');
                redirect('jobsheets/view/' . $id);
            }
        }
        
        $this->load->view('templates/header');
        $this->load->view('jobsheets/add', $data);
        $this->load->view('templates/footer');
    }

    public function view($job_id) {
        $data['job'] = $this->JobSheet_model->get_job_sheet_by_id($job_id);
        $data['items'] = $this->JobSheet_model->get_job_items($job_id);
        
        $this->load->view('templates/header');
        $this->load->view('jobsheets/view', $data);
        $this->load->view('templates/footer');
    }

    public function get_vehicles($customer_id) {
        $vehicles = $this->Vehicle_model->get_vehicles_by_customer($customer_id);
        echo json_encode($vehicles);
    }
}
