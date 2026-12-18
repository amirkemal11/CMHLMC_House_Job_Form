<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin extends MY_Controller {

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

	public function index()
	{
		redirect('admin/admin_users');
	}

    public function application_settings()
    {
        $this->load->library('application_settings');
        $data['view'] = 'application_settings';
        $data['settings'] = $this->application_settings->get();
        $data['programs'] = $this->db->where('item_type', 'program')->order_by('label')->get('application_form_configuration')->result_array();
        $data['all_program_items'] = array();
        $program_ids = array_column($data['programs'], 'id');
        if ($program_ids) {
            $all_items = $this->db->where_in('parent_id', $program_ids)->where_in('item_type', array('specialty', 'document', 'band'))->order_by('sort_order')->get('application_form_configuration')->result_array();
            foreach ($all_items as $item) $data['all_program_items'][$item['parent_id']][$item['item_type']][] = $item;
        }
        $data['selected_program'] = null;
        $data['program_items'] = array('specialty' => array(), 'document' => array(), 'band' => array());
        $program_id = (int) $this->input->get('program');
        if ($program_id > 0) {
            foreach ($data['programs'] as $program) {
                if ((int) $program['id'] === $program_id) $data['selected_program'] = $program;
            }
            if ($data['selected_program']) {
                $data['program_items'] = array_merge($data['program_items'], isset($data['all_program_items'][$program_id]) ? $data['all_program_items'][$program_id] : array());
            }
        }
        $data['drawer_open'] = (bool) $data['selected_program'] || $this->input->get('new') === '1';
        $posted = $this->session->flashdata('program_input');
        if (is_array($posted)) {
            $data['drawer_open'] = true;
            $data['selected_program'] = array(
                'id' => $program_id,
                'label' => isset($posted['program_name']) && is_scalar($posted['program_name']) ? (string) $posted['program_name'] : '',
                'enabled' => isset($posted['program_enabled']) && $posted['program_enabled'] === '1',
                'number_value' => isset($posted['prof_count']) && is_scalar($posted['prof_count']) ? $posted['prof_count'] : 4,
                'minimum_value' => isset($posted['passing_marks']) && is_scalar($posted['passing_marks']) ? $posted['passing_marks'] : '',
            );
            $data['program_items'] = array('specialty' => array(), 'document' => array(), 'band' => array());
            foreach (isset($posted['specialties']) && is_array($posted['specialties']) ? $posted['specialties'] : array() as $label) {
                if (is_scalar($label)) $data['program_items']['specialty'][] = array('label' => (string) $label);
            }
            foreach (isset($posted['documents']) && is_array($posted['documents']) ? $posted['documents'] : array() as $document) {
                if (!is_array($document)) continue;
                $types = isset($document['types']) && is_array($document['types']) ? array_intersect(array_filter($document['types'], 'is_string'), array('pdf', 'doc', 'docx', 'jpg', 'jpeg', 'png')) : array();
                $data['program_items']['document'][] = array('label' => isset($document['name']) && is_scalar($document['name']) ? (string) $document['name'] : '', 'text_value' => implode(',', $types), 'required' => isset($document['requirement']) && $document['requirement'] === 'required');
            }
            foreach (isset($posted['bands']) && is_array($posted['bands']) ? $posted['bands'] : array() as $band) {
                if (!is_array($band)) continue;
                $data['program_items']['band'][] = array('minimum_value' => isset($band['min']) && is_scalar($band['min']) ? $band['min'] : '', 'maximum_value' => isset($band['max']) && is_scalar($band['max']) ? $band['max'] : '', 'number_value' => isset($band['marks']) && is_scalar($band['marks']) ? $band['marks'] : '');
            }
        }
        $this->load->view('admin/template', $data);
    }

    public function set_application_program_status()
    {
        if ($this->input->method() !== 'post') show_404();
        $id = (int) $this->input->post('program_id');
        $status = $this->input->post('enabled');
        if ($id < 1 || !in_array($status, array('0', '1'), true) || !$this->db->get_where('application_form_configuration', array('id' => $id, 'item_type' => 'program'))->row_array()) {
            $this->session->set_flashdata('settings_error', 'Program not found or invalid status.');
        } else {
            $this->db->where('id', $id)->where('item_type', 'program')->update('application_form_configuration', array('enabled' => (int) $status));
            $this->session->set_flashdata('settings_success', 'Program status saved.');
        }
        redirect('admin/application_settings#program-settings');
    }

    public function save_application_program()
    {
        if ($this->input->method() !== 'post') show_404();
        $id = (int) $this->input->post('program_id');
        $name = trim((string) $this->input->post('program_name'));
        $count = (int) $this->input->post('prof_count');
        $threshold = trim((string) $this->input->post('passing_marks'));
        $specialties = $this->input->post('specialties');
        $documents = $this->input->post('documents');
        $bands = $this->input->post('bands');
        $specialties = is_array($specialties) ? array_values(array_unique(array_filter(array_map(function ($value) { return is_scalar($value) ? trim((string) $value) : ''; }, $specialties), 'strlen'))) : array();
        $documents = is_array($documents) ? $documents : array();
        $bands = is_array($bands) ? $bands : array();
        $items = array();
        $error = '';
        if ($name === '' || mb_strlen($name) > 255 || $count < 1 || $count > 10 || !is_numeric($threshold) || (float) $threshold < 0 || !$specialties) {
            $error = 'Enter a program name, 1–10 profs, valid passing marks and at least one specialty.';
        }
        foreach ($specialties as $specialty) {
            if (mb_strlen($specialty) > 255) $error = 'Specialty names must be at most 255 characters.';
            $items[] = array('item_type' => 'specialty', 'label' => $specialty);
        }
        foreach ($documents as $document) {
            if (!is_array($document)) { $error = 'Invalid document.'; break; }
            $document_name = isset($document['name']) && is_scalar($document['name']) ? trim((string) $document['name']) : '';
            $types = isset($document['types']) && is_array($document['types']) ? $document['types'] : array();
            foreach ($types as $type) if (!is_string($type)) { $error = 'Invalid file type.'; break 2; }
            $types = array_values(array_unique($types));
            $requirement = isset($document['requirement']) && is_string($document['requirement']) ? $document['requirement'] : '';
            if ($document_name === '' && !$types) continue;
            if ($document_name === '' || mb_strlen($document_name) > 255 || !$types || array_diff($types, array('pdf', 'doc', 'docx', 'jpg', 'jpeg', 'png')) || !in_array($requirement, array('required', 'optional'), true)) {
                $error = 'Enter a document name and select at least one supported file type.';
                break;
            }
            $items[] = array('item_type' => 'document', 'label' => $document_name, 'text_value' => implode(',', $types), 'required' => $requirement === 'required' ? 1 : 0);
        }
        foreach ($bands as $band) {
            if (!is_array($band)) { $error = 'Invalid merit band.'; break; }
            $min = isset($band['min']) && is_scalar($band['min']) ? trim((string) $band['min']) : '';
            $max = isset($band['max']) && is_scalar($band['max']) ? trim((string) $band['max']) : '';
            $marks = isset($band['marks']) && is_scalar($band['marks']) ? trim((string) $band['marks']) : '';
            if ($min === '' && $max === '' && $marks === '') continue;
            if (!is_numeric($min) || !is_numeric($max) || !is_numeric($marks) || (float) $min < 0 || (float) $max > 100 || (float) $min > (float) $max || (float) $marks < 0) {
                $error = 'Enter valid minimum, maximum and marks for each merit band.';
                break;
            }
            $items[] = array('item_type' => 'band', 'label' => 'Prof percentage', 'minimum_value' => $min, 'maximum_value' => $max, 'number_value' => $marks);
        }
        if (!$error && $id > 0 && !$this->db->get_where('application_form_configuration', array('id' => $id, 'item_type' => 'program'))->row_array()) $error = 'Program not found.';
        if ($error) {
            $this->session->set_flashdata('settings_error', $error);
            $this->session->set_flashdata('program_input', $this->input->post());
            redirect('admin/application_settings' . ($id ? '?program=' . $id : '?new=1'));
            return;
        }
        $this->db->trans_begin();
        $program = array('item_type' => 'program', 'label' => $name, 'enabled' => $this->input->post('program_enabled') === '1' ? 1 : 0, 'number_value' => $count, 'minimum_value' => $threshold);
        if ($id) {
            $this->db->where('id', $id)->update('application_form_configuration', $program);
            $this->db->where('parent_id', $id)->where_in('item_type', array('specialty', 'document', 'band'))->delete('application_form_configuration');
        } else {
            $program['item_key'] = 'p_' . bin2hex(random_bytes(8));
            $this->db->insert('application_form_configuration', $program);
            $id = (int) $this->db->insert_id();
        }
        foreach ($items as $index => $item) {
            $item['parent_id'] = $id;
            $item['item_key'] = 'i_' . bin2hex(random_bytes(8));
            $item['sort_order'] = $index;
            $this->db->insert('application_form_configuration', $item);
        }
        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            $this->session->set_flashdata('settings_error', 'The program could not be saved.');
            $this->session->set_flashdata('program_input', $this->input->post());
            redirect('admin/application_settings' . ($this->input->post('program_id') ? '?program=' . (int) $this->input->post('program_id') : '?new=1'));
            return;
        } else {
            $this->db->trans_commit();
            $this->session->set_flashdata('settings_success', 'Program configuration saved.');
        }
        redirect('admin/application_settings#program-settings');
    }

    public function save_application_settings()
    {
        if ($this->input->method() !== 'post') show_404();
        $this->load->library('application_settings');
        $deadline = trim((string) $this->input->post('deadline'));
        $induction = (string) $this->input->post('induction_no');
        $date = $deadline === '' ? false : DateTime::createFromFormat('!Y-m-d', $deadline);
        if (($deadline !== '' && (!$date || $date->format('Y-m-d') !== $deadline)) || !preg_match('/^[1-9][0-9]{0,5}$/', $induction)) {
            $this->session->set_flashdata('settings_error', 'Enter a valid deadline and induction number.');
        } else {
            $settings = array('enabled' => $this->input->post('enabled') === '1', 'deadline' => $deadline, 'induction_no' => (int) $induction);
            if ($this->application_settings->save($settings)) {
                $this->session->set_flashdata('settings_success', 'Application settings saved.');
            } else {
                $this->session->set_flashdata('settings_error', 'Settings could not be saved. Check the database connection.');
            }
        }
        redirect('admin/application_settings');
    }

    public function admin_users_this_year(){
		$data['view'] = "admin_users_this_year";
		$data['record_status'] = "no";

		$users = $this->Admin_modal->get_fcps_bds_records_this_year();
		
		if($users->num_rows() > 0)
		{
			$users_rec = "";
			
				 
				$status = $img_src = ""; 
				$user_img = "assets/backend/images/default-user.png";
				/*if( !is_null($value->Image) && $value->Image != "")
				{
				 	$user_img = ADMIN_ASSETS."adminassets/users/".$value->Id."/".$value->Image;
				 	$img_src = "assets/backend/adminassets/users/".$value->Id."/".$value->Image;
				}*/

				if(!file_exists($img_src))
                {
                   $user_img = ADMIN_ASSETS."/images/default-user.png";
                }                
				
                                
                // <td>'. $value->random_string.'</td>											
                // <td>'. $value->eligibility_total_marks.'</td>
				foreach ($users->result() as $key => $value) {
				$users_rec .= '<tr class="searchSection" id="rec_'. $value->id .'">
											<td>'.$value->name.'</td>
											<td>'.$value->program.'</td>
											<td>'. $value->specialty.'</td>
											<td>'. $value->cnic.'</td>											
											<td>'. $value->phone_no.'</td>											
											<td>'.$value->email.'</td><td>';									
											if($value->cv) {
				$users_rec .= '<a target="_blank" href="../assets/application-documents/'. $value->cv.'" class="text-								primary">Download</a>';
										 } else {
											 $users_rec .= "<p>No File</p>";
										 }
										$users_rec .= '</td>
											<td>'.date("l - F, d Y",strtotime($value->date_added)) .'</td>
											<td>
			                        <button type="button" onclick="view_record(\'view_user\','.$value->id.')" class="btn btn-dark waves-effect waves-light m-1 action-btn" > <i class="fa fa-eye"></i> </button>
                                    	<button type="button" onclick="window.open(\''.base_url('Admin_Report/application_report/'.$value->id).'\',\'_blank\')" class="btn btn-dark waves-effect waves-light m-1 action-btn"> <i class="fa fa-print"></i> </button>
			                    			</td>
										  </tr>';
									  	}

			$data['record_status'] = "yes";
			$data['users'] = $users_rec;
		}
		else
		{
			$data['users'] = no_record_found();		
		}

		$this->load->view('admin/template',$data);
	}

public function admin_users()
{
    $data['view'] = "admin_users";
    $data['record_status'] = "no";
    $data['users'] = '';

    $users = $this->Admin_modal->get_fcps_bds_records();

    if ($users && $users->num_rows() > 0) {

        $rows = '';

        foreach ($users->result() as $value) {

            // Safe defaults
            $cvHtml = '<span class="text-muted">No File</span>';

            if (!empty($value->cv)) {
                $cvHtml = '
                    <a href="' . base_url('Admin_Report/download_application/' . $value->id) . '"
                       class="btn btn-sm btn-success"
                       title="Download CV">
                       <i class="fa fa-download"></i>
                    </a>';
            }

            $rows .= '
                <tr id="rec_' . (int)$value->id . '">
                    <td>' . html_escape($value->name) . '</td>
                    <td>' . html_escape($value->program) . '</td>
                    <td>' . html_escape($value->specialty) . '</td>
                    <td>' . html_escape($value->cnic) . '</td>
                    <td>' . html_escape($value->phone_no) . '</td>
                    <td>' . html_escape($value->email) . '</td>
                    <td>' . $cvHtml . '</td>
                    <td>' . date("l - F d, Y", strtotime($value->date_added)) . '</td>
                    <td class="text-center">

                        <!-- View -->
                        <button type="button"
                            onclick="view_record(\'view_user\',' . (int)$value->id . ')"
                            class="btn btn-sm btn-dark m-1"
                            title="View">
                            <i class="fa fa-eye"></i>
                        </button>

                        <!-- Print -->
                        <a href="' . base_url('Admin_Report/application_report/' . $value->id) . '"
                           class="btn btn-sm btn-dark m-1"
                           title="Print">
                           <i class="fa fa-print"></i>
                        </a>

                        <button type="button"
                            data-id="' . (int)$value->id . '"
                            class="btn btn-sm btn-danger m-1 delete-application-btn"
                            title="Delete">
                            <i class="fa fa-trash"></i>
                        </button>


                    </td>
                </tr>';
        }

        $data['record_status'] = "yes";
        $data['users'] = $rows;
    } else {
        $data['users'] = no_record_found();
    }

    $this->load->view('admin/template', $data);
}

