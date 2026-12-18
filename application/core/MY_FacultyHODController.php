<?php  
if ( ! defined('BASEPATH')) exit('No direct script access allowed'); 
class MY_FacultyHODController extends CI_Controller 
{

	public $faculty_id = null;  
	public $user_data = null;  
  public function __construct() {  
        parent::__construct(); 
        $userdata = $this->session->all_userdata(); 
        if(isset($userdata['faculty_id']) && isset($userdata['hod_logedin']) && $userdata['faculty_id'] != "" && $userdata['hod_logedin'] && $userdata['HOD'] == 1) 
        {  
          $this->faculty_id = $userdata['faculty_id']; 
          $u_data = $this->db->get_where("employees_table",array("Id"=>$this->faculty_id,"Emp_Cat" => "F","HOD" => 1))->result_array(); 
          $this->user_data = $u_data[0];  
      	} 
      	else 
      	{ 
      		redirect("faculty/login"); 
      	}  
    }	  
}



?>