<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {

    public function index()
    {
        if (!$this->session->userdata('user_id')) {
            redirect('auth/login');
        }
        // $data['title'] = "Dashboard";

        // $this->load->view('layouts/header', $data);
        // $this->load->view('layouts/sidebar');
        $this->load->view('dashboard');
        // $this->load->view('layouts/footer');
    }
}
