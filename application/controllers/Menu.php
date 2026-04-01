<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Menu extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Menu_model');
        $this->load->library('form_validation');
        
        // Cek login
        if (!$this->session->userdata('email')) {
            redirect('auth');
        }
    }

    // Menu Management
    public function index()
    {
        $data['title'] = 'Menu Management';
        $data['user'] = $this->db->get_where('user', [
            'email' => $this->session->userdata('email')
        ])->row_array();

        $data['menu'] = $this->db->get('user_menu')->result_array();

        $this->form_validation->set_rules('menu', 'Menu', 'required|trim');

        if ($this->form_validation->run() == false) {
            $this->load->view('templates/header', $data);
            $this->load->view('templates/sidebar', $data);
            $this->load->view('templates/topbar', $data);
            $this->load->view('menu/index', $data);  // ← GANTI INI (bukan admin/index)
            $this->load->view('templates/footer');
        } else {
            $menu_name = $this->input->post('menu', true);
            $this->db->insert('user_menu', ['menu' => $menu_name]);
            $this->session->set_flashdata('message', '<div class="alert alert-success" role="alert">New menu added!</div>');
            redirect('menu');
        }
    }

    // Submenu Management
    public function submenu()
    {
        $data['title'] = 'Submenu Management';
        $data['user'] = $this->db->get_where('user', [
            'email' => $this->session->userdata('email')
        ])->row_array();
        
        $data['menu'] = $this->db->get('user_menu')->result_array();
        $data['subMenu'] = $this->Menu_model->getSubMenu();

        $this->form_validation->set_rules('title', 'Title', 'required|trim');
        $this->form_validation->set_rules('menu_id', 'Menu', 'required');
        $this->form_validation->set_rules('url', 'URL', 'required|trim');
        $this->form_validation->set_rules('icon', 'Icon', 'required|trim');

        if ($this->form_validation->run() == false) {
            $this->load->view('templates/header', $data);
            $this->load->view('templates/sidebar', $data);
            $this->load->view('templates/topbar', $data);
            $this->load->view('menu/submenu', $data);  // ← GANTI INI (bukan admin/index)
            $this->load->view('templates/footer');
        } else {
            $data_insert = [
                'title'     => $this->input->post('title', true),
                'menu_id'   => $this->input->post('menu_id'),
                'url'       => $this->input->post('url', true),
                'icon'      => $this->input->post('icon', true),
                'is_active' => $this->input->post('is_active') ? 1 : 0
            ];
            
            $this->db->insert('user_sub_menu', $data_insert);
            $this->session->set_flashdata('message', '<div class="alert alert-success" role="alert">New submenu added!</div>');
            redirect('menu/submenu');
        }
    }

    // Edit Submenu
    public function editsubmenu()
    {
        $this->form_validation->set_rules('title', 'Title', 'required|trim');
        $this->form_validation->set_rules('menu_id', 'Menu', 'required');
        $this->form_validation->set_rules('url', 'URL', 'required|trim');
        $this->form_validation->set_rules('icon', 'Icon', 'required|trim');

        if ($this->form_validation->run() == false) {
            $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert">All fields are required!</div>');
        } else {
            $id = $this->input->post('id');
            $data = [
                'title'     => $this->input->post('title', true),
                'menu_id'   => $this->input->post('menu_id'),
                'url'       => $this->input->post('url', true),
                'icon'      => $this->input->post('icon', true),
                'is_active' => $this->input->post('is_active') ? 1 : 0
            ];
            
            $this->db->where('id', $id);
            $this->db->update('user_sub_menu', $data);
            
            $this->session->set_flashdata('message', '<div class="alert alert-success" role="alert">Submenu updated!</div>');
        }
        redirect('menu/submenu');
    }

    // Delete Submenu
    public function deletesubmenu($id)
    {
        if (empty($id) || !is_numeric($id)) {
            $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert">Invalid ID!</div>');
        } else {
            $this->db->where('id', $id);
            $this->db->delete('user_sub_menu');
            $this->session->set_flashdata('message', '<div class="alert alert-success" role="alert">Submenu deleted!</div>');
        }
        redirect('menu/submenu');
    }
}