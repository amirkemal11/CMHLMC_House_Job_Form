<?php  
if ( ! defined('BASEPATH')) exit('No direct script access allowed'); 
class MY_MasterAccController extends CI_Controller 
{

	public $master_id = null;  
	public $user_data = null;  
  public function __construct() {  
        parent::__construct(); 
        $userdata = $this->session->all_userdata(); 
        if(isset($userdata['master_id']) && $userdata['master_id'] != "" && $userdata['master_logedin'] )
        {  
          $this->master_id = $userdata['master_id']; 
          $u_data = $this->db->get_where("master_users",array("Id"=>$this->master_id))->result_array(); 
          $this->user_data = $u_data[0];  
      	} 
      	else 
      	{ 
      		redirect("master-account/login"); 
      	}  
    }	  
}



?>