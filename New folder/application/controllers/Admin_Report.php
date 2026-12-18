<?php 
        
defined('BASEPATH') OR exit('No direct script access allowed');
        
class Admin_Report extends MY_Controller {

    public function application_report($id)
    {
        //print_r($id);
          $this->load->view('reports/application-report',$id);
    }  
    
  
   
}

        
                            