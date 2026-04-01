<?php
defined('BASEPATH') OR exit('No direct script access allowed');

// Cek apakah user sudah login
function is_logged_in()
{
    $ci =& get_instance();
    
    if (!$ci->session->userdata('email')) {
        redirect('auth');
    }
}

// Cek akses menu berdasarkan role
function check_access($role_id, $menu_id)
{
    $ci =& get_instance();
    $ci->db->where('role_id', $role_id);
    $ci->db->where('menu_id', $menu_id);
    $result = $ci->db->get('user_access_menu');
    
    if ($result->num_rows() > 0) {
        return "checked='checked'";
    }
}