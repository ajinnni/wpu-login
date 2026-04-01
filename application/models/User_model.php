<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_model extends CI_Model
{
    // Ambil user berdasarkan email
    public function getUserByEmail($email)
    {
        return $this->db->get_where('user', ['email' => $email])->row_array();
    }

    // Ambil user berdasarkan ID
    public function getUserById($id)
    {
        return $this->db->get_where('user', ['id' => $id])->row_array();
    }

    // Insert user baru
    public function insertUser($data)
    {
        $this->db->insert('user', $data);
    }

    // Update password berdasarkan email
    public function updatePassword($email, $password)
    {
        $this->db->where('email', $email);
        $this->db->update('user', ['password' => $password]);
    }

    // Optional: update password berdasarkan ID
    public function updatePasswordById($id, $password)
    {
        $this->db->where('id', $id);
        $this->db->update('user', ['password' => $password]);
    }
}
