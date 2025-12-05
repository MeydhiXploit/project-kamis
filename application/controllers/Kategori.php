<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Kategori extends CI_Controller
{
    public function index()
    {
        $this->load->view('admin/v_header');
        $this->load->view('kategori/v_kategori');
        $this->load->view('admin/v_footer');
    }
}
