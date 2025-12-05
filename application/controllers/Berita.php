<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Berita extends CI_Controller
{
    public function index()
    {
        $this->load->view('admin/v_header');
        $this->load->view('berita/v_berita');
        $this->load->view('admin/v_footer');
    }
}
