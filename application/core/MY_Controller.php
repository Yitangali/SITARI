<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Base controller: memastikan user sudah login.
 * Semua controller yang butuh login (selain Auth) meng-extend class ini.
 */
class MY_Controller extends CI_Controller
{
	protected $user;

	public function __construct()
	{
		parent::__construct();

		if (!$this->session->userdata('logged_in')) {
			redirect('login');
			exit;
		}

		$this->user = array(
			'id_user'  => $this->session->userdata('id_user'),
			'nama'     => $this->session->userdata('nama'),
			'username' => $this->session->userdata('username'),
			'role'     => $this->session->userdata('role'),
		);

		// Selalu tersedia di semua view yang extend controller ini
		$this->data['user'] = $this->user;
	}
}

/**
 * Khusus controller/aksi yang hanya boleh diakses admin (mis. Kelola User,
 * Kelola Aset - tambah/edit/hapus).
 */
class Admin_Controller extends MY_Controller
{
	public function __construct()
	{
		parent::__construct();

		if ($this->user['role'] !== 'admin') {
			show_error('Anda tidak memiliki akses ke halaman ini (khusus Admin).', 403, 'Akses Ditolak');
		}
	}
}
