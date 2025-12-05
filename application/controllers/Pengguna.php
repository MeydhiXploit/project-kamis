<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Pengguna extends CI_Controller
{
    public function index()
    {
        $this->load->view('admin/v_header');
        $this->load->view('pengguna/v_pengguna');
        $this->load->view('admin/v_footer');
    }
}
