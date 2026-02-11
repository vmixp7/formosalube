<?php
class Contents extends CI_Model {
	function __construct()
	{
		parent::__construct();
	}
	public function get_item($item){
		$sql = "select * from lk_contents where item = '$item' limit 1";
		$query = $this->db->query($sql);
		return $query->row_array();
	}
}