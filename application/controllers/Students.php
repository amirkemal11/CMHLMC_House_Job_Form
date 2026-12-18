<?php
defined('BASEPATH') OR exit('No direct script access allowed');
require_once APPPATH . 'core/MY_StudentController.php';
class Students extends MY_StudentController {
	public $date = null;
    public $just_date = null;
	public $time = null;


	public function __construct() 
	{ 
        parent::__construct(); 
        date_default_timezone_set("Asia/Karachi");
        $this->date = date('Y-m-d H:i:s'); 
        $this->just_date = date('Y-m-d'); 
        $this->time = date('H:i:s');    
        
        ini_set('post_max_size','750M');
        ini_set('upload_max_filesize','750M');
        ini_set('max_execution_time','5000');
        ini_set('max_input_time','5000');
        ini_set('memory_limit','1000M'); 
   
    }

	private function require_open_application($ajax = false)
	{
		$this->load->library('application_settings');
		if ($this->application_settings->is_open()) return true;
		if ($ajax && $this->input->is_ajax_request()) {
			$this->output->set_content_type('application/json')->set_output(json_encode(array('success' => false, 'message' => 'Link has been closed.', 'c_message' => '')));
		} else {
			$this->output->set_status_header(403)->set_output('Link has been closed.');
		}
		return false;
	}

	private function reject_application($message)
	{
		if ($this->input->is_ajax_request()) {
			echo json_encode(array('success' => false, 'message' => $message, 'c_message' => ''));
		} else {
			show_error(html_escape($message), 422);
		}
	}

		public function index()
	{ 
      	if($this->just_date > "2026-06-29"){
		 //die("Link has been closed.");
        }
		$data['view'] = "instructions";
		$this->load->view('student/template',$data);
	}
	public function instructions()
	{
		$data['view'] = "instructions";
		$this->load->view('student/template',$data);
	}
	public function forms()
	{ 
		if (!$this->require_open_application()) return;
		$data['view'] = "student-form";
		$this->load->view('student/template',$data);
	}
	public function apply()
	{ 
		if (!$this->require_open_application()) return;
		$data['view'] = "student-form";
		$this->load->view('student/template',$data);
	}

	public function submitted_forms()
	{ 
		$data['view'] = "submitted-forms";
		$this->load->view('student/template',$data);
	}

	public function success()
	{ 
		$data['view'] = "success";
		$this->load->view('student/template',$data);
	}

	// public function moveTableData(){
	// 	$students = $this->db->get_where("fcps_bds_applicant",array('deleted'=>0,'application_for'=>'FCPS','program'=>'BDS'));
	// 	if($students->num_rows() > 0){
	// 		foreach($students->result()  as $key => $value){
	// 			$student_data = array(
	// 				"hiring_id" => 2,
	// 				"name" => isset($value->name) ? $value->name : '',
	// 				"cnic" => isset($value->cnic) ? $value->cnic : '',
	// 				"email" => isset($value->email) ? $value->email : '',
	// 				"phone" => isset($value->phone_no) ? $value->phone_no : '',
	// 			);
	// 			$this->db->insert("doctors_aplications",$student_data);
	// 			$applicant_id = $this->db->insert_id();
	// 			$student_other_data = array(
	// 				'applicant_id' 				 			 => $applicant_id,
	// 				"specialty" 				 			 => isset($value->specialty) ? $value->specialty : '',
	// 				"specialty_total_mark" 		 			 => isset($value->specialty_total_mark) ? $value->specialty_total_mark : '',
	// 				"specialty_obt_mark" 		 			 => isset($value->specialty_obt_mark) ? $value->specialty_obt_mark : '',
	// 				"final_prof_total_mark" 	 			 => isset($value->final_prof_total_mark) ? $value->final_prof_total_mark : '',
	// 				"final_prof_obt_mark" 		 			 => isset($value->final_prof_obt_mark) ? $value->final_prof_obt_mark : '',
	// 				"third_prof_total_mark"		 			 => isset($value->third_prof_total_mark) ? $value->third_prof_total_mark : '',
	// 				"third_prof_obt_mark" 		 			 => isset($value->third_prof_obt_mark) ? $value->third_prof_obt_mark : '',
	// 				"second_pro_total_mark" 	 			 => isset($value->second_pro_total_mark) ? $value->second_pro_total_mark : '',
	// 				"second_prof_obt_mark" 		 			 => isset($value->second_prof_obt_mark) ? $value->second_prof_obt_mark : '',
	// 				"first_pro_total_mark" 		 			 => isset($value->first_pro_total_mark) ? $value->first_pro_total_mark : '',
	// 				"first_prof_obt_mark" 		 			 => isset($value->first_prof_obt_mark) ? $value->first_prof_obt_mark : '',
	// 				"total_distinction" 		 			 => isset($value->total_distinction) ? $value->total_distinction : '',
	// 				"experience_in_teaching" 	 			 => isset($value->experience_in_teaching) ? $value->experience_in_teaching : '',
	// 				"bds_comp_year" 		 	 			 => isset($value->bds_comp_year) ? $value->bds_comp_year : '',
	// 				"graduate_from" 		 	 			 => isset($value->graduate_from) ? $value->graduate_from : '',
	// 				"publication" 		 		 			 => isset($value->publication) ? $value->publication : '',
	// 				"no_of_paper" 		 		 			 => isset($value->no_of_paper) ? $value->no_of_paper : '',
	// 				"no_of_non_impact_paper" 	 			 => isset($value->no_of_non_impact_paper) ? $value->no_of_non_impact_paper : '',
	// 				"is_pass" 					 			 => isset($value->is_pass) ? $value->is_pass : '',
	// 				"passing_code" 				 			 => isset($value->passing_code) ? $value->passing_code : '',
	// 				"is_cmhiod_emp"				 			 => isset($value->is_cmhiod_emp) ? $value->is_cmhiod_emp : '',
	// 				"total_marks" 				 			 => isset($value->total_marks) ? $value->total_marks : '',
	// 				"cv"						 			 => isset($value->cv) ? $value->cv : '',
	// 				"pmc_no"					 			 => isset($value->pmc_no) ? $value->pmc_no : '',
	// 				"under_graduate_transcript"	 			 => isset($value->under_graduate_transcript) ? $value->under_graduate_transcript : '', 
	// 				"house_job_certificate"		 			 => isset($value->house_job_certificate) ? $value->house_job_certificate : '', 
	// 				"pmc_permanent_registration_certificate" => isset($value->pmc_permanent_registration_certificate) ? $value->pmc_permanent_registration_certificate : '', 
	// 				"fcps_part_i_result"		 			 => isset($value->fcps_part_i_result) ? $value->fcps_part_i_result : '', 
	// 				"experience_certificate"	 			 => isset($value->experience_certificate) ? $value->experience_certificate : '', 
	// 				"cnic_file"					 			 => isset($value->cnic_file) ? $value->cnic_file : '', 
	// 				"two_photographs_attested"	 			 => isset($value->two_photographs_attested) ? $value->two_photographs_attested : '', 
	// 				"noc_from_the_employer"		 			 => isset($value->noc_from_the_employer) ? $value->noc_from_the_employer : '',
	// 			);
	// 			$this->db->insert("doctors_aplications_other_data",$student_other_data);

	// 		}
	// 	}
	// }
	


	public function load_form()
	{
		if($this->uri->segment(3)){
			$form_id = $this->uri->segment(3);
			if(is_numeric($form_id)){
				if($form_id > 0){
					$data['view'] = "general-forms";
					$data['form_id'] = $form_id;
					$this->load->view('student/template',$data);
				}
			}
		}
		else{
			$this->forms();
		}
	}

	public function change_password()
    {
		$data['view'] = "change-password";
		$this->load->view('student/template',$data);
	}

