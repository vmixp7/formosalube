<?php 
class Support extends CI_Model {
	function __construct()
	{
		parent::__construct();
		
	}		
	public function get_qa($page){
		$start = $page;
		if($page==0)$start=0;	
		$sql = "select * from lk_qa order by num desc limit $start,6";
		$query = $this->db->query($sql);
		return $query->result();
	}
	public function get_qa_sum($page){
		
		$sql = "select * from lk_qa";
		$query = $this->db->query($sql);
		$sum = ($query->num_rows()-$page);
		return $sum;
	}		
	public function get_link(){		
		$sql = "select * from lk_support";
		$query = $this->db->query($sql);
		return $query->result();
	}
	public function get_news(){		
		$sql = "select * from lk_news order by createtime desc";
		$query = $this->db->query($sql);
		return $query->result();
	}
	public function get_count($tb){		
		return $this->db->count_all($tb);		
	}
	public function get_seminar_count(){		
		$sql = "select * from lk_activity where type = 2";
		$query = $this->db->query($sql);		
		return $query->num_rows();		
	}
	public function get_hiking_count($type_id){		
		$sql = "select * from lk_hiking where type_id = $type_id";
		$query = $this->db->query($sql);		
		return $query->num_rows();		
	}	
	public function get_promotions($page=0){		
		$start = $page;
		if($page==0)$start=0;	
		$sql = "select * from lk_promotions order by id desc limit $start,6";
		$query = $this->db->query($sql);
		return $query->result();
	}
	public function get_about(){		
		$sql = "select * from lk_about where id = 1";
		$query = $this->db->query($sql);
		return $query->row_array();
	}
	public function get_knows($page=0){		
		$start = $page;
		if($page==0)$start=0;	
		$sql = "select * from lk_knowledge order by sort limit $start,9";
		$query = $this->db->query($sql);
		return $query->result();
	}		
	public function get_knows_id($id){		
		$sql = "select * from lk_knowledge where id = $id";
		$query = $this->db->query($sql);
		return $query->result();
	}	
}