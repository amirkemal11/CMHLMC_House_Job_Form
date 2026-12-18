<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Application_model extends CI_Model {

    public function find_applications($cnic, $email)
    {
        $this->db->from('fcps_bds_applicant');
        $this->db->where(array(
            'deleted' => 0,
            'cnic' => $cnic,
            'email' => $email,
        ));
        $this->db->order_by('id', 'DESC');

        return $this->db->get()->result();
    }

    public function get_application($id)
    {
        return $this->db
            ->get_where('fcps_bds_applicant', array('id' => (int) $id, 'deleted' => 0))
            ->row();
    }
}
