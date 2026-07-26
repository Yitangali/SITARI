<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Aset_model extends CI_Model
{
	protected $table = 'aset';

	public function get_all($filters = array())
	{
		$this->db->select('aset.*, aset_kategori.nama_kategori, aset_lokasi.nama_lokasi, aset_kondisi.nama_kondisi');
		$this->db->from('aset');
		$this->db->join('aset_kategori', 'aset_kategori.id_kategori = aset.id_kategori');
		$this->db->join('aset_lokasi', 'aset_lokasi.id_lokasi = aset.id_lokasi');
		$this->db->join('aset_kondisi', 'aset_kondisi.id_kondisi = aset.id_kondisi');

		if (!empty($filters['id_kategori'])) {
			$this->db->where('aset.id_kategori', $filters['id_kategori']);
		}
		if (!empty($filters['keyword'])) {
			$this->db->group_start();
			$this->db->like('aset.nama_aset', $filters['keyword']);
			$this->db->or_like('aset.kode_aset', $filters['keyword']);
			$this->db->group_end();
		}

		$this->db->order_by('aset.nama_aset', 'ASC');
		return $this->db->get()->result_array();
	}

	public function get_by_id($id_aset)
	{
		$this->db->select('aset.*, aset_kategori.nama_kategori, aset_lokasi.nama_lokasi, aset_kondisi.nama_kondisi');
		$this->db->from('aset');
		$this->db->join('aset_kategori', 'aset_kategori.id_kategori = aset.id_kategori');
		$this->db->join('aset_lokasi', 'aset_lokasi.id_lokasi = aset.id_lokasi');
		$this->db->join('aset_kondisi', 'aset_kondisi.id_kondisi = aset.id_kondisi');
		$this->db->where('aset.id_aset', $id_aset);
		return $this->db->get()->row_array();
	}

	// Aset yang bisa dipinjam & masih tersedia (untuk form Buat Peminjaman)
	public function get_available()
	{
		$this->db->select('aset.*, aset_kategori.nama_kategori');
		$this->db->from('aset');
		$this->db->join('aset_kategori', 'aset_kategori.id_kategori = aset.id_kategori');
		$this->db->where('aset.bisa_dipinjam', 1);
		$this->db->where('aset.jumlah_tersedia >', 0);
		$this->db->order_by('aset.nama_aset', 'ASC');
		return $this->db->get()->result_array();
	}

	public function get_kategori()
	{
		return $this->db->order_by('nama_kategori', 'ASC')->get('aset_kategori')->result_array();
	}

	public function get_lokasi()
	{
		return $this->db->order_by('nama_lokasi', 'ASC')->get('aset_lokasi')->result_array();
	}

	public function get_kondisi()
	{
		return $this->db->order_by('id_kondisi', 'ASC')->get('aset_kondisi')->result_array();
	}

	public function kode_exists($kode_aset, $exclude_id = null)
	{
		$this->db->where('kode_aset', $kode_aset);
		if ($exclude_id) {
			$this->db->where('id_aset !=', $exclude_id);
		}
		return $this->db->get($this->table)->num_rows() > 0;
	}

	/**
	 * Generate kode_aset otomatis berdasarkan kategori, format: PREFIX + 4 digit urut.
	 * Prefix: bangunan -> BG, ruang -> RU, barang -> BR (mengikuti nama_kategori).
	 * Nomor urut mengikuti kode terakhir yang sudah ada untuk prefix tersebut.
	 */
	public function generate_kode($id_kategori)
	{
		$kategori = $this->db->get_where('aset_kategori', array('id_kategori' => $id_kategori))->row_array();
		if (!$kategori) {
			return null;
		}

		$map = array('bangunan' => 'BG', 'ruang' => 'RU', 'barang' => 'BR');
		$nama = strtolower(trim($kategori['nama_kategori']));
		$prefix = isset($map[$nama]) ? $map[$nama] : strtoupper(substr($nama, 0, 2));

		$this->db->select('kode_aset');
		$this->db->from($this->table);
		$this->db->like('kode_aset', $prefix, 'after');
		$this->db->order_by('kode_aset', 'DESC');
		$this->db->limit(1);
		$row = $this->db->get()->row_array();

		$next_number = 1;
		if ($row) {
			$next_number = (int) substr($row['kode_aset'], strlen($prefix)) + 1;
		}

		$kode = $prefix . str_pad($next_number, 4, '0', STR_PAD_LEFT);

		// Jaga-jaga bila terjadi tabrakan (mis. input paralel), naikkan nomor sampai unik.
		while ($this->kode_exists($kode)) {
			$next_number++;
			$kode = $prefix . str_pad($next_number, 4, '0', STR_PAD_LEFT);
		}

		return $kode;
	}

	public function insert($data)
	{
		return $this->db->insert($this->table, $data);
	}

	public function update($id_aset, $data)
	{
		$this->db->where('id_aset', $id_aset);
		return $this->db->update($this->table, $data);
	}

	public function delete($id_aset)
	{
		return $this->db->delete($this->table, array('id_aset' => $id_aset));
	}

	// Kurangi stok tersedia saat status jadi 'dipinjam'
	public function kurangi_stok($id_aset, $jumlah)
	{
		$this->db->set('jumlah_tersedia', 'jumlah_tersedia - ' . (int) $jumlah, FALSE);
		$this->db->where('id_aset', $id_aset);
		return $this->db->update($this->table);
	}

	// Tambah kembali stok tersedia saat status jadi 'dikembalikan'
	public function tambah_stok($id_aset, $jumlah)
	{
		$this->db->set('jumlah_tersedia', 'jumlah_tersedia + ' . (int) $jumlah, FALSE);
		$this->db->where('id_aset', $id_aset);
		return $this->db->update($this->table);
	}
}
