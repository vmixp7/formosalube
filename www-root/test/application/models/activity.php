<?php 
class Activity extends CI_Model {
	function __construct()
	{
		parent::__construct();
		
	}		
	public function get_activity(){		
		$sql = "select * from lk_activity where type IN ('A-展覽','B-研討會') order by startday desc";
		$query = $this->db->query($sql);
		return $query->result();
	}
	public function get_hiking_type(){	   
		$sql = "select * from lk_hiking_type order by id desc";
		$query = $this->db->query($sql);
		return $query->result();
	}	
	public function get_hiking($id){	   
		$sql = "select * from lk_hiking where type_id = $id order by startday desc";
		$query = $this->db->query($sql);
		return $query->result();
	}
	public function get_albums(){	   
		$sql = "select * from lk_activity where type='尾牙' order by startday desc";
		$query = $this->db->query($sql);
		return $query->result();
	}
	public function get_stroke($id){	   
		$sql = "select * from lk_hiking_type where id = '$id'";
		$query = $this->db->query($sql);
		return $query->row_array();
	}
	public function get_seminar(){		
		$sql = "select * from lk_activity where type = 'B-研討會' order by startday desc";
		$query = $this->db->query($sql);
		return $query->result();
	}
}