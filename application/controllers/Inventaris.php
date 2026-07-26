<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Fitur Inventaris (Kelola Aset / Lihat Aset).
 * Operator: hanya bisa melihat (Lihat Aset).
 * Admin: bisa tambah, ubah, hapus (Kelola Aset).
 */
class Inventaris extends MY_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->load->model('Aset_model');
	}

	private function cek_admin()
	{
		if ($this->user['role'] !== 'admin') {
			show_error('Anda tidak memiliki akses untuk mengelola aset (khusus Admin).', 403, 'Akses Ditolak');
		}
	}

	public function index()
	{
		$data = $this->data;
		$data['title'] = 'Inventaris Aset';

		$filters = array(
			'id_kategori' => $this->input->get('id_kategori'),
			'keyword'     => $this->input->get('keyword'),
		);
		$data['aset']     = $this->Aset_model->get_all($filters);
		$data['kategori'] = $this->Aset_model->get_kategori();
		$data['filters']  = $filters;

		$this->load->view('templates/header', $data);
		$this->load->view('inventaris/index', $data);
		$this->load->view('templates/footer', $data);
	}

	public function create()
	{
		$this->cek_admin();

		$data = $this->data;
		$data['title']    = 'Tambah Aset';
		$data['kategori'] = $this->Aset_model->get_kategori();
		$data['lokasi']   = $this->Aset_model->get_lokasi();
		$data['kondisi']  = $this->Aset_model->get_kondisi();
		$data['aset']     = null;

		$this->load->view('templates/header', $data);
		$this->load->view('inventaris/form', $data);
		$this->load->view('templates/footer', $data);
	}

	// Dipanggil via AJAX dari form tambah aset untuk menampilkan preview kode otomatis
	public function preview_kode($id_kategori)
	{
		$this->cek_admin();

		$kode = $this->Aset_model->generate_kode($id_kategori);

		$this->output
			->set_content_type('application/json')
			->set_output(json_encode(array('kode' => $kode)));
	}

	public function store()
	{
		$this->cek_admin();

		$this->form_validation->set_rules('nama_aset', 'Nama Aset', 'required|trim');
		$this->form_validation->set_rules('id_kategori', 'Kategori', 'required');
		$this->form_validation->set_rules('id_lokasi', 'Lokasi', 'required');
		$this->form_validation->set_rules('id_kondisi', 'Kondisi', 'required');
		$this->form_validation->set_rules('jumlah_total', 'Jumlah Total', 'required|numeric');

		if ($this->form_validation->run() === FALSE) {
			$this->session->set_flashdata('error', validation_errors());
			redirect('inventaris/tambah');
			return;
		}

		$id_kategori = $this->input->post('id_kategori', TRUE);
		$kode_aset = $this->Aset_model->generate_kode($id_kategori);

		if (!$kode_aset) {
			$this->session->set_flashdata('error', 'Kategori tidak valid, kode aset gagal dibuat.');
			redirect('inventaris/tambah');
			return;
		}

		$jumlah_total = (int) $this->input->post('jumlah_total', TRUE);

		$data = array(
			'kode_aset'       => $kode_aset,
			'nama_aset'       => $this->input->post('nama_aset', TRUE),
			'id_kategori'     => $id_kategori,
			'id_lokasi'       => $this->input->post('id_lokasi', TRUE),
			'id_kondisi'      => $this->input->post('id_kondisi', TRUE),
			'jumlah_total'    => $jumlah_total,
			'jumlah_tersedia' => $jumlah_total,
			'tahun_perolehan' => $this->input->post('tahun_perolehan', TRUE) ?: NULL,
			'sumber_dana'     => $this->input->post('sumber_dana', TRUE) ?: NULL,
			'harga'           => $this->input->post('harga', TRUE) ?: NULL,
			'keterangan'      => $this->input->post('keterangan', TRUE) ?: NULL,
			'bisa_dipinjam'   => $this->input->post('bisa_dipinjam') ? 1 : 0,
		);

		$this->Aset_model->insert($data);
		$this->session->set_flashdata('success', 'Aset berhasil ditambahkan dengan kode ' . $kode_aset . '.');
		redirect('inventaris');
	}

	public function edit($id_aset)
	{
		$this->cek_admin();

		$aset = $this->Aset_model->get_by_id($id_aset);
		if (!$aset) {
			show_404();
			return;
		}

		$data = $this->data;
		$data['title']    = 'Ubah Aset';
		$data['kategori'] = $this->Aset_model->get_kategori();
		$data['lokasi']   = $this->Aset_model->get_lokasi();
		$data['kondisi']  = $this->Aset_model->get_kondisi();
		$data['aset']     = $aset;

		$this->load->view('templates/header', $data);
		$this->load->view('inventaris/form', $data);
		$this->load->view('templates/footer', $data);
	}

	public function update($id_aset)
	{
		$this->cek_admin();

		$aset = $this->Aset_model->get_by_id($id_aset);
		if (!$aset) {
			show_404();
			return;
		}

		$this->form_validation->set_rules('nama_aset', 'Nama Aset', 'required|trim');
		$this->form_validation->set_rules('id_kategori', 'Kategori', 'required');
		$this->form_validation->set_rules('id_lokasi', 'Lokasi', 'required');
		$this->form_validation->set_rules('id_kondisi', 'Kondisi', 'required');
		$this->form_validation->set_rules('jumlah_total', 'Jumlah Total', 'required|numeric');

		if ($this->form_validation->run() === FALSE) {
			$this->session->set_flashdata('error', validation_errors());
			redirect('inventaris/edit/' . $id_aset);
			return;
		}

		$jumlah_total_baru = (int) $this->input->post('jumlah_total', TRUE);
		// Selisih penambahan/pengurangan jumlah_total ikut menyesuaikan jumlah_tersedia
		$selisih = $jumlah_total_baru - (int) $aset['jumlah_total'];
		$jumlah_tersedia_baru = max(0, (int) $aset['jumlah_tersedia'] + $selisih);

		$data = array(
			// kode_aset sengaja tidak diubah - tetap mengikuti kode yang sudah dibuat otomatis saat aset ditambahkan
			'nama_aset'       => $this->input->post('nama_aset', TRUE),
			'id_kategori'     => $this->input->post('id_kategori', TRUE),
			'id_lokasi'       => $this->input->post('id_lokasi', TRUE),
			'id_kondisi'      => $this->input->post('id_kondisi', TRUE),
			'jumlah_total'    => $jumlah_total_baru,
			'jumlah_tersedia' => $jumlah_tersedia_baru,
			'tahun_perolehan' => $this->input->post('tahun_perolehan', TRUE) ?: NULL,
			'sumber_dana'     => $this->input->post('sumber_dana', TRUE) ?: NULL,
			'harga'           => $this->input->post('harga', TRUE) ?: NULL,
			'keterangan'      => $this->input->post('keterangan', TRUE) ?: NULL,
			'bisa_dipinjam'   => $this->input->post('bisa_dipinjam') ? 1 : 0,
		);

		$this->Aset_model->update($id_aset, $data);
		$this->session->set_flashdata('success', 'Aset berhasil diperbarui.');
		redirect('inventaris');
	}

	public function delete($id_aset)
	{
		$this->cek_admin();

		$this->Aset_model->delete($id_aset);
		$this->session->set_flashdata('success', 'Aset berhasil dihapus.');
		redirect('inventaris');
	}
}
