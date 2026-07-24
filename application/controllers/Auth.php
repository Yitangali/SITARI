<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->load->model('User_model');
	}

	// Halaman awal: form login
	public function index()
	{
		if ($this->session->userdata('logged_in')) {
			redirect('home');
			return;
		}

		$data['error'] = $this->session->flashdata('error');
		$this->load->view('auth/login', $data);
	}

	public function login()
	{
		$this->form_validation->set_rules('username', 'Username', 'required|trim');
		$this->form_validation->set_rules('password', 'Password', 'required');

		if ($this->form_validation->run() === FALSE) {
			$this->session->set_flashdata('error', 'Username dan password wajib diisi.');
			redirect('login');
			return;
		}

		$username = $this->input->post('username', TRUE);
		$password = $this->input->post('password', TRUE);

		$user = $this->User_model->get_by_username($username);

		if (!$user || !password_verify($password, $user['password'])) {
			$this->session->set_flashdata('error', 'Username atau password salah.');
			redirect('login');
			return;
		}

		$this->session->set_userdata(array(
			'logged_in' => TRUE,
			'id_user'   => $user['id_user'],
			'nama'      => $user['nama'],
			'username'  => $user['username'],
			'role'      => $user['role'],
		));

		redirect('home');
	}

	public function logout()
	{
		$this->session->sess_destroy();
		redirect('login');
	}
}
