<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Product extends CI_Controller {
	function __construct()
	{
		parent::__construct();
		$this->load->model('model_product');
		$this->load->model('support');
		$this->load->library('head');
		$this->load->library('page');
		$this->load->library('pagination');	
	}	
	public function page($class,$type){
		$count = $this->model_product->get_product_count($class);			
		$config['base_url'] = WebUrl.'/product/'.$type;
		$config['total_rows'] = $count;
		$config['per_page'] = 6;
		$config['first_link'] = '第一頁';
		$config['last_link'] = '最後一頁';
		$config['prev_link'] = '上一頁';
		$config['next_link'] = '下一頁';
		$config['next_tag_open'] = '<span>';
		$config['next_tag_close'] = '</span>';
		$config['prev_tag_open'] = '<span>';
		$config['prev_tag_close'] = '</span>';
		$config['cur_tag_open'] = '<span class="curpage">';
		$config['cur_tag_close'] = '</span>';
		$config['num_tag_open'] = '<span>';
		$config['num_tag_close'] = '</span>';
		$this->pagination->initialize($config);
		return $this->pagination->create_links();	
	}
	public function industry($page=0){
		$class="工業";
		$data['proclass'] = $this->model_product->get_class_data($class);	
		$data['page'] = $this->page($class,'industry');	
		$data['links'] = $this->support->get_link();		
		$data['products'] = $this->model_product->get_product($class,$page);		
		$data2['head'] = $this->head->head();
		$data['banner'] = 'product_industry';		
		$this->load->view('header2',$data2);	
		$this->load->view('product_sub',$data);	
		$this->load->view('footer');		
	}
	public function cvl($page=0){		
		$class="重車";
		$data['proclass'] = $this->model_product->get_class_data($class);	
		$data['page'] = $this->page($class,'cvl');		
		$data['links'] = $this->support->get_link();
		$data['products'] = $this->model_product->get_product($class,$page);
		$data2['head'] = $this->head->head();
		$data['banner'] = 'product_cvl';
		$this->load->view('header2',$data2);	
		$this->load->view('product_sub',$data);
		$this->load->view('footer');	
	}
	public function pvl($page=0){		
		$class="小車";
		$data['proclass'] = $this->model_product->get_class_data($class);	
		$data['page'] = $this->page($class,'pvl');	
		$data['links'] = $this->support->get_link();	
		$data['products'] = $this->model_product->get_product($class,$page);
		$data2['head'] = $this->head->head();
		$data['banner'] = 'product_pvl';
		$this->load->view('header2',$data2);		
		$this->load->view('product_sub',$data);
		$this->load->view('footer');	
	}	
	public function moto($page=0){		
		$class="機車";
		$data['proclass'] = $this->model_product->get_class_data($class);	
		$data['page'] = $this->page($class,'moto');	
		$data['links'] = $this->support->get_link();	
		$data['products'] = $this->model_product->get_product($class,$page);
		$data2['head'] = $this->head->head();
		$data['banner'] = 'product_moto';
		$this->load->view('header2',$data2);		
		$this->load->view('product_sub',$data);
		$this->load->view('footer');		
	}
	public function boat($page=0){		
		$class="海運";
		$data['proclass'] = $this->model_product->get_class_data($class);	
		$data['page'] = $this->page($class,'boat');	
		$data['links'] = $this->support->get_link();	
		$data['products'] = $this->model_product->get_product($class,$page);
		$data2['head'] = $this->head->head();
		$data['banner'] = 'product_boat';		
		$this->load->view('header2',$data2);	
		$this->load->view('product_sub',$data);
		$this->load->view('footer');		
	}
	public function news(){			
		$data['banner'] = "product_industry";
		$data['page'] = '';
		$class="工業";
		$data['proclass'] = $this->model_product->get_class_data($class);
		$data['products'] = $this->model_product->get_product_new();
		$data2['head'] = $this->head->head();
		$this->load->view('header2',$data2);	
		$this->load->view('product_sub',$data);
		$this->load->view('footer');		
	}
	public function hot(){			
		$data['banner'] = "product_industry";
		$data['page'] = '';
		$class="工業";
		$data['proclass'] = $this->model_product->get_class_data($class);
		$data['products'] = $this->model_product->get_product_hot();
		$data2['head'] = $this->head->head();
		$this->load->view('header2',$data2);	
		$this->load->view('product_sub',$data);
		$this->load->view('footer');		
	}
	public function proinfo($id){			
		$data['product'] = $this->model_product->get_proinfo($id);		
		$this->load->view('box_proinfo',$data);		
	}
	public function tech_support($filetype,$id){
		if($filetype == 'datasheet'){
			$data['title'] = '產品 DATA SHEET';
		}elseif($filetype == 'msds'){
			$data['title'] = 'MSDS物質安全資料表';
		}
		$class = $this->model_product->get_class_name($id);
		$data['proclass'] = $this->model_product->get_class_data($class['class']);
		$data['id'] = $id;
		$data2['head'] = $this->head->head();
		$data['banner'] = 'product_industry';	
		$data['links'] = $this->model_product->get_support_file($filetype,$id);		
		$this->load->view('header2',$data2);	
		$this->load->view('tech_support',$data);
		$this->load->view('footer');		
	}
	
}