<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Web extends CI_Controller {
	function __construct()
	{
		parent::__construct();
		$this->load->library('zip');
		$this->load->library('head');
		$this->load->library('page');
		$this->load->library('pagination');
		$this->load->library('pagination_hiking');
		$this->load->model('model_product');
		$this->load->model('activity');
		$this->load->model('support');
		$this->load->model('contents');
	}
	public function index()
	{
		$data2['promotions'] = $this->support->get_promotions();
		$data2['allnews'] = $this->support->get_news();
		$data2['hikings'] = $this->activity->get_hiking_type();
		$data2['activitys'] = $this->activity->get_activity();
		$data2['products'] = $this->model_product->get_index_newpro();
		$data['page'] = 1;
		$data['head'] = $this->head->head();
		$this->load->view('header',$data);
		$this->load->view('index',$data2);
		$this->load->view('footer');
	}
	public function page($tb,$count){
		$config['base_url'] = WebUrl.'/web/'.$tb;
		$config['total_rows'] = $count;
		if($tb=="know"){
			$config['per_page'] = 9;
		}else{
			$config['per_page'] = 6;
		}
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
	public function hiking_page($type,$tb,$count){
		$config['base_url'] = WebUrl.'/web/'.$tb.'/'.$type;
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
		$this->pagination_hiking->initialize($config);
		return $this->pagination_hiking->create_links();
	}
	public function news($id='')
	{
		$data['id'] = $id;
		$data['allnews'] = $this->support->get_news();
		$data2['head'] = $this->head->head();
		$this->load->view('header2',$data2);
		$this->load->view('news',$data);
		$this->load->view('footer');
	}
	public function about()
	{
		$companys = $this->activity->get_company_activity(0);
		$data['about'] = $this->support->get_about();
		foreach ($companys as $key=>$com){
			$data['company'] = $com->title;
			$key = 0;
			break;
		}
		$data['page'] = 2;
		$data['head'] = $this->head->head();
		$this->load->view('header',$data);
		$this->load->view('about');
		$this->load->view('footer');
	}
	public function product()
	{
		$data['new_pros'] = $this->model_product->get_product_new();
		$data['hot_pros'] = $this->model_product->get_product_hot();
		$data['page'] = 3;
		$data['head'] = $this->head->head();
		$this->load->view('header',$data);
		$this->load->view('product');
		$this->load->view('footer');
	}
	public function support()
	{
		$data['page'] = 4;
		$data['head'] = $this->head->head();
		$data['knows'] = $this->support->get_knows();
		$data2['technology'] = $this->contents->get_item('technology');
		$this->load->view('header',$data);
		$this->load->view('support', $data2);
		$this->load->view('footer');
	}
	public function contact()
	{
		$this->session->unset_userdata('vCode');
		$data['page'] = 5;
		$data['head'] = $this->head->head();
		$this->load->view('header',$data);
		$this->load->view('contact');
		$this->load->view('footer');
	}
	public function qa($page=0)
	{
		$tb = 'qa';
		$count = $this->support->get_count($tb);
		$data['pagination'] = $this->page($tb,$count);
		$data['page'] = 6;
		$data['head'] = $this->head->head();
		$data2['qas']  = $this->support->get_qa($page);
		$data2['sum']  = $this->support->get_qa_sum($page);
		$this->load->view('header',$data);
		$this->load->view('qa',$data2);
		$this->load->view('footer');
	}
	public function promotions($page=0)
	{
		$tb = 'promotions';
		$count = $this->support->get_count($tb);
		$data['pagination'] = $this->page($tb,$count);
		$data['promotions'] = $this->support->get_promotions($page);
		$data['head'] = $this->head->head();
		$this->load->view('header2',$data);
		$this->load->view('promotions');
		$this->load->view('footer');
	}
	public function jobs()
	{
		$this->session->unset_userdata('vCode');
		$data['page'] = 7;
		$data['jobs'] = $this->contents->get_item('jobs');
		$data2['head'] = $this->head->head();
		$this->load->view('header2',$data2);
		$this->load->view('jobs',$data);
		$this->load->view('footer');
	}
	public function product_sub($type='')
	{
		$data['type'] = $type;
		$data2['head'] = $this->head->head();
		$this->load->view('header2',$data2);
		$this->load->view('product_sub',$data);
		$this->load->view('footer');
	}
	public function activity($page=0)
	{
		$tb = 'activity';
		$count = $this->support->get_count($tb);
		$data['pagination'] = $this->page($tb,$count);
		//$data['type'] = $type;
		$data['activitys'] = $this->activity->get_activity($page);
		$data2['head'] = $this->head->head();
		$this->load->view('header2',$data2);
		$this->load->view('activity',$data);
		$this->load->view('footer');
	}
	public function knowledge($page=0)
	{
		$tb = 'knowledge';
		$count = $this->support->get_count($tb);
		$data['pagination'] = $this->page($tb,$count);
		$data['knows'] = $this->support->get_knows($page);
		$data2['head'] = $this->head->head();
		$this->load->view('header2',$data2);
		$this->load->view('know',$data);
		$this->load->view('footer');
	}
	public function hiking($type='')
	{
		$data['type'] = $type;
		$data['hikings'] = $this->activity->get_hiking_type();
		$data2['head'] = $this->head->head();
		$this->load->view('header2',$data2);
		$this->load->view('hiking',$data);
		$this->load->view('footer');
	}
	public function hiking_sub($type_id,$page=0)
	{
		$tb = 'hiking';
		$tb2 = 'hiking_sub';
		$count = $this->support->get_hiking_count($type_id);
		$data['pagination'] = $this->hiking_page($type_id,$tb2,$count);
		$data['row'] = $this->activity->get_stroke($type_id);
		$data['hikings'] = $this->activity->get_hiking($type_id,$page);
		$data2['head'] = $this->head->head();
		$this->load->view('header2',$data2);
		$this->load->view('hiking_sub',$data);
		$this->load->view('footer');
	}
	public function box_lube_overview($id)
	{
		$data['knows'] = $this->support->get_knows_id($id);
		$this->load->view('box_lube_overview',$data);
	}
	public function box_Intro_baseoil($type='')
	{
		$data['type'] = $type;
		$this->load->view('box_Intro_baseoil',$data);
	}
	public function seminar($page=0)
	{
		$tb = 'seminar';
		$count = $this->support->get_seminar_count();
		$data['pagination'] = $this->page($tb,$count);
		//$data['type'] = $type;
		$data['seminars'] = $this->activity->get_seminar($page);
		$data2['head'] = $this->head->head();
		$this->load->view('header2',$data2);
		$this->load->view('seminar',$data);
		$this->load->view('footer');
	}
	public function company_activity($page=0)
	{
		$tb = 'company_activity';
		$count = $this->support->get_count($tb);
		$data['pagination'] = $this->page($tb,$count);
		//$data['type'] = $type;
		$data['activitys'] = $this->activity->get_company_activity($page);
		$data['head'] = $this->head->head();
		$this->load->view('header2',$data);
		$this->load->view('company_activity');
		$this->load->view('footer');
	}

}