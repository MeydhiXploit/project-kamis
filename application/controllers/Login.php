<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Login extends CI_Controller
{
    public function index()
    {
        $data['judul'] = 'Panel Login';
        $this->load->view('login/v_login', $data);
    }
    public function prosesLogin()
    {
        $username = $this->input->post('username');
        $password = md5($this->input->post('password'));
        $cek_user = $this->db->query("SELECT * FROM tbl_login WHERE username = '$username' and password = '$password'");
        if ($cek_user->num_rows() != 0) {
            $row = $cek_user->row();
            if ($row->hak_akses == 'admin') {
                $data = array(
                    'hak_akses' => $row->hak_akses,
                    'username' => $row->username
                );
                $this->session->set_userdata($data);
                redirect('admin');
            } else {
                echo 'user';
            }
        } else {
            echo 'Username dan password salah !';
        }
    }
}
