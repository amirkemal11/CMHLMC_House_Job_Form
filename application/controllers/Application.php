<?php
defined('BASEPATH') OR exit('No direct script access allowed');

require_once APPPATH . 'core/MY_StudentController.php';

class Application extends MY_StudentController {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Application_model');
    }

    public function index()
    {
        $data['view'] = 'application_lookup';
        $data['applications'] = array();
        $data['searched'] = false;
        $this->load->view('student/template', $data);
    }

    public function check()
    {
        $cnic = trim((string) $this->input->post('cnic', true));
        $email = trim((string) $this->input->post('email', true));

        $data['view'] = 'application_lookup';
        $data['applications'] = array();
        $data['searched'] = true;
        $data['search_cnic'] = $cnic;
        $data['search_email'] = $email;

        if ($cnic !== '' && $email !== '') {
            $applications = $this->Application_model->find_applications($cnic, $email);
            $data['applications'] = $applications;
        }

        $this->load->view('student/template', $data);
    }

    public function edit($id = 0)
    {
        date_default_timezone_set('Asia/Karachi');
        $this->load->library('application_settings');
        if (!$this->application_settings->is_open()) {
            $this->output->set_status_header(403)->set_output('Link has been closed.');
            return;
        }
        $id = (int) $id;
        if ($id < 1) {
            show_404();
            return;
        }

        $application = $this->Application_model->get_application($id);

        if (!$application) {
            show_404();
            return;
        }

        $data['view'] = 'student-form';
        $data['application_edit_mode'] = true;
        $data['existing_application'] = $application;
        $this->load->view('student/template', $data);
    }
}
