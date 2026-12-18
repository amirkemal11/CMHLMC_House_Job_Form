<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Application_settings {
    public function active_programs()
    {
        $ci =& get_instance();
        $programs = $ci->db->where(array('item_type' => 'program', 'enabled' => 1))->order_by('label')->get('application_form_configuration')->result_array();
        foreach ($programs as &$program) {
            $program['specialties'] = $ci->db->where(array('parent_id' => $program['id'], 'item_type' => 'specialty', 'enabled' => 1))->order_by('sort_order')->get('application_form_configuration')->result_array();
            $program['documents'] = $ci->db->where(array('parent_id' => $program['id'], 'item_type' => 'document', 'enabled' => 1))->order_by('sort_order')->get('application_form_configuration')->result_array();
        }
        unset($program);
        return $programs;
    }

    public function get()
    {
        $defaults = array('enabled' => true, 'deadline' => '2026-06-30', 'induction_no' => 7);
        $ci =& get_instance();
        $stored = $ci->db->get_where('application_form_settings', array('id' => 1))->row_array();
        if (!$stored) return $defaults;
        return array(
            'enabled' => (bool) $stored['enabled'],
            'deadline' => $stored['deadline'] ?: '',
            'induction_no' => (int) $stored['induction_no'],
        );
    }

    public function is_open()
    {
        $settings = $this->get();
        return !empty($settings['enabled']) && (empty($settings['deadline']) || date('Y-m-d') <= $settings['deadline']);
    }

    public function save($settings)
    {
        $ci =& get_instance();
        $data = array(
            'id' => 1,
            'enabled' => !empty($settings['enabled']) ? 1 : 0,
            'deadline' => $settings['deadline'] !== '' ? $settings['deadline'] : null,
            'induction_no' => (int) $settings['induction_no'],
        );
        return $ci->db->replace('application_form_settings', $data);
    }
}