	public function save_form()
	{
		if (!$this->require_open_application(true)) return;
		$this->load->library('application_validation');
		$file_error = $this->application_validation->validate_uploads($_FILES);
		if ($file_error !== '') { $this->reject_application($file_error); return; }

		$alert = "Saved!";
		$form_data = $this->input->post();
		 //echo "<pre>";
		 //print_r($_FILES['cv']['name']);
		// die();
		$total_marks = 0;
		$random_string = '';
		$is_pass = '';
		$percentage_marks = 0;
		$fcps_passing_year_marks = 0;
		$publication_marks = 0;
		$experience_marks = 0;
		$house_job_marks = 0;
		$graduation_medical_college_marks = 0;
		$passing_prof_attempt_marks = 0;
		$total_marks = 0;

		$validation = $this->db->get_where('criteria_for_fcps_applicant', array('email'=>$form_data['email'], 'cnic'=>$form_data['cnic'],'YEAR(date_added)'=> date('Y')));
		if($validation->num_rows() > 0){
			$validation_Data = $validation->row();
			if($validation_Data->is_pass == 'Passed'){
				$save = true;
				$messages = "As per Previous data you are Eligible!"."<br><span style='color:blue'>".$validation_Data->passing_code."</span>";
			}else{
				$save = false;
				$messages = "As per Previous data you are not Eligible!";
			}
		}else{
			
			if(isset($form_data['passing_percentage']) && $form_data['passing_percentage']){
				if($form_data['passing_percentage'] > 70){
					$percentage_marks = 30;
				}elseif($form_data['passing_percentage'] >= 65 && $form_data['passing_percentage'] <= 70){
					$percentage_marks = 20;
				}elseif($form_data['passing_percentage'] >= 60 && $form_data['passing_percentage'] < 65){
					$percentage_marks = 10;
				}elseif($form_data['passing_percentage'] >= 55 && $form_data['passing_percentage'] < 60){
					$percentage_marks = 5;					
				}
				else{
					$percentage_marks = 0;
				}
			}
			if(isset($form_data['passing_prof_attempt']) && $form_data['passing_prof_attempt']){
				if($form_data['program'] == 'mbbs'){
					if($form_data['passing_prof_attempt'] == 5 ){
						$passing_prof_attempt_marks = 5;
					}else{
						$passing_prof_attempt_marks = 0;
					}
				}
			}
			if(isset($form_data['graduation_medical_college']) && $form_data['graduation_medical_college']){
				if($form_data['graduation_medical_college'] == 5){
					$graduation_medical_college_marks = 10;
				}elseif($form_data['graduation_medical_college'] = 6){
					$graduation_medical_college_marks = 7;
				}elseif($form_data['graduation_medical_college'] ==7){
					$graduation_medical_college_marks = 5;
				}elseif($form_data['graduation_medical_college'] == 8){
					$graduation_medical_college_marks = 3;
				}else{
					$graduation_medical_college_marks = 0;
				}
		}
			if(isset($form_data['house_job']) && $form_data['house_job']){
				if($form_data['house_job'] == 9){
					$house_job_marks = 5;
				}elseif($form_data['house_job'] = 10){
					$house_job_marks = 3;
				}elseif($form_data['house_job'] ==11){
					$house_job_marks = 3;
				}elseif($form_data['house_job'] == 12){
					$house_job_marks = 2;
				}else{
					$house_job_marks = 0;
				}
			}
			if(isset($form_data['experience']) && $form_data['experience']){
				if($form_data['experience'] == 13){
					$experience_marks = 7;
				}elseif($form_data['experience'] = 14){
					$experience_marks = 1;
				}elseif($form_data['experience'] ==15){
					$experience_marks = 1;
				}elseif($form_data['experience'] == 16){
					$experience_marks = 0.6;
				}elseif($form_data['experience'] == 17){
					$experience_marks = 0.4;
				}else{
					$experience_marks = 0;
				}
			}
			if(isset($form_data['intl_publications']) && $form_data['intl_publications'] != ''){
				if($form_data['intl_publications'] > 0){
					$publication_marks = 2;
				}else{
					$publication_marks = 0;
				}
			}
			if(isset($form_data['pmdc_publications']) && $form_data['pmdc_publications'] > 0){
					
				if($form_data['pmdc_publications'] >= 1){
					$pmdc_publications_marks = 1;
				}else{
					$pmdc_publications_marks = 0;
				}
			}
			if(isset($form_data['fcps_passing_year']) && $form_data['fcps_passing_year']){
				if($form_data['fcps_passing_year'] == '6th-Year'){
					$fcps_passing_year_marks = 0;
				}elseif($form_data['fcps_passing_year'] == '5th-Year'){
					$fcps_passing_year_marks = 1;
				}elseif($form_data['fcps_passing_year'] == '4th-Year'){
					$fcps_passing_year_marks = 2;
				}elseif($form_data['fcps_passing_year'] == '3rd-Year'){
					$fcps_passing_year_marks = 3;
				}elseif($form_data['fcps_passing_year'] == '2nd-Year'){
					$fcps_passing_year_marks = 4;
				}
				elseif($form_data['fcps_passing_year'] == 'Same-Year'){
					$fcps_passing_year_marks = 5;
				}else{
					$fcps_passing_year_marks = 0;
				}
			}
			if(isset($form_data['addl']) && $form_data['addl']){
				if($form_data['addl'] == 'ShaheedWounded'){
					$addl_marks = 5;
				}elseif($form_data['addl'] == 'BestGraduate'){
					$addl_marks = 3;
				}elseif($form_data['addl'] == 'armdF'){
					$addl_marks = 2;
				}else{
					$addl_marks = 0;
				}
			}

			$total_marks = $percentage_marks + $passing_prof_attempt_marks + $graduation_medical_college_marks + $house_job_marks + $experience_marks + $publication_marks + $pmdc_publications_marks + $fcps_passing_year_marks + $addl_marks;
			if(isset($form_data['is_cmhiod_emp']) && $form_data['is_cmhiod_emp'] == 1){$total_marks = $total_marks +5;}

			if($total_marks >= 35){
				$random_string = $this->generateRandomString();
				$is_pass = 'Passed';
				$messages = 'You are Eligible for interview! Please submit to continue.';
				$confirm_msg = "You are Eligible for interview!"."<br>Please Note and Bring this code with you at the time of interview:"."<br><span style='color:blue'>".$random_string."</span>";
				
				$email_data['From'] = "noreply@cmhlmc.com";
				$email_data['To'] = $form_data['email'];
				$email_data['Subject'] = 'Application Successful for FCPS Part II Training at CMH - LMC & IOD';
				$email_data['Message'] = "You have successfully applied for FCPS Part II Training at CMH - LMC & IOD!"."<br>Please Note and Bring this code with you at the time of interview:"."<br><span style='color:blue'>".$random_string."</span>";
				$sent=$this->sendmail($email_data);
				
				$save = true;
			}else{
				$confirm_msg = '';
				$is_pass = 'Fail';
				$messages = 'Due to non fulfillment of requisite criterion your application cannot be processed!';
				$save = false;
			}
			
			if(isset($_FILES)){
				$pathh = "assets/application-documents/";
				if (!file_exists($pathh)) {  mkdir($pathh, 0777, true); } 

					$config = array(); 
					$config['upload_path']          = $pathh; 
					$config['allowed_types']        = 'pdf|doc|docx|jpg|jpeg|png';
					$config['max_size']             = 1024*1024*1024*1024; 
					$config['encrypt_name']         = true; 

					$this->load->library('upload', $config); 

					if ( ! $this->upload->do_upload('cv')) 
					{ 
						 $error = array('error' => $this->upload->display_errors());
						//print_r($error);
					} 
					else 
					{  
						$data =  $this->upload->data(); 
						$files_name = $data['file_name'];
					} 
			}
			

			$submittedData = array(
				"name" 						 => isset($form_data['name']) ? $form_data['name'] : '',
				"cnic"						 => isset($form_data['cnic']) ? $form_data['cnic'] : '',
				"phone_no" 					 => isset($form_data['phone_no']) ? $form_data['phone_no'] : '',
				"email" 					 => isset($form_data['email']) ? $form_data['email'] : '',
				"program" 					 => isset($form_data['program']) ? $form_data['program'] : '',
				"passing_percentage" 		 => isset($form_data['passing_percentage']) ? $form_data['passing_percentage'] : '',
				"passing_prof_attempt" 		 => isset($form_data['passing_prof_attempt']) ? $form_data['passing_prof_attempt'] : '',
				"graduation_medical_college" => isset($form_data['graduation_medical_college']) ? $form_data['graduation_medical_college'] :'',
				"house_job" 				 => isset($form_data['house_job']) ? $form_data['house_job'] : '',
				"experience" 				 => isset($form_data['experience']) ? $form_data['experience'] : '',
				"publication"		 		 => isset($form_data['publication']) ? $form_data['publication'] : '',
				"intl_publications" 		 => isset($form_data['intl_publications']) ? $form_data['intl_publications'] : '',
				"pmdc_publications" 	 	 => isset($form_data['pmdc_publications']) ? $form_data['pmdc_publications'] : '',
				"fcps_passing_year" 		 => isset($form_data['fcps_passing_year']) ? $form_data['fcps_passing_year'] : '',
				"is_pass" 					 => isset($is_pass) ? $is_pass : '',
				"passing_code" 				 => isset($random_string) ? $random_string : '',
				"is_cmhiod_emp"				 => isset($form_data['is_cmhiod_emp']) ? $form_data['is_cmhiod_emp'] : '',
				"total_marks" 				 => isset($total_marks) ? $total_marks : '',
				"cv"						 => isset($files_name) ? $files_name : '', 
				"distinction"				 => isset($form_data['distinction']) ?  $form_data['distinction'] : '',
				"addl"						 => isset($form_data['addl']) ?  $form_data['addl'] : '',
			);
			
			//echo "<pre>";
			//print_r($submittedData);
			//die();

			$this->db->insert("criteria_for_fcps_applicant",$submittedData);
			$submitted_id = $this->db->insert_id();	
			 
			
		}

		if($this->input->is_ajax_request()){
			$message['success'] = $save ;
			$message['message'] = $messages ;
			$message['c_message'] = $confirm_msg ;
			echo json_encode($message);
		}
		else{
			$this->session->set_flashdata("message",$alert);
			redirect($_SERVER['HTTP_REFERER']);
	}
         
	}
	private function get_existing_application_record($application_id)
	{
		return $this->db->get_where('fcps_bds_applicant', array(
			'id' => (int) $application_id,
			'deleted' => 0,
		))->row_array();
	}

