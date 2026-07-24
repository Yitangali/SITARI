<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Peminjam_model extends CI_Model
{
	protected $table = 'peminjam';

	public function get_all($keyword = null)
	{
		if ($keyword) {
			$this->db->group_start();
			$this->db->like('nama', $keyword);
			$this->db->or_like('no_hp', $keyword);
			$this->db->group_end();
		}
		return $this->db->order_by('nama', 'ASC')->get($this->table)->result_array();
	}

	public function get_by_id($id_peminjam)
	{
		return $this->db->get_where($this->table, array('id_peminjam' => $id_peminjam))->row_array();
	}

	public function insert($data)
	{
		$this->db->insert($this->table, $data);
		return $this->db->insert_id();
	}

	public function update($id_peminjam, $data)
	{
		$this->db->where('id_peminjam', $id_peminjam);
		return $this->db->update($this->table, $data);
	}

	public function delete($id_peminjam)
	{
		return $this->db->delete($this->table, array('id_peminjam' => $id_peminjam));
	}
}
