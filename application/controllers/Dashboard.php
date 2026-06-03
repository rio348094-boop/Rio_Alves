<?php

class Dashboard extends CI_Controller {

    public function __construct() {
        parent::__construct();
        // Load required models
        $this->load->model('Customer_model');
        $this->load->model('JobSheet_model');
        $this->load->model('Invoice_model');
        $this->load->model('Complaint_model');
        $this->load->model('Inventory_model');
        $this->load->model('Staff_model');
    }

    public function index() {
        $data = array();
        
        // Get statistics
        $data['total_customers'] = $this->Customer_model->get_customers_count();
        $data['active_jobs'] = count($this->JobSheet_model->get_jobs_by_status('In Progress'));
        $data['pending_jobs'] = count($this->JobSheet_model->get_jobs_by_status('Pending Review'));
        $data['open_complaints'] = count($this->Complaint_model->get_open_complaints());
        $data['pending_invoices'] = count($this->Invoice_model->get_pending_invoices());
        
        // Get recent data
        $data['recent_jobs'] = array_slice($this->JobSheet_model->get_all_job_sheets(5), 0, 5);
        $data['recent_invoices'] = array_slice($this->Invoice_model->get_all_invoices(5), 0, 5);
        $data['low_stock_items'] = array_slice($this->Inventory_model->get_low_stock_items(), 0, 5);
        
        // Load view
        $this->load->view('templates/header');
        $this->load->view('dashboard/index', $data);
        $this->load->view('templates/footer');
    }

    public function get_statistics() {
        $data = array(
            'total_customers' => $this->Customer_model->get_customers_count(),
            'active_jobs' => count($this->JobSheet_model->get_jobs_by_status('In Progress')),
            'pending_jobs' => count($this->JobSheet_model->get_jobs_by_status('Pending Review')),
            'completed_jobs' => count($this->JobSheet_model->get_jobs_by_status('Completed')),
            'open_complaints' => count($this->Complaint_model->get_open_complaints()),
            'pending_invoices' => count($this->Invoice_model->get_pending_invoices()),
            'low_stock_items' => count($this->Inventory_model->get_low_stock_items())
        );
        
        echo json_encode($data);
    }
}