	private function resolve_uploaded_application_file($uploaded_value, $existing_value = '')
	{
		if (is_array($uploaded_value)) {
			$uploaded_value = array_values(array_filter($uploaded_value));
			if (empty($uploaded_value)) {
				return (string) $existing_value;
			}

			return implode(',', $uploaded_value);
		}

		if ($uploaded_value === null || $uploaded_value === '') {
			return (string) $existing_value;
		}

		return $uploaded_value;
	}
    public function save_bds_form()
	{
		if (!$this->require_open_application(true)) return;
	
		$random_string = $confirm_msg = $is_pass = '';
		$alert = "Saved!";
		$form_data = $this->input->post();
		$selected_program = null;
		foreach ($this->application_settings->active_programs() as $candidate) {
			if (isset($form_data['program']) && mb_strtolower($candidate['label']) === mb_strtolower((string) $form_data['program'])) { $selected_program = $candidate; break; }
		}
		if (!$selected_program) { $this->reject_application('Please select an active program.'); return; }
		$specialties = array_column($selected_program['specialties'], 'label');
		if (!isset($form_data['specialty']) || !in_array($form_data['specialty'], $specialties, true)) { $this->reject_application('Please select a valid specialty for the chosen program.'); return; }
		if (mb_strtolower($selected_program['label']) !== 'bds') { $this->reject_application('Applications for this program are not available yet. Its form requirements are still being integrated.'); return; }
		if ((int) $selected_program['number_value'] !== 4) { $this->reject_application('Applications for this program are not available yet: its professional exam configuration is still being integrated.'); return; }
		foreach (array('first_prof', 'second_prof', 'third_prof', 'fourth') as $prof) {
			if (!isset($form_data[$prof . '_obt_mark'], $form_data[$prof . '_total_mark']) || $form_data[$prof . '_obt_mark'] === '' || $form_data[$prof . '_total_mark'] === '') { $this->reject_application('Please enter marks for each professional exam.'); return; }
		}
		$this->load->library('application_validation');
		$validation_error = $this->application_validation->validate_marks($form_data);
		if ($validation_error === '') $validation_error = $this->application_validation->validate_uploads($_FILES);
		if ($validation_error !== '') { $this->reject_application($validation_error); return; }
		$save = true;
		$application_id = isset($form_data['application_id']) ? (int) $form_data['application_id'] : 0;
		$existing_application = $application_id > 0 ? $this->get_existing_application_record($application_id) : array();

		if ($application_id > 0 && empty($existing_application)) {
			$save = false;
			$messages = 'Application not found for editing.';
		}
		if (!$save) { $this->reject_application($messages); return; }
		$configured_existing = array();
		if ($application_id > 0) {
			$rows = $this->db->get_where('application_uploaded_documents', array('application_id' => $application_id, 'program_id' => (int) $selected_program['id']))->result_array();
			foreach ($rows as $row) $configured_existing[$row['document_label']] = $row;
		}
		foreach ($selected_program['documents'] as $document) {
			$field = 'configured_document_' . (int) $document['id'];
			$upload = isset($_FILES[$field]) ? $_FILES[$field] : null;
			$has_upload = $upload && isset($upload['error']) && $upload['error'] !== UPLOAD_ERR_NO_FILE;
			if (!$has_upload && !empty($document['required']) && empty($configured_existing[$document['label']])) {
				$this->reject_application('Please upload ' . $document['label'] . '.'); return;
			}
			if ($has_upload) {
				$allowed = array_map('trim', explode(',', strtolower($document['text_value'])));
				$extension = strtolower(pathinfo($upload['name'], PATHINFO_EXTENSION));
				if (!in_array($extension, $allowed, true)) { $this->reject_application('Unsupported file type for ' . $document['label'] . '.'); return; }
			}
		}

		$settings = $this->application_settings->get();
		$induction_no = !empty($existing_application['induction_no']) ? (int) $existing_application['induction_no'] : (int) $settings['induction_no'];
		$this->db->from('fcps_bds_applicant');
		$this->db->where(array('cnic' => $form_data['cnic'], 'induction_no' => $induction_no, 'deleted' => 0));
		if ($application_id > 0) {
			$this->db->where('id !=', $application_id);
		}
		$validation = $this->db->get();

		
		//$validation_Data = $validation->row();
		if ($save && $validation->num_rows() < 2) {
			// Check if the person has already applied for the same specialty
			$existingApplications = $validation->result();
			foreach ($existingApplications as $existingApplication) {
				if ($existingApplication->specialty == $form_data['specialty']) {
					$save = false;
					$messages = 'You have already applied for this specialty.';
					break;
				}
			}
			
			if ($save) {
				$fifth_prof_attempt = 0; 
				$fourth_prof_attempt = 0; 
				$third_prof_attempt = 0; 
				$second_prof_attempt = 0; 
				$first_prof_attempt = 0; 
				$total_prof_attempt_marks = 0;
				if(isset($form_data['fifth_prof_attempt']) && $form_data['fifth_prof_attempt'] == 'on'){
					$fifth_prof_attempt = 1; 
				}
				if(isset($form_data['fourth_prof_attempt']) && $form_data['fourth_prof_attempt'] == 'on'){
					$fourth_prof_attempt = 1; 
				}
				if(isset($form_data['third_prof_attempt']) && $form_data['third_prof_attempt'] == 'on'){
					$third_prof_attempt = 1; 
				}
				if(isset($form_data['second_prof_attempt']) && $form_data['second_prof_attempt'] == 'on'){
					$second_prof_attempt = 1; 
				}
				if(isset($form_data['first_prof_attempt']) && $form_data['first_prof_attempt'] == 'on'){
					$first_prof_attempt = 1; 
				}
				if($form_data['program'] == 'bds'){
				$total_prof_attempt_marks = $fourth_prof_attempt + $third_prof_attempt + $second_prof_attempt + $first_prof_attempt;
				}else{
				$total_prof_attempt_marks = $fifth_prof_attempt + $fourth_prof_attempt + $third_prof_attempt + $second_prof_attempt + $first_prof_attempt;
				}
	

				$fifth_prof_percentage = 0;
				$fourth_prof_percentage = 0;
				$third_prof_percentage = 0;
				$second_prof_percentage = 0;
				$first_prof_percentage = 0;
				if (isset($form_data['fifth_percentage']) && $form_data['fifth_percentage'] !== '') {
					$percentage = floatval($form_data['fifth_percentage']); // Convert to a float

					if ($percentage < 65) {
						$fifth_prof_percentage = 0;
					} elseif ($percentage >= 65 && $percentage < 75) {
						$fifth_prof_percentage = 1;
					} elseif ($percentage >= 75 && $percentage < 80) {
						$fifth_prof_percentage = 2;
					} else {
						$fifth_prof_percentage = 3;
					}
				}
				if (isset($form_data['fourth_percentage']) && $form_data['fourth_percentage'] !== '') {
					$percentage = floatval($form_data['fourth_percentage']); // Convert to a float

					if ($percentage < 65) {
						$fourth_prof_percentage = 0;
					} elseif ($percentage >= 65 && $percentage < 75) {
						$fourth_prof_percentage = 1;
					} elseif ($percentage >= 75 && $percentage < 80) {
						$fourth_prof_percentage = 2;
					} else {
						$fourth_prof_percentage = 3;
					}
				}
				if (isset($form_data['third_prof_percentage']) && $form_data['third_prof_percentage'] !== '') {
					$percentage = floatval($form_data['third_prof_percentage']); // Convert to a float

					if ($percentage < 65) {
						$third_prof_percentage = 0;
					} elseif ($percentage >= 65 && $percentage < 75) {
						$third_prof_percentage = 1;
					} elseif ($percentage >= 75 && $percentage < 80) {
						$third_prof_percentage = 2;
					} else {
						$third_prof_percentage = 3;
					}
				}
				if (isset($form_data['second_prof_percentage']) && $form_data['second_prof_percentage'] !== '') {
					$percentage = floatval($form_data['second_prof_percentage']); // Convert to a float

					if ($percentage < 65) {
						$second_prof_percentage = 0;
					} elseif ($percentage >= 65 && $percentage < 75) {
						$second_prof_percentage = 1;
					} elseif ($percentage >= 75 && $percentage < 80) {
						$second_prof_percentage = 2;
					} else {
						$second_prof_percentage = 3;
					}
				}
				if (isset($form_data['first_prof_percentage']) && $form_data['first_prof_percentage'] !== '') {
					$percentage = floatval($form_data['first_prof_percentage']); // Convert to a float

					if ($percentage < 65) {
						$first_prof_percentage = 0;
					} elseif ($percentage >= 65 && $percentage < 75) {
						$first_prof_percentage = 1;
					} elseif ($percentage >= 75 && $percentage < 80) {
						$first_prof_percentage = 2;
					} else {
						$first_prof_percentage = 3;
					}
				}
				//
				if($form_data['program'] == 'bds'){
				$total_prof_marks = $fourth_prof_percentage + $third_prof_percentage + $second_prof_percentage + $first_prof_percentage;
				}else{
				$total_prof_marks = $fifth_prof_percentage + $fourth_prof_percentage + $third_prof_percentage + $second_prof_percentage + $first_prof_percentage;
				}

				$marks_in_specialty = 0;
				if (isset($form_data['specialty_percentage']) && $form_data['specialty_percentage'] !== '') {
					$percentage = floatval($form_data['specialty_percentage']); // Convert to a float

					if ($percentage < 65) {
						$marks_in_specialty = 0;
					} elseif ($percentage >= 65 && $percentage < 75) {
						$marks_in_specialty = 1;
					} elseif ($percentage >= 75 && $percentage < 80) {
						$marks_in_specialty = 2;
					} else {
						$marks_in_specialty = 3;
					}
				}
	
				$other_subjects_having_more_than_eighty = 0;
				$more_than_eighty_first_percentage = 0;
				$more_than_eighty_second_percentage = 0;
				$more_than_eighty_third_percentage = 0;

				if (isset($form_data['more_than_eighty_first_percentage']) && $form_data['more_than_eighty_first_percentage'] !== '') {
					$percentage = floatval($form_data['more_than_eighty_first_percentage']);
			
					if ($percentage > 79) {
						$more_than_eighty_first_percentage = 2;
						
					}
				}

				if (isset($form_data['more_than_eighty_second_percentage']) && $form_data['more_than_eighty_second_percentage'] !== '') {
					$percentage = floatval($form_data['more_than_eighty_second_percentage']);
					
					if ($percentage > 79) {
						$more_than_eighty_second_percentage = 2;
						
					}
				}

				if (isset($form_data['more_than_eighty_third_percentage']) && $form_data['more_than_eighty_third_percentage'] !== '') {
					$percentage = floatval($form_data['more_than_eighty_third_percentage']);
					
					if ($percentage > 79) {
						$more_than_eighty_third_percentage = 2;
					
					}
				}

				$other_subjects_having_more_than_eighty = $more_than_eighty_first_percentage + $more_than_eighty_second_percentage + $more_than_eighty_third_percentage;
				

				$publication_marks = 0;
				$no_of_paper_marks = 0;
				$no_of_non_impact_paper_marks = 0;
				if(isset($form_data['no_of_paper']) && $form_data['no_of_paper'] != ''){
					if($form_data['no_of_paper'] > 0){
						$no_of_paper_marks = $form_data['no_of_paper'] * 2;
					}
				}
				if(isset($form_data['no_of_non_impact_paper']) && $form_data['no_of_non_impact_paper'] != ''){
					if($form_data['no_of_non_impact_paper'] > 0){
						$no_of_non_impact_paper_marks = $form_data['no_of_non_impact_paper'] * 2;
					}
				}
				//
				$publication_marks = $no_of_paper_marks + $no_of_non_impact_paper_marks;

				$graduate_from_marks = 3;
				if(isset($form_data['graduate_from']) && $form_data['graduate_from'] != ''){
					if($form_data['graduate_from'] == 'iod-cmh-lmc'){
						$graduate_from_marks = 4;
					}
					else if($form_data['graduate_from'] == 'nums'){
						$graduate_from_marks = 2;
					}
					else{
						if($form_data['graduate_from'] == 'other-college'){
							$graduate_from_marks = 0;
						}
					}
				}
				$experience_in_teaching_marks = 0;
				if(isset($form_data['experience_in_teaching']) && $form_data['experience_in_teaching'] != '' && $form_data['experience_in_teaching'] != '4'){
					$experience_in_teaching_marks = $form_data['experience_in_teaching'];
				}
				else if (isset($form_data['experience_in_teaching']) && $form_data['experience_in_teaching'] == '4'){
					$experience_in_teaching_marks = '3';
				}
				else{}


				
				
			try{
			$save = true;
			if (isset($_FILES)) {
				$pathh = "assets/application-documents/";
				if (!file_exists($pathh)) {
					mkdir($pathh, 0777, true);
				}
			
				$config = array();
				$config['upload_path'] = $pathh;
				$config['allowed_types'] = 'pdf|doc|docx|jpg|jpeg|png';
				$config['max_size'] = 1024 * 1024 * 1024 * 1024;
				$config['encrypt_name'] = true;
			
				$this->load->library('upload', $config);
			
				$file_names = array(
					'cv',
					'cnic_file',
					'bds_dmc_input',
					'house_job_certificate',
					'bds_degree',
					'pmc_permanent_registration_certificate',
					'fcps_part_i_result',
					'experience_certificate',
					'fifth_prof_attempt_cert',
					'fourth_prof_attempt_cert',
					
					'third_prof_attempt_cert',
			
					'second_prof_attempt_cert',
				
					'first_prof_attempt_cert',
					
					'no_of_paper_file_one',
					'no_of_paper_file_two',
					'no_of_non_impact_paper_file_one',
					'no_of_non_impact_paper_file_two',
					'two_photographs_attested',
					'addmission_fee_payment');
			
				$multiple_upload_fields = array('bds_dmc_input','cnic_file');
				foreach ($selected_program['documents'] as $document) $file_names[] = 'configured_document_' . (int) $document['id'];

				$uploaded_files = array();
				//print_r("working till here !");
				//die();
				// foreach ($file_names as $field_name) {
				// 	if ($this->upload->do_upload($field_name)) {
				// 		$file_data = $this->upload->data();
				// 		$uploaded_files[$field_name] = $file_data['file_name'];
				// 	} else {
				// 		$uploaded_files[$field_name] = null; // Set to null if not uploaded
				// 	}
				// }
				
				//$uploaded_files = array();
				
				foreach ($file_names as $field_name) {
					if (in_array($field_name, $multiple_upload_fields)) {
						//Handle multiple file uploads
						$uploaded_files[$field_name] = array();

						if (empty($_FILES[$field_name]['name'])) continue;
						foreach ($_FILES[$field_name]['name'] as $index => $filename) {
							if ($_FILES[$field_name]['error'][$index] === 0) {
								$_FILES['userfile'] = array(
									'name'     => $_FILES[$field_name]['name'][$index],
									'type'     => $_FILES[$field_name]['type'][$index],
									'tmp_name' => $_FILES[$field_name]['tmp_name'][$index],
									'error'    => $_FILES[$field_name]['error'][$index],
									'size'     => $_FILES[$field_name]['size'][$index]
								);

								if ($this->upload->do_upload('userfile')) {
									$file_data = $this->upload->data();
									$uploaded_files[$field_name][] = $file_data['file_name'];
								} else {
									foreach ($uploaded_files as $saved) foreach ((array) $saved as $name) if ($name) @unlink($pathh . $name);
									$this->reject_application('A document could not be saved. Please try again.');
									return;
								}
							}
						}
						//print_r("working till here !");
					} else {
						// Handle single file uploads
						if (empty($_FILES[$field_name]) || $_FILES[$field_name]['error'] === UPLOAD_ERR_NO_FILE) {
							$uploaded_files[$field_name] = null;
						} elseif ($this->upload->do_upload($field_name)) {
							$file_data = $this->upload->data();
							$uploaded_files[$field_name] = $file_data['file_name'];
						} else {
							foreach ($uploaded_files as $saved) foreach ((array) $saved as $name) if ($name) @unlink($pathh . $name);
							$this->reject_application('A document could not be saved. Please try again.');
							return;
						}
					}
				}
				
			}
			
			$random_string = !empty($existing_application['random_string']) ? $existing_application['random_string'] : $this->generateRandomString();
             $total_marks = $total_prof_attempt_marks + $total_prof_marks + $marks_in_specialty + $other_subjects_having_more_than_eighty + $publication_marks + $graduate_from_marks + $experience_in_teaching_marks;
			
			if($total_marks >= 14){
				
				$is_pass = 'Passed';
				$messages = $application_id > 0 ? 'Application updated successfully!' : 'Application Submitted Successfully!';
				$confirm_msg = $application_id > 0 ? 'Your application has been updated successfully.' : "Your Application Submitted Successfully!"."<br>We will contanct you for test & interview:";
				
				if ($application_id < 1) {
					$email_data['From'] = "noreply@cmhlmc.com";
					$email_data['To'] = $form_data['email'];
					$email_data['Subject'] = 'Application Successfully submitted for FCPS Part II Training at CMH - LMC & IOD';
					$email_data['Message'] = 'You have successfully applied for FCPS Part II Training at CMH - LMC & IOD!'.'<br>We will contact you for test & interview:';
					$sent=$this->sendmail($email_data);
				}
				
				$save = true;
			}else{
				$confirm_msg = '';
				$is_pass = 'Passed';
				$messages = $application_id > 0 ? 'Application updated successfully!' : 'Your application for FCPS Part II Training at CMH - LMC & IOD is successfully submitted.';
					
				$save = true;
			}
			
			$submittedData = array(
				"name" 						 => isset($form_data['name']) ? $form_data['name'] : '',
				"father_name" 						 => isset($form_data['father_name']) ? $form_data['father_name'] : '',
				"cnic"						 => isset($form_data['cnic']) ? $form_data['cnic'] : '',
				"phone_no" 					 => isset($form_data['phone_no']) ? $form_data['phone_no'] : '',
				"induction_no" 				 => $induction_no,
				"email" 					 => isset($form_data['email']) ? $form_data['email'] : '',
				"program" 					 => isset($form_data['program']) ? $form_data['program'] : '',
				"specialty" 				 => isset($form_data['specialty']) ? $form_data['specialty'] : '',
				"specialty_total_mark" 		 => isset($form_data['specialty_total_mark']) ? $form_data['specialty_total_mark'] : '',
				"specialty_obt_mark" 		 => isset($form_data['specialty_obt_mark']) ? $form_data['specialty_obt_mark'] : '',
				"fourth_prof_attempt" 		 => isset($form_data['fourth_prof_attempt']) ? $form_data['fourth_prof_attempt'] : '',
				"fifth_prof_attempt" 		 => isset($form_data['fifth_prof_attempt']) ? $form_data['fifth_prof_attempt'] : '',
				"third_prof_attempt" 		 => isset($form_data['third_prof_attempt']) ? $form_data['third_prof_attempt'] : '',
				"second_prof_attempt" 		 => isset($form_data['second_prof_attempt']) ? $form_data['second_prof_attempt'] : '',
				"first_prof_attempt" 		 => isset($form_data['first_prof_attempt']) ? $form_data['first_prof_attempt'] : '',
				"experience_in_teaching" 	 => isset($form_data['experience_in_teaching']) ? $form_data['experience_in_teaching'] : '',
				"graduate_from" 		 	 => isset($form_data['graduate_from']) ? $form_data['graduate_from'] : '',
				"fourth_obt_mark" 		  	 => isset($form_data['fourth_obt_mark']) ? $form_data['fourth_obt_mark'] : '',
				"fourth_total_mark" 			 => isset($form_data['fourth_total_mark']) ? $form_data['fourth_total_mark'] : '',
				"fifth_obt_mark" 		  	 => isset($form_data['fifth_obt_mark']) ? $form_data['fifth_obt_mark'] : '',
				"fifth_total_mark" 			 => isset($form_data['fifth_total_mark']) ? $form_data['fifth_total_mark'] : '',
				"fourth_percentage" 			 => isset($form_data['fourth_percentage']) ? $form_data['fourth_percentage'] : '',
				"fifth_percentage" 			 => isset($form_data['fifth_percentage']) ? $form_data['fifth_percentage'] : '',
				"third_prof_obt_mark" => isset($form_data['third_prof_obt_mark']) ? $form_data['third_prof_obt_mark'] : 0,
				"third_prof_total_mark" => isset($form_data['third_prof_total_mark']) ? $form_data['third_prof_total_mark'] : 0,
				"third_prof_percentage" => isset($form_data['third_prof_percentage']) ? $form_data['third_prof_percentage'] : '',
				"second_prof_obt_mark" => isset($form_data['second_prof_obt_mark']) ? $form_data['second_prof_obt_mark'] : 0,
				"second_prof_total_mark" => isset($form_data['second_prof_total_mark']) ? $form_data['second_prof_total_mark'] : 0,
				"second_prof_percentage" => isset($form_data['second_prof_percentage']) ? $form_data['second_prof_percentage'] : '',
				"first_prof_obt_mark" => isset($form_data['first_prof_obt_mark']) ? $form_data['first_prof_obt_mark'] : 0,
				"first_prof_total_mark" => isset($form_data['first_prof_total_mark']) ? $form_data['first_prof_total_mark'] : 0,
				"first_prof_percentage" => isset($form_data['first_prof_percentage']) ? $form_data['first_prof_percentage'] : '',
				"random_string" => $random_string,
				"is_pass" => $is_pass,
              	"eligibility_total_marks" => $total_marks,
				"more_than_eighty" => isset($form_data['more_than_eighty']) ? $form_data['more_than_eighty'] : 0,
				"more_than_eighty_first_name" => isset($form_data['more_than_eighty_first_name']) ? $form_data['more_than_eighty_first_name'] : '',
				"more_than_eighty_first_obt_mark" => isset($form_data['more_than_eighty_first_obt_mark']) ? $form_data['more_than_eighty_first_obt_mark'] : 0,
				"more_than_eighty_first_total_mark" => isset($form_data['more_than_eighty_first_total_mark']) ? $form_data['more_than_eighty_first_total_mark'] : 0,
				"more_than_eighty_first_percentage" => isset($form_data['more_than_eighty_first_percentage']) ? $form_data['more_than_eighty_first_percentage'] : '',
				"more_than_eighty_second_name" => isset($form_data['more_than_eighty_second_name']) ? $form_data['more_than_eighty_second_name'] : '',
				"more_than_eighty_second_obt_mark" => isset($form_data['more_than_eighty_second_obt_mark']) ? $form_data['more_than_eighty_second_obt_mark'] : 0,
				"more_than_eighty_second_total_mark" => isset($form_data['more_than_eighty_second_total_mark']) ? $form_data['more_than_eighty_second_total_mark'] : 0,
				"more_than_eighty_second_percentage" => isset($form_data['more_than_eighty_second_percentage']) ? $form_data['more_than_eighty_second_percentage'] : '',
				"more_than_eighty_third_name" => isset($form_data['more_than_eighty_third_name']) ? $form_data['more_than_eighty_third_name'] : '',
				"more_than_eighty_third_obt_mark" => isset($form_data['more_than_eighty_third_obt_mark']) ? $form_data['more_than_eighty_third_obt_mark'] : 0,
				"more_than_eighty_third_total_mark" => isset($form_data['more_than_eighty_third_total_mark']) ? $form_data['more_than_eighty_third_total_mark'] : 0,
				"more_than_eighty_third_percentage" => isset($form_data['more_than_eighty_third_percentage']) ? $form_data['more_than_eighty_third_percentage'] : '',
				//new added
              	"specialty_percentage" 		 => isset($form_data['specialty_percentage']) ? $form_data['specialty_percentage'] : '',
				
				"no_of_paper_link_one" 		 => isset($form_data['no_of_paper_link_one']) ? $form_data['no_of_paper_link_one'] : '',
				"no_of_paper_link_two" 		 => isset($form_data['no_of_paper_link_two']) ? $form_data['no_of_paper_link_two'] : '',
				"no_of_non_impact_paper_link_one" 		 => isset($form_data['no_of_non_impact_paper_link_one']) ? $form_data['no_of_non_impact_paper_link_one'] : '',
				"no_of_non_impact_paper_link_two" 		 => isset($form_data['no_of_non_impact_paper_link_two']) ? $form_data['no_of_non_impact_paper_link_two'] : '',
				"purpose" 					 => isset($form_data['purpose']) ? $form_data['purpose'] : '',
				//new added end
				"no_of_paper" 		 		 => isset($form_data['no_of_paper']) ? $form_data['no_of_paper'] : '',
				"no_of_non_impact_paper" 	 => isset($form_data['no_of_non_impact_paper']) ? $form_data['no_of_non_impact_paper'] : '',
				"is_cmhiod_emp"				 => isset($form_data['is_cmhiod_emp']) ? $form_data['is_cmhiod_emp'] : '',
				"cv"						 => $this->resolve_uploaded_application_file($uploaded_files['cv'], isset($existing_application['cv']) ? $existing_application['cv'] : ''),
				"house_job_certificate"						 => $this->resolve_uploaded_application_file($uploaded_files['house_job_certificate'], isset($existing_application['house_job_certificate']) ? $existing_application['house_job_certificate'] : ''),
				"bds_degree"						 => $this->resolve_uploaded_application_file($uploaded_files['bds_degree'], isset($existing_application['bds_degree']) ? $existing_application['bds_degree'] : ''),
				"pmc_permanent_registration_certificate"						 => $this->resolve_uploaded_application_file($uploaded_files['pmc_permanent_registration_certificate'], isset($existing_application['pmc_permanent_registration_certificate']) ? $existing_application['pmc_permanent_registration_certificate'] : ''),
				"fcps_part_i_result"						 => $this->resolve_uploaded_application_file($uploaded_files['fcps_part_i_result'], isset($existing_application['fcps_part_i_result']) ? $existing_application['fcps_part_i_result'] : ''),
				"experience_certificate"						 => $this->resolve_uploaded_application_file($uploaded_files['experience_certificate'], isset($existing_application['experience_certificate']) ? $existing_application['experience_certificate'] : ''),
				"fourth_prof_attempt_cert"						 => $this->resolve_uploaded_application_file($uploaded_files['fourth_prof_attempt_cert'], isset($existing_application['fourth_prof_attempt_cert']) ? $existing_application['fourth_prof_attempt_cert'] : ''),
				"fifth_prof_attempt_cert"						 => $this->resolve_uploaded_application_file($uploaded_files['fifth_prof_attempt_cert'], isset($existing_application['fifth_prof_attempt_cert']) ? $existing_application['fifth_prof_attempt_cert'] : ''),
				"third_prof_attempt_cert"						 => $this->resolve_uploaded_application_file($uploaded_files['third_prof_attempt_cert'], isset($existing_application['third_prof_attempt_cert']) ? $existing_application['third_prof_attempt_cert'] : ''),
				"second_prof_attempt_cert"						 => $this->resolve_uploaded_application_file($uploaded_files['second_prof_attempt_cert'], isset($existing_application['second_prof_attempt_cert']) ? $existing_application['second_prof_attempt_cert'] : ''),
				"first_prof_attempt_cert"						 => $this->resolve_uploaded_application_file($uploaded_files['first_prof_attempt_cert'], isset($existing_application['first_prof_attempt_cert']) ? $existing_application['first_prof_attempt_cert'] : ''),
		
				"no_of_paper_file_one"						 => $this->resolve_uploaded_application_file($uploaded_files['no_of_paper_file_one'], isset($existing_application['no_of_paper_file_one']) ? $existing_application['no_of_paper_file_one'] : ''),
				"no_of_paper_file_two"						 => $this->resolve_uploaded_application_file($uploaded_files['no_of_paper_file_two'], isset($existing_application['no_of_paper_file_two']) ? $existing_application['no_of_paper_file_two'] : ''),
				"no_of_non_impact_paper_file_one"						 => $this->resolve_uploaded_application_file($uploaded_files['no_of_non_impact_paper_file_one'], isset($existing_application['no_of_non_impact_paper_file_one']) ? $existing_application['no_of_non_impact_paper_file_one'] : ''),
				"no_of_non_impact_paper_file_two"						 => $this->resolve_uploaded_application_file($uploaded_files['no_of_non_impact_paper_file_two'], isset($existing_application['no_of_non_impact_paper_file_two']) ? $existing_application['no_of_non_impact_paper_file_two'] : ''),
				"two_photographs_attested"						 => $this->resolve_uploaded_application_file($uploaded_files['two_photographs_attested'], isset($existing_application['two_photographs_attested']) ? $existing_application['two_photographs_attested'] : ''),
				"addmission_fee_payment"						 => $this->resolve_uploaded_application_file($uploaded_files['addmission_fee_payment'], isset($existing_application['addmission_fee_payment']) ? $existing_application['addmission_fee_payment'] : ''),
				"bds_dmc_input" => $this->resolve_uploaded_application_file($uploaded_files['bds_dmc_input'], isset($existing_application['bds_dmc_input']) ? $existing_application['bds_dmc_input'] : ''),
				"cnic_file" => $this->resolve_uploaded_application_file($uploaded_files['cnic_file'], isset($existing_application['cnic_file']) ? $existing_application['cnic_file'] : '')
				
			);
              
			}
			catch (Exception $e) {
			$save = false; // Set $save to false if an exception is caught
			$errorMessage = $e->getMessage(); // You can retrieve the error message using $e->getMessage()
			print_r($errorMessage);
			}
	
			if ($application_id > 0) {
				$this->db->where('id', $application_id);
				$this->db->update("fcps_bds_applicant", $submittedData);
				$submitted_id = $application_id;
			} else {
				$this->db->insert("fcps_bds_applicant", $submittedData);
				$submitted_id = $this->db->insert_id();
			}
			
			if ($this->db->error()['code'] == 0) {
				foreach ($selected_program['documents'] as $document) {
					$field = 'configured_document_' . (int) $document['id'];
					if (empty($uploaded_files[$field])) continue;
					$record = array('application_id' => $submitted_id, 'program_id' => (int) $selected_program['id'], 'document_label' => $document['label'], 'file_name' => $uploaded_files[$field]);
					if (isset($configured_existing[$document['label']])) $this->db->where('id', $configured_existing[$document['label']]['id'])->update('application_uploaded_documents', $record);
					else $this->db->insert('application_uploaded_documents', $record);
				}
				if ($this->db->error()['code'] != 0) { $this->reject_application('Application documents could not be saved. Please contact support.'); return; }
				if ($application_id > 0) {
					$messages = 'Application updated successfully!';
					$confirm_msg = 'Your application has been updated successfully.';
				}
			} else {
                $db_error = $this->db->error(); // Array with 'code' and 'message'
                $messages = "Failed to save data. Error: " . $db_error['message'];
                $confirm_msg = "Please try again later.";
				$save = false;
			}
			//}
	
			
		}
		} else {
			$save = false;
			$messages = 'You have already submitted two applications.';
		}

		
		if($this->input->is_ajax_request()){
			$message['success'] = $save ;
			$message['message'] = $messages ;
			$message['c_message'] = $confirm_msg ;
			echo json_encode($message);
		}
		else{
			$this->session->set_flashdata("message",$alert);
			redirect($_SERVER['HTTP_REFERER']);
		}
			
	}
	public function save_bds_form_old()
	{
		if (!$this->require_open_application(true)) return;
		$this->load->library('application_validation');
		$file_error = $this->application_validation->validate_uploads($_FILES);
		if ($file_error !== '') { $this->reject_application($file_error); return; }

		$alert = "Saved!";
		$form_data = $this->input->post();

		// echo "<pre>";
		// print_r($form_data);
		// die();

		$total_marks = 0;
		$random_string = $confirm_msg = $is_pass = '';
		$total_prof_marks = 0;
		$bds_comp_year_deduction = 0;
		$publication_marks = 0;
		$experience_in_teaching_marks = 0;
		$bds_comp_year_deduction = 0;
		$graduate_from_marks = 0;
		$final_prof_obt_mark = 0;
		$third_prof_obt_mark = 0;
		$second_prof_obt_mark = 0;
		$first_prof_obt_mark = 0;
		$total_marks = 0;
		
		$this->db->select("da.id,daod.is_pass,daod.passing_code");
		$this->db->join('doctors_aplications_other_data as daod','daod.applicant_id = da.id','left');
		$this->db->where(array('da.email'=>$form_data['email'], 'da.cnic'=>$form_data['cnic'], 'daod.specialty'=>$form_data['specialty'],'YEAR(da.date_added)'=> date('Y')));
		$this->db->from('doctors_aplications as da');
		$validation = $this->db->get_where();
		if($validation->num_rows() > 0){
			$validation_Data = $validation->row();
			if($validation_Data->is_pass == 'Passed'){
				$save = true;
				$messages = "As per Previous data you are Eligible! Passing Code: ".$validation_Data->passing_code;
			}else{
				$save = false;
				$messages = 'As per Previous data you are not Eligible!';
			}
		}else{
			
			if(isset($form_data['final_prof_obt_mark']) && $form_data['final_prof_obt_mark'] != ''){
				$final_prof_obt_mark = ($form_data['final_prof_obt_mark']/$form_data['final_prof_total_mark'])*100; 
			}
			if(isset($form_data['third_prof_obt_mark']) && $form_data['third_prof_obt_mark'] != ''){
				$third_prof_obt_mark = ($form_data['third_prof_obt_mark']/$form_data['third_prof_total_mark'])*100; 
			}
			if(isset($form_data['second_prof_obt_mark']) && $form_data['second_prof_obt_mark'] != ''){
				$second_prof_obt_mark = ($form_data['second_prof_obt_mark']/$form_data['second_pro_total_mark'])*100; 
			}
			if(isset($form_data['first_prof_obt_mark']) && $form_data['first_prof_obt_mark'] != ''){
				$first_prof_obt_mark = ($form_data['first_prof_obt_mark']/$form_data['first_pro_total_mark'])*100; 
			}
			$final_prof_per  = (10 / 100) * $final_prof_obt_mark;
			$third_prof_per  = (10 / 100) * $third_prof_obt_mark;
			$second_prof_per = (10 / 100) * $second_prof_obt_mark;
			$first_prof_per	 = (10 / 100) * $first_prof_obt_mark;
			
			$total_prof_marks = $final_prof_per + $third_prof_per + $second_prof_per + $first_prof_per;


			
			if(isset($form_data['specialty_obt_mark']) && $form_data['specialty_obt_mark'] != ''){
				$total_spec_per = ($form_data['specialty_obt_mark']/$form_data['specialty_total_mark'])*100;
				$total_spec_percentage = (10 / 100) * $total_spec_per;
			}

			if(isset($form_data['total_distinction']) && $form_data['total_distinction'] != ''){
				$dist = $form_data['total_distinction'];
				if($form_data['total_distinction'] > 5){
					$dist = 5;
				}
				$total_distinction_marks = 2 * $dist;
			}
			if(isset($form_data['experience_in_teaching']) && $form_data['experience_in_teaching'] != ''){
				$exp = $form_data['experience_in_teaching'];
				if($form_data['experience_in_teaching'] > 5){
					$exp = 5;
				}
				$experience_in_teaching_marks = $exp;
			}

			if(isset($form_data['bds_comp_year']) && $form_data['bds_comp_year'] != ''){				
				$bds_comp_year_deduction = 5 * $form_data['bds_comp_year'];
			}
			if(isset($form_data['no_of_paper']) && $form_data['no_of_paper'] != ''){
				if(isset($form_data['no_of_paper']) && $form_data['no_of_paper'] > 0){
					$publication_marks = 2;
				}
			}
			if(isset($form_data['no_of_non_impact_paper']) && $form_data['no_of_non_impact_paper'] > 0){
				if($publication_marks > 0){
				}else{	
					if($form_data['no_of_non_impact_paper'] >= 2){
						$publication_marks = 2;
					}elseif($form_data['no_of_non_impact_paper'] == 1){
						$publication_marks = 1;
					}else{
						$publication_marks = 0;
					}
				}
			}
			if(isset($form_data['graduate_from']) && $form_data['graduate_from']){
				if($form_data['graduate_from'] == 'iod-cmh-lmc'){
					$graduate_from_marks = 10;
				}elseif($form_data['graduate_from'] == 'nums'){
					$graduate_from_marks = 5;
				}
				else{
					if($form_data['graduate_from'] == 'other-college'){
						$graduate_from_marks = 0;
					}
				}
			}

			$total_marks = $total_prof_marks + $graduate_from_marks + $experience_in_teaching_marks + $total_spec_percentage 
			+ $total_distinction_marks + $publication_marks - $bds_comp_year_deduction;
			if(isset($form_data['is_cmhiod_emp']) && $form_data['is_cmhiod_emp'] == 1){$total_marks = $total_marks +5;}
			/*
			echo $total_marks;
			echo '<br>';
				echo $total_prof_marks ; 
			echo '<br>';
			echo $graduate_from_marks ;
			echo '<br>';
			echo $experience_in_teaching_marks ;
			echo '<br>';
			echo $total_spec_percentage ;
			echo '<br>';
			echo $total_distinction_marks ;
			echo '<br>';
			echo $publication_marks;
			echo '<br>';
			echo $bds_comp_year_deduction;

			// echo $total_marks;
			//die();
			*/
			if($total_marks >= 34){
				$random_string = $this->generateRandomString();
				$is_pass = 'Passed';
				$messages = 'You are Eligible for interview! Please submit to continue.';
				$confirm_msg = "You are Eligible for interview!"."<br>Please Note and Bring this code with you at the time of interview:"."<br><span style='color:blue'>".$random_string."</span>";
				
				$email_data['From'] = "noreply@cmhlmc.com";
				$email_data['To'] = $form_data['email'];
				$email_data['Subject'] = 'Application Successful for FCPS Part II Training at CMH - LMC & IOD';
				$email_data['Message'] = 'You have successfully applied for FCPS Part II Training at CMH - LMC & IOD!'.'<br>Please Note and Bring this code with you at the time of interview:'.'<br><span style="color:blue">'.$random_string.'</span>';
				$sent=$this->sendmail($email_data);
				
				$save = true;
			}else{
				$confirm_msg = '';
				$is_pass = 'Fail';
				$messages = 'Due to non fulfillment of requisite criterion your application cannot be processed!';
				$save = false;
			}
			
			if(isset($_FILES)){
				$pathh = "assets/application-documents/";
				if (!file_exists($pathh)) {  mkdir($pathh, 0777, true); } 

					$config = array(); 
					$config['upload_path']          = $pathh; 
					$config['allowed_types']        = 'pdf|doc|docx|jpg|jpeg|png';
					$config['max_size']             = 1024*1024*1024*1024; 
					$config['encrypt_name']         = true; 

					$this->load->library('upload', $config); 

					if ( ! $this->upload->do_upload('cv')) 
					{ 
						 $error = array('error' => $this->upload->display_errors());
						//print_r($error);
					} 
					else 
					{  
						$file_data =  $this->upload->data(); 
						$cv_name = $file_data['file_name'];
					} 

					if ( ! $this->upload->do_upload('under_graduate_transcript')) 
					{ 
						 $error = array('error' => $this->upload->display_errors());
						//print_r($error);
					} 
					else 
					{  
						$file_data =  $this->upload->data(); 
						$under_graduate_transcript = $file_data['file_name'];
					} 

					if ( ! $this->upload->do_upload('house_job_certificate')) 
					{ 
						 $error = array('error' => $this->upload->display_errors());
						//print_r($error);
					} 
					else 
					{  
						$file_data =  $this->upload->data(); 
						$house_job_certificate = $file_data['file_name'];
					} 

					if ( ! $this->upload->do_upload('pmc_permanent_registration_certificate')) 
					{ 
						 $error = array('error' => $this->upload->display_errors());
						//print_r($error);
					} 
					else 
					{  
						$file_data =  $this->upload->data(); 
						$pmc_permanent_registration_certificate = $file_data['file_name'];
					} 

					if ( ! $this->upload->do_upload('fcps_part_i_result')) 
					{ 
						 $error = array('error' => $this->upload->display_errors());
						//print_r($error);
					} 
					else 
					{  
						$file_data =  $this->upload->data(); 
						$fcps_part_i_result = $file_data['file_name'];
					} 

					if ( ! $this->upload->do_upload('experience_certificate')) 
					{ 
						 $error = array('error' => $this->upload->display_errors());
						//print_r($error);
					} 
					else 
					{  
						$file_data =  $this->upload->data(); 
						$experience_certificate = $file_data['file_name'];
					} 

					if ( ! $this->upload->do_upload('cnic_file')) 
					{ 
						 $error = array('error' => $this->upload->display_errors());
						//print_r($error);
					} 
					else 
					{  
						$file_data =  $this->upload->data(); 
						$cnic_file = $file_data['file_name'];
					} 

					if ( ! $this->upload->do_upload('two_photographs_attested')) 
					{ 
						 $error = array('error' => $this->upload->display_errors());
						//print_r($error);
					} 
					else 
					{  
						$file_data =  $this->upload->data(); 
						$two_photographs_attested = $file_data['file_name'];
					} 

					if ( ! $this->upload->do_upload('noc_from_the_employer')) 
					{ 
						 $error = array('error' => $this->upload->display_errors());
						//print_r($error);
					} 
					else 
					{  
						$file_data =  $this->upload->data(); 
						$noc_from_the_employer = $file_data['file_name'];
					} 
			}
			
			$student_data = array(
				"hiring_id" => 4,
				"name" => isset($form_data['name']) ? $form_data['name'] : '',
				"cnic" => isset($form_data['cnic']) ? $form_data['cnic'] : '',
				"email" => isset($form_data['email']) ? $form_data['email'] : '',
				"phone" => isset($form_data['phone_no']) ? $form_data['phone_no'] : '',
			);
			$this->db->insert("doctors_aplications",$student_data);
			$applicant_id = $this->db->insert_id();
			$submittedData = array(
				"applicant_id" 				 => $applicant_id,
				"specialty" 				 => isset($form_data['specialty']) ? $form_data['specialty'] : '',
				"specialty_total_mark" 		 => isset($form_data['specialty_total_mark']) ? $form_data['specialty_total_mark'] : '',
				"specialty_obt_mark" 		 => isset($form_data['specialty_obt_mark']) ? $form_data['specialty_obt_mark'] : '',
				"final_prof_total_mark" 	 => isset($form_data['final_prof_total_mark']) ? $form_data['final_prof_total_mark'] : '',
				"final_prof_obt_mark" 		 => isset($form_data['final_prof_obt_mark']) ? $form_data['final_prof_obt_mark'] : '',
				"third_prof_total_mark"		 => isset($form_data['third_prof_total_mark']) ? $form_data['third_prof_total_mark'] : '',
				"third_prof_obt_mark" 		 => isset($form_data['third_prof_obt_mark']) ? $form_data['third_prof_obt_mark'] : '',
				"second_pro_total_mark" 	 => isset($form_data['second_pro_total_mark']) ? $form_data['second_pro_total_mark'] : '',
				"second_prof_obt_mark" 		 => isset($form_data['second_prof_obt_mark']) ? $form_data['second_prof_obt_mark'] : '',
				"first_pro_total_mark" 		 => isset($form_data['first_pro_total_mark']) ? $form_data['first_pro_total_mark'] : '',
				"first_prof_obt_mark" 		 => isset($form_data['first_prof_obt_mark']) ? $form_data['first_prof_obt_mark'] : '',
				"total_distinction" 		 => isset($form_data['total_distinction']) ? $form_data['total_distinction'] : '',
				"experience_in_teaching" 	 => isset($form_data['experience_in_teaching']) ? $form_data['experience_in_teaching'] : '',
				"bds_comp_year" 		 	 => isset($form_data['bds_comp_year']) ? $form_data['bds_comp_year'] : '',
				"graduate_from" 		 	 => isset($form_data['graduate_from']) ? $form_data['graduate_from'] : '',
				"publication" 		 		 => isset($form_data['publication']) ? $form_data['publication'] : '',
				"no_of_paper" 		 		 => isset($form_data['no_of_paper']) ? $form_data['no_of_paper'] : '',
				"no_of_non_impact_paper" 	 => isset($form_data['no_of_non_impact_paper']) ? $form_data['no_of_non_impact_paper'] : '',
				"is_pass" 					 => isset($is_pass) ? $is_pass : '',
				"passing_code" 				 => isset($random_string) ? $random_string : '',
				"is_cmhiod_emp"				 => isset($form_data['is_cmhiod_emp']) ? $form_data['is_cmhiod_emp'] : '',
				"total_marks" 				 => isset($total_marks) ? $total_marks : '',
				"cv"						 => isset($cv_name) ? $cv_name : '',
				"pmc_no"					 => isset($form_data['pmc_no']) ? $form_data['pmc_no'] : '',
				"under_graduate_transcript"	 => isset($under_graduate_transcript) ? $under_graduate_transcript : '', 
				"house_job_certificate"					 => isset($house_job_certificate) ? $house_job_certificate : '', 
				"pmc_permanent_registration_certificate" => isset($pmc_permanent_registration_certificate) ? $pmc_permanent_registration_certificate : '', 
				"fcps_part_i_result"					 => isset($fcps_part_i_result) ? $fcps_part_i_result : '', 
				"experience_certificate"				 => isset($experience_certificate) ? $experience_certificate : '', 
				"cnic_file"					 			 => isset($cnic_file) ? $cnic_file : '', 
				"two_photographs_attested"				 => isset($two_photographs_attested) ? $two_photographs_attested : '', 
				"noc_from_the_employer"					 => isset($noc_from_the_employer) ? $noc_from_the_employer : '', 
			);
			
			//echo "<pre>";
			//print_r($submittedData);
			//die();

			$this->db->insert("doctors_aplications_other_data",$submittedData);
			$submitted_id = $this->db->insert_id();
				
		}

		if($this->input->is_ajax_request()){
			$message['success'] = $save ;
			$message['message'] = $messages ;
			$message['c_message'] = $confirm_msg ;
			return json_encode($message);
		}
		else{
			$this->session->set_flashdata("message",$alert);
			redirect($_SERVER['HTTP_REFERER']);
		}
         
	}

	public function generateRandomString($length = 10) {
		$characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
		$charactersLength = strlen($characters);
		$randomString = '';
		for ($i = 0; $i < $length; $i++) {
			$randomString .= $characters[rand(0, $charactersLength - 1)];
		}
		return $randomString;
	}
	public function sendmail($email_data = array())
    {
      $config = Array(

          'protocol'  => 'smtp',
          'smtp_host' => '//email.cmhlmc.com',
          'smtp_port' => 465,
          'smtp_user' => 'noreply@cmhlmc.com',
          'smtp_pass' => 'MpQN0f-48qF26@', 
          'newline'   =>  "\r\n",
          'validation'   => true,
          'mailtype'  => 'html', 
          'charset'   => 'iso-8859-1', 
          'wordwrap'  => TRUE
      );

      $this->load->library('email', $config);
      $this->email->set_newline("\r\n");
      $this->email->set_mailtype("html"); 
      $this->email->from('noreply@cmhlmc.com', "FCPS Part II Training Application");
      $this->email->to($email_data['To']);
      $this->email->reply_to($email_data['To'],  $email_data['From']);
      $this->email->subject($email_data['Subject']);
      $this->email->message($email_data['Message']);
      $result = $this->email->send();
      return $result; 
    }
    
}
