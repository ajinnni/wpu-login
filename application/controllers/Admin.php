<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        // Load helper untuk cek login & akses
        $this->load->helper('auth_helper');

        // Pastikan login dan role admin
        is_logged_in(); // cek login & hanya admin (role_id = 1)

        // Load library & model jika diperlukan
        $this->load->library('session');
        $this->load->database();
    }

    // Dashboard Admin
    public function index()
    {
        $data['title'] = 'Dashboard';
        $data['user'] = $this->db->get_where('user', [
            'email' => $this->session->userdata('email')
        ])->row_array();

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('templates/topbar', $data);
        $this->load->view('admin/index', $data);
        $this->load->view('templates/footer');
    }

    // Role Management
    public function role()
    {
        $data['title'] = 'Role';
        $data['user'] = $this->db->get_where('user', [
            'email' => $this->session->userdata('email')
        ])->row_array();

        $data['role'] = $this->db->get('user_role')->result_array();

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('templates/topbar', $data);
        $this->load->view('admin/role', $data);
        $this->load->view('templates/footer');
    } 

    // Role Access
    public function roleaccess($role_id)
    {
        $data['title'] = 'Role Access';
        $data['user'] = $this->db->get_where('user', [
            'email' => $this->session->userdata('email')
        ])->row_array();

        $data['role'] = $this->db->get_where('user_role', ['id' => $role_id])->row_array();

        // Jangan tampilkan menu dashboard
        $this->db->where('id !=', 1);
        $data['menu'] = $this->db->get('user_menu')->result_array();

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('templates/topbar', $data);
        $this->load->view('admin/role-access', $data);
        $this->load->view('templates/footer');
    }

    // Tambah Role
    public function addrole()
    {
        $nama = $this->input->post('nama', true);
        $this->db->insert('user_role', ['nama' => $nama]);
        $this->session->set_flashdata('message', '<div class="alert alert-success">New role added!</div>');
        redirect('admin/role');
    }

    // Edit Role
    public function editrole()
    {
        $id = $this->input->post('id');
        $nama = $this->input->post('nama', true);

        $this->db->set('nama', $nama);
        $this->db->where('id', $id);
        $this->db->update('user_role');

        $this->session->set_flashdata('message', '<div class="alert alert-success">Role updated!</div>');
        redirect('admin/role');
    }

    // Delete Role
    public function deleterole($id)
    {
        $this->db->where('id', $id);
        $this->db->delete('user_role');
        $this->session->set_flashdata('message', '<div class="alert alert-success" role="alert">Role deleted!</div>');
        redirect('admin/role');
    }

    // Change Access (AJAX)
    public function changeaccess()
    {
        $menu_id = $this->input->post('menuId');
        $role_id = $this->input->post('roleId');

        $data = [
            'role_id' => $role_id,
            'menu_id' => $menu_id
        ];

        $result = $this->db->get_where('user_access_menu', $data);

        if ($result->num_rows() < 1) {
            $this->db->insert('user_access_menu', $data); // berikan akses
        } else {
            $this->db->delete('user_access_menu', $data); // cabut akses
        }

        $t . his->session->set_flashdata('message', '<div class="alert alert-success" role="alert">Access Changed!</div>');
    }
}