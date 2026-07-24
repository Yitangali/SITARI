<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Fitur Kelola User - khusus Admin.
 */
class User extends Admin_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->load->model('User_model');
	}

	public function index()
	{
		$data = $this->data;
		$data['title'] = 'Kelola User';
		$data['users'] = $this->User_model->get_all();

		$this->load->view('templates/header', $data);
		$this->load->view('user/index', $data);
		$this->load->view('templates/footer', $data);
	}

	public function create()
	{
		$data = $this->data;
		$data['title'] = 'Tambah User';
		$data['edit_user'] = null;

		$this->load->view('templates/header', $data);
		$this->load->view('user/form', $data);
		$this->load->view('templates/footer', $data);
	}

	public function store()
	{
		$this->form_validation->set_rules('nama', 'Nama', 'required|trim');
		$this->form_validation->set_rules('username', 'Username', 'required|trim');
		$this->form_validation->set_rules('password', 'Password', 'required|min_length[6]');
		$this->form_validation->set_rules('role', 'Role', 'required|in_list[admin,operator]');

		if ($this->form_validation->run() === FALSE) {
			$this->session->set_flashdata('error', validation_errors());
			redirect('user/tambah');
			return;
		}

		if ($this->User_model->username_exists($this->input->post('username', TRUE))) {
			$this->session->set_flashdata('error', 'Username sudah digunakan.');
			redirect('user/tambah');
			return;
		}

		$data = array(
			'nama'     => $this->input->post('nama', TRUE),
			'username' => $this->input->post('username', TRUE),
			'password' => password_hash($this->input->post('password'), PASSWORD_BCRYPT),
			'role'     => $this->input->post('role', TRUE),
		);

		$this->User_model->insert($data);
		$this->session->set_flashdata('success', 'User berhasil ditambahkan.');
		redirect('user');
	}

	public function edit($id_user)
	{
		$edit_user = $this->User_model->get_by_id($id_user);
		if (!$edit_user) {
			show_404();
			return;
		}

		$data = $this->data;
		$data['title']     = 'Ubah User';
		$data['edit_user'] = $edit_user;

		$this->load->view('templates/header', $data);
		$this->load->view('user/form', $data);
		$this->load->view('templates/footer', $data);
	}

	public function update($id_user)
	{
		$edit_user = $this->User_model->get_by_id($id_user);
		if (!$edit_user) {
			show_404();
			return;
		}

		$this->form_validation->set_rules('nama', 'Nama', 'required|trim');
		$this->form_validation->set_rules('username', 'Username', 'required|trim');
		$this->form_validation->set_rules('role', 'Role', 'required|in_list[admin,operator]');

		if ($this->form_validation->run() === FALSE) {
			$this->session->set_flashdata('error', validation_errors());
			redirect('user/edit/' . $id_user);
			return;
		}

		if ($this->User_model->username_exists($this->input->post('username', TRUE), $id_user)) {
			$this->session->set_flashdata('error', 'Username sudah digunakan user lain.');
			redirect('user/edit/' . $id_user);
			return;
		}

		$data = array(
			'nama'     => $this->input->post('nama', TRUE),
			'username' => $this->input->post('username', TRUE),
			'role'     => $this->input->post('role', TRUE),
		);

		$password_baru = $this->input->post('password');
		if (!empty($password_baru)) {
			$data['password'] = password_hash($password_baru, PASSWORD_BCRYPT);
		}

		$this->User_model->update($id_user, $data);
		$this->session->set_flashdata('success', 'User berhasil diperbarui.');
		redirect('user');
	}

	public function delete($id_user)
	{
		if ((int) $id_user === (int) $this->user['id_user']) {
			$this->session->set_flashdata('error', 'Tidak bisa menghapus akun sendiri yang sedang login.');
			redirect('user');
			return;
		}

		$this->User_model->delete($id_user);
		$this->session->set_flashdata('success', 'User berhasil dihapus.');
		redirect('user');
	}
}
