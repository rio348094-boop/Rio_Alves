<?php

class Invoice_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    // Get all invoices
    public function get_all_invoices($limit = NULL, $offset = NULL) {
        $query = $this->db->select('i.*, c.name as customer_name, js.job_number')
                          ->from('invoices i')
                          ->join('customers c', 'c.id = i.customer_id')
                          ->join('job_sheets js', 'js.id = i.job_sheet_id')
                          ->order_by('i.created_at', 'DESC');
        
        if ($limit) {
            $query->limit($limit, $offset);
        }
        
        return $query->get()->result();
    }

    // Get invoice by ID
    public function get_invoice_by_id($invoice_id) {
        return $this->db->select('i.*, c.name as customer_name, c.email, c.phone, js.job_number')
                        ->from('invoices i')
                        ->join('customers c', 'c.id = i.customer_id')
                        ->join('job_sheets js', 'js.id = i.job_sheet_id')
                        ->where('i.id', $invoice_id)
                        ->get()->row();
    }

    // Create invoice
    public function create_invoice($data) {
        $this->db->insert('invoices', $data);
        return $this->db->insert_id();
    }

    // Update invoice
    public function update_invoice($invoice_id, $data) {
        return $this->db->where('id', $invoice_id)
                        ->update('invoices', $data);
    }

    // Get invoices by status
    public function get_invoices_by_status($status) {
        return $this->db->select('*')
                        ->from('invoices')
                        ->where('status', $status)
                        ->order_by('created_at', 'DESC')
                        ->get()->result();
    }

    // Get next invoice number
    public function get_next_invoice_number() {
        $this->db->select_max('id');
        $result = $this->db->get('invoices')->row();
        $next_number = ($result->id ? $result->id + 1 : 1);
        return 'INV-' . str_pad($next_number, 5, '0', STR_PAD_LEFT);
    }

    // Get pending invoices
    public function get_pending_invoices() {
        return $this->db->select('*')
                        ->from('invoices')
                        ->where_in('status', ['Sent', 'Partial', 'Overdue'])
                        ->order_by('due_date', 'ASC')
                        ->get()->result();
    }
}
