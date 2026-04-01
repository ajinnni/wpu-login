<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Change_password extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('User_model');

        // cek login pakai session email (sesuai Auth.php)
        if (!$this->session->userdata('email')) {
            redirect('auth');
        }
    }

    public function index()
    {
        $data['title'] = 'Change Password';
        $data['message'] = $this->session->flashdata('message');
        $this->load->view('auth/change_password', $data);
    }

    public function process()
    {
        // ambil input sesuai view
        $old = $this->input->post('old_password');
        $new = $this->input->post('new_password1');
        $confirm = $this->input->post('new_password2');

        // cek password baru
        if ($new != $confirm) {
            $this->session->set_flashdata('message', 'Password baru tidak sama!');
            redirect('change_password');
        }

        // ambil user berdasarkan email dari session
        $user = $this->User_model->getUserByEmail(
            $this->session->userdata('email')
        );

        // cek password lama
        if (!password_verify($old, $user['password'])) {
            $this->session->set_flashdata('message', 'Password lama salah!');
            redirect('change_password');
        }

        // update password
        $this->User_model->updatePassword(
            $user['email'],
            password_hash($new, PASSWORD_DEFAULT)
        );

        $this->session->set_flashdata('message', 'Password berhasil diubah!');
        redirect('change_password');
    }
}
