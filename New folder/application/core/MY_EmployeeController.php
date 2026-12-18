<?php 
 
if ( ! defined('BASEPATH')) exit('No direct script access allowed'); 

class MY_EmployeeController extends CI_Controller 
{

	public $employee_id = null;  
	public $user_data = null; 


  public function __construct() { 

        parent::__construct();  
        $userdata = $this->session->all_userdata();

        if(isset($userdata['employee_id']) && $userdata['employee_id'] != "" && $userdata['employee_logedin']) 
        { 

          $this->employee_id = $userdata['employee_id'];  
          $u_data = $this->db->get_where("employees_table",array("Id"=>$this->employee_id,"HOD" => 1,"Emp_Cat" => "S"))->result_array();   
          $this->user_data = $u_data[0];   
      	} 
      	else 
      	{ 
      		redirect("employee/login"); 
      	} 
    }	  
} 