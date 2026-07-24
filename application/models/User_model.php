<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_model extends CI_Model
{
	protected $table = 'users';

	public function get_by_username($username)
	{
		return $this->db->get_where($this->table, array('username' => $username))->row_array();
	}

	public function get_all()
	{
		return $this->db->order_by('nama', 'ASC')->get($this->table)->result_array();
	}

	public function get_by_id($id_user)
	{
		return $this->db->get_where($this->table, array('id_user' => $id_user))->row_array();
	}

	public function username_exists($username, $exclude_id = null)
	{
		$this->db->where('username', $username);
		if ($exclude_id) {
			$this->db->where('id_user !=', $exclude_id);
		}
		return $this->db->get($this->table)->num_rows() > 0;
	}

	public function insert($data)
	{
		return $this->db->insert($this->table, $data);
	}

	public function update($id_user, $data)
	{
		$this->db->where('id_user', $id_user);
		return $this->db->update($this->table, $data);
	}

	public function delete($id_user)
	{
		return $this->db->delete($this->table, array('id_user' => $id_user));
	}
}
