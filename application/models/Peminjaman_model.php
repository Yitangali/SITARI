<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Peminjaman_model extends CI_Model
{
	protected $table = 'peminjaman';

	public function get_all($status = null)
	{
		$this->db->select('peminjaman.*, peminjam.nama AS nama_peminjam, peminjam.no_hp');
		$this->db->from('peminjaman');
		$this->db->join('peminjam', 'peminjam.id_peminjam = peminjaman.id_peminjam');
		if ($status) {
			$this->db->where('peminjaman.status', $status);
		}
		$this->db->order_by('peminjaman.datetime_mulai', 'DESC');
		return $this->db->get()->result_array();
	}

	// Untuk tabel di sisi kanan halaman Home: aset yang sedang dipinjam
	public function get_sedang_dipinjam()
	{
		$this->db->select('peminjaman.id_pinjam, peminjaman.datetime_mulai, peminjaman.datetime_selesai,
			peminjaman.status, peminjam.nama AS nama_peminjam, aset.nama_aset, peminjaman_detail.jumlah,
			peminjaman_detail.biaya_rp');
		$this->db->from('peminjaman');
		$this->db->join('peminjam', 'peminjam.id_peminjam = peminjaman.id_peminjam');
		$this->db->join('peminjaman_detail', 'peminjaman_detail.id_pinjam = peminjaman.id_pinjam');
		$this->db->join('aset', 'aset.id_aset = peminjaman_detail.id_aset');
		$this->db->where('peminjaman.status', 'dipinjam');
		$this->db->order_by('peminjaman.datetime_mulai', 'ASC');
		return $this->db->get()->result_array();
	}

	public function get_by_id($id_pinjam)
	{
		$this->db->select('peminjaman.*, peminjam.nama AS nama_peminjam, peminjam.alamat, peminjam.no_hp');
		$this->db->from('peminjaman');
		$this->db->join('peminjam', 'peminjam.id_peminjam = peminjaman.id_peminjam');
		$this->db->where('peminjaman.id_pinjam', $id_pinjam);
		return $this->db->get()->row_array();
	}

	public function get_detail($id_pinjam)
	{
		$this->db->select('peminjaman_detail.*, aset.nama_aset, aset.kode_aset, aset_kategori.nama_kategori');
		$this->db->from('peminjaman_detail');
		$this->db->join('aset', 'aset.id_aset = peminjaman_detail.id_aset');
		$this->db->join('aset_kategori', 'aset_kategori.id_kategori = aset.id_kategori');
		$this->db->where('peminjaman_detail.id_pinjam', $id_pinjam);
		return $this->db->get()->result_array();
	}

	// Buat Peminjaman: simpan header peminjaman, kembalikan id_pinjam baru
	public function insert($data)
	{
		$this->db->insert($this->table, $data);
		return $this->db->insert_id();
	}

	public function insert_detail($data)
	{
		return $this->db->insert('peminjaman_detail', $data);
	}

	public function update_status($id_pinjam, $status)
	{
		$this->db->where('id_pinjam', $id_pinjam);
		return $this->db->update($this->table, array('status' => $status));
	}

	// Input Pengembalian: tandai selesai & catat waktu kembali aktual
	public function set_dikembalikan($id_pinjam, $datetime_selesai = null)
	{
		$data = array('status' => 'dikembalikan');
		if ($datetime_selesai) {
			$data['datetime_selesai'] = $datetime_selesai;
		}
		$this->db->where('id_pinjam', $id_pinjam);
		return $this->db->update($this->table, $data);
	}

	public function delete($id_pinjam)
	{
		$this->db->delete('peminjaman_detail', array('id_pinjam' => $id_pinjam));
		return $this->db->delete($this->table, array('id_pinjam' => $id_pinjam));
	}
}