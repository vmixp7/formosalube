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
	public function get_promotions($page=0){		
		$start = $page;
		if($page==0)$start=0;	
		$sql = "select * from lk_promotions order by id desc limit $start,6";
		$query = $this->db->query($sql);
		return $query->result();
	}
	
}