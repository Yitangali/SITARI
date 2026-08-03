<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Fitur Peminjaman. Mencakup use case:
 * - Input Data Peminjaman (data peminjam / biodata peminjam)
 * - Buat Peminjaman (transaksi pinjam: pilih peminjam + aset)
 * - Update Status (menunggu -> dipinjam -> dikembalikan)
 * - Input Pengembalian
 * - Cetak Surat tanda pinjam/kembali
 */
class Peminjaman extends MY_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->load->model('Peminjaman_model');
		$this->load->model('Peminjam_model');
		$this->load->model('Aset_model');
	}

	// Daftar semua transaksi peminjaman
	public function index()
	{
		$data = $this->data;
		$data['title'] = 'Peminjaman';
		$data['status'] = $this->input->get('status');
		$data['list']   = $this->Peminjaman_model->get_all($data['status']);

		$this->load->view('templates/header', $data);
		$this->load->view('peminjaman/index', $data);
		$this->load->view('templates/footer', $data);
	}

	// Detail 1 transaksi + daftar aset yang dipinjam
	public function detail($id_pinjam)
	{
		$pinjam = $this->Peminjaman_model->get_by_id($id_pinjam);
		if (!$pinjam) {
			show_404();
			return;
		}

		$data = $this->data;
		$data['title']  = 'Detail Peminjaman';
		$data['pinjam'] = $pinjam;
		$data['detail'] = $this->Peminjaman_model->get_detail($id_pinjam);

		$this->load->view('templates/header', $data);
		$this->load->view('peminjaman/detail', $data);
		$this->load->view('templates/footer', $data);
	}

	// ---------- Input Data Peminjaman (biodata peminjam) ----------

	public function peminjam_index()
	{
		$data = $this->data;
		$data['title']    = 'Data Peminjam';
		$data['keyword']  = $this->input->get('keyword');
		$data['peminjam'] = $this->Peminjam_model->get_all($data['keyword']);

		$this->load->view('templates/header', $data);
		$this->load->view('peminjaman/peminjam_index', $data);
		$this->load->view('templates/footer', $data);
	}

	public function peminjam_create()
	{
		$data = $this->data;
		$data['title'] = 'Tambah Data Peminjam';

		$this->load->view('templates/header', $data);
		$this->load->view('peminjaman/peminjam_form', $data);
		$this->load->view('templates/footer', $data);
	}

	public function peminjam_store()
	{
		$this->form_validation->set_rules('nama', 'Nama', 'required|trim');
		$this->form_validation->set_rules('no_hp', 'No HP', 'required|trim');

		if ($this->form_validation->run() === FALSE) {
			$this->session->set_flashdata('error', validation_errors());
			redirect('peminjaman/peminjam/tambah');
			return;
		}

		$data = array(
			'nama'   => $this->input->post('nama', TRUE),
			'alamat' => $this->input->post('alamat', TRUE) ?: NULL,
			'no_hp'  => $this->input->post('no_hp', TRUE),
		);

		$this->Peminjam_model->insert($data);
		$this->session->set_flashdata('success', 'Data peminjam berhasil disimpan.');
		redirect('peminjaman/peminjam');
	}

	// ---------- Buat Peminjaman (transaksi) ----------

	public function create()
	{
		$data = $this->data;
		$data['title']    = 'Buat Peminjaman';
		$data['peminjam'] = $this->Peminjam_model->get_all();
		$data['aset']     = $this->Aset_model->get_available();

		$this->load->view('templates/header', $data);
		$this->load->view('peminjaman/create', $data);
		$this->load->view('templates/footer', $data);
	}

	public function store()
	{
		$this->form_validation->set_rules('id_peminjam', 'Peminjam', 'required');
		$this->form_validation->set_rules('datetime_mulai', 'Waktu Mulai', 'required');
		$this->form_validation->set_rules('datetime_selesai', 'Waktu Selesai', 'required');

		$id_aset_list = $this->input->post('id_aset');
		$jumlah_list  = $this->input->post('jumlah');
		$biaya_list   = $this->input->post('biaya_rp');

		if ($this->form_validation->run() === FALSE || empty($id_aset_list)) {
			$this->session->set_flashdata('error', empty($id_aset_list)
				? 'Pilih minimal satu aset yang ingin dipinjam.'
				: validation_errors());
			redirect('peminjaman/tambah');
			return;
		}

		$header = array(
			'id_peminjam'      => $this->input->post('id_peminjam', TRUE),
			'datetime_mulai'   => $this->input->post('datetime_mulai', TRUE),
			'datetime_selesai' => $this->input->post('datetime_selesai', TRUE),
			'status'           => 'menunggu',
		);

		$id_pinjam = $this->Peminjaman_model->insert($header);

		foreach ($id_aset_list as $i => $id_aset) {
			$jumlah = isset($jumlah_list[$i]) ? (int) $jumlah_list[$i] : 1;
			if ($jumlah < 1) {
				$jumlah = 1;
			}
			$biaya_rp = isset($biaya_list[$i]) ? (int) $biaya_list[$i] : 0;

			$this->Peminjaman_model->insert_detail(array(
				'id_pinjam' => $id_pinjam,
				'id_aset'   => $id_aset,
				'jumlah'    => $jumlah,
				'biaya_rp'  => $biaya_rp,
			));
		}

		$this->session->set_flashdata('success', 'Peminjaman berhasil dibuat dengan status "menunggu".');
		redirect('peminjaman/detail/' . $id_pinjam);
	}

	// ---------- Update Status ----------

	public function update_status($id_pinjam)
	{
		$pinjam = $this->Peminjaman_model->get_by_id($id_pinjam);
		if (!$pinjam) {
			show_404();
			return;
		}

		$status_baru = $this->input->post('status');
		$status_valid = array('menunggu', 'dipinjam', 'dikembalikan');

		if (!in_array($status_baru, $status_valid, TRUE)) {
			$this->session->set_flashdata('error', 'Status tidak valid.');
			redirect('peminjaman/detail/' . $id_pinjam);
			return;
		}

		$status_lama = $pinjam['status'];
		$detail = $this->Peminjaman_model->get_detail($id_pinjam);

		// menunggu -> dipinjam : kurangi stok tersedia
		if ($status_lama !== 'dipinjam' && $status_baru === 'dipinjam') {
			foreach ($detail as $d) {
				$this->Aset_model->kurangi_stok($d['id_aset'], $d['jumlah']);
			}
		}

		// dipinjam -> dikembalikan (lewat form Update Status) : kembalikan stok
		if ($status_lama === 'dipinjam' && $status_baru === 'dikembalikan') {
			foreach ($detail as $d) {
				$this->Aset_model->tambah_stok($d['id_aset'], $d['jumlah']);
			}
		}

		$this->Peminjaman_model->update_status($id_pinjam, $status_baru);
		$this->session->set_flashdata('success', 'Status peminjaman berhasil diperbarui menjadi "' . $status_baru . '".');

		// Otomatis arahkan ke surat jika status jadi dipinjam/dikembalikan
		if (in_array($status_baru, array('dipinjam', 'dikembalikan'), TRUE)) {
			redirect('peminjaman/surat/' . $id_pinjam);
			return;
		}

		redirect('peminjaman/detail/' . $id_pinjam);
	}

	// ---------- Input Pengembalian ----------

	public function kembalikan($id_pinjam)
	{
		$pinjam = $this->Peminjaman_model->get_by_id($id_pinjam);
		if (!$pinjam) {
			show_404();
			return;
		}

		if ($pinjam['status'] !== 'dipinjam') {
			$this->session->set_flashdata('error', 'Hanya peminjaman berstatus "dipinjam" yang bisa diproses pengembaliannya.');
			redirect('peminjaman/detail/' . $id_pinjam);
			return;
		}

		$detail = $this->Peminjaman_model->get_detail($id_pinjam);
		foreach ($detail as $d) {
			$this->Aset_model->tambah_stok($d['id_aset'], $d['jumlah']);
		}

		$waktu_kembali = $this->input->post('waktu_kembali') ?: date('Y-m-d H:i:s');
		$this->Peminjaman_model->set_dikembalikan($id_pinjam, $waktu_kembali);

		$this->session->set_flashdata('success', 'Pengembalian berhasil dicatat.');
		redirect('peminjaman/surat/' . $id_pinjam);
	}

	// ---------- Cetak Surat tanda pinjam/kembali ----------

	public function surat($id_pinjam)
	{
		$pinjam = $this->Peminjaman_model->get_by_id($id_pinjam);
		if (!$pinjam) {
			show_404();
			return;
		}

		$data = $this->data;
		$data['title']  = 'Surat Tanda ' . ($pinjam['status'] === 'dikembalikan' ? 'Kembali' : 'Pinjam');
		$data['pinjam'] = $pinjam;
		$data['detail'] = $this->Peminjaman_model->get_detail($id_pinjam);
		$data['tanggal_cetak'] = date('d-m-Y');

		// Surat hanya relevan untuk status dipinjam / dikembalikan
		if (!in_array($pinjam['status'], array('dipinjam', 'dikembalikan'), TRUE)) {
			$this->session->set_flashdata('error', 'Surat hanya tersedia untuk status "dipinjam" atau "dikembalikan".');
			redirect('peminjaman/detail/' . $id_pinjam);
			return;
		}

		// Halaman surat berdiri sendiri (siap print), tanpa header/footer aplikasi
		$this->load->view('peminjaman/surat', $data);
	}
}