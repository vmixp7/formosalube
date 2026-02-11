<?php 
class Activity extends CI_Model {
	function __construct()
	{
		parent::__construct();
		
	}		
	public function get_activity($page=0){
		$start = $page;
		if($page==0)$start=0;	
		$sql = "select a.*,b.* from lk_activity as a left join lk_activity_type as b on (a.type = b.id) order by startday desc limit $start,6";	
		$query = $this->db->query($sql);
		return $query->result();
	}
	public function get_hiking_type(){	   
		$sql = "select * from lk_hiking_type order by id desc";
		$query = $this->db->query($sql);
		return $query->result();
	}	
	public function get_hiking($id,$page=0){
		$start = $page;
		if($page==0)$start=0;	
		$sql = "select a.*,b.* from lk_hiking as a left join lk_hiking_type as b on (a.type_id = b.id) where type_id = $id order by startday desc limit $start,6";
		$query = $this->db->query($sql);
		return $query->result();
	}
	public function get_company_activity($page){
		$start = $page;
		if($page==0)$start=0;	
		$sql = "select * from lk_company_activity order by startday desc limit $start,6";		
		$query = $this->db->query($sql);
		return $query->result();
	}
	public function get_stroke($id){	   
		$sql = "select * from lk_hiking_type where id = '$id'";
		$query = $this->db->query($sql);
		return $query->row_array();
	}
	public function get_seminar($page=0){
		$start = $page;
		if($page==0)$start=0;	
		$sql = "select a.*,b.activity_type from lk_activity as a left join lk_activity_type as b on (a.type = b.id) where type = 2 order by startday desc limit $start,6";		
		$query = $this->db->query($sql);
		return $query->result();
	}
}