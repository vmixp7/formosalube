<?php 
class Model_product extends CI_Model {	
	public function get_product($class){
	    return "2222";exit;
		$sql = "select * from lk_product where class = '$class'";
		$query = $this->db->query($sql);
		return $query->rows_array();
	}	
}