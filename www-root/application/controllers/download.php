<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Download extends CI_Controller 
{  	
	function __construct()
	{
		parent::__construct();
		$this->load->library('zip');
	}	
	
	public function index()
	{
		$data = array(
                'mydata1.txt' => 'A Data String!',
                'mydata2.xlsx' => 'Another Data String!'
            );		
		$this->zip->add_data($data);

		// 將檔案壓縮到您的伺服器，指定名稱為 "my_backup.zip"
		$this->zip->archive('/uploads/my_backup.zip'); 

		// 下載到您的桌面，指定名稱為 "my_backup.zip"
		$this->zip->download('my_backup.zip');
	}
	
	
}

