<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Home extends MY_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->load->model('Peminjaman_model');
	}

	public function index()
	{
		$data = $this->data;
		$data['title'] = 'Home';
		// Tabel kanan: daftar aset yang sedang dipinjam beserta datetime mulai-selesai
		$data['sedang_dipinjam'] = $this->Peminjaman_model->get_sedang_dipinjam();

		$this->load->view('templates/header', $data);
		$this->load->view('home/index', $data);
		$this->load->view('templates/footer', $data);
	}
}
