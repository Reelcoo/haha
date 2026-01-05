<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Register extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->helper(array('url','form'));
        $this->load->library(array('session','form_validation'));
        $this->load->database();
    }

    public function index()
    {
        if($this->session->userdata('status') == "login"){
            redirect('wisata');
        }
        $this->load->view('register_view');
    }

    public function process()
    {
        // Ambil role dari form (default user)
        $role = $this->input->post('role') ? $this->input->post('role') : 'user';

        $this->form_validation->set_rules('username','Username','required|alpha_numeric');
        $this->form_validation->set_rules('password','Password','required|min_length[4]');
        $this->form_validation->set_rules('passconf','Password Confirmation','required|matches[password]');

        if ($this->form_validation->run() == FALSE) {
            $this->load->view('register_view');
            return;
        }

        $username = $this->input->post('username');

        // cek unique username
        $exists = $this->db->get_where('users', ['username' => $username])->row_array();
        if ($exists) {
            $this->session->set_flashdata('pesan', 'Username sudah digunakan.');
            $this->load->view('register_view');
            return;
        }

        // jika memilih admin, wajib memasukkan token yang sesuai
        if ($role === 'admin') {
            $token = $this->input->post('admintoken');
            $required_token = '12345';
            if ($token !== $required_token) {
                $this->session->set_flashdata('pesan', 'Token admin tidak valid.');
                $this->load->view('register_view');
                return;
            }
        } else {
            $role = 'user';
        }

        $data = array(
            'username' => $username,
            'password' => $this->input->post('password'),
            'role'     => $role
        );

        $this->db->insert('users', $data);

        $this->session->set_flashdata('pesan', 'Registrasi berhasil. Silakan login.');
        redirect('login');
    }

}
