<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin_login extends CI_Controller {	
	 

	public function __construct() 
	{ 
        parent::__construct();      
    }

	public function index()
	{
		$this->load->view('admin/login');
	}

	public function login()
	{ 
		$username = $this->input->post("username");
		$password = $this->input->post("password");
		$db_pw_q = $this->db->select('system_users.password')->get_where('system_users',array('employee_id'=>$username ,"portal_id" => 15,'deleted'=>0));
		$db_pw = '';
		if($db_pw_q->num_rows() > 0){
			$db_pw = $db_pw_q->row()->password;
			$db_pw = $this->encryption->decrypt($db_pw);
		}
		if($db_pw == $password)
		{
			$validation = array(
				"employee_id" => $username,
				"type" => 'employee',
				"portal_id" => 15,
				"deleted" => 0,
				"status" => 1
				);

			$users = $this->db->get_where("system_users",$validation);
			if($users->num_rows() > 0)
			{	//$this->session->sess_destroy();
				$user_data = $users->result_array();
				$user_info = $user_data[0];
				//print_r($user_info);
				$userdata = array(

				"user_id" => $user_info['id'] ,
				"admin_logedin" => true

				);
				 
				$this->session->set_userdata($userdata);
				echo "true";
				
			}
			else
			{
				echo false;
			} 
			
		}
		else
		{
			echo false;
		}
 
	}
}
