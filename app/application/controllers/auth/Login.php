<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Login extends CI_Controller {

    public function __construct()
    {
        parent::__construct();

        $this->load->library('form_validation');
    }

    public function index()
    {
        if ($this->session->userdata('user_id')) {
            redirect('dashboard');
        }
        // $data['title'] = "Dashboard";

        // $this->load->view('layouts/header', $data);
        // $this->load->view('layouts/sidebar');
        $this->load->view('auth/login');
        // $this->load->view('layouts/footer');
    }

    public function login()
    {
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
        $this->form_validation->set_rules('password', 'Password', 'required');
        
        if ($this->form_validation->run() == false) {
            $data['title'] = 'Login';
            $data['errors'] = $this->form_validation->error_array();    
            $this->load->view('auth/login', $data);
        } else {
            $data = $this->input->post();
            $this->db->where('email', $data['email']);
            $user = $this->db->get('users')->row_array();
            if ($user) {
                if (password_verify($data['password'], $user['password'])) {
                    $this->session->set_userdata('user_id', $user['id']);
                    $this->session->set_flashdata('success', 'Login successful');
                    redirect('dashboard');
                } else {
                    $this->session->set_flashdata('error', 'Invalid password');
                    $data['title'] = 'Login';
                    $data['errors'] = $this->form_validation->error_array();    
                    $this->load->view('auth/login', $data);
                }
            } else {
                $this->session->set_flashdata('error', 'Invalid email');
                $data['title'] = 'Login';
                $data['errors'] = $this->form_validation->error_array();    
                $this->load->view('auth/login', $data);
            }
        }
    }

    public function logout()
    {
        $this->session->unset_userdata('user_id');
        $this->session->set_flashdata('success', 'Logout successful');
        redirect('auth/login');
    }
}
