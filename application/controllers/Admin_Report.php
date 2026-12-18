<?php 
        
defined('BASEPATH') OR exit('No direct script access allowed');
        
class Admin_Report extends MY_Controller {

    public function application_report($id)
    {
        $user_rec = $this->Admin_modal->get_fcps_bds_applicant((int) $id);
        $data['user_data'] = $user_rec->num_rows() > 0 ? $user_rec->row_array() : array();
        $data['report_title'] = 'Applicant Information';
        $this->load->view('reports/application-report', $data);
    }

    public function applications_report()
    {
        $from_date = trim((string) $this->input->get('from_date', true));
        $to_date = trim((string) $this->input->get('to_date', true));

        $data['from_date'] = $from_date;
        $data['to_date'] = $to_date;
        $data['report_title'] = 'Applications Report';
        $data['applications'] = array();
        $data['error_message'] = '';

        if ($from_date === '' || $to_date === '') {
            $data['error_message'] = 'Please provide both from date and to date.';
        } elseif ($from_date > $to_date) {
            $data['error_message'] = 'From date cannot be greater than to date.';
        } else {
            $user_rec = $this->Admin_modal->get_fcps_bds_records_by_date_range($from_date, $to_date);
            $data['applications'] = $user_rec->num_rows() > 0 ? $user_rec->result_array() : array();
        }

        $this->load->view('reports/applications-report', $data);
    }
    
  
   
}

        
                            