public function applications_report()
{
    $data['view'] = "applications_report";
    $data['record_status'] = "no";
    $data['users'] = '';
    $data['from_date'] = trim((string) $this->input->get('from_date', true));
    $data['to_date'] = trim((string) $this->input->get('to_date', true));
    $data['report_url'] = '';
    $data['error_message'] = '';
    $data['total_records'] = 0;

    if ($data['from_date'] !== '' || $data['to_date'] !== '') {
        if ($data['from_date'] === '' || $data['to_date'] === '') {
            $data['error_message'] = 'Please select both from date and to date.';
        } elseif ($data['from_date'] > $data['to_date']) {
            $data['error_message'] = 'From date cannot be greater than to date.';
        } else {
            $users = $this->Admin_modal->get_fcps_bds_records_by_date_range($data['from_date'], $data['to_date']);

            if ($users && $users->num_rows() > 0) {
                $rows = '';

                foreach ($users->result() as $value) {
                    $rows .= '
                        <tr id="rec_' . (int) $value->id . '">
                            <td>' . (int) $value->id . '</td>
                            <td>' . html_escape($value->name) . '</td>
                            <td>' . html_escape($value->program) . '</td>
                            <td>' . html_escape($value->specialty) . '</td>
                            <td>' . html_escape($value->cnic) . '</td>
                            <td>' . html_escape($value->phone_no) . '</td>
                            <td>' . html_escape($value->email) . '</td>
                            <td>' . date("Y-m-d H:i", strtotime($value->date_added)) . '</td>
                            <td class="text-center">
                                <a href="' . base_url('Admin_Report/application_report/' . $value->id) . '"
                                   class="btn btn-sm btn-dark m-1"
                                   target="_blank"
                                   title="Print Single Application">
                                   <i class="fa fa-print"></i>
                                </a>
                                <button type="button"
                                    data-id="' . (int) $value->id . '"
                                    class="btn btn-sm btn-danger m-1 delete-application-btn"
                                    title="Delete Application">
                                    <i class="fa fa-trash"></i>
                                </button>
                            </td>
                        </tr>';
                }

                $data['record_status'] = "yes";
                $data['users'] = $rows;
                $data['total_records'] = $users->num_rows();
                $data['report_url'] = base_url('Admin_Report/applications_report?from_date=' . urlencode($data['from_date']) . '&to_date=' . urlencode($data['to_date']));
            } else {
                $data['users'] = no_record_found();
            }
        }
    }

    $this->load->view('admin/template', $data);
}

 
 	public function admin_users_mbbs()
	{
		$data['view'] = "admin_users_mbbs";
		$data['record_status'] = "no";

		$users = $this->Admin_modal->get_fcps_mbbs_records();
		if($users->num_rows() > 0)
		{
			$users_rec = "";
			
				 
				$status = $img_src = ""; 
				$user_img = "assets/backend/images/default-user.png";
				/*if( !is_null($value->Image) && $value->Image != "")
				{
				 	$user_img = ADMIN_ASSETS."adminassets/users/".$value->Id."/".$value->Image;
				 	$img_src = "assets/backend/adminassets/users/".$value->Id."/".$value->Image;
				}*/

				if(!file_exists($img_src))
                {
                   $user_img = ADMIN_ASSETS."/images/default-user.png";
                }                
				
				foreach ($users->result() as $key => $value) {
				$users_rec .= '<tr class="searchSection" id="rec_'. $value->id .'">
											<td>'.$value->name.'</td>
											<td>'.$value->program.'</td>
											<td>'. $value->cnic.'</td>											
											<td>'. $value->phone_no.'</td>											
											<td>'.$value->email.'</td>											
											<td>'. $value->passing_code.'</td>											
											<td>'. $value->total_marks.'</td><td>';									
											if($value->cv) {
				$users_rec .= '<a target="_blank" href="../assets/application-documents/'. $value->cv.'" class="text-								primary">Download</a>';
										 } else {
											 $users_rec .= "<p>No File</p>";
										 }
										$users_rec .= '</td>
											<td>'.date("l - F, d Y",strtotime($value->date_added)) .'</td>
											<td>
			                        <button type="button" onclick="view_record(\'view_mbbs_user\','.$value->id.')" class="btn btn-dark waves-effect waves-light m-1 action-btn" > <i class="fa fa-eye"></i> </button>
			                    			</td>
										  </tr>';
									  	}

			$data['record_status'] = "yes";
			$data['users'] = $users_rec;
		}
		else
		{
			$data['users'] = no_record_found();		
		}

		$this->load->view('admin/template',$data);
	}
  
	public function form_categories()
	{
		$data['view'] = "form-categories";
		$data['categories'] = $categories = $forms = "";
		$data['record_status'] = "no";

		$table_rec = $this->Admin_modal->get_form_categories();
		$forms_rec = $this->Admin_modal->get_forms();

		foreach ($forms_rec->result() as $key => $value) {
			$forms .= '<option value='.$value->Id.'>'.$value->Title.'</option>';
		}

		foreach ($table_rec->result() as $key => $value) {
			$categories .= '<option value='.$value->Id.'>'.$value->Name.'</option>';
		}

		$data['forms'] = $forms;
		$data['categories'] = $categories;

		if($table_rec->num_rows() > 0)
		{	
			

			$records = "";
			foreach ($table_rec->result() as $key => $value) {
				  
				$status = "";  
                if($value->Status == 1)
                {
                	$status = "checked='checked'";
                }
 	
 				$img_src = "";
				$img = "";
				if(!is_null($value->Image) && $value->Image != "")
				{
				 	$img = ADMIN_ASSETS."adminassets/form_categories"."/".$value->Id."/".$value->Image;
                    $img_src = "assets/backend/adminassets/form_categories"."/".$value->Id."/".$value->Image;
				}

				if(!file_exists($img_src))
				{
					$img = ADMIN_ASSETS."/images/category.jfif";
				}

				 $records .= '<tr id="row_'.$value->Id.'">
			                     
				                    <td><img src="'.$img.'" style="width:80px;"></td>
				                    <td>'.$value->Name.'</td>
				                    <td>'.$value->Parent_Category_Name.'</td> 
				                    <td>
				                        <div class="mt-3">
				                            <input type="checkbox" '.$status.'  onchange="change_status(\'form_categories\','.$value->Id.')"  class="js-switch" data-color="green" data-secondary-color="#fd3550"/> 
				                        </div>
				                    </td>
				                    <td>
				                        <button type="button" onclick="view_record(\'view_form_category\','.$value->Id.')" class="btn btn-dark waves-effect waves-light m-1 action-btn" > <i class="fa fa-eye"></i> </button>
				                        <button type="button" onclick="edit_form(\'form_edit_form_category\','.$value->Id.')" class="btn btn-primary waves-effect waves-light m-1 action-btn"> <i class="fa fa-pencil"></i> </button>
				                        <button type="button" onclick="delete_record(\'form_categories\','.$value->Id.')" class="btn btn-danger waves-effect waves-light m-1 action-btn"> <i class="fa fa-trash"></i> </button>
				                    </td>
				                  </tr>';
			}

			$data['record_status'] = "yes";
			$data['records'] = $records;
		}
		else
		{
			$data['records'] = no_record_found();		
		}

		$this->load->view('admin/template',$data);
	}

	public function departments()
	{
		$data['view'] = "departments"; 
		$data['record_status'] = "no";

		$table_rec = $this->Admin_modal->get_departments();
		if($table_rec->num_rows() > 0)
		{	 
			 
			$records = "";
			foreach ($table_rec->result() as $key => $value) {
				  
				$status = "";  
                if($value->Status == 1)
                {
                	$status = "checked='checked'";
                }
 	
 				$img_src = "";
				$img = "";
				if(!is_null($value->Image) && $value->Image != "")
				{
				 	$img = ADMIN_ASSETS."adminassets/departments"."/".$value->Id."/".$value->Image;
                    $img_src = "assets/backend/adminassets/departments"."/".$value->Id."/".$value->Image;
				}

				if(!file_exists($img_src))
				{
					$img = ADMIN_ASSETS."/images/category.jfif";
				}

				 $records .= '<tr id="row_'.$value->Id.'">
			                     
				                    <td><img src="'.$img.'" style="width:80px;"></td>
				                    <td>'.$value->Name.'</td>
				                    <td>'.$value->Sort_Order.'</td> 
				                    <td>
				                        <div class="mt-3">
				                            <input type="checkbox" '.$status.'  onchange="change_status(\'departments\','.$value->Id.')"  class="js-switch" data-color="green" data-secondary-color="#fd3550"/> 
				                        </div>
				                    </td>
				                    <td>
				                        <button type="button" onclick="view_record(\'view_department\','.$value->Id.')" class="btn btn-dark waves-effect waves-light m-1 action-btn" > <i class="fa fa-eye"></i> </button>
				                        <button type="button" onclick="edit_form(\'form_edit_department\','.$value->Id.')" class="btn btn-primary waves-effect waves-light m-1 action-btn"> <i class="fa fa-pencil"></i> </button>
				                        <button type="button" onclick="delete_record(\'departments\','.$value->Id.')" class="btn btn-danger waves-effect waves-light m-1 action-btn"> <i class="fa fa-trash"></i> </button>
				                    </td>
				                  </tr>';
			}

			$data['record_status'] = "yes";
			$data['records'] = $records;
		}
		else
		{
			$data['records'] = no_record_found();		
		}

		$this->load->view('admin/template',$data);
	}
 
	public function organizations()
	{
		$data['view'] = "organizations";
		$data['org_types'] = $org_types = "";
		$data['industries'] = $industries = "";
		$data['record_status'] = "no";

		$industry_table = $this->Admin_modal->get_industries();
		$parent_table_Rec = $this->Admin_modal->get_org_types();
		$table_rec = $this->Admin_modal->get_organizations();
		foreach ($parent_table_Rec->result() as $key => $value) {
				$org_types .= '<option value='.$value->Id.'>'.$value->Name.'</option>';
		} 

		foreach ($industry_table->result() as $key => $value) {
				$industries .= '<option value='.$value->Id.'>'.$value->Name.'</option>';
		}
		 
	    $data['industries'] = $industries;
	    $data['org_types'] = $org_types;

		if($table_rec->num_rows() > 0)
		{	 
			$records = "";
			foreach ($table_rec->result() as $key => $value) {
				  
				$status = "";  
                if($value->Status == 1)
                {
                	$status = "checked='checked'";
                }
 				
 				$img_src = "";
				$img = "";
				if(!is_null($value->Image) && $value->Image != "")
				{
				 	$img = ADMIN_ASSETS."adminassets/organizations"."/".$value->Id."/".$value->Image;
                    $img_src = "assets/backend/adminassets/organizations"."/".$value->Id."/".$value->Image;
				}

				if(!file_exists($img_src))
				{
					$img = ADMIN_ASSETS."/images/category.jfif";
				}
 				 

				 $records .= '<tr id="row_'.$value->Id.'"> 
				  					<td><img src="'.$img.'" style="width:80px;"></td>
				                    <td>'.$value->Name.'</td>
				                    <td>'.$value->Org_Type.'</td> 
				                    <td>'.$value->Sort_Order.'</td>
				                    <td>
				                        <div class="mt-3">
				                            <input type="checkbox" '.$status.'  onchange="change_status(\'organizations\','.$value->Id.')"  class="js-switch" data-color="green" data-secondary-color="#fd3550"/> 
				                        </div>
				                    </td>
				                    <td>
				                        <button type="button" onclick="view_record(\'view_organization\','.$value->Id.')" class="btn btn-dark waves-effect waves-light m-1 action-btn" > <i class="fa fa-eye"></i> </button>
				                        <button type="button" onclick="edit_form(\'form_edit_organization\','.$value->Id.')" class="btn btn-primary waves-effect waves-light m-1 action-btn"> <i class="fa fa-pencil"></i> </button>
				                        <button type="button" onclick="delete_record(\'organizations\','.$value->Id.')" class="btn btn-danger waves-effect waves-light m-1 action-btn"> <i class="fa fa-trash"></i> </button>
				                    </td>
				                  </tr>';
			}

			$data['record_status'] = "yes";
			$data['records'] = $records;
		}
		else
		{
			$data['records'] = no_record_found();		
		}

		$this->load->view('admin/template',$data);
	} 
 
	public function questions()
	{
		$data['view'] = "questions"; 
		$data['record_status'] = "no";

		$table_rec = $this->Admin_modal->get_questions();
		if($table_rec->num_rows() > 0)
		{	 

			$records = "";
			foreach ($table_rec->result() as $key => $value) {
				  
				$status = "";  
                if($value->Status == 1)
                {
                	$status = "checked='checked'";
                } 

				 $records .= '<tr id="row_'.$value->Id.'"> 
				                    <td style="max-width:200px; white-space: normal ">'.$value->Question.'</td>
				                    <td>'.$value->Sort_Order.'</td> 
				                    <td>'.substr($value->Description,0,50).'</td> 
				                    <td>
				                        <div class="mt-3">
				                            <input type="checkbox" '.$status.'  onchange="change_status(\'questions\','.$value->Id.')"  class="js-switch" data-color="green" data-secondary-color="#fd3550"/> 
				                        </div>
				                    </td>
				                    <td>
				                        <button type="button" onclick="view_record(\'view_question\','.$value->Id.')" class="btn btn-dark waves-effect waves-light m-1 action-btn" > <i class="fa fa-eye"></i> </button>
				                        <a href="'.base_url("admin/add_question").'/'.$value->Id.'"><button type="button" class="btn btn-primary waves-effect waves-light m-1 action-btn"> <i class="fa fa-pencil"></i> </button></a>
				                        <button type="button" onclick="delete_record(\'questions\','.$value->Id.')" class="btn btn-danger waves-effect waves-light m-1 action-btn"> <i class="fa fa-trash"></i> </button>
				                    </td>
				                  </tr>';
			}

			$data['record_status'] = "yes";
			$data['records'] = $records;
		}
		else
		{
			$data['records'] = no_record_found();		
		}

		$this->load->view('admin/template',$data);
	}
	public function add_form(){
		if($this->uri->segment(3)){
			if(is_numeric($this->uri->segment(3))){
				$data['form_id'] = $this->uri->segment(3);
			}
		}

		$data['view'] = "add-form"; 
		$this->load->view('admin/template',$data);
	}

	public function add_question(){
		if($this->uri->segment(3)){
			if(is_numeric($this->uri->segment(3))){
				$data['question_id'] = $this->uri->segment(3);
			}
		}

		$data['view'] = "add-question"; 
		$this->load->view('admin/template',$data);
	}
	public function forms()
	{
		$data['view'] = "forms"; 
		$data['record_status'] = "no";

		$table_rec = $this->Admin_modal->get_forms();
		if($table_rec->num_rows() > 0)
		{	 
			$records = "";
			foreach ($table_rec->result() as $key => $value) {
				  
				$status = "";  
                if($value->Status == 1)
                {
                	$status = "checked='checked'";
                } 

				 $records .= '<tr id="row_'.$value->Id.'"> 
				                    <td style="max-width:200px; white-space: normal ">'.$value->Title.'</td>
				                    <td>'.$value->Form_Type.'</td> 
				                    <td>'.$value->Sort_Order.'</td> 
				                   
				                    <td>
				                        <div class="mt-3">
				                            <input type="checkbox" '.$status.'  onchange="change_status(\'forms\','.$value->Id.')"  class="js-switch" data-color="green" data-secondary-color="#fd3550"/> 
				                        </div>
				                    </td>
				                    <td>
				                        <button type="button" onclick="view_record(\'view_form\','.$value->Id.')" class="btn btn-dark waves-effect waves-light m-1 action-btn" > <i class="fa fa-eye"></i> </button>
				                        <a href="'.base_url('admin/add_form').'/'.$value->Id.'"><button type="button" class="btn btn-primary waves-effect waves-light m-1 action-btn"> <i class="fa fa-pencil"></i> </button></a>
				                        <button type="button" onclick="delete_record(\'forms\','.$value->Id.')" class="btn btn-danger waves-effect waves-light m-1 action-btn"> <i class="fa fa-trash"></i> </button>
				                    </td>
				                  </tr>';
			}

			$data['record_status'] = "yes";
			$data['records'] = $records;
		}
		else
		{
			$data['records'] = no_record_found();		
		}

		$this->load->view('admin/template',$data);
	}


	public function designations()
	{
		$data['view'] = "designations"; 
		$data['record_status'] = "no";

		$table_rec = $this->Admin_modal->get_designations();
		if($table_rec->num_rows() > 0)
		{	
			 
			 

			$records = "";
			foreach ($table_rec->result() as $key => $value) {
				  
				$status = "";  
                if($value->Status == 1)
                {
                	$status = "checked='checked'";
                } 

				 $records .= '<tr id="row_'.$value->Id.'"> 
				                    <td>'.$value->Name.'</td>
				                    <td>'.$value->Sort_Order.'</td> 
				                    <td>'.substr($value->Description,0,50).'</td> 
				                    <td>
				                        <div class="mt-3">
				                            <input type="checkbox" '.$status.'  onchange="change_status(\'designations\','.$value->Id.')"  class="js-switch" data-color="green" data-secondary-color="#fd3550"/> 
				                        </div>
				                    </td>
				                    <td>
				                        <button type="button" onclick="view_record(\'view_designation\','.$value->Id.')" class="btn btn-dark waves-effect waves-light m-1 action-btn" > <i class="fa fa-eye"></i> </button>
				                        <button type="button" onclick="edit_form(\'form_edit_designation\','.$value->Id.')" class="btn btn-primary waves-effect waves-light m-1 action-btn"> <i class="fa fa-pencil"></i> </button>
				                        <button type="button" onclick="delete_record(\'designations\','.$value->Id.')" class="btn btn-danger waves-effect waves-light m-1 action-btn"> <i class="fa fa-trash"></i> </button>
				                    </td>
				                  </tr>';
			}

			$data['record_status'] = "yes";
			$data['records'] = $records;
		}
		else
		{
			$data['records'] = no_record_found();		
		}

		$this->load->view('admin/template',$data);
	}

	public function education_levels()
	{
		$data['view'] = "education_levels"; 
		$data['record_status'] = "no";

		$table_rec = $this->Admin_modal->get_education_levels();
		if($table_rec->num_rows() > 0)
		{	 
			$records = "";
			foreach ($table_rec->result() as $key => $value) {
				  
				$status = "";  
                if($value->Status == 1)
                {
                	$status = "checked='checked'";
                } 

				 $records .= '<tr id="row_'.$value->Id.'"> 
				                    <td>'.$value->Name.'</td>
				                    <td>'.$value->Sort_Order.'</td> 
				                    <td>'.substr($value->Description,0,50).'</td> 
				                    <td>
				                        <div class="mt-3">
				                            <input type="checkbox" '.$status.'  onchange="change_status(\'education_levels\','.$value->Id.')"  class="js-switch" data-color="green" data-secondary-color="#fd3550"/> 
				                        </div>
				                    </td>
				                    <td>
				                        <button type="button" onclick="view_record(\'view_education_level\','.$value->Id.')" class="btn btn-dark waves-effect waves-light m-1 action-btn" > <i class="fa fa-eye"></i> </button>
				                        <button type="button" onclick="edit_form(\'form_edit_education_level\','.$value->Id.')" class="btn btn-primary waves-effect waves-light m-1 action-btn"> <i class="fa fa-pencil"></i> </button>
				                        <button type="button" onclick="delete_record(\'education_levels\','.$value->Id.')" class="btn btn-danger waves-effect waves-light m-1 action-btn"> <i class="fa fa-trash"></i> </button>
				                    </td>
				                  </tr>';
			}

			$data['record_status'] = "yes";
			$data['records'] = $records;
		}
		else
		{
			$data['records'] = no_record_found();		
		}

		$this->load->view('admin/template',$data);
	}

	public function tags()
	{
		$data['view'] = "tags"; 
		$data['record_status'] = "no";

		$table_rec = $this->Admin_modal->get_tags();
		if($table_rec->num_rows() > 0)
		{	
			 
			 

			$records = "";
			foreach ($table_rec->result() as $key => $value) {
				  
				$status = "";  
                if($value->Status == 1)
                {
                	$status = "checked='checked'";
                } 

				 $records .= '<tr id="row_'.$value->Id.'"> 
				                    <td>'.$value->Name.'</td>
				                    <td>'.$value->Sort_Order.'</td> 
				                    <td>'.substr($value->Description,0,50).'</td> 
				                    <td>
				                        <div class="mt-3">
				                            <input type="checkbox" '.$status.'  onchange="change_status(\'tags\','.$value->Id.')"  class="js-switch" data-color="green" data-secondary-color="#fd3550"/> 
				                        </div>
				                    </td>
				                    <td>
				                        <button type="button" onclick="view_record(\'view_tag\','.$value->Id.')" class="btn btn-dark waves-effect waves-light m-1 action-btn" > <i class="fa fa-eye"></i> </button>
				                        <button type="button" onclick="edit_form(\'form_edit_tag\','.$value->Id.')" class="btn btn-primary waves-effect waves-light m-1 action-btn"> <i class="fa fa-pencil"></i> </button>
				                        <button type="button" onclick="delete_record(\'tags\','.$value->Id.')" class="btn btn-danger waves-effect waves-light m-1 action-btn"> <i class="fa fa-trash"></i> </button>
				                    </td>
				                  </tr>';
			}

			$data['record_status'] = "yes";
			$data['records'] = $records;
		}
		else
		{
			$data['records'] = no_record_found();		
		}

		$this->load->view('admin/template',$data);
	}

	public function job_types()
	{
		$data['view'] = "job_types"; 
		$data['record_status'] = "no";

		$table_rec = $this->Admin_modal->get_job_types();
		if($table_rec->num_rows() > 0)
		{	
			  
			$records = "";
			foreach ($table_rec->result() as $key => $value) {
				  
				$status = "";  
                if($value->Status == 1)
                {
                	$status = "checked='checked'";
                } 

				 $records .= '<tr id="row_'.$value->Id.'"> 
				                    <td>'.$value->Name.'</td>
				                    <td>'.$value->Sort_Order.'</td> 
				                    <td>'.substr($value->Description,0,50).'</td> 
				                    <td>
				                        <div class="mt-3">
				                            <input type="checkbox" '.$status.'  onchange="change_status(\'job_types\','.$value->Id.')"  class="js-switch" data-color="green" data-secondary-color="#fd3550"/> 
				                        </div>
				                    </td>
				                    <td>
				                        <button type="button" onclick="view_record(\'view_job_type\','.$value->Id.')" class="btn btn-dark waves-effect waves-light m-1 action-btn" > <i class="fa fa-eye"></i> </button>
				                        <button type="button" onclick="edit_form(\'form_edit_job_type\','.$value->Id.')" class="btn btn-primary waves-effect waves-light m-1 action-btn"> <i class="fa fa-pencil"></i> </button>
				                        <button type="button" onclick="delete_record(\'job_types\','.$value->Id.')" class="btn btn-danger waves-effect waves-light m-1 action-btn"> <i class="fa fa-trash"></i> </button>
				                    </td>
				                  </tr>';
			}

			$data['record_status'] = "yes";
			$data['records'] = $records;
		}
		else
		{
			$data['records'] = no_record_found();		
		}

		$this->load->view('admin/template',$data);
	}

	public function employment_types()
	{
		$data['view'] = "employment_types"; 
		$data['record_status'] = "no";

		$table_rec = $this->Admin_modal->get_employment_types();
		if($table_rec->num_rows() > 0)
		{	
			  
			$records = "";
			foreach ($table_rec->result() as $key => $value) {
				  
				$status = "";  
                if($value->Status == 1)
                {
                	$status = "checked='checked'";
                } 

				 $records .= '<tr id="row_'.$value->Id.'"> 
				                    <td>'.$value->Name.'</td>
				                    <td>'.$value->Sort_Order.'</td> 
				                    <td>'.substr($value->Description,0,50).'</td> 
				                    <td>
				                        <div class="mt-3">
				                            <input type="checkbox" '.$status.'  onchange="change_status(\'employment_types\','.$value->Id.')"  class="js-switch" data-color="green" data-secondary-color="#fd3550"/> 
				                        </div>
				                    </td>
				                    <td>
				                        <button type="button" onclick="view_record(\'view_employment_type\','.$value->Id.')" class="btn btn-dark waves-effect waves-light m-1 action-btn" > <i class="fa fa-eye"></i> </button>
				                        <button type="button" onclick="edit_form(\'form_edit_employment_type\','.$value->Id.')" class="btn btn-primary waves-effect waves-light m-1 action-btn"> <i class="fa fa-pencil"></i> </button>
				                        <button type="button" onclick="delete_record(\'employment_types\','.$value->Id.')" class="btn btn-danger waves-effect waves-light m-1 action-btn"> <i class="fa fa-trash"></i> </button>
				                    </td>
				                  </tr>';
			}

			$data['record_status'] = "yes";
			$data['records'] = $records;
		}
		else
		{
			$data['records'] = no_record_found();		
		}

		$this->load->view('admin/template',$data);
	}

	public function test_vendors()
	{
		$data['view'] = "test_vendors"; 
		$data['record_status'] = "no";

		$table_rec = $this->Admin_modal->get_test_vendors();
		if($table_rec->num_rows() > 0)
		{	 

			$records = "";
			foreach ($table_rec->result() as $key => $value) {
				  
				$status = "";  
                if($value->Status == 1)
                {
                	$status = "checked='checked'";
                } 

                $img_src = "";
				$img = "";
				if(!is_null($value->Image) && $value->Image != "")
				{
				 	$img = ADMIN_ASSETS."adminassets/test_vendors"."/".$value->Id."/".$value->Image;
                    $img_src = "assets/backend/adminassets/test_vendors"."/".$value->Id."/".$value->Image;
				}

				if(!file_exists($img_src))
				{
					$img = ADMIN_ASSETS."/images/newspapers.png";
				}


				 $records .= '<tr id="row_'.$value->Id.'"> 
				 					<td><img src="'.$img.'" style="width:80px;"></td>
				                    <td>'.$value->Name.'</td>
				                    <td>'.$value->Sort_Order.'</td>  
				                    <td>
				                        <div class="mt-3">
				                            <input type="checkbox" '.$status.'  onchange="change_status(\'test_vendors\','.$value->Id.')"  class="js-switch" data-color="green" data-secondary-color="#fd3550"/> 
				                        </div>
				                    </td>
				                    <td>
				                        <button type="button" onclick="view_record(\'view_test_vendor\','.$value->Id.')" class="btn btn-dark waves-effect waves-light m-1 action-btn" > <i class="fa fa-eye"></i> </button>
				                        <button type="button" onclick="edit_form(\'form_edit_test_vendor\','.$value->Id.')" class="btn btn-primary waves-effect waves-light m-1 action-btn"> <i class="fa fa-pencil"></i> </button>
				                        <button type="button" onclick="delete_record(\'test_vendors\','.$value->Id.')" class="btn btn-danger waves-effect waves-light m-1 action-btn"> <i class="fa fa-trash"></i> </button>
				                    </td>
				                  </tr>';
			}

			$data['record_status'] = "yes";
			$data['records'] = $records;
		}
		else
		{
			$data['records'] = no_record_found();		
		}

		$this->load->view('admin/template',$data);
	}

	public function org_types()
	{
		$data['view'] = "org_types"; 
		$data['record_status'] = "no";

		$table_rec = $this->Admin_modal->get_org_types();
		if($table_rec->num_rows() > 0)
		{	 
			$records = "";
			foreach ($table_rec->result() as $key => $value) {
				  
				$status = "";  
                if($value->Status == 1)
                {
                	$status = "checked='checked'";
                } 

				 $records .= '<tr id="row_'.$value->Id.'"> 
				                    <td>'.$value->Name.'</td>
				                    <td>'.$value->Sort_Order.'</td> 
				                    <td>'.substr($value->Description,0,50).'</td> 
				                    <td>
				                        <div class="mt-3">
				                            <input type="checkbox" '.$status.'  onchange="change_status(\'organization_types\','.$value->Id.')"  class="js-switch" data-color="green" data-secondary-color="#fd3550"/> 
				                        </div>
				                    </td>
				                    <td>
				                        <button type="button" onclick="view_record(\'view_org_type\','.$value->Id.')" class="btn btn-dark waves-effect waves-light m-1 action-btn" > <i class="fa fa-eye"></i> </button>
				                        <button type="button" onclick="edit_form(\'form_edit_org_type\','.$value->Id.')" class="btn btn-primary waves-effect waves-light m-1 action-btn"> <i class="fa fa-pencil"></i> </button>
				                        <button type="button" onclick="delete_record(\'org_types\','.$value->Id.')" class="btn btn-danger waves-effect waves-light m-1 action-btn"> <i class="fa fa-trash"></i> </button>
				                    </td>
				                  </tr>';
			}

			$data['record_status'] = "yes";
			$data['records'] = $records;
		}
		else
		{
			$data['records'] = no_record_found();		
		}

		$this->load->view('admin/template',$data);
	}

	public function industries()
	{
		$data['view'] = "industries"; 
		$data['record_status'] = "no";

		$table_rec = $this->Admin_modal->get_industries();
		if($table_rec->num_rows() > 0)
		{	
			 
			 

			$records = "";
			foreach ($table_rec->result() as $key => $value) {
				  
				$status = "";  
                if($value->Status == 1)
                {
                	$status = "checked='checked'";
                } 

				 $records .= '<tr id="row_'.$value->Id.'"> 
				                    <td>'.$value->Name.'</td>
				                    <td>'.$value->Sort_Order.'</td> 
				                    <td>'.substr($value->Description,0,50).'</td> 
				                    <td>
				                        <div class="mt-3">
				                            <input type="checkbox" '.$status.'  onchange="change_status(\'industries\','.$value->Id.')"  class="js-switch" data-color="green" data-secondary-color="#fd3550"/> 
				                        </div>
				                    </td>
				                    <td>
				                        <button type="button" onclick="view_record(\'view_industry\','.$value->Id.')" class="btn btn-dark waves-effect waves-light m-1 action-btn" > <i class="fa fa-eye"></i> </button>
				                        <button type="button" onclick="edit_form(\'form_edit_industry\','.$value->Id.')" class="btn btn-primary waves-effect waves-light m-1 action-btn"> <i class="fa fa-pencil"></i> </button>
				                        <button type="button" onclick="delete_record(\'industries\','.$value->Id.')" class="btn btn-danger waves-effect waves-light m-1 action-btn"> <i class="fa fa-trash"></i> </button>
				                    </td>
				                  </tr>';
			}

			$data['record_status'] = "yes";
			$data['records'] = $records;
		}
		else
		{
			$data['records'] = no_record_found();		
		}

		$this->load->view('admin/template',$data);
	}

	public function manage_pages()
	{
		$data['view'] = "manage_pages";
		$data['pages'] = $pages = "";
		$data['record_status'] = "no";

		$table_rec = $this->Admin_modal->get_pages();
		if($table_rec->num_rows() > 0)
		{	
			foreach ($table_rec->result() as $key => $value) {
				$pages .= '<option value='.$value->Id.'>'.$value->Name.'</option>';
			}

			$data['pages'] = $pages;

			$records = "";
			foreach ($table_rec->result() as $key => $value) {
				  
				$status = "";  
                if($value->Status == 1)
                {
                	$status = "checked='checked'";
                }
 

				 $records .= '<tr id="row_'.$value->Id.'">
			                     
				                    <td>'.$value->Name.'</td>
				                    <td>'.$value->Parent_Page_Name.'</td> 
				                    <td>'.$value->Sort_Order.'</td> 
				                    <td>
				                        <div class="mt-3">
				                            <input type="checkbox" '.$status.'  onchange="change_status(\'web_pages\','.$value->Id.')"  class="js-switch" data-color="green" data-secondary-color="#fd3550"/> 
				                        </div>
				                    </td>
				                    <td>
				                        <button type="button" onclick="view_record(\'view_page\','.$value->Id.')" class="btn btn-dark waves-effect waves-light m-1 action-btn" > <i class="fa fa-eye"></i> </button>
				                        <button type="button" onclick="edit_form(\'form_edit_page\','.$value->Id.')" class="btn btn-primary waves-effect waves-light m-1 action-btn"> <i class="fa fa-pencil"></i> </button>
				                        <button type="button" onclick="delete_record(\'web_pages\','.$value->Id.')" class="btn btn-danger waves-effect waves-light m-1 action-btn"> <i class="fa fa-trash"></i> </button>
				                    </td>
				                  </tr>';
			}

			$data['record_status'] = "yes";
			$data['records'] = $records;
		}
		else
		{
			$data['records'] = no_record_found();		
		}

		$this->load->view('admin/template',$data);
	}

	public function page_sections()
	{
		$data['view'] = "page_sections";
		$data['pages'] = $pages = "";
		$data['record_status'] = "no";

		
		$web_pages = $this->db->get_where("web_pages",array("Deleted"=>0,"Status"=>1));
		foreach ($web_pages->result() as $key => $value) {
			$pages .= '<option value='.$value->Id.'>'.$value->Name.'</option>';
		} 
		$data['pages'] = $pages;


		$table_rec = $this->Admin_modal->get_page_sections();		
		if($table_rec->num_rows() > 0)
		{	
			

			$records = "";
			foreach ($table_rec->result() as $key => $value) {
				  
				$status = "";  
                if($value->Status == 1)
                {
                	$status = "checked='checked'";
                }
 

				 $records .= '<tr id="row_'.$value->Id.'">
			                     
				                    <td>'.$value->Name.'</td>
				                    <td>'.$value->Page_Name.'</td> 
				                    <td>'.$value->Sort_Order.'</td> 
				                    <td>
				                        <div class="mt-3">
				                            <input type="checkbox" '.$status.'  onchange="change_status(\'page_sections\','.$value->Id.')"  class="js-switch" data-color="green" data-secondary-color="#fd3550"/> 
				                        </div>
				                    </td>
				                    <td>
				                        <button type="button" onclick="view_record(\'view_page_section\','.$value->Id.')" class="btn btn-dark waves-effect waves-light m-1 action-btn" > <i class="fa fa-eye"></i> </button>
				                        <button type="button" onclick="edit_form(\'form_edit_page_section\','.$value->Id.')" class="btn btn-primary waves-effect waves-light m-1 action-btn"> <i class="fa fa-pencil"></i> </button>
				                        <button type="button" onclick="delete_record(\'page_sections\','.$value->Id.')" class="btn btn-danger waves-effect waves-light m-1 action-btn"> <i class="fa fa-trash"></i> </button>
				                    </td>
				                  </tr>';
			}

			$data['record_status'] = "yes";
			$data['records'] = $records;
		}
		else
		{
			$data['records'] = no_record_found();		
		}

		$this->load->view('admin/template',$data);
	}

	public function pages_data()
	{
		$data['view'] = "pages_data";
		$data['pages'] = $pages = "";
		$data['record_status'] = "no";

		
		$web_pages = $this->db->get_where("web_pages",array("Deleted"=>0,"Status"=>1));
		foreach ($web_pages->result() as $key => $value) {
			$pages .= '<option value='.$value->Id.'>'.$value->Name.'</option>';
		} 
		$data['pages'] = $pages;


		$table_rec = $this->Admin_modal->get_pages_data();		
		if($table_rec->num_rows() > 0)
		{	
			

			$records = "";
			foreach ($table_rec->result() as $key => $value) {
				  
				$status = "";  
                if($value->Status == 1)
                {
                	$status = "checked='checked'";
                }
 

				 $records .= '<tr id="row_'.$value->Id.'">
			                     
				                    <td>'.$value->Name.'</td>
				                    <td>'.$value->Page_Name.'</td> 
				                    <td>'.$value->Section_Name.'</td> 
				                    <td>'.$value->Sort_Order.'</td> 
				                    <td>
				                        <div class="mt-3">
				                            <input type="checkbox" '.$status.'  onchange="change_status(\'pages_data\','.$value->Id.')"  class="js-switch" data-color="green" data-secondary-color="#fd3550"/> 
				                        </div>
				                    </td>
				                    <td>
				                        <button type="button" onclick="view_record(\'view_page_data\','.$value->Id.')" class="btn btn-dark waves-effect waves-light m-1 action-btn" > <i class="fa fa-eye"></i> </button>
				                        <button type="button" onclick="edit_form(\'form_edit_page_data\','.$value->Id.')" class="btn btn-primary waves-effect waves-light m-1 action-btn"> <i class="fa fa-pencil"></i> </button>
				                        <button type="button" onclick="delete_record(\'pages_data\','.$value->Id.')" class="btn btn-danger waves-effect waves-light m-1 action-btn"> <i class="fa fa-trash"></i> </button>
				                    </td>
				                  </tr>';
			}

			$data['record_status'] = "yes";
			$data['records'] = $records;
		}
		else
		{
			$data['records'] = no_record_found();		
		}

		$this->load->view('admin/template',$data);
	} 

	public function get_jobs()
	{
		$filter_data = array();
	    $data = $this->input->post();  

	    $result =   $this->Admin_modal->get_jobs($data);
	    $records = $links = "";

            if(sizeof($result['result']) > 0)
            {
	            $page = $data['page'];
	            $per_page = $data['per_page']; 
	            $offset = ($page - 1) * $per_page;
	            $limit =  $per_page; 
	            $i = $offset;  
	              
				$records = "";
				foreach ($result['result'] as $key => $value) 
            	{
					  
					$status = $section_name = "";  
	                if($value->Status == 1)
	                {
	                	$status = "checked='checked'";
	                }
 				
 					$records .= '<tr id="row_'.$value->Id.'"> 
				                    <td>'.$value->Title.'</td>
				                    <td>'.$value->Organization_Name.'</td>
				                    <td>'.$value->Department_Name.'</td> 
				                    
				                    <td>
				                        <div class="mt-3">
				                            <input type="checkbox" '.$status.'  onchange="change_status(\'jobs\','.$value->Id.')"  class="js-switch" data-color="green" data-secondary-color="#fd3550"/> 
				                        </div>
				                    </td>
				                    <td>
				                        <button type="button" onclick="view_record(\'view_job\','.$value->Id.')" class="btn btn-dark waves-effect waves-light m-1 action-btn" > <i class="fa fa-eye"></i> </button>
				                        <a href="add_job/'.$value->Id.'" target="_blank">
				                        	<button type="button" class="btn btn-primary waves-effect waves-light m-1 action-btn"> <i class="fa fa-pencil"></i> </button>
				                        </a>
				                        <button type="button" onclick="delete_record(\'jobs\','.$value->Id.')" class="btn btn-danger waves-effect waves-light m-1 action-btn"> <i class="fa fa-trash"></i> </button>
				                    </td>
				                  </tr>';
				}

				$config['base_url'] = base_url('admin/get_jobs');
	            $config['total_rows'] = $result['total_records'];
	            $config['per_page'] = $data['per_page'];
	            $config["uri_segment"] = 3; 
	            $config['first_url'] = base_url('admin/get_jobs/1');  
	            $config['num_links'] = 3;
	            $config['use_page_numbers'] = TRUE;
	            $config['reuse_query_string'] = TRUE;  
	            $config['enable_query_strings']= TRUE;
	            $config['first_link'] = 'First Page';
	            $config['first_tag_open'] = '<li class="page-item">';
	            $config['first_tag_close'] = '</li>'; 
	            $config['last_link'] = 'Last Page';
	            $config['last_tag_open'] = '<li class="page-item">';
	            $config['last_tag_close'] = '</li>'; 
	            $config['next_link'] = 'Next Page';
	            $config['next_tag_open'] = '<li class="page-item">';
	            $config['next_tag_close'] = '</li>'; 
	            $config['prev_link'] = 'Prev Page';
	            $config['prev_tag_open'] = '<li class="page-item">';
	            $config['prev_tag_close'] = '</li>'; 
	            $config['cur_tag_open'] = '<li class="page-item active"><a href="javascript:;">';
	            $config['cur_tag_close'] = '</a></li>'; 
	            $config['num_tag_open'] = '<li class="page-item">';
	            $config['num_tag_close'] = '</li>';
	     
	            
	            $this->pagination->initialize($config);
	            $links = $this->pagination->create_links();


				$data['record_status'] = "yes";
				$data['records'] = $records."<script>
											      var elems = Array.prototype.slice.call(document.querySelectorAll('.js-switch'));
											      $('.js-switch').each(function() {
											            new Switchery($(this)[0], $(this).data());
											       });
											    </script>";
			 

	        }
	        else
		    { 
		        $records .= '<tr> <td colspan="11">'.no_record_found().'</td> </tr>';
		    }
	      
	        
        $result['links']  = $links;
        $result['records']  = $records;
        $result['total_records']  = $result['total_records'];

        echo json_encode($result);	
	}

	public function get_states()
	{
		$filter_data = array();
	    $data = $this->input->post();  

	    $result =   $this->Admin_modal->get_states($data);
	    $records = $links = "";

            if(sizeof($result['result']) > 0)
            {
	            $page = $data['page'];
	            $per_page = $data['per_page']; 
	            $offset = ($page - 1) * $per_page;
	            $limit =  $per_page; 
	            $i = $offset;  
	              
				$records = "";
				foreach ($result['result'] as $key => $value) 
            	{
					  
					$status = $section_name = "";  
	                if($value->Status == 1)
	                {
	                	$status = "checked='checked'";
	                }

	                 
					
					$img_src = "";
					$img = "";
					if(!is_null($value->Image) && $value->Image != "")
					{
					 	$img = ADMIN_ASSETS."adminassets/states"."/".$value->Id."/".$value->Image;
					 	$img_src = "assets/backend/adminassets/states/".$value->Id."/"."/".$value->Image;
					}

					if(!file_exists($img_src))
					{
						$img = ADMIN_ASSETS."/images/category.jfif";
					}

					 
					 
					$records .= '<tr id="row_'.$value->Id.'"> 
				                     <td><img src="'.$img.'" style="width:80px;"></td>
				                    <td>'.$value->Name.'</td>
				                    <td>'.$value->Country.'</td>
				                    <td>'.$value->Sort_Order.'</td> 
				                    
				                    
				                    <td>
				                        <div class="mt-3">
				                            <input type="checkbox" '.$status.'  onchange="change_status(\'states\','.$value->Id.')"  class="js-switch" data-color="green" data-secondary-color="#fd3550"/> 
				                        </div>
				                    </td>
				                    <td>
				                        <button type="button" onclick="view_record(\'view_state\','.$value->Id.')" class="btn btn-dark waves-effect waves-light m-1 action-btn" > <i class="fa fa-eye"></i> </button>
				                        <button type="button" onclick="edit_form(\'form_edit_state\','.$value->Id.')" class="btn btn-primary waves-effect waves-light m-1 action-btn"> <i class="fa fa-pencil"></i> </button>
				                        <button type="button" onclick="delete_record(\'states\','.$value->Id.')" class="btn btn-danger waves-effect waves-light m-1 action-btn"> <i class="fa fa-trash"></i> </button>
				                        
				                    </td>
				                  </tr>';
				}

				$config['base_url'] = base_url('admin/get_states');
	            $config['total_rows'] = $result['total_records'];
	            $config['per_page'] = $data['per_page'];
	            $config["uri_segment"] = 3; 
	            $config['first_url'] = base_url('admin/get_states/1');  
	            $config['num_links'] = 3;
	            $config['use_page_numbers'] = TRUE;
	            $config['reuse_query_string'] = TRUE;  
	            $config['enable_query_strings']= TRUE;
	            $config['first_link'] = 'First Page';
	            $config['first_tag_open'] = '<li class="page-item">';
	            $config['first_tag_close'] = '</li>'; 
	            $config['last_link'] = 'Last Page';
	            $config['last_tag_open'] = '<li class="page-item">';
	            $config['last_tag_close'] = '</li>'; 
	            $config['next_link'] = 'Next Page';
	            $config['next_tag_open'] = '<li class="page-item">';
	            $config['next_tag_close'] = '</li>'; 
	            $config['prev_link'] = 'Prev Page';
	            $config['prev_tag_open'] = '<li class="page-item">';
	            $config['prev_tag_close'] = '</li>'; 
	            $config['cur_tag_open'] = '<li class="page-item active"><a href="javascript:;">';
	            $config['cur_tag_close'] = '</a></li>'; 
	            $config['num_tag_open'] = '<li class="page-item">';
	            $config['num_tag_close'] = '</li>';
	     
	            
	            $this->pagination->initialize($config);
	            $links = $this->pagination->create_links();


				$data['record_status'] = "yes";
				$data['records'] = $records."<script>
											      var elems = Array.prototype.slice.call(document.querySelectorAll('.js-switch'));
											      $('.js-switch').each(function() {
											            new Switchery($(this)[0], $(this).data());
											       });
											    </script>";
			 

	        }
	        else
		    { 
		        $records .= '<tr> <td colspan="11">'.no_record_found().'</td> </tr>';
		    }
	      
	        
        $result['links']  = $links;
        $result['records']  = $records;
        $result['total_records']  = $result['total_records'];

        echo json_encode($result);	
	}

	public function get_cities()
	{
		$filter_data = array();
	    $data = $this->input->post();  

	    $result =   $this->Admin_modal->get_cities($data);
	    $records = $links = "";

            if(sizeof($result['result']) > 0)
            {
	            $page = $data['page'];
	            $per_page = $data['per_page']; 
	            $offset = ($page - 1) * $per_page;
	            $limit =  $per_page; 
	            $i = $offset;  
	              
				$records = "";
				foreach ($result['result'] as $key => $value) 
            	{
					  
					$status = $section_name = "";  
	                if($value->Status == 1)
	                {
	                	$status = "checked='checked'";
	                }

	                 
					
					$img_src = "";
					$img = "";
					if(!is_null($value->Image) && $value->Image != "")
					{
					 	$img = ADMIN_ASSETS."adminassets/cities"."/".$value->Id."/".$value->Image;
					 	$img_src = "assets/backend/adminassets/cities/".$value->Id."/"."/".$value->Image;
					}

					if(!file_exists($img_src))
					{
						$img = ADMIN_ASSETS."/images/category.jfif";
					}

					 
					 
					$records .= '<tr id="row_'.$value->Id.'"> 
				                     <td><img src="'.$img.'" style="width:80px;"></td>
				                    <td>'.$value->Name.'</td>
				                    <td>'.$value->Country.'</td>
				                    <td>'.$value->State.'</td>
				                    <td>'.$value->Sort_Order.'</td> 
				                    
				                    
				                    <td>
				                        <div class="mt-3">
				                            <input type="checkbox" '.$status.'  onchange="change_status(\'cities\','.$value->Id.')"  class="js-switch" data-color="green" data-secondary-color="#fd3550"/> 
				                        </div>
				                    </td>
				                    <td>
				                        <button type="button" onclick="view_record(\'view_city\','.$value->Id.')" class="btn btn-dark waves-effect waves-light m-1 action-btn" > <i class="fa fa-eye"></i> </button>
				                        <button type="button" onclick="edit_form(\'form_edit_city\','.$value->Id.')" class="btn btn-primary waves-effect waves-light m-1 action-btn"> <i class="fa fa-pencil"></i> </button>
				                        <button type="button" onclick="delete_record(\'cities\','.$value->Id.')" class="btn btn-danger waves-effect waves-light m-1 action-btn"> <i class="fa fa-trash"></i> </button>
				                        
				                    </td>
				                  </tr>';
				}

				$config['base_url'] = base_url('admin/get_cities');
	            $config['total_rows'] = $result['total_records'];
	            $config['per_page'] = $data['per_page'];
	            $config["uri_segment"] = 3; 
	            $config['first_url'] = base_url('admin/get_cities/1');  
	            $config['num_links'] = 3;
	            $config['use_page_numbers'] = TRUE;
	            $config['reuse_query_string'] = TRUE;  
	            $config['enable_query_strings']= TRUE;
	            $config['first_link'] = 'First Page';
	            $config['first_tag_open'] = '<li class="page-item">';
	            $config['first_tag_close'] = '</li>'; 
	            $config['last_link'] = 'Last Page';
	            $config['last_tag_open'] = '<li class="page-item">';
	            $config['last_tag_close'] = '</li>'; 
	            $config['next_link'] = 'Next Page';
	            $config['next_tag_open'] = '<li class="page-item">';
	            $config['next_tag_close'] = '</li>'; 
	            $config['prev_link'] = 'Prev Page';
	            $config['prev_tag_open'] = '<li class="page-item">';
	            $config['prev_tag_close'] = '</li>'; 
	            $config['cur_tag_open'] = '<li class="page-item active"><a href="javascript:;">';
	            $config['cur_tag_close'] = '</a></li>'; 
	            $config['num_tag_open'] = '<li class="page-item">';
	            $config['num_tag_close'] = '</li>';
	     
	            
	            $this->pagination->initialize($config);
	            $links = $this->pagination->create_links();


				$data['record_status'] = "yes";
				$data['records'] = $records."<script>
											      var elems = Array.prototype.slice.call(document.querySelectorAll('.js-switch'));
											      $('.js-switch').each(function() {
											            new Switchery($(this)[0], $(this).data());
											       });
											    </script>";
			 

	        }
	        else
		    { 
		        $records .= '<tr> <td colspan="11">'.no_record_found().'</td> </tr>';
		    }
	      
	        
        $result['links']  = $links;
        $result['records']  = $records;
        $result['total_records']  = $result['total_records'];

        echo json_encode($result);	
	}


	public function meta_tags()
	{
		$data['view'] = "meta_tags"; 
		$data['record_status'] = "no";

		$table_rec = $this->Admin_modal->get_meta_tags();
		if($table_rec->num_rows() > 0)
		{	 
			$records = "";
			foreach ($table_rec->result() as $key => $value) {
				  
				$status = "";  
                if($value->Status == 1)
                {
                	$status = "checked='checked'";
                }
 

				 $records .= '<tr id="row_'.$value->Id.'">
			                     
				                    <td>'.$value->Title.'</td>
				                    <td>'.$value->URL.'</td>
				                    <td>'.$value->Meta_Title.'</td> 
				                    <td>
				                        <div class="mt-3">
				                            <input type="checkbox" '.$status.'  onchange="change_status(\'meta_tags\','.$value->Id.')"  class="js-switch" data-color="green" data-secondary-color="#fd3550"/> 
				                        </div>
				                    </td>
				                    <td>
				                        <button type="button" onclick="view_record(\'view_meta_record\','.$value->Id.')" class="btn btn-dark waves-effect waves-light m-1 action-btn" > <i class="fa fa-eye"></i> </button>
				                        <button type="button" onclick="edit_form(\'form_edit_metatag\','.$value->Id.')" class="btn btn-primary waves-effect waves-light m-1 action-btn"> <i class="fa fa-pencil"></i> </button>
				                        <button type="button" onclick="delete_record(\'meta_tags\','.$value->Id.')" class="btn btn-danger waves-effect waves-light m-1 action-btn"> <i class="fa fa-trash"></i> </button>
				                    </td>
				                  </tr>';
			}

			$data['record_status'] = "yes";
			$data['records'] = $records;
		}
		else
		{
			$data['records'] = no_record_found();		
		}

		$this->load->view('admin/template',$data);
	}

	public function change_status()
	{
		$data = $this->input->post();
		if($data['id'] > 0)
		{
			$table = $data['table'];
			$table_rec = $this->db->get_where($table,array("Id"=>$data['id']))->result_array();
			$current_status = $table_rec[0]['Status'];

			if($current_status == 0)
			{
				$status = 1;
			}
			else
			{
				$status = 0;
			}

			$this->db->update($table,array("Status"=>$status),array("Id"=>$data['id']));
		}

		echo true;
	}

	public function save_multiple_files($path,$files=array(),$table,$id) 
    { 
        $filedata = array(); 
        if (!file_exists($path)) {  mkdir($path, 0777, true); } 
        $filesCount = count($files); 

        for($i = 0; $i < $filesCount; $i++) 
        { 
            $_FILES['userFile']['name'] = $files[$i]['name']; 
            $_FILES['userFile']['type'] = $files[$i]['type']; 
            $_FILES['userFile']['tmp_name'] = $files[$i]['tmp_name']; 
            $_FILES['userFile']['error'] = $files[$i]['error']; 
            $_FILES['userFile']['size'] = $files[$i]['size']; 

            $config = array(); 
            $config['upload_path']          = $path; 
            $config['allowed_types']        = '*'; 
            $config['max_size']             = 1024*1024*1024*1024*1024*1024; 
            $config['encrypt_name']         = true; 

            $this->load->library('upload', $config); 
            $this->upload->initialize($config); 
            if($this->upload->do_upload('userFile'))
            { 
                $fileData = $this->upload->data(); 
                $filedata = array();

                $filedata['Table_Id']   =    $id;  
                $filedata['Table_Name'] =    $table; 
                $filedata["Original_Name"] = $fileData['file_name']; 
                $filedata['File_Name'] =     $_FILES['userFile']['name'];  
                $filedata['File_Type'] =     $_FILES['userFile']['type']; 
                $filedata['File_Size'] =     $_FILES['userFile']['size']; 
                $filedata['Date_Added']=     $this->date; 
                $filedata['Added_By']  =     $this->user_data['Id']; 
                $filedata['Modified_By'] =   $this->user_data['Id']; 

                $this->db->insert("files",$filedata);   
            }

        }
 
        return true; 
    } 

	public function save_file($pathh,$name) 
    { 
        if (!file_exists($pathh)) {  mkdir($pathh, 0777, true); } 

        $config = array(); 
        $config['upload_path']          = $pathh; 
        $config['allowed_types']        = '*'; 
        $config['max_size']             = 1024*1024*1024*1024; 
        $config['encrypt_name']         = true; 

        $this->load->library('upload', $config); 

        if ( ! $this->upload->do_upload($name)) 
        { 
             $error = array('error' => $this->upload->display_errors()); 
             print_r($error); 
        } 
        else 
        {  
          	$data =  $this->upload->data(); 
          	$files_name = $data['file_name']; 
         	return $files_name; 
        } 
    } 

    public function reArrayFiles($file_post)  
    { 
        $file_ary = array(); 
        $file_count = count($file_post['name']); 
        $file_keys = array_keys($file_post); 

        for ($i=0; $i<$file_count; $i++) 
        { 
            foreach ($file_keys as $key) 
            { 
                $file_ary[$i][$key] = $file_post[$key][$i]; 
            } 
        } 

        return $file_ary; 
    } 

    public function JsonEncode($data='') 
    {

        foreach ($data as $key => $val)  
        { 
           if(is_array($val))  
           { 
               $data[$key] = json_encode($val); 
           } 
        } 

        return $data; 
    } 

	public function save_record() 
	{ 
		$save = false;  
		$message = array();  

        $data = $this->input->post(); 

        if(isset($data['Edit_Recorde'])) 
        { 
            $Edit_Recorde = $data['Edit_Recorde']; 
        } 
        else 
        { 
            $Edit_Recorde = ""; 
        }
  
		if($Edit_Recorde == "") 
        {  
        	$data['Date_Added'] = $this->date; 
        	$data['Added_By'] = $this->user_data['Id'];  
        	$table = $data['Table_Name']; 
        	unset($data['Edit_Recorde'],$data['Table_Name']); 
        	$data = $this->JsonEncode($data); 
        	$this->db->insert($table,$data); 
            $id = $this->db->insert_id();

            $employee_id = 0;
            if(isset($data['Employee_Id'])){ $employee_id = $data['Employee_Id']; } 
               
            $filedata = array(); 
            $path = "assets/backend/adminassets/".$table."/".$id."/"; 
            
            if(isset($_FILES) && sizeof($_FILES) > 0) 
            { 
                foreach ($_FILES as $key => $value)  
                { 
                    if(is_array($_FILES[$key]['name'])) 
                    { 
                        if($_FILES[$key]['error'][0] == 0) 
                        { 
                            $files =  $this->reArrayFiles($_FILES[$key]); 
                            $this->save_multiple_files($path,$files,$table,$id); 
                        } 
                    } 
                    else 
                    { 
                        if($_FILES[$key]['error'] == 0) 
                        { 
                            $filedata['Table_Id'] = $id;  
                            $filedata['Table_Name'] = $table; 
                            $filedata["Original_Name"] = $this->save_file($path,$key); 
                            $filedata['File_Name'] = $_FILES[$key]['name']; 
                            $filedata['File_Type'] = $_FILES[$key]['type']; 
                            $filedata['File_Size'] = $_FILES[$key]['size']; 
                            $filedata['Date_Added'] = $this->date; 
                            $filedata['Added_By'] = $this->user_data['Id']; 
                            $filedata['Modified_By'] = $this->user_data['Id']; 

                            $this->db->insert("files",$filedata); 
                            $this->db->update($table,array($key => $filedata["Original_Name"]),array("Id"=>$id));

                        } 
                    }  
                } 
            } 
            
            $alert  =  '<div class="alert alert-danger alert-dismissible">
			                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
			                <h4><i class="icon fa fa-ban"></i> Successful!</h4>
			                 Record is saved successfully...
			            </div>';     
        } 
        else 
        { 
        	$data['Date_Modification'] = $this->date; 
        	$data['Modified_By'] = $this->user_data['Id']; 
        	$id = $data['Edit_Recorde']; 
        	$table = $data['Table_Name']; 
        	unset($data['Edit_Recorde'],$data['Table_Name']); 
        	if(!isset($data['Permissions']) && $table == "roles"){ $data['Permissions'] = array(); }
        	$data = $this->JsonEncode($data); 

            $employee_id = 0;
            if(isset($data['Employee_Id'])){ $employee_id = $data['Employee_Id']; }
 
                $files_allowed = true;
                $path = "assets/backend/adminassets/".$table."/".$id."/"; 
                if(isset($_FILES) && sizeof($_FILES) > 0) 
                { 
                    $filedata = array(); 
                    foreach ($_FILES as $key => $value)  
                    { 
                        if(is_array($_FILES[$key]['name'])) 
                        { 
                            if($_FILES[$key]['error'][0] == 0) 
                            { 
                                $files =  $this->reArrayFiles($_FILES[$key]); 
                                $this->save_multiple_files($path,$files,$table,$id); 
                            } 
                        } 
                        else 
                        {  
                            if($_FILES[$key]['error'] == 0) 
                            { 
                                $filedata['Table_Id'] = $id;  
                                $filedata['Table_Name'] = $table; 
                                $filedata["Original_Name"] = $this->save_file($path,$key); 
                                $filedata['File_Name'] = $_FILES[$key]['name']; 
                                $filedata['File_Type'] = $_FILES[$key]['type']; 
                                $filedata['File_Size'] = $_FILES[$key]['size']; 
                                $filedata['Date_Added'] = $this->date; 
                                $filedata['Added_By'] = $this->user_data['Id']; 
                                $filedata['Modified_By'] = $this->user_data['Id'];  

                                $this->db->insert("files",$filedata); 
                                $this->db->update($table,array($key => $filedata["Original_Name"]),array("Id"=>$id)); 
                            } 
                        }  
                    } 

                } 
              

            $this->db->update($table,$data,array("Id"=>$id));  
  			
  			$alert  =  '<div class="alert alert-danger alert-dismissible">
			                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
			                <h4><i class="icon fa fa-ban"></i> Successful!</h4>
			                 Record is updated successfully...
			            </div>'; 
        } 

        if(!$save) 
        {   
            $alert  = '<div class="alert alert-danger alert-dismissible">
			                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
			                <h4><i class="icon fa fa-ban"></i> Successful!</h4>
			                 Record is updated successfully...
			             </div>';   
        } 
 
        $this->session->set_flashdata("message",$alert); 
        redirect($_SERVER['HTTP_REFERER']);
	} 

	public function save_form(){

		$data = $this->input->post();
		$save = false;  
		$message = array();  
 		 

        if(isset($data['Edit_Recorde'])) 
        { 
            $id = $data['Edit_Recorde']; 
        } 
        else 
        { 
            $id = ""; 
        }

  		$table = $data['Table_Name']; 	
  		unset($data['Edit_Recorde'],$data['Table_Name']); 

		if($id == "") 
        {   
        	$save_data['Title'] = $data['Title'];
        	$save_data['Form_Type'] = $data['Form_Type'];
        	$save_data['Description'] = $data['Description'];
        	$save_data['Sort_Order'] = $data['Sort_Order'];
        	$save_data['Date_Added'] = $this->date; 
        	$save_data['Added_By'] = $this->user_data['Id'];   
        	

        	$save_data = $this->JsonEncode($save_data); 
        	$this->db->insert($table,$save_data); 
            $id = $this->db->insert_id();

            
            $filedata = array(); 
            $path = "assets/backend/adminassets/".$table."/".$id."/"; 
            
            if(isset($_FILES) && sizeof($_FILES) > 0) 
            { 
                foreach ($_FILES as $key => $value)  
                { 
                    if(is_array($_FILES[$key]['name'])) 
                    { 
                        if($_FILES[$key]['error'][0] == 0) 
                        { 
                            $files =  $this->reArrayFiles($_FILES[$key]); 
                            $this->save_multiple_files($path,$files,$table,$id); 
                        } 
                    } 
                    else 
                    { 
                        if($_FILES[$key]['error'] == 0) 
                        { 
                            $filedata['Table_Id'] = $id;  
                            $filedata['Table_Name'] = $table; 
                            $filedata["Original_Name"] = $this->save_file($path,$key); 
                            $filedata['File_Name'] = $_FILES[$key]['name']; 
                            $filedata['File_Type'] = $_FILES[$key]['type']; 
                            $filedata['File_Size'] = $_FILES[$key]['size']; 
                            $filedata['Date_Added'] = $this->date; 
                            $filedata['Added_By'] = $this->user_data['Id']; 
                            $filedata['Modified_By'] = $this->user_data['Id']; 

                            $this->db->insert("files",$filedata); 
                            $this->db->update($table,array($key => $filedata["Original_Name"]),array("Id"=>$id));

                        } 
                    }  
                } 
            } 

            
            
            $alert  =  '<div class="alert alert-success alert-dismissible">
			                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
			                <h4><i class="icon fa fa-check"></i> Successful!</h4>
			                 Form is saved successfully...
			            </div>';     
        } 
        else 
        { 

        	$update_data['Title'] = $data['Title'];
        	$update_data['Form_Type'] = $data['Form_Type'];
        	$update_data['Description'] = $data['Description'];
        	$update_data['Sort_Order'] = $data['Sort_Order'];
        	$update_data['Date_Modification'] = $this->date; 
        	$update_data['Modified_By'] = $this->user_data['Id'];  
         
 
            $path = "assets/backend/adminassets/".$table."/".$id."/"; 
            if(isset($_FILES) && sizeof($_FILES) > 0) 
            { 
                $filedata = array(); 
                foreach ($_FILES as $key => $value)  
                { 
                    if(is_array($_FILES[$key]['name'])) 
                    { 
                        if($_FILES[$key]['error'][0] == 0) 
                        { 
                            $files =  $this->reArrayFiles($_FILES[$key]); 
                            $this->save_multiple_files($path,$files,$table,$id); 
                        } 
                    } 
                    else 
                    {  
                        if($_FILES[$key]['error'] == 0) 
                        { 
                            $filedata['Table_Id'] = $id;  
                            $filedata['Table_Name'] = $table; 
                            $filedata["Original_Name"] = $this->save_file($path,$key); 
                            $filedata['File_Name'] = $_FILES[$key]['name']; 
                            $filedata['File_Type'] = $_FILES[$key]['type']; 
                            $filedata['File_Size'] = $_FILES[$key]['size']; 
                            $filedata['Date_Added'] = $this->date; 
                            $filedata['Added_By'] = $this->user_data['Id']; 
                            $filedata['Modified_By'] = $this->user_data['Id'];  

                            $this->db->insert("files",$filedata); 
                            $this->db->update($table,array($key => $filedata["Original_Name"]),array("Id"=>$id)); 
                        } 
                    }  
                }  
            } 
              

            $this->db->update($table,$update_data,array("Id"=>$id));  
  			
  			$alert  =  '<div class="alert alert-success alert-dismissible">
			                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
			                <h4><i class="icon fa fa-check"></i> Successful!</h4>
			                 Form is updated successfully...
			            </div>'; 
        } 
 		

 		if(isset($data['Label']) && count($data['Label']) > 0){
        	$form_fields = array();
        	$form_field_options = array();
        	$this->db->delete("form_fields",array("Form_Id"=>$id));
        	$this->db->delete("form_field_options",array("Form_Id"=>$id));
        	foreach ($data['Label'] as $key => $value) {
        		 $form_field = array("Form_Id" => $id, "Label" => $value, "Type"=> $data['Type'][$key], "Default_Value"=>$data['Default_Value'][$key]);
        		 $this->db->insert('form_fields',$form_field); 
        		 $field_id = $this->db->insert_id();
        		 if(isset($data['field_option_'.$key])){
        		 	if(count($data['field_option_'.$key]) > 0){
        		 		$form_field_options = array();
        		 		foreach ($data['field_option_'.$key] as $index => $option) {
        		 			$form_field_options[] = array("Form_Id" => $id, "Field_Id" => $field_id, "Value"=> $option);
        		 		}

        		 		if(count($form_field_options) > 0) 
        				$this->db->insert_batch('form_field_options',$form_field_options); 
        		 	}
        		 }
        	}

        	
        }

        $this->session->set_flashdata("message",$alert); 
        redirect($_SERVER['HTTP_REFERER']);
	}
 	
 	public function save_question(){

		$data = $this->input->post();
		$save = false;  
		$message = array();   
 

        if(isset($data['Edit_Recorde'])) 
        { 
            $id = $data['Edit_Recorde']; 
        } 
        else 
        { 
            $id = ""; 
        }

  		$table = $data['Table_Name']; 	

  		$field_options = array();
  		if(isset($data['field_options'])){
  			$field_options = $data['field_options'];
  		}
  		
  		unset($data['Edit_Recorde'],$data['Table_Name'],$data['field_options']); 

		if($id == "") 
        {    
        	$data['Date_Added'] = $this->date; 
        	$data['Added_By'] = $this->user_data['Id'];    

        	$data = $this->JsonEncode($data); 
        	$this->db->insert($table,$data); 
            $id = $this->db->insert_id();

            
            $filedata = array(); 
            $path = "assets/backend/adminassets/".$table."/".$id."/"; 
            
            if(isset($_FILES) && sizeof($_FILES) > 0) 
            { 
                foreach ($_FILES as $key => $value)  
                { 
                    if(is_array($_FILES[$key]['name'])) 
                    { 
                        if($_FILES[$key]['error'][0] == 0) 
                        { 
                            $files =  $this->reArrayFiles($_FILES[$key]); 
                            $this->save_multiple_files($path,$files,$table,$id); 
                        } 
                    } 
                    else 
                    { 
                        if($_FILES[$key]['error'] == 0) 
                        { 
                            $filedata['Table_Id'] = $id;  
                            $filedata['Table_Name'] = $table; 
                            $filedata["Original_Name"] = $this->save_file($path,$key); 
                            $filedata['File_Name'] = $_FILES[$key]['name']; 
                            $filedata['File_Type'] = $_FILES[$key]['type']; 
                            $filedata['File_Size'] = $_FILES[$key]['size']; 
                            $filedata['Date_Added'] = $this->date; 
                            $filedata['Added_By'] = $this->user_data['Id']; 
                            $filedata['Modified_By'] = $this->user_data['Id']; 

                            $this->db->insert("files",$filedata); 
                            $this->db->update($table,array($key => $filedata["Original_Name"]),array("Id"=>$id));

                        } 
                    }  
                } 
            }  
            
            $alert  =  '<div class="alert alert-success alert-dismissible">
			                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
			                <h4><i class="icon fa fa-check"></i> Successful!</h4>
			                 Question is saved successfully...
			            </div>';     
        } 
        else 
        {  
        	$data['Date_Modification'] = $this->date; 
        	$data['Modified_By'] = $this->user_data['Id'];  
         
 
            $path = "assets/backend/adminassets/".$table."/".$id."/"; 
            if(isset($_FILES) && sizeof($_FILES) > 0) 
            { 
                $filedata = array(); 
                foreach ($_FILES as $key => $value)  
                { 
                    if(is_array($_FILES[$key]['name'])) 
                    { 
                        if($_FILES[$key]['error'][0] == 0) 
                        { 
                            $files =  $this->reArrayFiles($_FILES[$key]); 
                            $this->save_multiple_files($path,$files,$table,$id); 
                        } 
                    } 
                    else 
                    {  
                        if($_FILES[$key]['error'] == 0) 
                        { 
                            $filedata['Table_Id'] = $id;  
                            $filedata['Table_Name'] = $table; 
                            $filedata["Original_Name"] = $this->save_file($path,$key); 
                            $filedata['File_Name'] = $_FILES[$key]['name']; 
                            $filedata['File_Type'] = $_FILES[$key]['type']; 
                            $filedata['File_Size'] = $_FILES[$key]['size']; 
                            $filedata['Date_Added'] = $this->date; 
                            $filedata['Added_By'] = $this->user_data['Id']; 
                            $filedata['Modified_By'] = $this->user_data['Id'];  

                            $this->db->insert("files",$filedata); 
                            $this->db->update($table,array($key => $filedata["Original_Name"]),array("Id"=>$id)); 
                        } 
                    }  
                }  
            } 
              

            $this->db->update($table,$data,array("Id"=>$id));  
  			
  			$alert  =  '<div class="alert alert-success alert-dismissible">
			                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
			                <h4><i class="icon fa fa-check"></i> Successful!</h4>
			                 Question is updated successfully...
			            </div>'; 
        } 

        if(count($field_options) > 0){

        	$save_question_options = array();
        	foreach ($field_options as $key => $value) {
        		 $save_question_options[] = array("Question_Id"=>$id,"Opt"=>$value);
        	}

        	if(count($save_question_options) > 0){
        		$this->db->delete("question_options",array("Question_Id"=>$id));
        		$this->db->insert_batch("question_options",$save_question_options);
        	}
        }
 
        $this->session->set_flashdata("message",$alert); 
        redirect($_SERVER['HTTP_REFERER']);
	}
    
	public function form_edit_user()
	{
		$form_html = "";
		$data = $this->input->post();
		if($data['id'] > 0)
		{
			$user_rec = $this->db->get_where("users",array("Id"=>$data['id']));
			if($user_rec->num_rows() > 0)
			{
				$user_data = $user_rec->result_array();
				$user_data = $user_data[0];

				$form_html =   '<input type="hidden" name="Table_Name" id="Table_Name" value="users">
			                    <input type="hidden" name="Edit_Recorde" id="Edit_Recorde" value="'.$user_data['Id'].'">
			                    <div class="form-row">
			                      <div class="form-group col-md-6">
			                        <label for="input-1">First Name</label>
			                        <input type="text" class="form-control" value="'.$user_data['First_Name'].'" id="First_Name" name="First_Name" placeholder="Enter First Name">
			                      </div>
			                      <div class="form-group col-md-6">
			                        <label for="input-2">Last Name</label>
			                        <input type="text" class="form-control" value="'.$user_data['Last_Name'].'" id="Last_Name" name="Last_Name" placeholder="Enter Last Name">
			                      </div>
			                    </div>
			                    <div class="form-row">
			                      <div class="form-group col-md-6">
			                        <label for="input-3">Email</label>
			                        <input type="text" class="form-control" value="'.$user_data['Email'].'" id="Email" name="Email" placeholder="Your Email">
			                      </div>
			                      <div class="form-group col-md-6">
			                        <label for="input-4">Password</label>
			                        <input type="text" class="form-control" value="'.$user_data['Password'].'" id="Password" name="Password" placeholder="Your Password">
			                      </div>
			                    </div>
			                    <div class="form-group">
			                      <label for="input-5">Contact Number</label>
			                      <input type="text" class="form-control" value="'.$user_data['Phone'].'" id="Phone" name="Phone" placeholder="Enter Contact Number">
			                    </div>
			                    <div class="form-group">
			                      <label for="input-5">Profile Picture</label>
			                      <input type="file" class="form-control" id="Image" name="Image"  >
			                    </div>   
			                    <div class="form-group">  
			                      <button type="submit" class="btn btn-danger m-1" class="close" data-dismiss="modal" aria-label="Close">
			                        <i class="fa fa-time"></i> <span> Cancel</span> 
			                      </button> 
			                      <button type="submit" class="btn btn-success m-1" > 
			                        <i class="fa fa-check"></i><span> Save User</span> 
			                      </button>   
			                	</div>';
			}
		}

		echo $form_html; 
	}

	public function form_edit_form_category()
	{

		$form_html = "";
		$data = $this->input->post();
		if($data['id'] > 0)
		{
			$all_rec = $this->db->get_where("form_categories",array("Deleted"=>0,"Status"=>1));
			$all_forms = $this->db->get_where("forms",array("Deleted"=>0,"Status"=>1));
			$table_rec = $this->db->get_where("form_categories",array("Id"=>$data['id']));
			if($table_rec->num_rows() > 0)
			{
				$record_data = $table_rec->result_array();
				$record_data = $record_data[0];

				$forms = "";
				foreach ($all_forms->result() as $key => $value) {
					if($value->Id == $record_data['Form_Id']){ $selected = "selected='selected'"; }else{ $selected = ""; }
				 	$forms .= '<option '.$selected.' value='.$value->Id.'>'.$value->Title.'</option>';
				}

				$categories = "";
				foreach ($all_rec->result() as $key => $value) {
					if($value->Id == $record_data['Parent_Category']){ $selected = "selected='selected'"; }else{ $selected = ""; }
				 	$categories .= '<option '.$selected.' value='.$value->Id.'>'.$value->Name.'</option>';
				}



				$form_html =   '<input type="hidden" name="Table_Name" id="Table_Name" value="form_categories">
			                    <input type="hidden" name="Edit_Recorde" id="Edit_Recorde" value="'.$record_data['Id'].'">
			                     
			                    <div class="form-group">
			                      <label for="input-5">Select Form</label>
			                      <select class="form-control select2" id="Form_Id" name="Form_Id">
			                          <option>Select Form</option>
			                           '.$forms.'
			                      </select>
			                    </div>
	
			                    <div class="form-group">
			                      <label for="input-5">Select Parent Category</label>
			                      <select class="form-control select2" id="Parent_Category" name="Parent_Category">
			                          <option>Select Parent Category</option>
			                           '.$categories.'
			                      </select>
			                    </div>

			                    <div class="form-group">
			                      <label for="input-5">Name</label>
			                      <input type="text" class="form-control" value="'.$record_data['Name'].'" id="Name" name="Name" placeholder="Enter Category Name">
			                    </div>
			                    <div class="form-group">
			                      <label for="input-5">Category Image</label>
			                      <input type="file" class="form-control" id="Image" name="Image" placeholder="Enter Category Image">
			                    </div>
			                    <div class="form-group">
			                      <label for="input-5">Description</label>
			                      <textarea id="Description" name="Description">'.$record_data['Description'].'</textarea>
			                      <script>CKEDITOR.replace(\'Description\', { height: 100 });</script>
			                    </div>
			                    <hr>
			                     
			                    <div class="form-group">  
			                      <button type="submit" class="btn btn-danger m-1" class="close" data-dismiss="modal" aria-label="Close">
			                        <i class="fa fa-time"></i> <span> Cancel</span> 
			                      </button> 
			                      <button type="submit" class="btn btn-success m-1" > 
			                        <i class="fa fa-check"></i><span> Save Category </span> 
			                      </button>   
			                	</div>';
			}
		}

		echo $form_html; 
	}

	public function form_edit_department()
	{

		$form_html = "";
		$data = $this->input->post();
		if($data['id'] > 0)
		{ 
			$table_rec = $this->db->get_where("departments",array("Id"=>$data['id']));
			if($table_rec->num_rows() > 0)
			{
				$record_data = $table_rec->result_array();
				$record_data = $record_data[0];
 

				$form_html =   '<input type="hidden" name="Table_Name" id="Table_Name" value="departments">
			                    <input type="hidden" name="Edit_Recorde" id="Edit_Recorde" value="'.$record_data['Id'].'">
			                     
			                     

			                    <div class="form-group">
			                      <label for="input-5">Name</label>
			                      <input type="text" class="form-control" value="'.$record_data['Name'].'" id="Name" name="Name" placeholder="Enter Category Name">
			                    </div>
			                    <div class="form-group">
			                      <label for="input-5">Sort Order</label>
			                      <input type="text" class="form-control" value="'.$record_data['Sort_Order'].'"  id="Sort_Order" name="Sort_Order" placeholder="Enter Sort Order">
			                    </div>
			                    <div class="form-group">
			                      <label for="input-5">Department Image</label>
			                      <input type="file" class="form-control" id="Image" name="Image" placeholder="Enter Department Image">
			                    </div>
			                    <div class="form-group">
			                      <label for="input-5">Description</label>
			                      <textarea id="Description" name="Description">'.$record_data['Description'].'</textarea>
			                      <script>CKEDITOR.replace(\'Description\', { height: 100 });</script>
			                    </div>
			                     <hr>
			                    <div class="form-group">
			                      <label for="input-5">Meta Title</label>
			                      <input type="text" class="form-control" id="Meta_Title" name="Meta_Title" placeholder="Enter Meta Title" value="'.$record_data['Meta_Title'].'">
			                    </div>
			                    <div class="form-group">
			                      <label for="input-5">Meta Keywords</label>
			                      <input type="text" class="form-control" id="Meta_Keywords" name="Meta_Keywords" placeholder="Enter Meta Keywords" value="'.$record_data['Meta_Keywords'].'">
			                    </div>
			                    <div class="form-group">
			                      <label for="input-5">Meta Description</label>
			                      <textarea rows="3" class="form-control" id="Meta_Description" name="Meta_Description" placeholder="Meta_Description">'.$record_data['Meta_Description'].'</textarea>
			                    </div>
			                    <div class="form-group">  
			                      <button type="submit" class="btn btn-danger m-1" class="close" data-dismiss="modal" aria-label="Close">
			                        <i class="fa fa-time"></i> <span> Cancel</span> 
			                      </button> 
			                      <button type="submit" class="btn btn-success m-1" > 
			                        <i class="fa fa-check"></i><span> Save </span> 
			                      </button>   
			                	</div>';
			}
		}

		echo $form_html; 
	}

	public function form_edit_state()
	{

		$form_html = "";
		$data = $this->input->post();
		if($data['id'] > 0)
		{
			$all_rec = $this->db->get_where("countries",array("Deleted"=>0,"Status"=>1));
			$table_rec = $this->db->get_where("states",array("Id"=>$data['id']));
			if($table_rec->num_rows() > 0)
			{
				$record_data = $table_rec->result_array();
				$record_data = $record_data[0];

				$countries = "";
				foreach ($all_rec->result() as $key => $value) {
					if($value->Id == $record_data['Country_Id']){ $selected = "selected='selected'"; }else{ $selected = ""; }
				 	$countries .= '<option '.$selected.' value='.$value->Id.'>'.$value->Name.'</option>';
				}



				$form_html =   '<input type="hidden" name="Table_Name" id="Table_Name" value="states">
			                    <input type="hidden" name="Edit_Recorde" id="Edit_Recorde" value="'.$record_data['Id'].'">
			                     
			                    
			                    <div class="form-group">
			                      <label for="input-5">Select Country</label>
			                      <select class="form-control select2" id="Country_Id" name="Country_Id">
			                          <option>Select Country </option>
			                           '.$countries.'
			                      </select>
			                    </div>

			                    <div class="form-group">
			                      <label for="input-5">State Name</label>
			                      <input type="text" class="form-control" value="'.$record_data['Name'].'" id="Name" name="Name" placeholder="Enter Category Name">
			                    </div>
			                    <div class="form-group">
			                      <label for="input-5">Sort Order</label>
			                      <input type="text" class="form-control" value="'.$record_data['Sort_Order'].'"  id="Sort_Order" name="Sort_Order" placeholder="Enter Sort Order">
			                    </div>
			                    <div class="form-group">
			                      <label for="input-5">Image</label>
			                      <input type="file" class="form-control" id="Image" name="Image" placeholder="Select Image">
			                    </div>

			                    <div class="form-group">
			                      <label for="input-5">Description</label>
			                      <textarea id="Description" name="Description">'.$record_data['Description'].'</textarea>
			                      <script>CKEDITOR.replace(\'Description\', { height: 100 });</script>
			                    </div>
			                     <hr>
			                    <div class="form-group">
			                      <label for="input-5">Meta Title</label>
			                      <input type="text" class="form-control" id="Meta_Title" name="Meta_Title" placeholder="Enter Meta Title" value="'.$record_data['Meta_Title'].'">
			                    </div>
			                    <div class="form-group">
			                      <label for="input-5">Meta Keywords</label>
			                      <input type="text" class="form-control" id="Meta_Keywords" name="Meta_Keywords" placeholder="Enter Meta Keywords" value="'.$record_data['Meta_Keywords'].'">
			                    </div>
			                    <div class="form-group">
			                      <label for="input-5">Meta Description</label>
			                      <textarea rows="3" class="form-control" id="Meta_Description" name="Meta_Description" placeholder="Meta_Description">'.$record_data['Meta_Description'].'</textarea>
			                    </div>
			                    <div class="form-group">  
			                      <button type="submit" class="btn btn-danger m-1" class="close" data-dismiss="modal" aria-label="Close">
			                        <i class="fa fa-time"></i> <span> Cancel</span> 
			                      </button> 
			                      <button type="submit" class="btn btn-success m-1" > 
			                        <i class="fa fa-check"></i><span> Save </span> 
			                      </button>   
			                	</div>';
			}
		}

		echo $form_html; 
	}

	public function form_edit_city()
	{

		$form_html = "";
		$data = $this->input->post();
		if($data['id'] > 0)
		{
			$all_rec = $this->db->get_where("countries",array("Deleted"=>0,"Status"=>1)); 
			$table_rec = $this->db->get_where("cities",array("Id"=>$data['id']));
			if($table_rec->num_rows() > 0)
			{
				$record_data = $table_rec->result_array();
				$record_data = $record_data[0];

				$country_id = $this->db->get_where("states",array("Id"=>$record_data['State_Id']))->row()->Country_Id;
				$all_states = $this->db->get_where("states",array("Deleted"=>0,"Status"=>1,"Country_Id"=>$country_id));

				$states = "";
				foreach ($all_states->result() as $key => $value) {
					if($value->Id == $record_data['State_Id']){ $selected = "selected='selected'"; }else{ $selected = ""; }
				 	$states .= '<option '.$selected.' value='.$value->Id.'>'.$value->Name.'</option>';
				}

				$countries = "";
				foreach ($all_rec->result() as $key => $value) {
					if($value->Id == $country_id ){ $selected = "selected='selected'"; }else{ $selected = ""; }
				 	$countries .= '<option '.$selected.' value='.$value->Id.'>'.$value->Name.'</option>';
				}




				$form_html =   '<input type="hidden" name="Table_Name" id="Table_Name" value="cities">
			                    <input type="hidden" name="Edit_Recorde" id="Edit_Recorde" value="'.$record_data['Id'].'">
			                     
			                    
			                    <div class="form-group">
			                      <label for="input-5">Select Country</label>
			                      <select class="form-control select2" id="Country_Id"  >
			                          <option>Select Country </option>
			                           '.$countries.'
			                      </select>
			                    </div>

			                    <div class="form-group">
			                      <label for="input-5">Select Country</label>
			                      <select class="form-control select2" id="State_Id" name="State_Id">
			                          <option>Select State </option>
			                           '.$states.'
			                      </select>
			                    </div>

			                    <div class="form-group">
			                      <label for="input-5">State Name</label>
			                      <input type="text" class="form-control" value="'.$record_data['Name'].'" id="Name" name="Name" placeholder="Enter Category Name">
			                    </div>
			                    <div class="form-group">
			                      <label for="input-5">Sort Order</label>
			                      <input type="text" class="form-control" value="'.$record_data['Sort_Order'].'"  id="Sort_Order" name="Sort_Order" placeholder="Enter Sort Order">
			                    </div>
			                    <div class="form-group">
			                      <label for="input-5">Image</label>
			                      <input type="file" class="form-control" id="Image" name="Image" placeholder="Select Image">
			                    </div>

			                    <div class="form-group">
			                      <label for="input-5">Description</label>
			                      <textarea id="Description" name="Description">'.$record_data['Description'].'</textarea>
			                      <script>CKEDITOR.replace(\'Description\', { height: 100 });</script>
			                    </div>
			                     <hr>
			                    <div class="form-group">
			                      <label for="input-5">Meta Title</label>
			                      <input type="text" class="form-control" id="Meta_Title" name="Meta_Title" placeholder="Enter Meta Title" value="'.$record_data['Meta_Title'].'">
			                    </div>
			                    <div class="form-group">
			                      <label for="input-5">Meta Keywords</label>
			                      <input type="text" class="form-control" id="Meta_Keywords" name="Meta_Keywords" placeholder="Enter Meta Keywords" value="'.$record_data['Meta_Keywords'].'">
			                    </div>
			                    <div class="form-group">
			                      <label for="input-5">Meta Description</label>
			                      <textarea rows="3" class="form-control" id="Meta_Description" name="Meta_Description" placeholder="Meta_Description">'.$record_data['Meta_Description'].'</textarea>
			                    </div>
			                    <div class="form-group">  
			                      <button type="submit" class="btn btn-danger m-1" class="close" data-dismiss="modal" aria-label="Close">
			                        <i class="fa fa-time"></i> <span> Cancel</span> 
			                      </button> 
			                      <button type="submit" class="btn btn-success m-1" > 
			                        <i class="fa fa-check"></i><span> Save </span> 
			                      </button>   
			                	</div>';
			}
		}

		echo $form_html; 
	}

	public function form_edit_country()
	{

		$form_html = "";
		$data = $this->input->post();
		if($data['id'] > 0)
		{ 
			$table_rec = $this->db->get_where("countries",array("Id"=>$data['id']));
			if($table_rec->num_rows() > 0)
			{
				$record_data = $table_rec->result_array();
				$record_data = $record_data[0];
 

				$form_html =   '<input type="hidden" name="Table_Name" id="Table_Name" value="countries">
			                    <input type="hidden" name="Edit_Recorde" id="Edit_Recorde" value="'.$record_data['Id'].'">
			                     
			                     

			                    <div class="form-group">
			                      <label for="input-5">Name</label>
			                      <input type="text" class="form-control" value="'.$record_data['Name'].'" id="Name" name="Name" placeholder="Enter Category Name">
			                    </div>
			                    <div class="form-group">
			                      <label for="input-5">Sort Order</label>
			                      <input type="text" class="form-control" value="'.$record_data['Sort_Order'].'"  id="Sort_Order" name="Sort_Order" placeholder="Enter Sort Order">
			                    </div>
			                    <div class="form-group">
			                      <label for="input-5">Country Image</label>
			                      <input type="file" class="form-control" id="Image" name="Image" placeholder="Enter Country Image">
			                    </div>
			                    <div class="form-group">
			                      <label for="input-5">Description</label>
			                      <textarea id="Description" name="Description">'.$record_data['Description'].'</textarea>
			                      <script>CKEDITOR.replace(\'Description\', { height: 100 });</script>
			                    </div>
			                     <hr>
			                    <div class="form-group">
			                      <label for="input-5">Meta Title</label>
			                      <input type="text" class="form-control" id="Meta_Title" name="Meta_Title" placeholder="Enter Meta Title" value="'.$record_data['Meta_Title'].'">
			                    </div>
			                    <div class="form-group">
			                      <label for="input-5">Meta Keywords</label>
			                      <input type="text" class="form-control" id="Meta_Keywords" name="Meta_Keywords" placeholder="Enter Meta Keywords" value="'.$record_data['Meta_Keywords'].'">
			                    </div>
			                    <div class="form-group">
			                      <label for="input-5">Meta Description</label>
			                      <textarea rows="3" class="form-control" id="Meta_Description" name="Meta_Description" placeholder="Meta_Description">'.$record_data['Meta_Description'].'</textarea>
			                    </div>
			                    <div class="form-group">  
			                      <button type="submit" class="btn btn-danger m-1" class="close" data-dismiss="modal" aria-label="Close">
			                        <i class="fa fa-time"></i> <span> Cancel</span> 
			                      </button> 
			                      <button type="submit" class="btn btn-success m-1" > 
			                        <i class="fa fa-check"></i><span> Save </span> 
			                      </button>   
			                	</div>';
			}
		}

		echo $form_html; 
	}

	public function form_edit_industry_field()
	{

		$form_html = "";
		$data = $this->input->post();
		if($data['id'] > 0)
		{
			$all_rec = $this->db->get_where("industries",array("Deleted"=>0,"Status"=>1));
			$table_rec = $this->db->get_where("industry_fields",array("Id"=>$data['id']));
			if($table_rec->num_rows() > 0)
			{
				$record_data = $table_rec->result_array();
				$record_data = $record_data[0];

				$categories = "";
				foreach ($all_rec->result() as $key => $value) {
					if($value->Id == $record_data['Industry_Id']){ $selected = "selected='selected'"; }else{ $selected = ""; }
				 	$categories .= '<option '.$selected.' value='.$value->Id.'>'.$value->Name.'</option>';
				}



				$form_html =   '<input type="hidden" name="Table_Name" id="Table_Name" value="industry_fields">
			                    <input type="hidden" name="Edit_Recorde" id="Edit_Recorde" value="'.$record_data['Id'].'">
			                     
			                    
			                    <div class="form-group">
			                      <label for="input-5">Select Industry</label>
			                      <select class="form-control select2" id="Industry_Id" name="Industry_Id">
			                          <option>Select Industry</option>
			                           '.$categories.'
			                      </select>
			                    </div>

			                    <div class="form-group">
			                      <label for="input-5">Industry Field</label>
			                      <input type="text" class="form-control" value="'.$record_data['Name'].'" id="Name" name="Name" placeholder="Select Industry">
			                    </div>
			                    <div class="form-group">
			                      <label for="input-5">Sort Order</label>
			                      <input type="text" class="form-control" id="Sort_Order" value="'.$record_data['Sort_Order'].'" name="Sort_Order" placeholder="Enter Sort Order">
			                    </div>
			                    <div class="form-group">
			                      <label for="input-5">Description</label>
			                      <textarea id="Description" name="Description">'.$record_data['Description'].'</textarea>
			                      <script>CKEDITOR.replace(\'Description\', { height: 100 });</script>
			                    </div>
			                     <hr>
			                    <div class="form-group">
			                      <label for="input-5">Meta Title</label>
			                      <input type="text" class="form-control" id="Meta_Title" name="Meta_Title" placeholder="Enter Meta Title" value="'.$record_data['Meta_Title'].'">
			                    </div>
			                    <div class="form-group">
			                      <label for="input-5">Meta Keywords</label>
			                      <input type="text" class="form-control" id="Meta_Keywords" name="Meta_Keywords" placeholder="Enter Meta Keywords" value="'.$record_data['Meta_Keywords'].'">
			                    </div>
			                    <div class="form-group">
			                      <label for="input-5">Meta Description</label>
			                      <textarea rows="3" class="form-control" id="Meta_Description" name="Meta_Description" placeholder="Meta_Description">'.$record_data['Meta_Description'].'</textarea>
			                    </div>
			                    <div class="form-group">  
			                      <button type="submit" class="btn btn-danger m-1" class="close" data-dismiss="modal" aria-label="Close">
			                        <i class="fa fa-time"></i> <span> Cancel</span> 
			                      </button> 
			                      <button type="submit" class="btn btn-success m-1" > 
			                        <i class="fa fa-check"></i><span> Save  </span> 
			                      </button>   
			                	</div>';
			}
		}

		echo $form_html; 
	}

	public function form_edit_organization()
	{

		$form_html = "";
		$data = $this->input->post();
		if($data['id'] > 0)
		{
			$industries_rec = $this->db->get_where("industries",array("Deleted"=>0,"Status"=>1));
			$all_rec = $this->db->get_where("organization_types",array("Deleted"=>0,"Status"=>1));
			$table_rec = $this->db->get_where("organizations",array("Id"=>$data['id']));
			if($table_rec->num_rows() > 0)
			{
				$record_data = $table_rec->result_array();
				$record_data = $record_data[0];

				$org_types = "";
				foreach ($all_rec->result() as $key => $value) {
					if($value->Id == $record_data['Organization_Type']){ $selected = "selected='selected'"; }else{ $selected = ""; }
				 	$org_types .= '<option '.$selected.' value='.$value->Id.'>'.$value->Name.'</option>';
				}

				$industries = "";
				foreach ($industries_rec->result() as $key => $value) {
					if($value->Id == $record_data['Industry']){ $selected = "selected='selected'"; }else{ $selected = ""; }
				 	$industries .= '<option '.$selected.' value='.$value->Id.'>'.$value->Name.'</option>';
				} 

				$form_html =   '<input type="hidden" name="Table_Name" id="Table_Name" value="organizations">
			                    <input type="hidden" name="Edit_Recorde" id="Edit_Recorde" value="'.$record_data['Id'].'">
			                     
			                    
			                    <div class="form-group">
			                      <label for="input-5">Select Org Type</label>
			                      <select class="form-control select2" id="Organization_Type" name="Organization_Type">
			                          <option>Select Org Type</option>
			                           '.$org_types.'
			                      </select>
			                    </div>
			                    <div class="form-group">
			                      <label for="input-5">Select Industry</label>
			                      <select class="form-control select2" id="Industry" name="Industry">
			                          <option>Select Industry</option>
			                           '.$industries.'
			                      </select>
			                    </div>
			                    <div class="form-group">
			                      <label for="input-5">Organization Name</label>
			                      <input type="text" class="form-control" value="'.$record_data['Name'].'" id="Name" name="Name" placeholder="Enter Organization Name">
			                    </div>
			                    <div class="form-group">
			                      <label for="input-5">Organization Website</label>
			                      <input type="text" class="form-control" id="Website" value="'.$record_data['Name'].'"  name="Website" placeholder="Enter Website URL">
			                    </div>
			                    <div class="form-group">
			                      <label for="input-5">Organization Logo</label>
			                      <input type="file" class="form-control" id="Image" name="Image" placeholder="Select Image">
			                    </div>
			                    <div class="form-group">
			                      <label for="input-5">Sort Order</label>
			                      <input type="text" class="form-control" id="Sort_Order" value="'.$record_data['Sort_Order'].'" name="Sort_Order" placeholder="Enter Sort Order">
			                    </div>
			                    <div class="form-group">
			                      <label for="input-5">Description</label>
			                      <textarea id="Description" name="Description">'.$record_data['Description'].'</textarea>
			                      <script>CKEDITOR.replace(\'Description\', { height: 100 });</script>
			                    </div>
			                     <hr>
			                    <div class="form-group">
			                      <label for="input-5">Meta Title</label>
			                      <input type="text" class="form-control" id="Meta_Title" name="Meta_Title" placeholder="Enter Meta Title" value="'.$record_data['Meta_Title'].'">
			                    </div>
			                    <div class="form-group">
			                      <label for="input-5">Meta Keywords</label>
			                      <input type="text" class="form-control" id="Meta_Keywords" name="Meta_Keywords" placeholder="Enter Meta Keywords" value="'.$record_data['Meta_Keywords'].'">
			                    </div>
			                    <div class="form-group">
			                      <label for="input-5">Meta Description</label>
			                      <textarea rows="3" class="form-control" id="Meta_Description" name="Meta_Description" placeholder="Meta_Description">'.$record_data['Meta_Description'].'</textarea>
			                    </div>
			                    <div class="form-group">  
			                      <button type="submit" class="btn btn-danger m-1" class="close" data-dismiss="modal" aria-label="Close">
			                        <i class="fa fa-time"></i> <span> Cancel</span> 
			                      </button> 
			                      <button type="submit" class="btn btn-success m-1" > 
			                        <i class="fa fa-check"></i><span> Save  </span> 
			                      </button>   
			                	</div>';
			}
		}

		echo $form_html; 
	}

	public function form_edit_newspaper()
	{

		$form_html = "";
		$data = $this->input->post();
		if($data['id'] > 0)
		{ 
			$table_rec = $this->db->get_where("newspapers",array("Id"=>$data['id']));
			if($table_rec->num_rows() > 0)
			{
				$record_data = $table_rec->result_array();
				$record_data = $record_data[0]; 


				$form_html =   '<input type="hidden" name="Table_Name" id="Table_Name" value="newspapers">
			                    <input type="hidden" name="Edit_Recorde" id="Edit_Recorde" value="'.$record_data['Id'].'">
			                      

			                    <div class="form-group">
			                      <label for="input-5">Name</label>
			                      <input type="text" class="form-control" value="'.$record_data['Name'].'" id="Name" name="Name" placeholder="Enter Name">
			                    </div>
			                    <div class="form-group">
			                      <label for="input-5">Image</label>
			                      <input type="file" class="form-control" id="Image" name="Image" placeholder="Enter  Image">
			                    </div>
			                    <div class="form-group">
			                      <label for="input-5">Sort Order</label>
			                      <input type="text" class="form-control" value="'.$record_data['Sort_Order'].'"  id="Sort_Order" name="Sort_Order" placeholder="Enter Sort Order">
			                    </div>
			                    <div class="form-group">
			                      <label for="input-5">Description</label>
			                      <textarea id="Description" name="Description">'.$record_data['Description'].'</textarea>
			                      <script>CKEDITOR.replace(\'Description\', { height: 100 });</script>
			                    </div>
			                     <hr>
			                    <div class="form-group">
			                      <label for="input-5">Meta Title</label>
			                      <input type="text" class="form-control" id="Meta_Title" name="Meta_Title" placeholder="Enter Meta Title" value="'.$record_data['Meta_Title'].'">
			                    </div>
			                    <div class="form-group">
			                      <label for="input-5">Meta Keywords</label>
			                      <input type="text" class="form-control" id="Meta_Keywords" name="Meta_Keywords" placeholder="Enter Meta Keywords" value="'.$record_data['Meta_Keywords'].'">
			                    </div>
			                    <div class="form-group">
			                      <label for="input-5">Meta Description</label>
			                      <textarea rows="3" class="form-control" id="Meta_Description" name="Meta_Description" placeholder="Meta_Description">'.$record_data['Meta_Description'].'</textarea>
			                    </div>
			                    <div class="form-group">  
			                      <button type="submit" class="btn btn-danger m-1" class="close" data-dismiss="modal" aria-label="Close">
			                        <i class="fa fa-time"></i> <span> Cancel</span> 
			                      </button> 
			                      <button type="submit" class="btn btn-success m-1" > 
			                        <i class="fa fa-check"></i><span> Save </span> 
			                      </button>   
			                	</div>';
			}
		}

		echo $form_html; 
	}

	public function form_edit_question()
	{

		$form_html = "";
		$data = $this->input->post();
		if($data['id'] > 0)
		{
			 
			$table_rec = $this->db->get_where("questions",array("Id"=>$data['id']));
			if($table_rec->num_rows() > 0)
			{
				$record_data = $table_rec->result_array();
				$record_data = $record_data[0]; 


				$form_html =   '<input type="hidden" name="Table_Name" id="Table_Name" value="questions">
			                    <input type="hidden" name="Edit_Recorde" id="Edit_Recorde" value="'.$record_data['Id'].'"> 
			                    
			                    <div class="form-group">
			                      <label for="input-5">Name</label>
			                      <input type="text" class="form-control" value="'.$record_data['Question'].'" id="Question" name="Question" placeholder="Enter Question">
			                    </div>
			                    <div class="form-group">
			                      <label for="input-5">Sort Order</label>
			                      <input type="text" class="form-control" id="Sort_Order" name="Sort_Order" value="'.$record_data['Sort_Order'].'"  placeholder="Enter Sort Order">
			                    </div>
			                    <div class="form-group">
			                      <label for="input-5">Description</label>
			                      <textarea id="Description" name="Description">'.$record_data['Description'].'</textarea>
			                      <script>CKEDITOR.replace(\'Description\', { height: 100 });</script>
			                    </div>
			                     <hr>
			                    
			                    <div class="form-group">  
			                      <button type="submit" class="btn btn-danger m-1" class="close" data-dismiss="modal" aria-label="Close">
			                        <i class="fa fa-time"></i> <span> Cancel</span> 
			                      </button> 
			                      <button type="submit" class="btn btn-success m-1" > 
			                        <i class="fa fa-check"></i><span> Save </span> 
			                      </button>   
			                	</div>';
			}
		}

		echo $form_html; 
	}

	public function form_edit_form	()
	{

		$form_html = "";
		$data = $this->input->post();
		if($data['id'] > 0)
		{
			 
			$table_rec = $this->db->get_where("forms",array("Id"=>$data['id']));
			if($table_rec->num_rows() > 0)
			{
				$record_data = $table_rec->result_array();
				$record_data = $record_data[0]; 


				$form_html =   '<input type="hidden" name="Table_Name" id="Table_Name" value="forms">
			                    <input type="hidden" name="Edit_Recorde" id="Edit_Recorde" value="'.$record_data['Id'].'"> 
			                    
			                    <div class="form-group">
			                      <label for="input-5">Name</label>
			                      <input type="text" class="form-control" value="'.$record_data['Title'].'" id="Title" name="Title" placeholder="Enter Title">
			                    </div>
			                    <div class="form-group">
			                      <label for="input-5">Form Type</label>
			                      <select id="Form_Type" name="Form_Type" class="form-control"  value="'.$record_data['Form_Type'].'">
			                        <option value="Teacher">Teacher</option>
			                        <option value="Student">Student</option>
			                      </select>
			                    </div>
			                    <div class="form-group">
			                      <label for="input-5">Sort Order</label>
			                      <input type="text" class="form-control" id="Sort_Order" name="Sort_Order" value="'.$record_data['Sort_Order'].'"  placeholder="Enter Sort Order">
			                    </div>
			                    <div class="form-group">
			                      <label for="input-5">Description</label>
			                      <textarea id="Description" name="Description">'.$record_data['Description'].'</textarea>
			                      <script>CKEDITOR.replace(\'Description\', { height: 100 });</script>
			                    </div>
			                     <hr>
			                    
			                    <div class="form-group">  
			                      <button type="submit" class="btn btn-danger m-1" class="close" data-dismiss="modal" aria-label="Close">
			                        <i class="fa fa-time"></i> <span> Cancel</span> 
			                      </button> 
			                      <button type="submit" class="btn btn-success m-1" > 
			                        <i class="fa fa-check"></i><span> Save </span> 
			                      </button>   
			                	</div>';
			}
		}

		echo $form_html; 
	}

	public function form_edit_designation()
	{

		$form_html = "";
		$data = $this->input->post();
		if($data['id'] > 0)
		{
			 
			$table_rec = $this->db->get_where("designations",array("Id"=>$data['id']));
			if($table_rec->num_rows() > 0)
			{
				$record_data = $table_rec->result_array();
				$record_data = $record_data[0]; 


				$form_html =   '<input type="hidden" name="Table_Name" id="Table_Name" value="designations">
			                    <input type="hidden" name="Edit_Recorde" id="Edit_Recorde" value="'.$record_data['Id'].'"> 
			                    
			                    <div class="form-group">
			                      <label for="input-5">Name</label>
			                      <input type="text" class="form-control" value="'.$record_data['Name'].'" id="Name" name="Name" placeholder="Enter Name">
			                    </div>
			                    <div class="form-group">
			                      <label for="input-5">Sort Order</label>
			                      <input type="text" class="form-control" id="Sort_Order" name="Sort_Order" value="'.$record_data['Sort_Order'].'"  placeholder="Enter Sort Order">
			                    </div>
			                    <div class="form-group">
			                      <label for="input-5">Description</label>
			                      <textarea id="Description" name="Description">'.$record_data['Description'].'</textarea>
			                      <script>CKEDITOR.replace(\'Description\', { height: 100 });</script>
			                    </div>
			                     <hr>
			                    <div class="form-group">
			                      <label for="input-5">Meta Title</label>
			                      <input type="text" class="form-control" id="Meta_Title" name="Meta_Title" placeholder="Enter Meta Title" value="'.$record_data['Meta_Title'].'">
			                    </div>
			                    <div class="form-group">
			                      <label for="input-5">Meta Keywords</label>
			                      <input type="text" class="form-control" id="Meta_Keywords" name="Meta_Keywords" placeholder="Enter Meta Keywords" value="'.$record_data['Meta_Keywords'].'">
			                    </div>
			                    <div class="form-group">
			                      <label for="input-5">Meta Description</label>
			                      <textarea rows="3" class="form-control" id="Meta_Description" name="Meta_Description" placeholder="Meta_Description">'.$record_data['Meta_Description'].'</textarea>
			                    </div>
			                    <div class="form-group">  
			                      <button type="submit" class="btn btn-danger m-1" class="close" data-dismiss="modal" aria-label="Close">
			                        <i class="fa fa-time"></i> <span> Cancel</span> 
			                      </button> 
			                      <button type="submit" class="btn btn-success m-1" > 
			                        <i class="fa fa-check"></i><span> Save </span> 
			                      </button>   
			                	</div>';
			}
		}

		echo $form_html; 
	}

	public function form_edit_education_level()
	{

		$form_html = "";
		$data = $this->input->post();
		if($data['id'] > 0)
		{
			 
			$table_rec = $this->db->get_where("education_levels",array("Id"=>$data['id']));
			if($table_rec->num_rows() > 0)
			{
				$record_data = $table_rec->result_array();
				$record_data = $record_data[0]; 


				$form_html =   '<input type="hidden" name="Table_Name" id="Table_Name" value="education_levels">
			                    <input type="hidden" name="Edit_Recorde" id="Edit_Recorde" value="'.$record_data['Id'].'"> 
			                    
			                    <div class="form-group">
			                      <label for="input-5">Level</label>
			                      <input type="text" class="form-control" value="'.$record_data['Name'].'" id="Name" name="Name" placeholder="Enter Name">
			                    </div>
			                    <div class="form-group">
			                      <label for="input-5">Skill Sort Order</label>
			                      <input type="text" class="form-control" id="Sort_Order" name="Sort_Order" value="'.$record_data['Sort_Order'].'"  placeholder="Enter Sort Order">
			                    </div>
			                    <div class="form-group">
			                      <label for="input-5">Description</label>
			                      <textarea id="Description" name="Description">'.$record_data['Description'].'</textarea>
			                      <script>CKEDITOR.replace(\'Description\', { height: 100 });</script>
			                    </div>
			                     <hr>
			                     
			                    <div class="form-group">  
			                      <button type="submit" class="btn btn-danger m-1" class="close" data-dismiss="modal" aria-label="Close">
			                        <i class="fa fa-time"></i> <span> Cancel</span> 
			                      </button> 
			                      <button type="submit" class="btn btn-success m-1" > 
			                        <i class="fa fa-check"></i><span> Save </span> 
			                      </button>   
			                	</div>';
			}
		}

		echo $form_html; 
	}

	public function form_edit_tag()
	{

		$form_html = "";
		$data = $this->input->post();
		if($data['id'] > 0)
		{
			 
			$table_rec = $this->db->get_where("tags",array("Id"=>$data['id']));
			if($table_rec->num_rows() > 0)
			{
				$record_data = $table_rec->result_array();
				$record_data = $record_data[0]; 


				$form_html =   '<input type="hidden" name="Table_Name" id="Table_Name" value="tags">
			                    <input type="hidden" name="Edit_Recorde" id="Edit_Recorde" value="'.$record_data['Id'].'"> 
			                    
			                    <div class="form-group">
			                      <label for="input-5">Name</label>
			                      <input type="text" class="form-control" value="'.$record_data['Name'].'" id="Name" name="Name" placeholder="Enter Skill Name">
			                    </div>
			                    <div class="form-group">
			                      <label for="input-5"> Sort Order</label>
			                      <input type="text" class="form-control" id="Sort_Order" name="Sort_Order" value="'.$record_data['Sort_Order'].'"  placeholder="Enter Sort Order">
			                    </div>
			                    <div class="form-group">
			                      <label for="input-5">Description</label>
			                      <textarea id="Description" name="Description">'.$record_data['Description'].'</textarea>
			                      <script>CKEDITOR.replace(\'Description\', { height: 100 });</script>
			                    </div>
			                     <hr>
			                    <div class="form-group">
			                      <label for="input-5">Meta Title</label>
			                      <input type="text" class="form-control" id="Meta_Title" name="Meta_Title" placeholder="Enter Meta Title" value="'.$record_data['Meta_Title'].'">
			                    </div>
			                    <div class="form-group">
			                      <label for="input-5">Meta Keywords</label>
			                      <input type="text" class="form-control" id="Meta_Keywords" name="Meta_Keywords" placeholder="Enter Meta Keywords" value="'.$record_data['Meta_Keywords'].'">
			                    </div>
			                    <div class="form-group">
			                      <label for="input-5">Meta Description</label>
			                      <textarea rows="3" class="form-control" id="Meta_Description" name="Meta_Description" placeholder="Meta_Description">'.$record_data['Meta_Description'].'</textarea>
			                    </div>
			                    <div class="form-group">  
			                      <button type="submit" class="btn btn-danger m-1" class="close" data-dismiss="modal" aria-label="Close">
			                        <i class="fa fa-time"></i> <span> Cancel</span> 
			                      </button> 
			                      <button type="submit" class="btn btn-success m-1" > 
			                        <i class="fa fa-check"></i><span> Save </span> 
			                      </button>   
			                	</div>';
			}
		}

		echo $form_html; 
	}

	public function form_edit_job_type()
	{

		$form_html = "";
		$data = $this->input->post();
		if($data['id'] > 0)
		{
			 
			$table_rec = $this->db->get_where("job_types",array("Id"=>$data['id']));
			if($table_rec->num_rows() > 0)
			{
				$record_data = $table_rec->result_array();
				$record_data = $record_data[0]; 


				$form_html =   '<input type="hidden" name="Table_Name" id="Table_Name" value="job_types">
			                    <input type="hidden" name="Edit_Recorde" id="Edit_Recorde" value="'.$record_data['Id'].'"> 
			                    
			                    <div class="form-group">
			                      <label for="input-5">Name</label>
			                      <input type="text" class="form-control" value="'.$record_data['Name'].'" id="Name" name="Name" placeholder="Enter Skill Name">
			                    </div>
			                    <div class="form-group">
			                      <label for="input-5"> Sort Order</label>
			                      <input type="text" class="form-control" id="Sort_Order" name="Sort_Order" value="'.$record_data['Sort_Order'].'"  placeholder="Enter Sort Order">
			                    </div>
			                    <div class="form-group">
			                      <label for="input-5">Description</label>
			                      <textarea id="Description" name="Description">'.$record_data['Description'].'</textarea>
			                      <script>CKEDITOR.replace(\'Description\', { height: 100 });</script>
			                    </div>
			                     <hr>
			                    <div class="form-group">
			                      <label for="input-5">Meta Title</label>
			                      <input type="text" class="form-control" id="Meta_Title" name="Meta_Title" placeholder="Enter Meta Title" value="'.$record_data['Meta_Title'].'">
			                    </div>
			                    <div class="form-group">
			                      <label for="input-5">Meta Keywords</label>
			                      <input type="text" class="form-control" id="Meta_Keywords" name="Meta_Keywords" placeholder="Enter Meta Keywords" value="'.$record_data['Meta_Keywords'].'">
			                    </div>
			                    <div class="form-group">
			                      <label for="input-5">Meta Description</label>
			                      <textarea rows="3" class="form-control" id="Meta_Description" name="Meta_Description" placeholder="Meta_Description">'.$record_data['Meta_Description'].'</textarea>
			                    </div>
			                    <div class="form-group">  
			                      <button type="submit" class="btn btn-danger m-1" class="close" data-dismiss="modal" aria-label="Close">
			                        <i class="fa fa-time"></i> <span> Cancel</span> 
			                      </button> 
			                      <button type="submit" class="btn btn-success m-1" > 
			                        <i class="fa fa-check"></i><span> Save </span> 
			                      </button>   
			                	</div>';
			}
		}

		echo $form_html; 
	}

	public function form_edit_employment_type()
	{

		$form_html = "";
		$data = $this->input->post();
		if($data['id'] > 0)
		{
			 
			$table_rec = $this->db->get_where("employment_types",array("Id"=>$data['id']));
			if($table_rec->num_rows() > 0)
			{
				$record_data = $table_rec->result_array();
				$record_data = $record_data[0]; 


				$form_html =   '<input type="hidden" name="Table_Name" id="Table_Name" value="employment_types">
			                    <input type="hidden" name="Edit_Recorde" id="Edit_Recorde" value="'.$record_data['Id'].'"> 
			                    
			                    <div class="form-group">
			                      <label for="input-5">Name</label>
			                      <input type="text" class="form-control" value="'.$record_data['Name'].'" id="Name" name="Name" placeholder="Enter Skill Name">
			                    </div>
			                    <div class="form-group">
			                      <label for="input-5"> Sort Order</label>
			                      <input type="text" class="form-control" id="Sort_Order" name="Sort_Order" value="'.$record_data['Sort_Order'].'"  placeholder="Enter Sort Order">
			                    </div>
			                    <div class="form-group">
			                      <label for="input-5">Description</label>
			                      <textarea id="Description" name="Description">'.$record_data['Description'].'</textarea>
			                      <script>CKEDITOR.replace(\'Description\', { height: 100 });</script>
			                    </div>
			                     <hr>
			                    <div class="form-group">
			                      <label for="input-5">Meta Title</label>
			                      <input type="text" class="form-control" id="Meta_Title" name="Meta_Title" placeholder="Enter Meta Title" value="'.$record_data['Meta_Title'].'">
			                    </div>
			                    <div class="form-group">
			                      <label for="input-5">Meta Keywords</label>
			                      <input type="text" class="form-control" id="Meta_Keywords" name="Meta_Keywords" placeholder="Enter Meta Keywords" value="'.$record_data['Meta_Keywords'].'">
			                    </div>
			                    <div class="form-group">
			                      <label for="input-5">Meta Description</label>
			                      <textarea rows="3" class="form-control" id="Meta_Description" name="Meta_Description" placeholder="Meta_Description">'.$record_data['Meta_Description'].'</textarea>
			                    </div>
			                    <div class="form-group">  
			                      <button type="submit" class="btn btn-danger m-1" class="close" data-dismiss="modal" aria-label="Close">
			                        <i class="fa fa-time"></i> <span> Cancel</span> 
			                      </button> 
			                      <button type="submit" class="btn btn-success m-1" > 
			                        <i class="fa fa-check"></i><span> Save </span> 
			                      </button>   
			                	</div>';
			}
		}

		echo $form_html; 
	}

	public function form_edit_test_vendor()
	{

		$form_html = "";
		$data = $this->input->post();
		if($data['id'] > 0)
		{ 
			$table_rec = $this->db->get_where("test_vendors",array("Id"=>$data['id']));
			if($table_rec->num_rows() > 0)
			{
				$record_data = $table_rec->result_array();
				$record_data = $record_data[0]; 


				$form_html =   '<input type="hidden" name="Table_Name" id="Table_Name" value="test_vendors">
			                    <input type="hidden" name="Edit_Recorde" id="Edit_Recorde" value="'.$record_data['Id'].'">
			                      

			                    <div class="form-group">
			                      <label for="input-5">Name</label>
			                      <input type="text" class="form-control" value="'.$record_data['Name'].'" id="Name" name="Name" placeholder="Enter Name">
			                    </div>
			                    <div class="form-group">
			                      <label for="input-5">Website URL</label>
			                      <input type="text" class="form-control" value="'.$record_data['URL'].'" id="URL" name="URL" placeholder="Enter Website URL">
			                    </div>
			                    <div class="form-group">
			                      <label for="input-5">Logo</label>
			                      <input type="file" class="form-control" id="Image" name="Image" placeholder="Select Logo">
			                    </div>
			                    <div class="form-group">
			                      <label for="input-5">Sort Order</label>
			                      <input type="text" class="form-control" value="'.$record_data['Sort_Order'].'"  id="Sort_Order" name="Sort_Order" placeholder="Enter Sort Order">
			                    </div>
			                    <div class="form-group">
			                      <label for="input-5">Description</label>
			                      <textarea id="Description" name="Description">'.$record_data['Description'].'</textarea>
			                      <script>CKEDITOR.replace(\'Description\', { height: 100 });</script>
			                    </div>
			                     <hr>
			                    <div class="form-group">
			                      <label for="input-5">Meta Title</label>
			                      <input type="text" class="form-control" id="Meta_Title" name="Meta_Title" placeholder="Enter Meta Title" value="'.$record_data['Meta_Title'].'">
			                    </div>
			                    <div class="form-group">
			                      <label for="input-5">Meta Keywords</label>
			                      <input type="text" class="form-control" id="Meta_Keywords" name="Meta_Keywords" placeholder="Enter Meta Keywords" value="'.$record_data['Meta_Keywords'].'">
			                    </div>
			                    <div class="form-group">
			                      <label for="input-5">Meta Description</label>
			                      <textarea rows="3" class="form-control" id="Meta_Description" name="Meta_Description" placeholder="Meta_Description">'.$record_data['Meta_Description'].'</textarea>
			                    </div>
			                    <div class="form-group">  
			                      <button type="submit" class="btn btn-danger m-1" class="close" data-dismiss="modal" aria-label="Close">
			                        <i class="fa fa-time"></i> <span> Cancel</span> 
			                      </button> 
			                      <button type="submit" class="btn btn-success m-1" > 
			                        <i class="fa fa-check"></i><span> Save </span> 
			                      </button>   
			                	</div>';
			}
		}

		echo $form_html; 
	}

	public function form_edit_org_type()
	{

		$form_html = "";
		$data = $this->input->post();
		if($data['id'] > 0)
		{
			 
			$table_rec = $this->db->get_where("organization_types",array("Id"=>$data['id']));
			if($table_rec->num_rows() > 0)
			{
				$record_data = $table_rec->result_array();
				$record_data = $record_data[0];  

				$form_html =   '<input type="hidden" name="Table_Name" id="Table_Name" value="organization_types">
			                    <input type="hidden" name="Edit_Recorde" id="Edit_Recorde" value="'.$record_data['Id'].'"> 
			                    
			                    <div class="form-group">
			                      <label for="input-5">Name</label>
			                      <input type="text" class="form-control" value="'.$record_data['Name'].'" id="Name" name="Name" placeholder="Enter Skill Name">
			                    </div>
			                    <div class="form-group">
			                      <label for="input-5">Skill Sort Order</label>
			                      <input type="text" class="form-control" id="Sort_Order" name="Sort_Order" value="'.$record_data['Sort_Order'].'"  placeholder="Enter Sort Order">
			                    </div>
			                    <div class="form-group">
			                      <label for="input-5">Description</label>
			                      <textarea id="Description" name="Description">'.$record_data['Description'].'</textarea>
			                      <script>CKEDITOR.replace(\'Description\', { height: 100 });</script>
			                    </div>
			                     <hr>
			                    <div class="form-group">
			                      <label for="input-5">Meta Title</label>
			                      <input type="text" class="form-control" id="Meta_Title" name="Meta_Title" placeholder="Enter Meta Title" value="'.$record_data['Meta_Title'].'">
			                    </div>
			                    <div class="form-group">
			                      <label for="input-5">Meta Keywords</label>
			                      <input type="text" class="form-control" id="Meta_Keywords" name="Meta_Keywords" placeholder="Enter Meta Keywords" value="'.$record_data['Meta_Keywords'].'">
			                    </div>
			                    <div class="form-group">
			                      <label for="input-5">Meta Description</label>
			                      <textarea rows="3" class="form-control" id="Meta_Description" name="Meta_Description" placeholder="Meta_Description">'.$record_data['Meta_Description'].'</textarea>
			                    </div>
			                    <div class="form-group">  
			                      <button type="submit" class="btn btn-danger m-1" class="close" data-dismiss="modal" aria-label="Close">
			                        <i class="fa fa-time"></i> <span> Cancel</span> 
			                      </button> 
			                      <button type="submit" class="btn btn-success m-1" > 
			                        <i class="fa fa-check"></i><span> Save </span> 
			                      </button>   
			                	</div>';
			}
		}

		echo $form_html; 
	}


	public function form_edit_industry()
	{

		$form_html = "";
		$data = $this->input->post();
		if($data['id'] > 0)
		{
			 
			$table_rec = $this->db->get_where("industries",array("Id"=>$data['id']));
			if($table_rec->num_rows() > 0)
			{
				$record_data = $table_rec->result_array();
				$record_data = $record_data[0]; 


				$form_html =   '<input type="hidden" name="Table_Name" id="Table_Name" value="industries">
			                    <input type="hidden" name="Edit_Recorde" id="Edit_Recorde" value="'.$record_data['Id'].'"> 
			                    
			                    <div class="form-group">
			                      <label for="input-5">Name</label>
			                      <input type="text" class="form-control" value="'.$record_data['Name'].'" id="Name" name="Name" placeholder="Enter Industry Name">
			                    </div>
			                    <div class="form-group">
			                      <label for="input-5">Skill Sort Order</label>
			                      <input type="text" class="form-control" id="Sort_Order" name="Sort_Order" value="'.$record_data['Sort_Order'].'"  placeholder="Enter Sort Order">
			                    </div>
			                    <div class="form-group">
			                      <label for="input-5">Description</label>
			                      <textarea id="Description" name="Description">'.$record_data['Description'].'</textarea>
			                      <script>CKEDITOR.replace(\'Description\', { height: 100 });</script>
			                    </div>
			                     <hr>
			                    <div class="form-group">
			                      <label for="input-5">Meta Title</label>
			                      <input type="text" class="form-control" id="Meta_Title" name="Meta_Title" placeholder="Enter Meta Title" value="'.$record_data['Meta_Title'].'">
			                    </div>
			                    <div class="form-group">
			                      <label for="input-5">Meta Keywords</label>
			                      <input type="text" class="form-control" id="Meta_Keywords" name="Meta_Keywords" placeholder="Enter Meta Keywords" value="'.$record_data['Meta_Keywords'].'">
			                    </div>
			                    <div class="form-group">
			                      <label for="input-5">Meta Description</label>
			                      <textarea rows="3" class="form-control" id="Meta_Description" name="Meta_Description" placeholder="Meta_Description">'.$record_data['Meta_Description'].'</textarea>
			                    </div>
			                    <div class="form-group">  
			                      <button type="submit" class="btn btn-danger m-1" class="close" data-dismiss="modal" aria-label="Close">
			                        <i class="fa fa-time"></i> <span> Cancel</span> 
			                      </button> 
			                      <button type="submit" class="btn btn-success m-1" > 
			                        <i class="fa fa-check"></i><span> Save </span> 
			                      </button>   
			                	</div>';
			}
		}

		echo $form_html; 
	}

	public function form_edit_page()
	{

		$form_html = "";
		$data = $this->input->post();
		if($data['id'] > 0)
		{
			$all_rec = $this->db->get_where("web_pages",array("Deleted"=>0,"Status"=>1));
			$table_rec = $this->db->get_where("web_pages",array("Id"=>$data['id']));
			if($table_rec->num_rows() > 0)
			{
				$record_data = $table_rec->result_array();
				$record_data = $record_data[0];

				$pages = "";
				foreach ($all_rec->result() as $key => $value) {
					if($value->Id == $record_data['Parent_Page']){ $selected = "selected='selected'"; }else{ $selected = ""; }
				 	$pages .= '<option '.$selected.' value='.$value->Id.'>'.$value->Name.'</option>';
				}

				$sort_order = "";
				for ($i=1; $i < 20; $i++) {

					if($i == $record_data['Sort_Order']){ $selected = "selected='selected'"; }else{ $selected = ""; } 
                  	$sort_order .= '<option '.$selected.' value="'.$i.'">'.$i.'</option>';
                }

				$form_html =   '<input type="hidden" name="Table_Name" id="Table_Name" value="web_pages">
			                    <input type="hidden" name="Edit_Recorde" id="Edit_Recorde" value="'.$record_data['Id'].'">
			                     
			                    
			                    <div class="form-group">
			                      <label for="input-5">Select Parent Category</label>
			                      <select class="form-control select2" id="Parent_Page" name="Parent_Page">
			                          <option>Select Parent Page</option>
			                           '.$pages.'
			                      </select>
			                    </div>

			                    <div class="form-group">
			                      <label for="input-5">Name</label>
			                      <input type="text" class="form-control" value="'.$record_data['Name'].'" id="Name" name="Name" placeholder="Enter Category Name">
			                    </div>
			                    <div class="form-group">
			                      <label for="input-5">Sort Order</label>
			                      <select class="form-control select2" id="Sort_Order" name="Sort_Order" value="'.$record_data['Sort_Order'].'">
			                          <option>Select Sort Order</option>
			                           '.$sort_order.'
			                      </select>
			                    </div>
			                    <div class="form-group">  
			                      <button type="submit" class="btn btn-danger m-1" class="close" data-dismiss="modal" aria-label="Close">
			                        <i class="fa fa-time"></i> <span> Cancel</span> 
			                      </button> 
			                      <button type="submit" class="btn btn-success m-1" > 
			                        <i class="fa fa-check"></i><span> Save Page </span> 
			                      </button>   
			                	</div>';
			}
		}

		echo $form_html; 
	}

	public function form_edit_page_section()
	{

		$form_html = "";
		$data = $this->input->post();
		if($data['id'] > 0)
		{
			$web_pages = $this->db->get_where("web_pages",array("Deleted"=>0,"Status"=>1));
			$table_rec = $this->db->get_where("page_sections",array("Id"=>$data['id']));
			if($table_rec->num_rows() > 0)
			{
				$record_data = $table_rec->result_array();
				$record_data = $record_data[0];

				$pages = "";
				foreach ($web_pages->result() as $key => $value) {
					if($value->Id == $record_data['Page_Id']){ $selected = "selected='selected'"; }else{ $selected = ""; }
				 	$pages .= '<option '.$selected.' value='.$value->Id.'>'.$value->Name.'</option>';
				}

				$sort_order = "";
				for ($i=1; $i < 20; $i++) {

					if($i == $record_data['Sort_Order']){ $selected = "selected='selected'"; }else{ $selected = ""; } 
                  	$sort_order .= '<option '.$selected.' value="'.$i.'">'.$i.'</option>';
                }

				$form_html =   '<input type="hidden" name="Table_Name" id="Table_Name" value="page_sections">
			                    <input type="hidden" name="Edit_Recorde" id="Edit_Recorde" value="'.$record_data['Id'].'">
			                     
			                    
			                    <div class="form-group">
			                      <label for="input-5">Select Page</label>
			                      <select class="form-control select2" id="Page_Id" name="Page_Id">
			                          <option>Select Page</option>
			                           '.$pages.'
			                      </select>
			                    </div>

			                    <div class="form-group">
			                      <label for="input-5">Name</label>
			                      <input type="text" class="form-control" value="'.$record_data['Name'].'" id="Name" name="Name" placeholder="Enter Category Name">
			                    </div>
			                    <div class="form-group">
			                      <label for="input-5">Sort Order</label>
			                      <select class="form-control select2" id="Sort_Order" name="Sort_Order" value="'.$record_data['Sort_Order'].'">
			                          <option>Select Sort Order</option>
			                           '.$sort_order.'
			                      </select>
			                    </div>
			                    <div class="form-group">  
			                      <button type="submit" class="btn btn-danger m-1" class="close" data-dismiss="modal" aria-label="Close">
			                        <i class="fa fa-time"></i> <span> Cancel</span> 
			                      </button> 
			                      <button type="submit" class="btn btn-success m-1" > 
			                        <i class="fa fa-check"></i><span> Save Page </span> 
			                      </button>   
			                	</div>';
			}
		}

		echo $form_html; 
	}

	public function form_edit_page_data()
	{

		$form_html = "";
		$data = $this->input->post();
		if($data['id'] > 0)
		{
			$web_pages = $this->db->get_where("web_pages",array("Deleted"=>0,"Status"=>1));
			$table_rec = $this->db->get_where("pages_data",array("Deleted"=>0,"Id"=>$data['id']));
			if($table_rec->num_rows() > 0)
			{
				$record_data = $table_rec->result_array();
				$record_data = $record_data[0];

				$page_id = 0;

				$pages = "";
				foreach ($web_pages->result() as $key => $value) {
					if($value->Id == $record_data['Page_Id']){ $selected = "selected='selected'"; $page_id = $value->Id; }else{ $selected = ""; }
				 	$pages .= '<option '.$selected.' value='.$value->Id.'>'.$value->Name.'</option>';
				}

				$sections = "";
				if($page_id > 0)
				{ 
					$page_sections = $this->db->get_where("page_sections",array("Deleted"=>0,"Status"=>1,"Page_Id"=>$page_id));
					foreach ($page_sections->result() as $key => $value) {
						if($value->Id == $record_data['Section_Id']){ $selected = "selected='selected'";  }else{ $selected = ""; }
					 	$sections .= '<option '.$selected.' value='.$value->Id.'>'.$value->Name.'</option>';
					}
				}

				$sort_order = "";
				for ($i=1; $i < 20; $i++) {

					if($i == $record_data['Sort_Order']){ $selected = "selected='selected'"; }else{ $selected = ""; } 
                  	$sort_order .= '<option '.$selected.' value="'.$i.'">'.$i.'</option>';
                }

				$form_html =   '<input type="hidden" name="Table_Name" id="Table_Name" value="pages_data">
			                    <input type="hidden" name="Edit_Recorde" id="Edit_Recorde" value="'.$record_data['Id'].'">
			                     
			                    
			                    <div class="form-row">
			                      <div class="form-group col-md-6">
			                        <label for="input-5">Select Page</label>
			                        <select class="form-control select2" id="Page_Id" name="Page_Id" onchange="get_page_sections(this,\'Section_Id\')">
			                            <option>Select Page</option>
			                             '.$pages.'
			                        </select>
			                      </div>
			                      <div class="form-group col-md-6">
			                        <label for="input-5">Select Page Section</label>
			                        <select class="form-control select2" id="Section_Id" name="Section_Id" >
			                            <option>Select Page Section</option> 
			                            '.$sections.'
			                        </select>
			                      </div>
			                    </div>
			                    <div class="form-row"> 
			                      <div class="form-group col-md-6">
			                        <label for="input-5">Data Name</label>
			                        <input type="text" class="form-control" value="'.$record_data['Name'].'" id="Name" name="Name" placeholder="Enter Data Name" >
			                      </div>
			                      <div class="form-group col-md-6">
			                        <label for="input-5">Sort Order</label>
			                        <select class="form-control select2" id="Sort_Order" name="Sort_Order">
			                            <option>Select Sort Order</option>
			                             '.$sort_order.'
			                        </select>
			                      </div>
			                    </div>
			                    <div class="form-group">
			                      <label for="input-5">Heading 1</label>
			                      <input type="text" class="form-control" value="'.$record_data['Heading_1'].'"  id="Heading_1" name="Heading_1" placeholder="Enter  Heading 1">
			                    </div>
			                    <div class="form-group">
			                      <label for="input-5">Heading 2</label>
			                      <input type="text" class="form-control" value="'.$record_data['Heading_2'].'"  id="Heading_2" name="Heading_2" placeholder="Enter  Heading 2">
			                    </div>
			                    <div class="form-group">
			                      <label for="input-5">Description 1</label>
			                      <textarea id="Description_1" name="Description_1">'.$record_data['Description_1'].'</textarea>
			                      <script>CKEDITOR.replace(\'Description_1\', { height: 100 });</script>
			                    </div>
			                    <div class="form-group">
			                      <label for="input-5">Description 2</label>
			                      <textarea id="Description_2" name="Description_2">'.$record_data['Description_2'].'</textarea>
			                      <script>CKEDITOR.replace(\'Description_2\', { height: 100 });</script>
			                    </div>
			                    <div class="form-group">
			                      <label for="input-5">Images 1</label>
			                      <input type="file" multiple="multiple" class="form-control" id="Images_1" name="Images_1[]">
			                    </div>
			                    <div class="form-group">
			                      <label for="input-5">Images 2</label>
			                      <input type="file" multiple="multiple"  class="form-control" id="Images_2" name="Images_2[]" >
			                    </div>
			                    <div class="form-group">  
			                      <button type="submit" class="btn btn-danger m-1" class="close" data-dismiss="modal" aria-label="Close">
			                        <i class="fa fa-time"></i> <span> Cancel</span> 
			                      </button> 
			                      <button type="submit" class="btn btn-success m-1" > 
			                        <i class="fa fa-check"></i><span> Save Page </span> 
			                      </button>   
			                	</div>';
			}
		}

		echo $form_html; 
	}

	public function form_edit_metatag()
	{ 
		$form_html = "";
		$data = $this->input->post();
		if($data['id'] > 0)
		{ 
			$table_rec = $this->db->get_where("meta_tags",array("Id"=>$data['id']));
			if($table_rec->num_rows() > 0)
			{
				$record_data = $table_rec->result_array();
				$record_data = $record_data[0]; 


				$form_html =   '<input type="hidden" name="Table_Name" id="Table_Name" value="meta_tags">
			                    <input type="hidden" name="Edit_Recorde" id="Edit_Recorde" value="'.$record_data['Id'].'">
			                     
			                     

			                    <div class="form-group">
			                      <label for="input-5">Title</label>
			                      <input type="text" class="form-control" value="'.$record_data['Title'].'" id="Title" name="Title" placeholder="Enter Title">
			                    </div>
			                    <div class="form-group">
			                      <label for="input-5">URL</label>
			                      <input type="text" class="form-control" value="'.$record_data['URL'].'" id="URL" name="URL" placeholder="Enter URL">
			                    </div>
			                    <div class="form-group">
			                      <label for="input-5">Meta Title</label>
			                      <input type="text" class="form-control" value="'.$record_data['Meta_Title'].'" id="Meta_Title" name="Meta_Title" placeholder="Enter Meta Title">
			                    </div>
			                    <div class="form-group">
			                      <label for="input-5">Meta Keywords</label>
			                      <input type="text" class="form-control" value="'.$record_data['Meta_Keywords'].'" id="Meta_Keywords" name="Meta_Keywords" placeholder="Enter Meta Keywords">
			                    </div>
			                    <div class="form-group">
			                      <label for="input-5">Meta Description</label>
			                      <textarea class="form-control" id="Meta_Description" name="Meta_Description" rows="3">'.$record_data['Meta_Keywords'].'</textarea>
			                    </div>
			                    <div class="form-group">  
			                      <button type="submit" class="btn btn-danger m-1" class="close" data-dismiss="modal" aria-label="Close">
			                        <i class="fa fa-time"></i> <span> Cancel</span> 
			                      </button> 
			                      <button type="submit" class="btn btn-success m-1" > 
			                        <i class="fa fa-check"></i><span> Save</span> 
			                      </button>   
			                	</div>';
			}
		}

		echo $form_html; 
	} 
 

	public function view_user()
	{
		$user_info = '';
		$data = $this->input->post();
		if($data['id'] > 0)
		{
			$user_rec = $this->Admin_modal->get_fcps_bds_applicant($data['id']);
			if($user_rec->num_rows() > 0)
			{
				$user_data = $user_rec->result_array();
				$user_data = $user_data[0];

				$img_src = "";
				$user_img = "assets/backend/images/default-user.png";
				if(!is_null($user_data['two_photographs_attested']) && $user_data['two_photographs_attested'] != "")
				{
				 	$user_img = ASSETS."application-documents/".$user_data['two_photographs_attested'];
				 	$img_src = "assets/application-documents/".$user_data['two_photographs_attested'];
				}
				 
				if(!file_exists($img_src))
                {
                   $user_img = ADMIN_ASSETS."/images/default-user.png";
                }
                
                $teaching_experience_options = [
                    "0" => "No Experience",
                    "1" => "1 Year",
                    "2" => "2 Years",
                    "3" => "3 Years",
                    "4" => "3+ Years",
                ];
              
				$graduate_from_options = [
					"iod-cmh-lmc" => "IOD CMH LMC",
					"nums" => "NUMS Graduate",
					"other-college" => "Other College",
				];

			// 	<th>Passing Code</th>
			// 	<td>'.$user_data['random_string'].'</td>
			
			// 		<tr>	
			// 		<th>Passing Code</th>
			// 	<td>'.$user_data['random_string'].'</td>
			// 	<th>Is Pass</th>
			// 	<td>'.$user_data['is_pass'].'</td>
			
			// </tr>
			
			// <th >Eligibility Total Marks</th>
			// <td>'.$user_data['eligibility_total_marks'].'/40</td>

				$user_info = '<div class="modal-dialog modal-lg">
							    <div class="modal-content animated rollIn"> 
							      <div class="modal-body">
							        <div class="card text-white bg-dark" style="margin-bottom:0px;">
							            <div class="card-body">
							               <table class="table table-bordered">
							                   <tr>
							                       <td colspan="4"><img src="'.$user_img.'" style="width:100px;"></td>
							                   </tr>
							                   <tr>
							                       <th>Name</th>
							                       <td>'.$user_data['name'].'</td>
												   <th>Email</th>
							                       <td>'.$user_data['email'].'</td>
							                   </tr>											   
							                   <tr>
							                       <th>CNIC</th>
							                       <td>'.$user_data['cnic'].'</td>
												   <th>Phone</th>
							                       <td>'.$user_data['phone_no'].'</td>
							                   </tr>
							                   <tr>
												   <th>Program</th>
							                       <td>'.$user_data['program'].'</td>
							                   </tr>';
                                               if (strtolower($user_data['program']) == 'mbbs') {
                                                    $user_info .= '<tr>
                                                                <th>Fifth Prof Passed in First Attempt</th>
                                                                <td>' . (!empty($user_data['fifth_prof_attempt']) && $user_data['fifth_prof_attempt'] == 'on' ? 'YES' : 'NO') . '</td>
                                                                <th>Fifth Prof Attempt Certificate</th>
                                                                <td><a href="'.ASSETS.'application-documents/'.$user_data['fifth_prof_attempt_cert'].'" target="_blank">download</a></td>
                                                            </tr>';
                                                }
											   $user_info .= '<tr>
												   <th>Fourth Prof Passed in First Attempt</th>
												   <td>' . (!empty($user_data['fourth_prof_attempt']) && $user_data['fourth_prof_attempt'] == 'on' ? 'YES' : 'NO') . '</td>
												   <th>Fourth Prof Attempt Certificate</th>
												   <td><a href="'.ASSETS.'application-documents/'.$user_data['fourth_prof_attempt_cert'].'" target="_blank">download</a>'.'</td>
											   </tr>
											   <tr>
											   <th>Third Prof Passed in First Attempt</th>
											 
											   <td>' . (!empty($user_data['third_prof_attempt']) && $user_data['third_prof_attempt'] == 'on' ? 'YES' : 'NO') . '</td>
											   <th>Third Prof Attempt Certificate</th>
											   <td><a href="'.ASSETS.'application-documents/'.$user_data['third_prof_attempt_cert'].'" target="_blank">download</a>'.'</td>
											   </tr>
												<tr>
												<th>Second Prof Passed in First Attempt</th>
											
												<td>' . (!empty($user_data['second_prof_attempt']) && $user_data['second_prof_attempt'] == 'on' ? 'YES' : 'NO') . '</td>
												<th>Second Prof Attempt Certificate</th>
												<td><a href="'.ASSETS.'application-documents/'.$user_data['second_prof_attempt_cert'].'" target="_blank">download</a>'.'</td>
												</tr>
												<tr>
												<th>First Prof Passed in First Attempt</th>
										
												<td>' . (!empty($user_data['first_prof_attempt']) && $user_data['first_prof_attempt'] == 'on' ? 'YES' : 'NO') . '</td>
												<th>First Prof Attempt Certificate</th>
												<td><a href="'.ASSETS.'application-documents/'.$user_data['first_prof_attempt_cert'].'" target="_blank">download</a>'.'</td>
												</tr>';
                                               if (strtolower($user_data['program']) == 'mbbs') {
                                                    $user_info .= '<tr>
												   <th>Percentage of Fifth Prof Exam</th>
												   <td>'.$user_data['fifth_percentage'].'</td>
												   <th>Percentage of Third Prof Exam</th>
												   <td>'.$user_data['third_prof_percentage'].'</td>
											   </tr>';
                                                }
											   $user_info .= '
                                               <tr>
												   <th>Percentage of Fourth Prof Exam</th>
												   <td>'.$user_data['fourth_percentage'].'</td>
												   <th>Percentage of Third Prof Exam</th>
												   <td>'.$user_data['third_prof_percentage'].'</td>
											   </tr>
                                               <tr>
												   <th>Percentage of Second Prof Exam</th>
												   <td>'.$user_data['second_prof_percentage'].'</td>
												   <th>Percentage of First Prof Exam</th>
												   <td>'.$user_data['first_prof_percentage'].'</td>
											   </tr>';
                                               if (strtolower($user_data['program']) == 'mbbs') {
                                                    $user_info .= '<tr>
                                                <th>Fifth Prof Obt Mark</th>
											   <td>'.$user_data['fifth_obt_mark'].'</td>
											   <th>Fifth Prof Total Mark</th>
											   <td>'.$user_data['fifth_total_mark'].'</td>
										   		</tr>';
                                               }
											    $user_info .= '<tr>
                                                <th>Fourth Prof Obt Mark</th>
											   <td>'.$user_data['fourth_obt_mark'].'</td>
											   <th>Fourth Prof Total Mark</th>
											   <td>'.$user_data['fourth_total_mark'].'</td>
										   		</tr>
												<tr>
												   <th>Third Prof Obt Mark</th>
												   <td>'.$user_data['third_prof_obt_mark'].'</td>
												   <th>Third Prof Total Mark</th>
												   <td>'.$user_data['third_prof_total_mark'].'</td>
											   </tr>
											   <tr>
											   <th>Second Prof Obt Mark</th>
											   <td>'.$user_data['second_prof_obt_mark'].'</td>
											   <th>Second Prof Total Mark</th>
											   <td>'.$user_data['second_prof_total_mark'].'</td>
										   		</tr>
											   <tr>
												   <th>First Prof Obt Mark</th>
												   <td>'.$user_data['first_prof_obt_mark'].'</td>
												   <th>First Prof Total Mark</th>
												   <td>'.$user_data['first_prof_total_mark'].'</td>
											   </tr>
											   <tr>
											   <th>Subjects More than 80% (Count: ' . $user_data['more_than_eighty'] . ')</th><td colspan="3">' .
												(empty($user_data['more_than_eighty_first_name']) ? '' : $user_data['more_than_eighty_first_name'] . ' (' . $user_data['more_than_eighty_first_percentage'] . ')') .
												(empty($user_data['more_than_eighty_first_name']) || empty($user_data['more_than_eighty_second_name']) ? '' : ', <br>') .
												(empty($user_data['more_than_eighty_second_name']) ? '' : $user_data['more_than_eighty_second_name'] . ' (' . $user_data['more_than_eighty_second_percentage'] . ')') .
												((empty($user_data['more_than_eighty_first_name']) && empty($user_data['more_than_eighty_second_name'])) || empty($user_data['more_than_eighty_third_name']) ? '' : ', <br>') .
												(empty($user_data['more_than_eighty_third_name']) ? '' : $user_data['more_than_eighty_third_name'] . ' (' . $user_data['more_than_eighty_third_percentage'] . ')') .
												'</td>
												</tr>
												<tr>
                                                                  <th>Publication in a PM&DC Recognized Journal (Count: ' . $user_data['no_of_paper'] . ')</th>
                                                                  <td colspan="3" style="">' .
                                                                  (empty($user_data['no_of_paper_link_one']) ? '' : ' Hard Copy-1: <a href="'.ASSETS.'application-documents/'.$user_data['no_of_paper_file_one'].'" target="_blank">download</a> <br> URL-1: <a href="'.$user_data['no_of_paper_link_one'].'" target="_blank">Open URL</a>') .
                                                                  (empty($user_data['no_of_paper_link_two']) ? '' : '<br> Hard Copy-2: <a href="'.ASSETS.'application-documents/'.$user_data['no_of_paper_file_two'].'" target="_blank">download</a> <br> URL-2: <a href="'.$user_data['no_of_paper_link_two'].'" target="_blank">Open URL</a>') .
                                                                  '</td>
                                                              </tr>
                                                              <tr>
                                                                  <th>Presentation in any National / International Conference (Count: ' . $user_data['no_of_non_impact_paper'] . ')</th>
                                                                  <td colspan="3">' .
                                                                  (empty($user_data['no_of_non_impact_paper_link_one']) ? '' : ' Hard Copy-1: <a href="'.ASSETS.'application-documents/'.$user_data['no_of_non_impact_paper_file_one'].'" target="_blank">download</a> <br> URL-1: <a href="'.$user_data['no_of_non_impact_paper_link_one'].'" target="_blank">Open URL</a>') .
                                                                  (empty($user_data['no_of_non_impact_paper_link_two']) ? '' : '<br> Hard Copy-2: <a href="'.ASSETS.'application-documents/'.$user_data['no_of_non_impact_paper_file_two'].'" target="_blank">download</a> <br> URL-2: <a href="'.$user_data['no_of_non_impact_paper_link_two'].'" target="_blank">Open URL</a>') .
                                                                  '</td>
                                                              </tr>

											    <tr>
                                                    <th>Teaching experience in Applied Specialty, After House Job</th>
                                                    <td>' . ($teaching_experience_options[$user_data['experience_in_teaching']] ?? 'N/A') . '</td>
                                                    <th>Graduated From</th>
                                                    <td>' . ($graduate_from_options[$user_data['graduate_from']] ?? 'N/A') . '</td>
                                                </tr>
											  
											  
											   <tr>		
											   		<th>CV</th>
												   	<td><a href="'.ASSETS.'application-documents/'.$user_data['cv'].'" target="_blank">download</a></td>									   
													<th>CNIC File (Front & Back)</th><td>' . implode('', array_map(function ($file) { return '<a href="'.ASSETS.'application-documents/'.$file.'" target="_blank">download</a><br>'; }, explode(',', $user_data['cnic_file']))) . '</td>

											   </tr>
											   <tr>
												   <th>All Detailed Marks Certificates of BDS</th>
                                                   <td>' . implode('<br>', array_map(function ($file) { return '<a href="'.ASSETS.'application-documents/'.$file.'" target="_blank">download</a>'; }, explode(',', $user_data['bds_dmc_input']))) . '</td>
												   <th>House Job Certificate</th>
												   <td><a href="'.ASSETS.'application-documents/'.$user_data['house_job_certificate'].'" target="_blank">download</a></td>
											   </tr>
											   <tr>
												   <th>BDS Degree</th>
												   <td><a href="'.ASSETS.'application-documents/'.$user_data['bds_degree'].'" target="_blank">download</a></td>
												   <th>PMDC/PMC Certificate</th>
												   <td><a href="'.ASSETS.'application-documents/'.$user_data['pmc_permanent_registration_certificate'].'" target="_blank">download</a></td>
											   </tr>
											   <tr>
												   <th>FCPS Part-I Results</th>
												   <td><a href="'.ASSETS.'application-documents/'.$user_data['fcps_part_i_result'].'" target="_blank">download</a></td>
												   <th>Expirience Certificate</th>
												   <td><a href="'.ASSETS.'application-documents/'.$user_data['experience_certificate'].'" target="_blank">download</a></td>
											   </tr>
											   <tr>
												   <th>Proof of Admission Fee Payment</th>
												   <td><a href="'.ASSETS.'application-documents/'.$user_data['addmission_fee_payment'].'" target="_blank">download</a></td>
												   <th>Attested Photograps</th>
												   <td><a href="'.ASSETS.'application-documents/'.$user_data['two_photographs_attested'].'" target="_blank">download</a></td>
												   
											   </tr>
											   <tr>
												   
											   </tr>
                                               <tr>
                                                	<th >Date Created</th>
							                       <td>'.$user_data['date_added'].'</td>
											   		
											   </tr>
											   <tr>
                                               
											   		<th>Purpose</th>
												   <td colspan="3">'.$user_data['purpose'].'</td>
											   </tr>
							                   <tr>
							                   		<td>
							                       		<button type="button" class="btn btn-danger m-1" class="close" data-dismiss="modal" aria-label="Close">
										                	<i class="fa fa-times"></i> <span> Cancel</span> 
										                </button>
										            </td>
							                   </tr>
							               </table>
							            </div>
							          </div>
							           
							      </div> 
							    </div>
							  </div>';
			}
		}

		if ($user_info !== '' && !empty($user_data['id'])) {
			$documents = $this->db->get_where('application_uploaded_documents', array('application_id' => (int) $user_data['id']))->result_array();
			$document_rows = '';
			foreach ($documents as $document) {
				$document_rows .= '<tr><th>' . html_escape($document['document_label']) . '</th><td colspan="3"><a target="_blank" rel="noopener" href="' . base_url('assets/application-documents/' . rawurlencode($document['file_name'])) . '">Download</a></td></tr>';
			}
			if ($document_rows !== '') $user_info = str_replace('<th >Date Created</th>', '</tr>' . $document_rows . '<tr><th >Date Created</th>', $user_info);
		}
		echo $user_info;
	}
  	public function view_mbbs_user()
	{
		$user_info = '';
		$data = $this->input->post();
		if($data['id'] > 0)
		{
			$user_rec = $this->Admin_modal->get_fcps_mbbs_applicant($data['id']);
			if($user_rec->num_rows() > 0)
			{
				$user_data = $user_rec->result_array();
				$user_data = $user_data[0];
				$addl = '';
				if($user_data['addl'] == 'ShaheedWounded'){
					$addl = 'Ward of Shaheed/War Wounded';
				}elseif ($user_data['addl'] == 'BestGraduate') {
					$addl ='Best Graduate of College';
				}elseif ($user_data['addl'] == 'armdF') {
					$addl ='Ward of Armed Forces Pers';
				}
              
				$img_src = "";
				$user_img = "assets/backend/images/default-user.png";
				/*if(!is_null($user_data['two_photographs_attested']) && $user_data['two_photographs_attested'] != "")
				{
				 	$user_img = ASSETS."application-documents/".$user_data['two_photographs_attested'];
				 	$img_src = "assets/application-documents/".$user_data['two_photographs_attested'];
				}*/
				 
				if(!file_exists($img_src))
                {
                   $user_img = ADMIN_ASSETS."/images/default-user.png";
                }
                


				$user_info = '<div class="modal-dialog modal-lg">
							    <div class="modal-content animated rollIn"> 
							      <div class="modal-body">
							        <div class="card text-white bg-dark" style="margin-bottom:0px;">
							            <div class="card-body">
							               <table class="table table-bordered">
							                   <tr>
							                       <td colspan="2"><img src="'.$user_img.'" style="width:100px;"></td>
							                   </tr>
							                   <tr>
							                       <th>Name</th>
							                       <td>'.$user_data['name'].'</td>
                                               </tr>											   
							                   <tr>
												   <th>Email</th>
							                       <td>'.$user_data['email'].'</td>
							                   </tr>											   
							                   <tr>
							                       <th>CNIC</th>
							                       <td>'.$user_data['cnic'].'</td>
                                               </tr>											   
							                   <tr>
												   <th>Phone</th>
							                       <td>'.$user_data['phone_no'].'</td>
							                   </tr>
							                   <tr>
							                       <th>Passing Code</th>
							                       <td>'.$user_data['passing_code'].'</td>
                                                </tr>											   
							                   <tr>
												   <th>Program</th>
							                       <td>'.$user_data['program'].'</td>
							                   </tr>
											   <tr>
												   <th>Passing Percentage</th>
												   <td>'.$user_data['passing_percentage'].'</td>
                                               </tr>											   
							                   <tr>
												   <th>Degree Completed in Years</th>
												   <td>'.$user_data['passing_prof_attempt'].'</td>
											   </tr>
											   <tr>
												   <th>Graduate of Medical College</th>
												   <td>'.$user_data['medCollege'].'</td>
                                               </tr>											   
							                   <tr>
												   <th>House Job</th>
												   <td>'.$user_data['houseJ'].'</td>
											   </tr>
											   <tr>
												   <th>Experience</th>
												   <td>'.$user_data['exper'].'</td>
                                               </tr>											   
							                   <tr>
												   <th>Intl Journal Publications</th>
												   <td>'.$user_data['intl_publications'].'</td>
											   </tr>
											   <tr>
												   <th>PMDC Journal Publications</th>
												   <td>'.$user_data['pmdc_publications'].'</td>
                                               </tr>											   
							                   <tr>
												   <th>FCPS Passing Year</th>
												   <td>'.$user_data['fcps_passing_year'].'</td>
											   </tr>
											   <tr>
												   <th>Addl</th>
												   <td>'.$addl.'</td>
                                               </tr>											   
							                   <tr>
												   <th>CV</th>
												   <td><a href="'.ASSETS.'application-documents/'.$user_data['cv'].'" target="_blank">download</a></td>
											   </tr>
											   <tr>												   
													<th>Total Marks</th>
													<td>'.$user_data['total_marks'].'</td>
                                               </tr>											   
							                   <tr>
							                       <th>Date Created</th>
							                       <td>'.$user_data['date_added'].'</td>
							                   </tr>
							                   <tr>
							                   		<td colspan="2">
							                       		<button type="button" class="btn btn-danger m-1" class="close" data-dismiss="modal" aria-label="Close">
										                	<i class="fa fa-times"></i> <span> Cancel</span> 
										                </button>
										            </td>
							                   </tr>
							               </table>
							            </div>
							          </div>
							           
							      </div> 
							    </div>
							  </div>';
			}
		}

		echo $user_info;
	}

	 
	public function view_form_category()
	{
		$rec_info = '';
		$data = $this->input->post();
		if($data['id'] > 0)
		{
			$rec = $this->Admin_modal->get_form_category_record($data['id']);
			if($rec->num_rows() > 0)
			{
				$rec_data = $rec->result_array();
				$rec_data = $rec_data[0]; 
				 
                $status = "Blocked";
                if($rec_data['Status'] == 1)
                {
                	$status = "Active";
                }

                $img_src = "";
				$img = "";
				if(!is_null($rec_data['Image']) && $rec_data['Image'] != "")
				{
				 	$img = ADMIN_ASSETS."adminassets/form_categories"."/".$rec_data['Id']."/".$rec_data['Image'];
				 	$img_src = "assets/backend/adminassets/form_categories".$rec_data['Id']."/"."/".$rec_data['Image'];
				}

				if(!file_exists($img_src))
				{
					$img = ADMIN_ASSETS."/images/category.jfif";
				}


				$rec_info = '<div class="modal-dialog modal-lg">
							    <div class="modal-content animated rollIn"> 
							      <div class="modal-body">
							        <div class="card text-white bg-dark" style="margin-bottom:0px;">
							            <div class="card-body">
							               <table class="table table-bordered"> 
							                   <tr>
							                       <th>Image</th>
							                       <td><img src="'.$img.'" style="max-width:250px"></td>
							                   </tr>
							                   <tr>
							                       <th>Name</th>
							                       <td>'.$rec_data['Name'].'</td>
							                   </tr>
							                   <tr>
							                       <th>Form Name</th>
							                       <td>'.$rec_data['Form_Title'].'</td>
							                   </tr>
							                   <tr>
							                       <th>Description</th>
							                       <td>'.$rec_data['Description'].'</td>
							                   </tr>
							                   <tr>
							                       <th>Parent Category</th>
							                       <td>'.$rec_data['Parent_Category_Name'].'</td>
							                   </tr> 
							                   <tr>
							                       <th>Status</th>
							                       <td>'.$status.'</td>
							                   </tr>
							                   <tr>
							                       <th>Date Created</th>
							                       <td>'.$rec_data['Date_Added'].'</td>
							                   </tr>
							                   <tr>
							                       <th>Date Modification</th>
							                       <td>'.$rec_data['Date_Modification'].'</td>
							                   </tr>
							                   <tr>
							                       <th>Last Modified By</th>
							                       <td>'.$rec_data['Modifier_First_Name'].' '.$rec_data['Modifier_Last_Name'].'</td>
							                   </tr>
							                   <tr>
							                       <th>Meta Title</th>
							                       <td>'.$rec_data['Meta_Title'].'</td>
							                   </tr>
							                   <tr>
							                       <th>Meta Keywords</th>
							                       <td>'.$rec_data['Meta_Keywords'].'</td>
							                   </tr>
							                   <tr>
							                       <th>Meta Description</th>
							                       <td>'.$rec_data['Meta_Description'].' </td>
							                   </tr>
							                   <tr>
							                   		<td colspan="2">
							                       		<button type="button" class="btn btn-danger m-1" class="close" data-dismiss="modal" aria-label="Close">
										                	<i class="fa fa-times"></i> <span> Cancel</span> 
										                </button>
										            </td>
							                   </tr>
							               </table>
							            </div>
							          </div>
							           
							      </div> 
							    </div>
							  </div>';
			}
		}

		echo $rec_info;
	}

	public function view_department()
	{
		$rec_info = '';
		$data = $this->input->post();
		if($data['id'] > 0)
		{
			$rec = $this->Admin_modal->get_department_record($data['id']);
			if($rec->num_rows() > 0)
			{
				$rec_data = $rec->result_array();
				$rec_data = $rec_data[0]; 
				 
                $status = "Blocked";
                if($rec_data['Status'] == 1)
                {
                	$status = "Active";
                }

                $img_src = "";
				$img = "";
				if(!is_null($rec_data['Image']) && $rec_data['Image'] != "")
				{
				 	$img = ADMIN_ASSETS."adminassets/departments"."/".$rec_data['Id']."/".$rec_data['Image'];
				 	$img_src = "assets/backend/adminassets/departments/".$rec_data['Id']."/"."/".$rec_data['Image'];
				}

				if(!file_exists($img_src))
				{
					$img = ADMIN_ASSETS."/images/category.jfif";
				}


				$rec_info = '<div class="modal-dialog modal-lg">
							    <div class="modal-content animated rollIn"> 
							      <div class="modal-body">
							        <div class="card text-white bg-dark" style="margin-bottom:0px;">
							            <div class="card-body">
							               <table class="table table-bordered"> 
							                   <tr>
							                       <th>Image</th>
							                       <td><img src="'.$img.'" style="max-width:250px"></td>
							                   </tr>
							                   <tr>
							                       <th>Name</th>
							                       <td>'.$rec_data['Name'].'</td>
							                   </tr>
							                   <tr>
							                       <th>Description</th>
							                       <td>'.$rec_data['Description'].'</td>
							                   </tr>
							                   <tr>
							                       <th>Sort Order</th>
							                       <td>'.$rec_data['Sort_Order'].'</td>
							                   </tr> 
							                   <tr>
							                       <th>Status</th>
							                       <td>'.$status.'</td>
							                   </tr>
							                   <tr>
							                       <th>Date Created</th>
							                       <td>'.$rec_data['Date_Added'].'</td>
							                   </tr>
							                   <tr>
							                       <th>Date Modification</th>
							                       <td>'.$rec_data['Date_Modification'].'</td>
							                   </tr>
							                   <tr>
							                       <th>Last Modified By</th>
							                       <td>'.$rec_data['Modifier_First_Name'].' '.$rec_data['Modifier_Last_Name'].'</td>
							                   </tr>
							                   <tr>
							                       <th>Meta Title</th>
							                       <td>'.$rec_data['Meta_Title'].'</td>
							                   </tr>
							                   <tr>
							                       <th>Meta Keywords</th>
							                       <td>'.$rec_data['Meta_Keywords'].'</td>
							                   </tr>
							                   <tr>
							                       <th>Meta Description</th>
							                       <td>'.$rec_data['Meta_Description'].' </td>
							                   </tr>
							                   <tr>
							                   		<td colspan="2">
							                       		<button type="button" class="btn btn-danger m-1" class="close" data-dismiss="modal" aria-label="Close">
										                	<i class="fa fa-times"></i> <span> Cancel</span> 
										                </button>
										            </td>
							                   </tr>
							               </table>
							            </div>
							          </div>
							           
							      </div> 
							    </div>
							  </div>';
			}
		}

		echo $rec_info;
	}

	public function view_state()
	{
		$rec_info = '';
		$data = $this->input->post();
		if($data['id'] > 0)
		{
			$rec = $this->Admin_modal->get_state_record($data['id']);
			if($rec->num_rows() > 0)
			{
				$rec_data = $rec->result_array();
				$rec_data = $rec_data[0]; 
				 
                $status = "Blocked";
                if($rec_data['Status'] == 1)
                {
                	$status = "Active";
                }

                $img_src = "";
				$img = "";
				if(!is_null($rec_data['Image']) && $rec_data['Image'] != "")
				{
				 	$img = ADMIN_ASSETS."adminassets/states"."/".$rec_data['Id']."/".$rec_data['Image'];
				 	$img_src = "assets/backend/adminassets/states/".$rec_data['Id']."/"."/".$rec_data['Image'];
				}

				if(!file_exists($img_src))
				{
					$img = ADMIN_ASSETS."/images/category.jfif";
				}


				$rec_info = '<div class="modal-dialog modal-lg">
							    <div class="modal-content animated rollIn"> 
							      <div class="modal-body">
							        <div class="card text-white bg-dark" style="margin-bottom:0px;">
							            <div class="card-body">
							               <table class="table table-bordered"> 
							                   <tr>
							                       <th>Image</th>
							                       <td><img src="'.$img.'" style="max-width:250px"></td>
							                   </tr>
							                   <tr>
							                       <th>Name</th>
							                       <td>'.$rec_data['Name'].'</td>
							                   </tr>
							                   <tr>
							                       <th>Country</th>
							                       <td>'.$rec_data['Country'].'</td>
							                   </tr>
							                   <tr>
							                       <th>Description</th>
							                       <td>'.$rec_data['Description'].'</td>
							                   </tr>
							                   <tr>
							                       <th>Sort Order</th>
							                       <td>'.$rec_data['Sort_Order'].'</td>
							                   </tr> 
							                   <tr>
							                       <th>Status</th>
							                       <td>'.$status.'</td>
							                   </tr>
							                   <tr>
							                       <th>Date Created</th>
							                       <td>'.$rec_data['Date_Added'].'</td>
							                   </tr>
							                   <tr>
							                       <th>Date Modification</th>
							                       <td>'.$rec_data['Date_Modification'].'</td>
							                   </tr>
							                   <tr>
							                       <th>Last Modified By</th>
							                       <td>'.$rec_data['Modifier_First_Name'].' '.$rec_data['Modifier_Last_Name'].'</td>
							                   </tr>
							                   <tr>
							                       <th>Meta Title</th>
							                       <td>'.$rec_data['Meta_Title'].'</td>
							                   </tr>
							                   <tr>
							                       <th>Meta Keywords</th>
							                       <td>'.$rec_data['Meta_Keywords'].'</td>
							                   </tr>
							                   <tr>
							                       <th>Meta Description</th>
							                       <td>'.$rec_data['Meta_Description'].' </td>
							                   </tr>
							                   <tr>
							                   		<td colspan="2">
							                       		<button type="button" class="btn btn-danger m-1" class="close" data-dismiss="modal" aria-label="Close">
										                	<i class="fa fa-times"></i> <span> Cancel</span> 
										                </button>
										            </td>
							                   </tr>
							               </table>
							            </div>
							          </div>
							           
							      </div> 
							    </div>
							  </div>';
			}
		}

		echo $rec_info;
	}

	public function view_city()
	{
		$rec_info = '';
		$data = $this->input->post();
		if($data['id'] > 0)
		{
			$rec = $this->Admin_modal->get_city_record($data['id']);
			if($rec->num_rows() > 0)
			{
				$rec_data = $rec->result_array();
				$rec_data = $rec_data[0]; 
				 
                $status = "Blocked";
                if($rec_data['Status'] == 1)
                {
                	$status = "Active";
                }

                $img_src = "";
				$img = "";
				if(!is_null($rec_data['Image']) && $rec_data['Image'] != "")
				{
				 	$img = ADMIN_ASSETS."adminassets/cities"."/".$rec_data['Id']."/".$rec_data['Image'];
				 	$img_src = "assets/backend/adminassets/cities/".$rec_data['Id']."/"."/".$rec_data['Image'];
				}

				if(!file_exists($img_src))
				{
					$img = ADMIN_ASSETS."/images/category.jfif";
				}


				$rec_info = '<div class="modal-dialog modal-lg">
							    <div class="modal-content animated rollIn"> 
							      <div class="modal-body">
							        <div class="card text-white bg-dark" style="margin-bottom:0px;">
							            <div class="card-body">
							               <table class="table table-bordered"> 
							                   <tr>
							                       <th>Image</th>
							                       <td><img src="'.$img.'" style="max-width:250px"></td>
							                   </tr>
							                   <tr>
							                       <th>Name</th>
							                       <td>'.$rec_data['Name'].'</td>
							                   </tr>
							                   <tr>
							                       <th>Country</th>
							                       <td>'.$rec_data['Country'].'</td>
							                   </tr>
							                   <tr>
							                       <th>State</th>
							                       <td>'.$rec_data['State'].'</td>
							                   </tr>
							                   <tr>
							                       <th>Description</th>
							                       <td>'.$rec_data['Description'].'</td>
							                   </tr>
							                   <tr>
							                       <th>Sort Order</th>
							                       <td>'.$rec_data['Sort_Order'].'</td>
							                   </tr> 
							                   <tr>
							                       <th>Status</th>
							                       <td>'.$status.'</td>
							                   </tr>
							                   <tr>
							                       <th>Date Created</th>
							                       <td>'.$rec_data['Date_Added'].'</td>
							                   </tr>
							                   <tr>
							                       <th>Date Modification</th>
							                       <td>'.$rec_data['Date_Modification'].'</td>
							                   </tr>
							                   <tr>
							                       <th>Last Modified By</th>
							                       <td>'.$rec_data['Modifier_First_Name'].' '.$rec_data['Modifier_Last_Name'].'</td>
							                   </tr>
							                   <tr>
							                       <th>Meta Title</th>
							                       <td>'.$rec_data['Meta_Title'].'</td>
							                   </tr>
							                   <tr>
							                       <th>Meta Keywords</th>
							                       <td>'.$rec_data['Meta_Keywords'].'</td>
							                   </tr>
							                   <tr>
							                       <th>Meta Description</th>
							                       <td>'.$rec_data['Meta_Description'].' </td>
							                   </tr>
							                   <tr>
							                   		<td colspan="2">
							                       		<button type="button" class="btn btn-danger m-1" class="close" data-dismiss="modal" aria-label="Close">
										                	<i class="fa fa-times"></i> <span> Cancel</span> 
										                </button>
										            </td>
							                   </tr>
							               </table>
							            </div>
							          </div>
							           
							      </div> 
							    </div>
							  </div>';
			}
		}

		echo $rec_info;
	}

	public function view_country()
	{
		$rec_info = '';
		$data = $this->input->post();
		if($data['id'] > 0)
		{
			$rec = $this->Admin_modal->get_country_record($data['id']);
			if($rec->num_rows() > 0)
			{
				$rec_data = $rec->result_array();
				$rec_data = $rec_data[0]; 
				 
                $status = "Blocked";
                if($rec_data['Status'] == 1)
                {
                	$status = "Active";
                }

                $img_src = "";
				$img = "";
				if(!is_null($rec_data['Image']) && $rec_data['Image'] != "")
				{
				 	$img = ADMIN_ASSETS."adminassets/countries"."/".$rec_data['Id']."/".$rec_data['Image'];
				 	$img_src = "assets/backend/adminassets/countries/".$rec_data['Id']."/"."/".$rec_data['Image'];
				}

				if(!file_exists($img_src))
				{
					$img = ADMIN_ASSETS."/images/category.jfif";
				}


				$rec_info = '<div class="modal-dialog modal-lg">
							    <div class="modal-content animated rollIn"> 
							      <div class="modal-body">
							        <div class="card text-white bg-dark" style="margin-bottom:0px;">
							            <div class="card-body">
							               <table class="table table-bordered"> 
							                   <tr>
							                       <th>Image</th>
							                       <td><img src="'.$img.'" style="max-width:250px"></td>
							                   </tr>
							                   <tr>
							                       <th>Name</th>
							                       <td>'.$rec_data['Name'].'</td>
							                   </tr>
							                   <tr>
							                       <th>Description</th>
							                       <td>'.$rec_data['Description'].'</td>
							                   </tr>
							                   <tr>
							                       <th>Sort Order</th>
							                       <td>'.$rec_data['Sort_Order'].'</td>
							                   </tr> 
							                   <tr>
							                       <th>Status</th>
							                       <td>'.$status.'</td>
							                   </tr>
							                   <tr>
							                       <th>Date Created</th>
							                       <td>'.$rec_data['Date_Added'].'</td>
							                   </tr>
							                   <tr>
							                       <th>Date Modification</th>
							                       <td>'.$rec_data['Date_Modification'].'</td>
							                   </tr>
							                   <tr>
							                       <th>Last Modified By</th>
							                       <td>'.$rec_data['Modifier_First_Name'].' '.$rec_data['Modifier_Last_Name'].'</td>
							                   </tr>
							                   <tr>
							                       <th>Meta Title</th>
							                       <td>'.$rec_data['Meta_Title'].'</td>
							                   </tr>
							                   <tr>
							                       <th>Meta Keywords</th>
							                       <td>'.$rec_data['Meta_Keywords'].'</td>
							                   </tr>
							                   <tr>
							                       <th>Meta Description</th>
							                       <td>'.$rec_data['Meta_Description'].' </td>
							                   </tr>
							                   <tr>
							                   		<td colspan="2">
							                       		<button type="button" class="btn btn-danger m-1" class="close" data-dismiss="modal" aria-label="Close">
										                	<i class="fa fa-times"></i> <span> Cancel</span> 
										                </button>
										            </td>
							                   </tr>
							               </table>
							            </div>
							          </div>
							           
							      </div> 
							    </div>
							  </div>';
			}
		}

		echo $rec_info;
	}

	public function view_industry_field()
	{
		$rec_info = '';
		$data = $this->input->post();
		if($data['id'] > 0)
		{
			$rec = $this->Admin_modal->get_industry_field_record($data['id']);
			if($rec->num_rows() > 0)
			{
				$rec_data = $rec->result_array();
				$rec_data = $rec_data[0]; 
				 
                $status = "Blocked";
                if($rec_data['Status'] == 1)
                {
                	$status = "Active";
                } 

				$rec_info = '<div class="modal-dialog modal-lg">
							    <div class="modal-content animated rollIn"> 
							      <div class="modal-body">
							        <div class="card text-white bg-dark" style="margin-bottom:0px;">
							            <div class="card-body">
							               <table class="table table-bordered"> 
							                  
							                   <tr>
							                       <th>Industry</th>
							                       <td>'.$rec_data['Industry_Name'].'</td>
							                   </tr>
							                   <tr>
							                       <th>Name</th>
							                       <td>'.$rec_data['Name'].'</td>
							                   </tr>
							                    <tr>
							                       <th>Sort Order</th>
							                       <td>'.$rec_data['Sort_Order'].'</td>
							                   </tr>
							                   <tr>
							                       <th>Description</th>
							                       <td>'.$rec_data['Description'].'</td>
							                   </tr>
							                   
							                   <tr>
							                       <th>Status</th>
							                       <td>'.$status.'</td>
							                   </tr>
							                   <tr>
							                       <th>Date Created</th>
							                       <td>'.$rec_data['Date_Added'].'</td>
							                   </tr>
							                   <tr>
							                       <th>Date Modification</th>
							                       <td>'.$rec_data['Date_Modification'].'</td>
							                   </tr>
							                   <tr>
							                       <th>Last Modified By</th>
							                       <td>'.$rec_data['Modifier_First_Name'].' '.$rec_data['Modifier_Last_Name'].'</td>
							                   </tr>
							                   <tr>
							                       <th>Meta Title</th>
							                       <td>'.$rec_data['Meta_Title'].'</td>
							                   </tr>
							                   <tr>
							                       <th>Meta Keywords</th>
							                       <td>'.$rec_data['Meta_Keywords'].'</td>
							                   </tr>
							                   <tr>
							                       <th>Meta Description</th>
							                       <td>'.$rec_data['Meta_Description'].' </td>
							                   </tr>
							                   <tr>
							                   		<td colspan="2">
							                       		<button type="button" class="btn btn-danger m-1" class="close" data-dismiss="modal" aria-label="Close">
										                	<i class="fa fa-times"></i> <span> Cancel</span> 
										                </button>
										            </td>
							                   </tr>
							               </table>
							            </div>
							          </div>
							           
							      </div> 
							    </div>
							  </div>';
			}
		}

		echo $rec_info;
	}

	public function view_organization()
	{
		$rec_info = '';
		$data = $this->input->post();
		if($data['id'] > 0)
		{
			$rec = $this->Admin_modal->get_organization_record($data['id']);
			if($rec->num_rows() > 0)
			{
				$rec_data = $rec->result_array();
				$rec_data = $rec_data[0]; 
				 
                $status = "Blocked";
                if($rec_data['Status'] == 1)
                {
                	$status = "Active";
                }

                $img_src = "";
				$img = ""; 

				if(!is_null($rec_data['Image']) && $rec_data['Image'] != "")
				{
				 	$img = ADMIN_ASSETS."adminassets/organizations"."/".$rec_data['Id']."/".$rec_data['Image'];
				 	$img_src = "assets/backend/adminassets/organizations"."/".$rec_data['Id']."/".$rec_data['Image'];
				}

				if(!file_exists($img_src))
				{
					$img = ADMIN_ASSETS."/images/newspaper.png";
				} 

				$rec_info = '<div class="modal-dialog modal-lg">
							    <div class="modal-content animated rollIn"> 
							      <div class="modal-body">
							        <div class="card text-white bg-dark" style="margin-bottom:0px;">
							            <div class="card-body">
							               <table class="table table-bordered"> 
							                   <tr>
							                       <th>Image</th>
							                       <td><img src="'.$img.'" style="max-width:250px"></td>
							                   </tr>
							                   <tr>
							                       <th>Name</th>
							                       <td>'.$rec_data['Name'].'</td>
							                   </tr>
							                   <tr>
							                       <th>Website</th>
							                       <td>'.$rec_data['Website'].'</td>
							                   </tr>
							                   <tr>
							                       <th>Org Type</th>
							                       <td>'.$rec_data['Org_Type'].'</td>
							                   </tr>
							                    <tr>
							                       <th>Industry</th>
							                       <td>'.$rec_data['Industry_Name'].'</td>
							                    </tr>
							                    <tr>
							                       <th>Sort Order</th>
							                       <td>'.$rec_data['Sort_Order'].'</td>
							                   </tr>
							                   <tr>
							                       <th>Description</th>
							                       <td>'.$rec_data['Description'].'</td>
							                   </tr>
							                   
							                   <tr>
							                       <th>Status</th>
							                       <td>'.$status.'</td>
							                   </tr>
							                   <tr>
							                       <th>Date Created</th>
							                       <td>'.$rec_data['Date_Added'].'</td>
							                   </tr>
							                   <tr>
							                       <th>Date Modification</th>
							                       <td>'.$rec_data['Date_Modification'].'</td>
							                   </tr>
							                   <tr>
							                       <th>Last Modified By</th>
							                       <td>'.$rec_data['Modifier_First_Name'].' '.$rec_data['Modifier_Last_Name'].'</td>
							                   </tr>
							                   <tr>
							                       <th>Meta Title</th>
							                       <td>'.$rec_data['Meta_Title'].'</td>
							                   </tr>
							                   <tr>
							                       <th>Meta Keywords</th>
							                       <td>'.$rec_data['Meta_Keywords'].'</td>
							                   </tr>
							                   <tr>
							                       <th>Meta Description</th>
							                       <td>'.$rec_data['Meta_Description'].' </td>
							                   </tr>
							                   <tr>
							                   		<td colspan="2">
							                       		<button type="button" class="btn btn-danger m-1" class="close" data-dismiss="modal" aria-label="Close">
										                	<i class="fa fa-times"></i> <span> Cancel</span> 
										                </button>
										            </td>
							                   </tr>
							               </table>
							            </div>
							          </div>
							           
							      </div> 
							    </div>
							  </div>';
			}
		}

		echo $rec_info;
	}
	public function view_newspaper()
	{
		$rec_info = '';
		$data = $this->input->post();
		if($data['id'] > 0)
		{
			$rec = $this->Admin_modal->get_newspaper_record($data['id']);
			if($rec->num_rows() > 0)
			{
				$rec_data = $rec->result_array();
				$rec_data = $rec_data[0]; 
				 
                $status = "Blocked";
                if($rec_data['Status'] == 1)
                {
                	$status = "Active";
                }

                $img_src = "";
				$img = ""; 

				if(!is_null($rec_data['Image']) && $rec_data['Image'] != "")
				{
				 	$img = ADMIN_ASSETS."adminassets/newspapers"."/".$rec_data['Id']."/".$rec_data['Image'];
				 	$img_src = "assets/backend/adminassets/newspapers"."/".$rec_data['Id']."/".$rec_data['Image'];
				}

				if(!file_exists($img_src))
				{
					$img = ADMIN_ASSETS."/images/newspaper.png";
				}


				$rec_info = '<div class="modal-dialog modal-lg">
							    <div class="modal-content animated rollIn"> 
							      <div class="modal-body">
							        <div class="card text-white bg-dark" style="margin-bottom:0px;">
							            <div class="card-body">
							               <table class="table table-bordered"> 
							                   <tr>
							                       <th>Image</th>
							                       <td><img src="'.$img.'" style="max-width:250px"></td>
							                   </tr>
							                   <tr>
							                       <th>Name</th>
							                       <td>'.$rec_data['Name'].'</td>
							                   </tr>
							                   <tr>
							                       <th>Description</th>
							                       <td style="white-space: normal;">
							                       		<p>'.$rec_data['Description'].'</p>
							                       	</td>
							                   </tr>
							                   <tr>
							                       <th>Sort Order</th>
							                       <td>'.$rec_data['Sort_Order'].'</td>
							                   </tr> 
							                   <tr>
							                       <th>Status</th>
							                       <td>'.$status.'</td>
							                   </tr>
							                   <tr>
							                       <th>Date Created</th>
							                       <td>'.$rec_data['Date_Added'].'</td>
							                   </tr>
							                   <tr>
							                       <th>Date Modification</th>
							                       <td>'.$rec_data['Date_Modification'].'</td>
							                   </tr>
							                   <tr>
							                       <th>Last Modified By</th>
							                       <td>'.$rec_data['Modifier_First_Name'].' '.$rec_data['Modifier_Last_Name'].'</td>
							                   </tr>
							                   <tr>
							                       <th>Meta Title</th>
							                       <td>'.$rec_data['Meta_Title'].'</td>
							                   </tr>
							                   <tr>
							                       <th>Meta Keywords</th>
							                       <td style="white-space: normal;">
							                       		<p>'.$rec_data['Meta_Keywords'].'</p>
							                       	</td>
							                   </tr>
							                   <tr>
							                       <th>Meta Description</th>
							                       <td style="white-space: normal;">
							                       		<p>'.$rec_data['Meta_Description'].'</p>
							                       	</td>
							                   </tr>
							                   <tr>
							                   		<td colspan="2">
							                       		<button type="button" class="btn btn-danger m-1" class="close" data-dismiss="modal" aria-label="Close">
										                	<i class="fa fa-times"></i> <span> Cancel</span> 
										                </button>
										            </td>
							                   </tr>
							               </table>
							            </div>
							          </div>
							           
							      </div> 
							    </div>
							  </div>';
			}
		}

		echo $rec_info;
	}

	public function view_job()
	{
		$rec_info = '';
		$data = $this->input->post();
		if($data['id'] > 0)
		{
			$rec = $this->Admin_modal->get_job_record($data['id']);
			if($rec->num_rows() > 0)
			{
				$rec_data = $rec->result_array();
				$rec_data = $rec_data[0]; 
				 
                $status = "Blocked";
                if($rec_data['Status'] == 1)
                {
                	$status = "Active";
                }

                $job_images = ""; 
				$get_job_fiels = $this->db->get_where("files",array("Table_Name"=>"jobs","Table_Id"=>$rec_data['Id']));
				if($get_job_fiels->num_rows() > 0){
					foreach ($get_job_fiels->result() as $key => $value) {
						if(!is_null($value->Original_Name) && $value->Original_Name != "")
						{
						 	$img = ADMIN_ASSETS."adminassets/jobs"."/".$value->Table_Id."/".$value->Original_Name;
						 	$img_src = "assets/backend/adminassets/jobs"."/".$value->Table_Id."/".$value->Original_Name;
						  
							if(file_exists($img_src))
							{ 
								$job_images .= '<div class="col-md-3">
													<div class="image-container">
														<a href="'.$img.'" target="_blank"><img src="'.$img.'"></a>
													</div>
												</div>';
							}
						}
					}
				}
				
				$job_tags = $job_newspapers = "";
				$this->db->select("GROUP_CONCAT(Tag SEPARATOR ',') as Tags");
                $table_rec = $this->db->get_where("job_tags",array("Job_Id"=>$rec_data['Id'])); 
                if($table_rec->num_rows() > 0){
                	$job_tags = implode(",",explode(",", $table_rec->row()->Tags));
                }

                $this->db->select("GROUP_CONCAT(newspapers.Name SEPARATOR ',') as Job_Newspapers");
                $this->db->where(array("Job_Id"=>$rec_data['Id']));
                $this->db->from("job_newspapers");
                $this->db->join("newspapers","newspapers.Id = job_newspapers.Newspaper","left");
                $table_rec = $this->db->get(); 
                if($table_rec->num_rows() > 0){
                	$job_newspapers = implode(",",explode(",", $table_rec->row()->Job_Newspapers));
                }


                $this->db->select("countries.Name as Country_Name, states.Name as State_Name, cities.Name as City_Name");
                $this->db->where(array("Job_Id"=>$rec_data['Id']));
                $this->db->from("job_locations");
                $this->db->join("countries","countries.Id = job_locations.Country","left");
                $this->db->join("states","states.Id = job_locations.State","left");
                $this->db->join("cities","cities.Id = job_locations.City","left");
                $table_rec = $this->db->get(); 
                if($table_rec->num_rows() > 0){
                	$job_locations = '<table>';
                	foreach ($table_rec->result() as $key => $value) {
                		 $job_locations .= '<tr>
                		 					 <th>Country</th>
                		 					 <td>'.$value->Country_Name.'</td>
                		 					 <th>State</th>
                		 					 <td>'.$value->State_Name.'</td>
                		 					 <th>City</th>
                		 					 <td>'.$value->City_Name.'</td>
                		 					</tr>';
                	}
                	$job_locations .= '</table>';
                }


				$urgent = "No";
				if($rec_data['Urgent'] == '1'){
					$urgent = "Yes";
				}


				$rec_info = '<div class="modal-dialog modal-xl  ">
							    <div class="modal-content animated rollIn"> 
							      <div class="modal-body">
							        <div class="card text-white bg-dark" style="margin-bottom:0px;">
							            <div class="card-body">
							               <table class="table table-bordered">  
							                   <tr>
							                       <th>Title</th>
							                       <td colspan="3">'.$rec_data['Title'].'</td>
							                   </tr>
							                   <tr>
							                       <th>Description</th>
							                       <td  colspan="3" style="white-space: normal;">
							                       		<p>'.$rec_data['Description'].'</p>
							                       	</td>
							                   </tr>
							                   <tr>
							                       <th>Requirement</th>
							                       <td  colspan="3" style="white-space: normal;">
							                       		<p>'.$rec_data['Requirements'].'</p>
							                       	</td>
							                   </tr><tr>
							                       <th>Benifits</th>
							                       <td  colspan="3" style="white-space: normal;">
							                       		<p>'.$rec_data['Benifits'].'</p>
							                       	</td>
							                   </tr><tr>
							                       <th>Other Details</th>
							                       <td  colspan="3" style="white-space: normal;">
							                       		<p>'.$rec_data['Other_Details'].'</p>
							                       	</td>
							                   </tr>
							                   <tr>
							                       <th>Organization</th>
							                       <td>'.$rec_data['Organization_Name'].'</td>
							                       <th>Department</th>
							                       <td>'.$rec_data['Department_Name'].'</td>
							                   </tr>
							                   <tr>
							                       <th>Industry</th>
							                       <td>'.$rec_data['Industry_Name'].'</td>
							                       <th>Designation</th>
							                       <td>'.$rec_data['Designation_Name'].'</td>
							                   </tr>
							                   <tr>
							                       <th>Job Type </th>
							                       <td>'.$rec_data['Job_Type_Name'].'</td>
							                       <th>Employment Type </th>
							                       <td>'.$rec_data['Employment_Type_Name'].'</td>
							                   </tr>
							                   <tr>
							                       <th>Education Level </th>
							                       <td>'.$rec_data['Education_Level_Name'].'</td>
							                       <th>Test Vendor </th>
							                       <td>'.$rec_data['Test_Vendor_Name'].'</td>
							                   </tr>
							                    <tr>
							                       <th>Category</th>
							                       <td>'.$rec_data['Category_Name'].'</td>
							                       <th>Urgent</th>
							                       <td>'.$urgent.'</td>
							                   </tr>
							                    <tr>
							                       <th>Minimum Salary</th>
							                       <td>'.$rec_data['Min_Salary'].'</td>
							                       <th>Maximum Salary</th>
							                       <td>'.$rec_data['Max_Salary'].'</td>
							                   </tr>
							                   <tr>
							                       <th>Minimum Age</th>
							                       <td>'.$rec_data['Min_Age'].'</td>
							                       <th>Maximum Age</th>
							                       <td>'.$rec_data['Max_Age'].'</td>
							                   </tr>
							                   <tr>
							                       <th>Minimum Experience</th>
							                       <td>'.$rec_data['Min_Experience'].'</td>
							                       <th>Candidate Gender</th>
							                       <td>'.$rec_data['Candidate_Gender'].'</td>
							                   </tr>
							                   <tr>
							                       <th>Date Posted</th>
							                       <td>'.$rec_data['Date_Posted'].'</td>
							                       <th>Close Date</th>
							                       <td>'.$rec_data['Apply_Last_Date'].'</td>
							                   </tr>
							                   <tr>
							                       <th>Date Created</th>
							                       <td>'.$rec_data['Date_Added'].'</td>
							                       <th>Date Modification</th>
							                       <td>'.$rec_data['Date_Modification'].'</td>
							                   </tr> 
							                   <tr>
							                       <th>Last Modified By</th>
							                       <td>'.$rec_data['Modifier_First_Name'].' '.$rec_data['Modifier_Last_Name'].'</td>
							                       <th>Impressions</th>
							                       <td>'.$rec_data['Impressions'].'</td>
							                   </tr>
							                   <tr>
							                       <th>Views</th>
							                       <td>'.$rec_data['Views'].'</td>
							                       <th>Likes</th>
							                       <td>'.$rec_data['Likes'].'</td>
							                   </tr>
							                   <tr>
							                       <th>Tags</th>
							                       <td colspan="3">'.$job_tags.'</td>
							                   </tr>
							                   <tr>
							                       <th>Newspapers</th>
							                       <td colspan="3">'.$job_newspapers.'</td>
							                   </tr>
							                   <tr>
							                       <th>Meta Title</th>
							                       <td colspan="3">'.$rec_data['Meta_Title'].'</td>
							                   </tr>
							                   <tr>
							                   		<th>Job Locations</th>
							                   		<td colspan="3">'.$job_locations.'</td>
							                   </tr>
							                   <tr>
							                       <th>Meta Keywords</th>
							                       <td colspan="3" style="white-space: normal;">
							                       		<p>'.$rec_data['Meta_Keywords'].'</p>
							                       </td>
							                   </tr>
							                   <tr>
							                       <th>Meta Description</th>
							                       <td colspan="3" style="white-space: normal;">
							                       		<p>'.$rec_data['Meta_Description'].'</p>
							                       	</td>
							                   </tr>
							                    <tr>
							                    	<th>Job Images</th>
							                   		<td colspan="3" >
							                   			<div class="col-md-12 col-sm-12 col-xs-12">
							                   				<div class="row">
							                   					'.$job_images.'
							                   				</div>
							                   			</div>
							                   		</td> 
							                   	</tr>
							                   <tr>
							                   		<td colspan="4">
							                       		<button type="button" class="btn btn-danger m-1" class="close" data-dismiss="modal" aria-label="Close">
										                	<i class="fa fa-times"></i> <span> Cancel</span> 
										                </button>
										            </td>
							                   </tr>
							               </table>
							            </div>
							          </div> 
							      </div> 
							    </div>
							  </div>';
			}
		}

		echo $rec_info;
	}

	public function view_industry()
	{
		$rec_info = '';
		$data = $this->input->post();
		if($data['id'] > 0)
		{
			$rec = $this->Admin_modal->get_industry_record($data['id']);
			if($rec->num_rows() > 0)
			{
				$rec_data = $rec->result_array();
				$rec_data = $rec_data[0]; 
				 
                $status = "Blocked";
                if($rec_data['Status'] == 1)
                {
                	$status = "Active";
                } 


				$rec_info = '<div class="modal-dialog modal-lg">
							    <div class="modal-content animated rollIn"> 
							      <div class="modal-body">
							        <div class="card text-white bg-dark" style="margin-bottom:0px;">
							            <div class="card-body">
							               <table class="table table-bordered"> 
							                    
							                   <tr>
							                       <th>Name</th>
							                       <td>'.$rec_data['Name'].'</td>
							                   </tr>
							                   <tr>
							                       <th>Description</th>
							                       <td style="white-space: normal;">
							                       		<p>'.$rec_data['Description'].'</p>
							                       	</td>
							                   </tr>
							                   <tr>
							                       <th>Sort Order</th>
							                       <td>'.$rec_data['Sort_Order'].'</td>
							                   </tr> 
							                   <tr>
							                       <th>Status</th>
							                       <td>'.$status.'</td>
							                   </tr>
							                   <tr>
							                       <th>Date Created</th>
							                       <td>'.$rec_data['Date_Added'].'</td>
							                   </tr>
							                   <tr>
							                       <th>Date Modification</th>
							                       <td>'.$rec_data['Date_Modification'].'</td>
							                   </tr>
							                   <tr>
							                       <th>Last Modified By</th>
							                       <td>'.$rec_data['Modifier_First_Name'].' '.$rec_data['Modifier_Last_Name'].'</td>
							                   </tr>
							                   <tr>
							                       <th>Meta Title</th>
							                       <td>'.$rec_data['Meta_Title'].'</td>
							                   </tr>
							                   <tr>
							                       <th>Meta Keywords</th>
							                       <td style="white-space: normal;">
							                       		<p>'.$rec_data['Meta_Keywords'].'</p>
							                       	</td>
							                   </tr>
							                   <tr>
							                       <th>Meta Description</th>
							                       <td style="white-space: normal;">
							                       		<p>'.$rec_data['Meta_Description'].'</p> 
							                       	</td>
							                   </tr>
							                   <tr>
							                   		<td colspan="2">
							                       		<button type="button" class="btn btn-danger m-1" class="close" data-dismiss="modal" aria-label="Close">
										                	<i class="fa fa-times"></i> <span> Cancel</span> 
										                </button>
										            </td>
							                   </tr>
							               </table>
							            </div>
							          </div>
							           
							      </div> 
							    </div>
							  </div>';
			}
		}

		echo $rec_info;
	}

	public function view_question()
	{
		$rec_info = '';
		$data = $this->input->post();
		if($data['id'] > 0)
		{
			$rec = $this->Admin_modal->get_question_record($data['id']);
			if($rec->num_rows() > 0)
			{
				$rec_data = $rec->result_array();
				$rec_data = $rec_data[0]; 
				 
                $status = "Blocked";
                if($rec_data['Status'] == 1)
                {
                	$status = "Active";
                } 


				$rec_info = '<div class="modal-dialog modal-lg">
							    <div class="modal-content animated rollIn"> 
							      <div class="modal-body">
							        <div class="card text-white bg-dark" style="margin-bottom:0px;">
							            <div class="card-body">
							               <table class="table table-bordered"> 
							                    
							                   <tr>
							                       <th >Statement</th>
							                       <td>'.$rec_data['Question'].'</td>
							                   </tr>
							                   <tr>
							                       <th>Description</th>
							                       <td >
							                       		<p>'.$rec_data['Description'].'</p>
							                       	</td>
							                   </tr>
							                   <tr>
							                       <th>Sort Order</th>
							                       <td>'.$rec_data['Sort_Order'].'</td>
							                   </tr> 
							                   <tr>
							                       <th>Status</th>
							                       <td>'.$status.'</td>
							                   </tr>
							                   <tr>
							                       <th>Date Created</th>
							                       <td>'.$rec_data['Date_Added'].'</td>
							                   </tr>
							                   <tr>
							                       <th>Date Modification</th>
							                       <td>'.$rec_data['Date_Modification'].'</td>
							                   </tr>
							                   <tr>
							                       <th>Last Modified By</th>
							                       <td>'.$rec_data['Modifier_First_Name'].' '.$rec_data['Modifier_Last_Name'].'</td>
							                   </tr>
							                   
							                   <tr>
							                   		<td colspan="2">
							                       		<button type="button" class="btn btn-danger m-1" class="close" data-dismiss="modal" aria-label="Close">
										                	<i class="fa fa-times"></i> <span> Cancel</span> 
										                </button>
										            </td>
							                   </tr>
							               </table>
							            </div>
							          </div> 
							      </div> 
							    </div>
							  </div>';
			}
		}

		echo $rec_info;
	}

	public function view_form()
	{
		$rec_info = '';
		$data = $this->input->post();
		if($data['id'] > 0)
		{
			$rec = $this->Admin_modal->get_form_record($data['id']);
			if($rec->num_rows() > 0)
			{
				$rec_data = $rec->result_array();
				$rec_data = $rec_data[0]; 
				 
                $status = "Blocked";
                if($rec_data['Status'] == 1)
                {
                	$status = "Active";
                } 


				$rec_info = '<div class="modal-dialog modal-lg">
							    <div class="modal-content animated rollIn"> 
							      <div class="modal-body">
							        <div class="card text-white bg-dark" style="margin-bottom:0px;">
							            <div class="card-body">
							               <table class="table table-bordered"> 
							                    
							                   <tr>
							                       <th>Title</th>
							                       <td>'.$rec_data['Title'].'</td>
							                   </tr>
							                   <tr>
							                       <th>Type</th>
							                       <td>'.$rec_data['Form_Type'].'</td>
							                   </tr>
							                   <tr>
							                       <th>Description</th>
							                       <td >
							                       		<p>'.$rec_data['Description'].'</p>
							                       	</td>
							                   </tr>
							                   <tr>
							                       <th>Sort Order</th>
							                       <td>'.$rec_data['Sort_Order'].'</td>
							                   </tr> 
							                   <tr>
							                       <th>Status</th>
							                       <td>'.$status.'</td>
							                   </tr>
							                   <tr>
							                       <th>Date Created</th>
							                       <td>'.$rec_data['Date_Added'].'</td>
							                   </tr>
							                   <tr>
							                       <th>Date Modification</th>
							                       <td>'.$rec_data['Date_Modification'].'</td>
							                   </tr>
							                   <tr>
							                       <th>Last Modified By</th>
							                       <td>'.$rec_data['Modifier_First_Name'].' '.$rec_data['Modifier_Last_Name'].'</td>
							                   </tr>
							                   
							                   <tr>
							                   		<td colspan="2">
							                       		<button type="button" class="btn btn-danger m-1" class="close" data-dismiss="modal" aria-label="Close">
										                	<i class="fa fa-times"></i> <span> Cancel</span> 
										                </button>
										            </td>
							                   </tr>
							               </table>
							            </div>
							          </div> 
							      </div> 
							    </div>
							  </div>';
			}
		}

		echo $rec_info;
	}

	public function view_designation()
	{
		$rec_info = '';
		$data = $this->input->post();
		if($data['id'] > 0)
		{
			$rec = $this->Admin_modal->get_designation_record($data['id']);
			if($rec->num_rows() > 0)
			{
				$rec_data = $rec->result_array();
				$rec_data = $rec_data[0]; 
				 
                $status = "Blocked";
                if($rec_data['Status'] == 1)
                {
                	$status = "Active";
                } 


				$rec_info = '<div class="modal-dialog modal-lg">
							    <div class="modal-content animated rollIn"> 
							      <div class="modal-body">
							        <div class="card text-white bg-dark" style="margin-bottom:0px;">
							            <div class="card-body">
							               <table class="table table-bordered"> 
							                    
							                   <tr>
							                       <th>Name</th>
							                       <td>'.$rec_data['Name'].'</td>
							                   </tr>
							                   <tr>
							                       <th>Description</th>
							                       <td style="white-space: normal;">
							                       		<p>'.$rec_data['Description'].'</p>
							                       	</td>
							                   </tr>
							                   <tr>
							                       <th>Sort Order</th>
							                       <td>'.$rec_data['Sort_Order'].'</td>
							                   </tr> 
							                   <tr>
							                       <th>Status</th>
							                       <td>'.$status.'</td>
							                   </tr>
							                   <tr>
							                       <th>Date Created</th>
							                       <td>'.$rec_data['Date_Added'].'</td>
							                   </tr>
							                   <tr>
							                       <th>Date Modification</th>
							                       <td>'.$rec_data['Date_Modification'].'</td>
							                   </tr>
							                   <tr>
							                       <th>Last Modified By</th>
							                       <td>'.$rec_data['Modifier_First_Name'].' '.$rec_data['Modifier_Last_Name'].'</td>
							                   </tr>
							                   <tr>
							                       <th>Meta Title</th>
							                       <td>'.$rec_data['Meta_Title'].'</td>
							                   </tr>
							                   <tr>
							                       <th>Meta Keywords</th>
							                       <td style="white-space: normal;">
							                       		<p>'.$rec_data['Meta_Keywords'].'</p>
							                       	</td>
							                   </tr>
							                   <tr>
							                       <th>Meta Description</th>
							                       <td style="white-space: normal;">
							                       		<p>'.$rec_data['Meta_Description'].'</p> 
							                       	</td>
							                   </tr>
							                   <tr>
							                   		<td colspan="2">
							                       		<button type="button" class="btn btn-danger m-1" class="close" data-dismiss="modal" aria-label="Close">
										                	<i class="fa fa-times"></i> <span> Cancel</span> 
										                </button>
										            </td>
							                   </tr>
							               </table>
							            </div>
							          </div>
							           
							      </div> 
							    </div>
							  </div>';
			}
		}

		echo $rec_info;
	}

	public function view_education_level()
	{
		$rec_info = '';
		$data = $this->input->post();
		if($data['id'] > 0)
		{
			$rec = $this->Admin_modal->get_education_level_record($data['id']);
			if($rec->num_rows() > 0)
			{
				$rec_data = $rec->result_array();
				$rec_data = $rec_data[0]; 
				 
                $status = "Blocked";
                if($rec_data['Status'] == 1)
                {
                	$status = "Active";
                } 


				$rec_info = '<div class="modal-dialog modal-lg">
							    <div class="modal-content animated rollIn"> 
							      <div class="modal-body">
							        <div class="card text-white bg-dark" style="margin-bottom:0px;">
							            <div class="card-body">
							               <table class="table table-bordered"> 
							                    
							                   <tr>
							                       <th>Name</th>
							                       <td>'.$rec_data['Name'].'</td>
							                   </tr>
							                   <tr>
							                       <th>Description</th>
							                       <td style="white-space: normal;">
							                       		<p>'.$rec_data['Description'].'</p>
							                       	</td>
							                   </tr>
							                   <tr>
							                       <th>Sort Order</th>
							                       <td>'.$rec_data['Sort_Order'].'</td>
							                   </tr> 
							                   <tr>
							                       <th>Status</th>
							                       <td>'.$status.'</td>
							                   </tr>
							                   <tr>
							                       <th>Date Created</th>
							                       <td>'.$rec_data['Date_Added'].'</td>
							                   </tr>
							                   <tr>
							                       <th>Date Modification</th>
							                       <td>'.$rec_data['Date_Modification'].'</td>
							                   </tr>
							                   <tr>
							                       <th>Last Modified By</th>
							                       <td>'.$rec_data['Modifier_First_Name'].' '.$rec_data['Modifier_Last_Name'].'</td>
							                   </tr>
							                   
							                   <tr>
							                   		<td colspan="2">
							                       		<button type="button" class="btn btn-danger m-1" class="close" data-dismiss="modal" aria-label="Close">
										                	<i class="fa fa-times"></i> <span> Cancel</span> 
										                </button>
										            </td>
							                   </tr>
							               </table>
							            </div>
							          </div>
							           
							      </div> 
							    </div>
							  </div>';
			}
		}

		echo $rec_info;
	}


	public function view_tag()
	{
		$rec_info = '';
		$data = $this->input->post();
		if($data['id'] > 0)
		{
			$rec = $this->Admin_modal->get_tag_record($data['id']);
			if($rec->num_rows() > 0)
			{
				$rec_data = $rec->result_array();
				$rec_data = $rec_data[0]; 
				 
                $status = "Blocked";
                if($rec_data['Status'] == 1)
                {
                	$status = "Active";
                } 


				$rec_info = '<div class="modal-dialog modal-lg">
							    <div class="modal-content animated rollIn"> 
							      <div class="modal-body">
							        <div class="card text-white bg-dark" style="margin-bottom:0px;">
							            <div class="card-body">
							               <table class="table table-bordered"> 
							                    
							                   <tr>
							                       <th>Name</th>
							                       <td>'.$rec_data['Name'].'</td>
							                   </tr>
							                   <tr>
							                       <th>Description</th>
							                       <td style="white-space: normal;">
							                       		<p>'.$rec_data['Description'].'</p>
							                       	</td>
							                   </tr>
							                   <tr>
							                       <th>Sort Order</th>
							                       <td>'.$rec_data['Sort_Order'].'</td>
							                   </tr> 
							                   <tr>
							                       <th>Status</th>
							                       <td>'.$status.'</td>
							                   </tr>
							                   <tr>
							                       <th>Date Created</th>
							                       <td>'.$rec_data['Date_Added'].'</td>
							                   </tr>
							                   <tr>
							                       <th>Date Modification</th>
							                       <td>'.$rec_data['Date_Modification'].'</td>
							                   </tr>
							                   <tr>
							                       <th>Last Modified By</th>
							                       <td>'.$rec_data['Modifier_First_Name'].' '.$rec_data['Modifier_Last_Name'].'</td>
							                   </tr>
							                   <tr>
							                       <th>Meta Title</th>
							                       <td>'.$rec_data['Meta_Title'].'</td>
							                   </tr>
							                   <tr>
							                       <th>Meta Keywords</th>
							                       <td style="white-space: normal;">
							                       		<p>'.$rec_data['Meta_Keywords'].'</p>
							                       	</td>
							                   </tr>
							                   <tr>
							                       <th>Meta Description</th>
							                       <td style="white-space: normal;">
							                       		<p>'.$rec_data['Meta_Description'].'</p> 
							                       	</td>
							                   </tr>
							                   <tr>
							                   		<td colspan="2">
							                       		<button type="button" class="btn btn-danger m-1" class="close" data-dismiss="modal" aria-label="Close">
										                	<i class="fa fa-times"></i> <span> Cancel</span> 
										                </button>
										            </td>
							                   </tr>
							               </table>
							            </div>
							          </div>
							           
							      </div> 
							    </div>
							  </div>';
			}
		}

		echo $rec_info;
	}

	public function view_job_type()
	{
		$rec_info = '';
		$data = $this->input->post();
		if($data['id'] > 0)
		{
			$rec = $this->Admin_modal->get_job_type_record($data['id']);
			if($rec->num_rows() > 0)
			{
				$rec_data = $rec->result_array();
				$rec_data = $rec_data[0]; 
				 
                $status = "Blocked";
                if($rec_data['Status'] == 1)
                {
                	$status = "Active";
                } 


				$rec_info = '<div class="modal-dialog modal-lg">
							    <div class="modal-content animated rollIn"> 
							      <div class="modal-body">
							        <div class="card text-white bg-dark" style="margin-bottom:0px;">
							            <div class="card-body">
							               <table class="table table-bordered"> 
							                    
							                   <tr>
							                       <th>Name</th>
							                       <td>'.$rec_data['Name'].'</td>
							                   </tr>
							                   <tr>
							                       <th>Description</th>
							                       <td style="white-space: normal;">
							                       		<p>'.$rec_data['Description'].'</p>
							                       	</td>
							                   </tr>
							                   <tr>
							                       <th>Sort Order</th>
							                       <td>'.$rec_data['Sort_Order'].'</td>
							                   </tr> 
							                   <tr>
							                       <th>Status</th>
							                       <td>'.$status.'</td>
							                   </tr>
							                   <tr>
							                       <th>Date Created</th>
							                       <td>'.$rec_data['Date_Added'].'</td>
							                   </tr>
							                   <tr>
							                       <th>Date Modification</th>
							                       <td>'.$rec_data['Date_Modification'].'</td>
							                   </tr>
							                   <tr>
							                       <th>Last Modified By</th>
							                       <td>'.$rec_data['Modifier_First_Name'].' '.$rec_data['Modifier_Last_Name'].'</td>
							                   </tr>
							                   <tr>
							                       <th>Meta Title</th>
							                       <td>'.$rec_data['Meta_Title'].'</td>
							                   </tr>
							                   <tr>
							                       <th>Meta Keywords</th>
							                       <td style="white-space: normal;">
							                       		<p>'.$rec_data['Meta_Keywords'].'</p>
							                       	</td>
							                   </tr>
							                   <tr>
							                       <th>Meta Description</th>
							                       <td style="white-space: normal;">
							                       		<p>'.$rec_data['Meta_Description'].'</p> 
							                       	</td>
							                   </tr>
							                   <tr>
							                   		<td colspan="2">
							                       		<button type="button" class="btn btn-danger m-1" class="close" data-dismiss="modal" aria-label="Close">
										                	<i class="fa fa-times"></i> <span> Cancel</span> 
										                </button>
										            </td>
							                   </tr>
							               </table>
							            </div>
							          </div>
							           
							      </div> 
							    </div>
							  </div>';
			}
		}

		echo $rec_info;
	}

	public function view_employment_type()
	{
		$rec_info = '';
		$data = $this->input->post();
		if($data['id'] > 0)
		{
			$rec = $this->Admin_modal->get_employment_type_record($data['id']);
			if($rec->num_rows() > 0)
			{
				$rec_data = $rec->result_array();
				$rec_data = $rec_data[0]; 
				 
                $status = "Blocked";
                if($rec_data['Status'] == 1)
                {
                	$status = "Active";
                } 


				$rec_info = '<div class="modal-dialog modal-lg">
							    <div class="modal-content animated rollIn"> 
							      <div class="modal-body">
							        <div class="card text-white bg-dark" style="margin-bottom:0px;">
							            <div class="card-body">
							               <table class="table table-bordered"> 
							                    
							                   <tr>
							                       <th>Name</th>
							                       <td>'.$rec_data['Name'].'</td>
							                   </tr>
							                   <tr>
							                       <th>Description</th>
							                       <td style="white-space: normal;">
							                       		<p>'.$rec_data['Description'].'</p>
							                       	</td>
							                   </tr>
							                   <tr>
							                       <th>Sort Order</th>
							                       <td>'.$rec_data['Sort_Order'].'</td>
							                   </tr> 
							                   <tr>
							                       <th>Status</th>
							                       <td>'.$status.'</td>
							                   </tr>
							                   <tr>
							                       <th>Date Created</th>
							                       <td>'.$rec_data['Date_Added'].'</td>
							                   </tr>
							                   <tr>
							                       <th>Date Modification</th>
							                       <td>'.$rec_data['Date_Modification'].'</td>
							                   </tr>
							                   <tr>
							                       <th>Last Modified By</th>
							                       <td>'.$rec_data['Modifier_First_Name'].' '.$rec_data['Modifier_Last_Name'].'</td>
							                   </tr>
							                   <tr>
							                       <th>Meta Title</th>
							                       <td>'.$rec_data['Meta_Title'].'</td>
							                   </tr>
							                   <tr>
							                       <th>Meta Keywords</th>
							                       <td style="white-space: normal;">
							                       		<p>'.$rec_data['Meta_Keywords'].'</p>
							                       	</td>
							                   </tr>
							                   <tr>
							                       <th>Meta Description</th>
							                       <td style="white-space: normal;">
							                       		<p>'.$rec_data['Meta_Description'].'</p> 
							                       	</td>
							                   </tr>
							                   <tr>
							                   		<td colspan="2">
							                       		<button type="button" class="btn btn-danger m-1" class="close" data-dismiss="modal" aria-label="Close">
										                	<i class="fa fa-times"></i> <span> Cancel</span> 
										                </button>
										            </td>
							                   </tr>
							               </table>
							            </div>
							          </div>
							           
							      </div> 
							    </div>
							  </div>';
			}
		}

		echo $rec_info;
	}

	public function view_test_vendor()
	{
		$rec_info = '';
		$data = $this->input->post();
		if($data['id'] > 0)
		{
			$rec = $this->Admin_modal->get_test_vendor_record($data['id']);
			if($rec->num_rows() > 0)
			{
				$rec_data = $rec->result_array();
				$rec_data = $rec_data[0]; 
				 
                $status = "Blocked";
                if($rec_data['Status'] == 1)
                {
                	$status = "Active";
                } 

                $img_src = "";
				$img = ""; 

				if(!is_null($rec_data['Image']) && $rec_data['Image'] != "")
				{
				 	$img = ADMIN_ASSETS."adminassets/test_vendors"."/".$rec_data['Id']."/".$rec_data['Image'];
				 	$img_src = "assets/backend/adminassets/test_vendors"."/".$rec_data['Id']."/".$rec_data['Image'];
				}

				if(!file_exists($img_src))
				{
					$img = ADMIN_ASSETS."/images/category.jfif";
				}

				$rec_info = '<div class="modal-dialog modal-lg">
							    <div class="modal-content animated rollIn"> 
							      <div class="modal-body">
							        <div class="card text-white bg-dark" style="margin-bottom:0px;">
							            <div class="card-body">
							               <table class="table table-bordered"> 
							                   <tr>
							                       <th>Image</th>
							                       <td><img src="'.$img.'" style="max-width:250px"></td>
							                   </tr>
							                   <tr>
							                       <th>Name</th>
							                       <td>'.$rec_data['Name'].'</td>
							                   </tr>
							                   <tr>
							                       <th>Website URL</th>
							                       <td>'.$rec_data['URL'].'</td>
							                   </tr>
							                   <tr>
							                       <th>Description</th>
							                       <td style="white-space: normal;">
							                       		<p>'.$rec_data['Description'].'</p>
							                       	</td>
							                   </tr>
							                   <tr>
							                       <th>Sort Order</th>
							                       <td>'.$rec_data['Sort_Order'].'</td>
							                   </tr> 
							                   <tr>
							                       <th>Status</th>
							                       <td>'.$status.'</td>
							                   </tr>
							                   <tr>
							                       <th>Date Created</th>
							                       <td>'.$rec_data['Date_Added'].'</td>
							                   </tr>
							                   <tr>
							                       <th>Date Modification</th>
							                       <td>'.$rec_data['Date_Modification'].'</td>
							                   </tr>
							                   <tr>
							                       <th>Last Modified By</th>
							                       <td>'.$rec_data['Modifier_First_Name'].' '.$rec_data['Modifier_Last_Name'].'</td>
							                   </tr>
							                   <tr>
							                       <th>Meta Title</th>
							                       <td>'.$rec_data['Meta_Title'].'</td>
							                   </tr>
							                   <tr>
							                       <th>Meta Keywords</th>
							                       <td style="white-space: normal;">
							                       		<p>'.$rec_data['Meta_Keywords'].'</p>
							                       	</td>
							                   </tr>
							                   <tr>
							                       <th>Meta Description</th>
							                       <td style="white-space: normal;">
							                       		<p>'.$rec_data['Meta_Description'].'</p> 
							                       	</td>
							                   </tr>
							                   <tr>
							                   		<td colspan="2">
							                       		<button type="button" class="btn btn-danger m-1" class="close" data-dismiss="modal" aria-label="Close">
										                	<i class="fa fa-times"></i> <span> Cancel</span> 
										                </button>
										            </td>
							                   </tr>
							               </table>
							            </div>
							          </div>
							           
							      </div> 
							    </div>
							  </div>';
			}
		}

		echo $rec_info;
	}
	public function view_org_type()
	{
		$rec_info = '';
		$data = $this->input->post();
		if($data['id'] > 0)
		{
			$rec = $this->Admin_modal->get_org_type_record($data['id']);
			if($rec->num_rows() > 0)
			{
				$rec_data = $rec->result_array();
				$rec_data = $rec_data[0]; 
				 
                $status = "Blocked";
                if($rec_data['Status'] == 1)
                {
                	$status = "Active";
                } 


				$rec_info = '<div class="modal-dialog modal-lg">
							    <div class="modal-content animated rollIn"> 
							      <div class="modal-body">
							        <div class="card text-white bg-dark" style="margin-bottom:0px;">
							            <div class="card-body">
							               <table class="table table-bordered"> 
							                    
							                   <tr>
							                       <th>Name</th>
							                       <td>'.$rec_data['Name'].'</td>
							                   </tr>
							                   <tr>
							                       <th>Description</th>
							                       <td style="white-space: normal;">
							                       		<p>'.$rec_data['Description'].'</p>
							                       	</td>
							                   </tr>
							                   <tr>
							                       <th>Sort Order</th>
							                       <td>'.$rec_data['Sort_Order'].'</td>
							                   </tr> 
							                   <tr>
							                       <th>Status</th>
							                       <td>'.$status.'</td>
							                   </tr>
							                   <tr>
							                       <th>Date Created</th>
							                       <td>'.$rec_data['Date_Added'].'</td>
							                   </tr>
							                   <tr>
							                       <th>Date Modification</th>
							                       <td>'.$rec_data['Date_Modification'].'</td>
							                   </tr>
							                   <tr>
							                       <th>Last Modified By</th>
							                       <td>'.$rec_data['Modifier_First_Name'].' '.$rec_data['Modifier_Last_Name'].'</td>
							                   </tr>
							                   <tr>
							                       <th>Meta Title</th>
							                       <td>'.$rec_data['Meta_Title'].'</td>
							                   </tr>
							                   <tr>
							                       <th>Meta Keywords</th>
							                       <td style="white-space: normal;">
							                       		<p>'.$rec_data['Meta_Keywords'].'</p>
							                       	</td>
							                   </tr>
							                   <tr>
							                       <th>Meta Description</th>
							                       <td style="white-space: normal;">
							                       		<p>'.$rec_data['Meta_Description'].'</p> 
							                       	</td>
							                   </tr>
							                   <tr>
							                   		<td colspan="2">
							                       		<button type="button" class="btn btn-danger m-1" class="close" data-dismiss="modal" aria-label="Close">
										                	<i class="fa fa-times"></i> <span> Cancel</span> 
										                </button>
										            </td>
							                   </tr>
							               </table>
							            </div>
							          </div>
							           
							      </div> 
							    </div>
							  </div>';
			}
		}

		echo $rec_info;
	}

	public function view_page()
	{
		$rec_info = '';
		$data = $this->input->post();
		if($data['id'] > 0)
		{
			$rec = $this->Admin_modal->get_page_record($data['id']);
			if($rec->num_rows() > 0)
			{
				$rec_data = $rec->result_array();
				$rec_data = $rec_data[0]; 
				 
                $status = "Blocked";
                if($rec_data['Status'] == 1)
                {
                	$status = "Active";
                }


				$rec_info = '<div class="modal-dialog modal-lg">
							    <div class="modal-content animated rollIn"> 
							      <div class="modal-body">
							        <div class="card text-white bg-dark" style="margin-bottom:0px;">
							            <div class="card-body">
							               <table class="table table-bordered"> 
							                   <tr>
							                       <th>Name</th>
							                       <td>'.$rec_data['Name'].'</td>
							                   </tr>
							                   <tr>
							                       <th>Parent Page</th>
							                       <td>'.$rec_data['Parent_Page_Name'].'</td>
							                   </tr> 
							                   <tr>
							                       <th>Sort Order</th>
							                       <td>'.$rec_data['Sort_Order'].'</td>
							                   </tr>
							                   <tr>
							                       <th>Status</th>
							                       <td>'.$status.'</td>
							                   </tr>
							                   <tr>
							                       <th>Date Created</th>
							                       <td>'.$rec_data['Date_Added'].'</td>
							                   </tr>
							                   <tr>
							                       <th>Date Modification</th>
							                       <td>'.$rec_data['Date_Modification'].'</td>
							                   </tr>
							                   <tr>
							                       <th>Last Modified By</th>
							                       <td>'.$rec_data['Modifier_First_Name'].' '.$rec_data['Modifier_Last_Name'].'</td>
							                   </tr>
							                   <tr>
							                   		<td colspan="2">
							                       		<button type="button" class="btn btn-danger m-1" class="close" data-dismiss="modal" aria-label="Close">
										                	<i class="fa fa-times"></i> <span> Cancel</span> 
										                </button>
										            </td>
							                   </tr>
							               </table>
							            </div>
							          </div>
							           
							      </div> 
							    </div>
							  </div>';
			}
		}

		echo $rec_info;
	}

	public function view_page_section()
	{
		$rec_info = '';
		$data = $this->input->post();
		if($data['id'] > 0)
		{
			$rec = $this->Admin_modal->get_page_section_record($data['id']);
			if($rec->num_rows() > 0)
			{
				$rec_data = $rec->result_array();
				$rec_data = $rec_data[0]; 
				 
                $status = "Blocked";
                if($rec_data['Status'] == 1)
                {
                	$status = "Active";
                }


				$rec_info = '<div class="modal-dialog modal-lg">
							    <div class="modal-content animated rollIn"> 
							      <div class="modal-body">
							        <div class="card text-white bg-dark" style="margin-bottom:0px;">
							            <div class="card-body">
							               <table class="table table-bordered"> 
							                   <tr>
							                       <th>Section Name</th>
							                       <td>'.$rec_data['Name'].'</td>
							                   </tr>
							                   <tr>
							                       <th>Page Name</th>
							                       <td>'.$rec_data['Page_Name'].'</td>
							                   </tr> 
							                   <tr>
							                       <th>Sort Order</th>
							                       <td>'.$rec_data['Sort_Order'].'</td>
							                   </tr>
							                   <tr>
							                       <th>Status</th>
							                       <td>'.$status.'</td>
							                   </tr>
							                   <tr>
							                       <th>Date Created</th>
							                       <td>'.$rec_data['Date_Added'].'</td>
							                   </tr>
							                   <tr>
							                       <th>Date Modification</th>
							                       <td>'.$rec_data['Date_Modification'].'</td>
							                   </tr>
							                   <tr>
							                       <th>Last Modified By</th>
							                       <td>'.$rec_data['Modifier_First_Name'].' '.$rec_data['Modifier_Last_Name'].'</td>
							                   </tr>
							                   <tr>
							                   		<td colspan="2">
							                       		<button type="button" class="btn btn-danger m-1" class="close" data-dismiss="modal" aria-label="Close">
										                	<i class="fa fa-times"></i> <span> Cancel</span> 
										                </button>
										            </td>
							                   </tr>
							               </table>
							            </div>
							          </div>
							           
							      </div> 
							    </div>
							  </div>';
			}
		}

		echo $rec_info;
	}

	public function view_page_data()
	{
		$rec_info = '';
		$data = $this->input->post();
		if($data['id'] > 0)
		{
			$rec = $this->Admin_modal->get_pages_data_record($data['id']);
			if($rec->num_rows() > 0)
			{
				$rec_data = $rec->result_array();
				$rec_data = $rec_data[0]; 
				 
                $status = "Blocked";
                if($rec_data['Status'] == 1)
                {
                	$status = "Active";
                }

                $images  = "No Image Uploaded!";
                $fetch_images = $this->db->get_where("files",array("Table_Name"=>"pages_data","Table_Id"=>$rec_data['Id'],"Deleted"=>0,"Status"=>1));
                
                if($fetch_images->num_rows() > 0)
                {
                	$images  = "";
                	foreach ($fetch_images->result() as $key => $value) {
                			
                		$image = $value->Original_Name;	 

                		$img_src = "";
						$img = "";

						if(!is_null($image) && $image != "")
						{
						 	$img = ADMIN_ASSETS."adminassets/pages_data"."/".$rec_data['Id']."/".$image;
						 	$img_src = "assets/backend/adminassets/pages_data"."/".$rec_data['Id']."/".$image;
						}

						if(file_exists($img_src))
						{
							$images .=   '<div class="gallery_img_div col-md-2 col-xs-12" id="row_'.$value->Id.'"> 
								            <img src="'.$img.'" title="'.$rec_data['Heading_1'].'" class="gallery_img" alt="Image '.$key.'"> 
								            <a target="_blank" href="javascript:;" style="text-decoration:none;" onclick="delete_record(\'files\','.$value->Id.')">
								            	<div class="img_action">
									              <span class="delete_img"><i class="fa fa-trash"></i></span>
									            </div>
									        </a>    
								          </div>';
						} 
                	}
                }
                
            

				$rec_info = '<div class="modal-dialog modal-xl">
							    <div class="modal-content animated rollIn"> 
							      <div class="modal-body">
							        <div class="card text-white bg-dark" style="margin-bottom:0px;">
							            <div class="card-body">
							               <table class="table table-bordered large_table" style=""> 
							                   <tr>
							                       <th>Data Name</th>
							                       <td>'.$rec_data['Name'].'</td>
							                   </tr>
							                   <tr>
							                       <th>Page Name</th>
							                       <td>'.$rec_data['Page_Name'].'</td>
							                   </tr>
							                   <tr>
							                       <th>Section Name</th>
							                       <td>'.$rec_data['Section_Name'].'</td>
							                   </tr> 
							                   <tr>
							                       <th>Sort Order</th>
							                       <td>'.$rec_data['Sort_Order'].'</td>
							                   </tr>
							                   <tr>
							                       <th>Status</th>
							                       <td>'.$status.'</td>
							                   </tr>
							                   <tr>
							                       <th>Date Created</th>
							                       <td>'.$rec_data['Date_Added'].'</td>
							                   </tr>
							                   <tr>
							                       <th>Date Modification</th>
							                       <td>'.$rec_data['Date_Modification'].'</td>
							                   </tr>
							                   <tr>
							                       <th>Last Modified By</th>
							                       <td>'.$rec_data['Modifier_First_Name'].' '.$rec_data['Modifier_Last_Name'].'</td>
							                   </tr>

							                   <tr>
							                       <th>Heading 1</th>
							                       <td style="white-space: normal;"><p>'.$rec_data['Heading_1'].'</p></td>
							                   </tr>
							                   <tr>
							                       <th>Description 1</th>  
							                  	   <td style="white-space: normal;"><p>'.$rec_data['Description_1'].'</p></td>
							                   </tr>
							                   
							                   <tr>
							                       <th>Heading 2</th>
							                       <td style="white-space: normal;"><p>'.$rec_data['Heading_2'].'</p></td>
							                   </tr>
							                   <tr>
							                       <th>Description 2</th>  
							                  	   <td style="white-space: normal;"><p>'.$rec_data['Description_2'].'</p></td>
							                   </tr>
							                   <tr>
							                       <th>Images</th> 
							                       <td style="white-space: normal;"><div class="col-md-12"><div class="row">'.$images.'</div></div></td>
							                   </tr>


							                   <tr>
							                   		<td colspan="2">
							                       		<button type="button" class="btn btn-danger m-1" class="close" data-dismiss="modal" aria-label="Close">
										                	<i class="fa fa-times"></i> <span> Cancel</span> 
										                </button>
										            </td>
							                   </tr>
							               </table>
							            </div>
							          </div>
							           
							      </div> 
							    </div>
							  </div>';
			}
		}

		echo $rec_info;
	}

	public function view_meta_record()
	{
		$rec_info = '';
		$data = $this->input->post();
		if($data['id'] > 0)
		{
			$rec = $this->Admin_modal->get_meta_record($data['id']);
			if($rec->num_rows() > 0)
			{
				$rec_data = $rec->result_array();
				$rec_data = $rec_data[0]; 
				 
                $status = "Blocked";
                if($rec_data['Status'] == 1)
                {
                	$status = "Active";
                }


				$rec_info = '<div class="modal-dialog modal-xl" >
							    <div class="modal-content animated rollIn"> 
							      <div class="modal-body">
							        <div class="card text-white bg-dark" style="margin-bottom:0px;">
							            <div class="card-body">
							               <table class="table table-bordered"> 
							                   <tr>
							                       <th>Title</th>
							                       <td style="white-space: normal;">'.$rec_data['Title'].'</td>
							                   </tr>
							                   <tr>
							                       <th>Meta Title</th>
							                       <td style="white-space: normal;">'.$rec_data['Meta_Title'].'</td>
							                   </tr>
							                   <tr>
							                       <th>Meta Keywords</th>
							                       <td style="white-space: normal;">'.$rec_data['Meta_Keywords'].'</td>
							                   </tr>
							                   <tr>
							                       <th>Meta Description</th>
							                       <td style="white-space: normal;">'.$rec_data['Meta_Description'].'</td>
							                   </tr>
							                   <tr>
							                       <th>URL</th>
							                       <td style="white-space: normal;"> '.$rec_data['URL'].'</td>
							                   </tr> 
							                   <tr>
							                       <th>Status</th>
							                       <td>'.$status.'</td>
							                   </tr>
							                   <tr>
							                       <th>Date Created</th>
							                       <td>'.$rec_data['Date_Added'].'</td>
							                   </tr>
							                   <tr>
							                       <th>Date Modification</th>
							                       <td>'.$rec_data['Date_Modification'].'</td>
							                   </tr>
							                   <tr>
							                       <th>Last Modified By</th>
							                       <td>'.$rec_data['Modifier_First_Name'].' '.$rec_data['Modifier_Last_Name'].'</td>
							                   </tr>
							                   <tr>
							                   		<td colspan="2">
							                       		<button type="button" class="btn btn-danger m-1" class="close" data-dismiss="modal" aria-label="Close">
										                	<i class="fa fa-times"></i> <span> Cancel</span> 
										                </button>
										            </td>
							                   </tr>
							               </table>
							            </div>
							          </div>
							           
							      </div> 
							    </div>
							  </div>';
			}
		}

		echo $rec_info;
	}

	public function get_subcategories()
	{
		$data = $this->input->post();
		$categories = "<option value='0'>No Sub Category</option>";
		if($data['id'] > 0)
		{ 
			$table_rec = $this->db->get_where("categories",array("Parent_Category"=>$data['id']));
			if($table_rec->num_rows() > 0)
			{ 
				foreach ($table_rec->result() as $key => $value) {
					if($value->Id == $record_data['Parent_Category']){ $selected = "selected='selected'"; }else{ $selected = ""; }
				 	$categories .= '<option '.$selected.' value='.$value->Id.'>'.$value->Name.'</option>';
				}
			}
		}

		echo $categories;
	}

	public function delete_record()
	{
		$deleted = false;
		$data = $this->input->post();
		if($data['id'] > 0 && $data['table'] != "")
		{
			$deleted = $this->Admin_modal->delete_record($data['table'],$data['id']);
		}

		echo $deleted;
	}

	public function delete_application()
	{
		$deleted = false;
		$data = $this->input->post();
		$id = isset($data['id']) ? (int) $data['id'] : 0;

		if($id > 0)
		{
			$deleted = $this->Admin_modal->delete_application($id);
		}

		echo $deleted;
	}

	public function logout()
	{
		$this->session->set_userdata(array());
		$this->session->sess_destroy(); 
		redirect("admin");
	}

	public function download_ringtune()
	{
		$data = $this->input->post();
		if(isset($data['id']))
		{
			$rec = $this->db->get_where("ringtunes",array("Id"=>$data['id'],"Deleted"=>0))->result_array();
			$record_data = $rec[0];

			$ringtune_src = "";
			$ringtune = "";
			if(!is_null($record_data['Ringtune']) && $record_data['Ringtune'] != "")
			{
			 	$ringtune = ADMIN_ASSETS."adminassets/ringtunes"."/".$record_data['Ringtune'];
			 	$ringtune_src = "assets/backend/adminassets/ringtunes"."/".$record_data['Ringtune'];
			}
			  
			echo $ringtune;
		}
	}

	public function get_page_sections()
	{

		$data = $this->input->post();
		$options = "<option value='0'>No Section</option>";
		if($data['id'] > 0)
		{ 
			$table_rec = $this->db->get_where("page_sections",array("Page_Id"=>$data['id']));
			if($table_rec->num_rows() > 0)
			{ 
				foreach ($table_rec->result() as $key => $value) { 
				 	$options .= '<option '.$selected.' value='.$value->Id.'>'.$value->Name.'</option>';
				}
			}
		}

		echo $options;
	}


	public function ringtone_show_at_home_page()
	{
		$section_name = "";
		$data = $this->input->post();
		if($data['section'] != "" && $data['id'] > 0){
			$home_show = 0;
			if($data['section'] != '0'){ $home_show = 1; }
			$this->db->update("ringtunes",array("Home_Show"=>$home_show,"Home_Section"=>$data['section']),array("Id"=>$data['id'])); 
			$section_name = $this->db->get_where("page_sections",array("Id"=>$data['section']))->row()->Name;
		}

		echo $section_name;
	}


	public function fetch_child_records(){
		$data = $this->input->post();
		$options = '<option value="0">Select</option>';
		if(isset($data['id']) && isset($data['table']) && isset($data['parent']) ){
			$parent_col = $data['parent'];
			$table = $data['table'];
			$id = $data['id'];
			$records = $this->db->get_where($table,array($table.".Deleted"=>0,$table.'.'.$parent_col => $id));
			if($records->num_rows() > 0){
				foreach ($records->result() as $key => $value) {
					$options .= '<option value="'.$value->Id.'">'.$value->Name.'</option>';
				}
			}
		}

		echo $options;
	}


	public function get_childs()
	{
		$data = $this->input->post();  
		if(isset($data['table_id']) && isset($data['table']) ){ 
			$field = $data['field']; 
			$table = $data['table'];
			$table_id = $data['table_id'];

			$this->db->select("Id,Name");
			$this->db->order_by("Name","ASC");
			$records = $this->db->get_where($table,array("Deleted"=>0,$field => $table_id));
			if($records->num_rows() > 0){
				 echo json_encode($records->result());
			}
		} 
	}


	public function save_job()
	{
		 
		$save = false;  
		$message = array();  

        $data = $this->input->post(); 

        if(isset($data['Edit_Recorde'])) 
        { 
            $Edit_Recorde = $data['Edit_Recorde']; 
        } 
        else 
        { 
            $Edit_Recorde = ""; 
        }

        $job_locations = $tags = $newspapers = $countries = $cities = $states = array();
        if(isset($data['Tags'])){ $tags = $data['Tags']; };
        if(isset($data['Newspapers'])){ $newspapers = $data['Newspapers']; };  
        if(isset($data['State'])){ $states = $data['State']; };  
        if(isset($data['City'])){ $cities = $data['City']; };  
        if(isset($data['Country'])){ $countries = $data['Country']; };  
        if(!isset($data['Urgent'])){ $data['Urgent'] = 0; }

        unset($data['Edit_Recorde'],$data['Country'],$data['State'],$data['City'],$data['Tags'],$data['Newspapers'] ); 


		if($Edit_Recorde == "") 
        {  
        	$data['Date_Added'] = $this->date; 
        	$data['Added_By'] = $this->user_data['Id'];  
        	 
        	$table = 'jobs';
        	$data = $this->JsonEncode($data); 
        	$this->db->insert($table,$data); 
            $id = $this->db->insert_id();

            $employee_id = 0;
            if(isset($data['Employee_Id'])){ $employee_id = $data['Employee_Id']; } 
               
            $filedata = array(); 
            $path = "assets/backend/adminassets/".$table."/".$id."/"; 
            
            if(isset($_FILES) && sizeof($_FILES) > 0) 
            { 
                foreach ($_FILES as $key => $value)  
                { 
                    if(is_array($_FILES[$key]['name'])) 
                    { 
                        if($_FILES[$key]['error'][0] == 0) 
                        { 
                            $files =  $this->reArrayFiles($_FILES[$key]); 
                            $this->save_multiple_files($path,$files,$table,$id); 
                        } 
                    } 
                    else 
                    { 
                        if($_FILES[$key]['error'] == 0) 
                        { 
                            $filedata['Table_Id'] = $id;  
                            $filedata['Table_Name'] = $table; 
                            $filedata["Original_Name"] = $this->save_file($path,$key); 
                            $filedata['File_Name'] = $_FILES[$key]['name']; 
                            $filedata['File_Type'] = $_FILES[$key]['type']; 
                            $filedata['File_Size'] = $_FILES[$key]['size']; 
                            $filedata['Date_Added'] = $this->date; 
                            $filedata['Added_By'] = $this->user_data['Id']; 
                            $filedata['Modified_By'] = $this->user_data['Id']; 

                            $this->db->insert("files",$filedata); 
                            $this->db->update($table,array($key => $filedata["Original_Name"]),array("Id"=>$id));

                        } 
                    }  
                } 
            } 
            $save = true;
            $alert  =  '<div class="alert alert-success alert-dismissible">
			                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
			                <h4><i class="icon fa fa-check"></i> Successful!</h4>
			                 Job Post is saved successfully...
			            </div>';     
        } 
        else 
        { 
        	$data['Date_Modification'] = $this->date; 
        	$data['Modified_By'] = $this->user_data['Id']; 
        	$id = $Edit_Recorde; 
            $data = $this->JsonEncode($data);   
            $table = "jobs";
            $path = "assets/backend/adminassets/".$table."/".$id."/"; 
            if(isset($_FILES) && sizeof($_FILES) > 0) 
            { 
                $filedata = array(); 
                foreach ($_FILES as $key => $value)  
                { 
                    if(is_array($_FILES[$key]['name'])) 
                    { 
                        if($_FILES[$key]['error'][0] == 0) 
                        { 
                            $files =  $this->reArrayFiles($_FILES[$key]); 
                            $this->save_multiple_files($path,$files,$table,$id); 
                        } 
                    } 
                    else 
                    {  
                        if($_FILES[$key]['error'] == 0) 
                        { 
                            $filedata['Table_Id'] = $id;  
                            $filedata['Table_Name'] = $table; 
                            $filedata["Original_Name"] = $this->save_file($path,$key); 
                            $filedata['File_Name'] = $_FILES[$key]['name']; 
                            $filedata['File_Type'] = $_FILES[$key]['type']; 
                            $filedata['File_Size'] = $_FILES[$key]['size']; 
                            $filedata['Date_Added'] = $this->date; 
                            $filedata['Added_By'] = $this->user_data['Id']; 
                            $filedata['Modified_By'] = $this->user_data['Id'];  

                            $this->db->insert("files",$filedata); 
                            $this->db->update($table,array($key => $filedata["Original_Name"]),array("Id"=>$id)); 
                        } 
                    }  
                } 

            } 
              

            $this->db->update($table,$data,array("Id"=>$id));  
  			$save = true;
  			$alert  =  '<div class="alert alert-success alert-dismissible">
			                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
			                <h4><i class="icon fa fa-check"></i> Successful!</h4>
			                 Job Post is updated successfully...
			            </div>'; 
        } 



        if(sizeof($countries) > 0){
    		foreach ($countries as $key => $value) {
    			$job_locations[] = array("Job_Id"=>$id, "Country" => $value, "State" => $states[$key], "City" => $cities[$key]);
    		} 
    	}   
        
    	if($tags != ''){
    		$this->db->delete("job_tags",array("Job_Id"=>$id));
    		$data_array = array();
    		$tags = explode(",", $tags);
    		foreach ($tags as $key => $value){
    			if($value != "" && $value != '0')
    			$data_array[] = array("Job_Id" => $id, "Tag" => $value);
    		}
    		
    		if(sizeof($data_array) > 0) 
    		$this->db->insert_batch("job_tags",$data_array);
    	}

    	if(sizeof($newspapers) > 0){
    		$this->db->delete("job_newspapers",array("Job_Id"=>$id));
    		$data_array = array();
    		foreach ($newspapers as $key => $value) {
    			if($value != "" && $value != '0')
    			$data_array[] = array("Job_Id" => $id, "Newspaper" => $value);
    		}

    		if(sizeof($data_array) > 0) 
    		$this->db->insert_batch("job_newspapers",$data_array);
    	}

    	if(sizeof($job_locations) > 0){
    		$this->db->delete("job_locations",array("Job_Id"=>$id));  
    		$this->db->insert_batch("job_locations",$job_locations);
    	}


        if(!$save) 
        {   
            $alert  = '<div class="alert alert-danger alert-dismissible">
			                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
			                <h4><i class="icon fa fa-ban"></i> Error!</h4>
			                 Sorry! Some error occured...
			             </div>';   
        } 
 
        $this->session->set_flashdata("message",$alert); 
        redirect($_SERVER['HTTP_REFERER']);
	}



}
