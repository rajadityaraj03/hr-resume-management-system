<?php
defined('BASEPATH') OR exit('No direct script access allowed');

if (!function_exists('is_logged_in')) {
    function is_logged_in() {
        $CI =& get_instance();
        return $CI->session->userdata('logged_in');
    }
}

if (!function_exists('get_user_role')) {
    function get_user_role() {
        $CI =& get_instance();
        return $CI->session->userdata('role');
    }
}

if (!function_exists('has_permission')) {
    function has_permission($required_role) {
        $CI =& get_instance();
        $user_role = $CI->session->userdata('role');
        
        $permissions = array(
            'super_admin' => ['super_admin', 'hr_admin', 'viewer'],
            'hr_admin' => ['hr_admin', 'viewer'],
            'viewer' => ['viewer']
        );
        
        // Check if user has the required role or higher
        if (isset($permissions[$required_role])) {
            return in_array($user_role, $permissions[$required_role]);
        }
        
        return false;
    }
}

if (!function_exists('check_permission')) {
    function check_permission($required_role) {
        if (!has_permission($required_role)) {
            $CI =& get_instance();
            $CI->session->set_flashdata('error', 'Access denied!');
            redirect('admin/dashboard');
        }
    }
}