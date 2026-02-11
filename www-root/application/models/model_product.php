<?php 
class Model_product extends CI_Model {
	function __construct()
	{
		parent::__construct();
		
	}		
	public function get_product($class,$page){
		$start = $page;
		if($page==0)$start=0;	
		$sql = "select * from lk_product where class = '$class' order by sort limit $start,6";	
		$query = $this->db->query($sql);
		return $query->result();
	}
	public function get_product_new(){	   
		$sql = "select * from lk_product where new = 1 order by new_sort";
		$query = $this->db->query($sql);
		return $query->result();
	}
	public function get_product_hot(){	   
		$sql = "select * from lk_product where hot = 1 order by hot_sort";
		$query = $this->db->query($sql);
		return $query->result();
	}
	public function get_index_newpro(){	   
		$sql = "select * from lk_product where new = 1 order by new_sort";
		$query = $this->db->query($sql);
		return $query->result();
	}
	public function get_proinfo($id){	   
		$sql = "select * from lk_product where id = $id";
		$query = $this->db->query($sql);
		return $query->row_array();
	}
	public function get_product_count($class){
		$this->db->where('class',$class);
		$this->db->from('lk_product');	
		return $this->db->count_all_results();
	}
	public function get_class_data($class){	   
		$this->db->where('class',$class);
		$query = $this->db->get('lk_class');		
		return $query->row_array();
	}
	public function get_class_name($id){	   
		$this->db->where('id',$id);
		$query = $this->db->get('lk_class');		
		return $query->row_array();
	}
	public function get_support_file($filetype,$id){	   
		$sql = "select a.*,b.id from lk_support as a left join lk_class as b on (a.class_id = b.id) where a.class_id = $id && a.filetype = '$filetype'";
		$query = $this->db->query($sql);		
		return $query->result();
	}		
}