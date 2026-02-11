<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Email extends CI_Controller 
{  	
	function __construct()
	{
		parent::__construct();
		$this->load->library('email');
		$this->load->helper('url');		
	}	
	function jobs_mail(){		
		$jobs = $this->input->post('jobs',TRUE);
		$sex = $this->input->post('sex',TRUE);		
		$data = "
        <html>
		<table>
			<tr><td width='80px'>姓名：</td><td>".$jobs[0]."</td></tr>
			<tr><td>性別：</td><td>".$sex."</td></tr>	
			<tr><td>出生日期：</td><td>".$jobs[1]."</td></tr>	
			<tr><td>住家電話：</td><td>".$jobs[2]."</td></tr>	
			<tr><td>手機：</td><td>".$jobs[3]."</td></tr>	
			<tr><td>E-mail：</td><td>".$jobs[4]."</td></tr>	
			<tr><td>前工作單位：</td><td>".$jobs[5]."</td></tr>				
			<tr><td>職稱：</td><td>".$jobs[6]."</td></tr>
			<tr><td>任職期間：</td><td>".$jobs[7]."</td></tr>	
			<tr><td>最高學歷：</td><td>".$jobs[8]."</td></tr>	
			<tr><td>住址：</td><td>".$jobs[9]."</td></tr>	
			<tr><td>自傳：</td><td>".$jobs[10]."</td></tr>				
		</table>
		</html>";
		return $data;	
	}
	function ask_price_mail(){
		$ask_price = $this->input->post('ask_price',TRUE);		
		$data = "
        <html>
		<table>
			<tr><td width='80px'>姓名：</td><td>".$ask_price[0]."</td></tr>
			<tr><td>電話：</td><td>".$ask_price[1]."</td></tr>	
			<tr><td>E-mail：</td><td>".$ask_price[2]."</td></tr>	
			<tr><td>任職公司：</td><td>".$ask_price[3]."</td></tr>	
			<tr><td>職稱：</td><td>".$ask_price[4]."</td></tr>	
			<tr><td>設備名稱：</td><td>".$ask_price[5]."</td></tr>	
			<tr><td>需求潤滑部位：</td><td>".$ask_price[6]."</td></tr>				
			<tr><td>目前採用產品：</td><td>".$ask_price[7]."</td></tr>
			<tr><td>需求數量(公升)：</td><td>".$ask_price[8]."</td></tr>	
			<tr><td>住址：</td><td>".$ask_price[9]."</td></tr>	
			<tr><td>其它問題或說明：</td><td>".$ask_price[10]."</td></tr>						
		</table>
		</html>";
		return $data;	
	}
	function contact_mail(){
		$contact = $this->input->post('contact',TRUE);		
		$data = "
        <html>
		<table>
			<tr><td width='80px'>姓名：</td><td>".$contact[0]."</td></tr>
			<tr><td>住區：</td><td>".$contact[1]."</td></tr>	
			<tr><td>聯絡電話：</td><td>".$contact[2]."</td></tr>	
			<tr><td>E-mail：</td><td>".$contact[3]."</td></tr>	
			<tr><td>任職公司：</td><td>".$contact[4]."</td></tr>	
			<tr><td>職稱：</td><td>".$contact[5]."</td></tr>	
			<tr><td>問題或建議：</td><td>".$contact[6]."</td></tr>							
		</table>
		</html>";
		return $data;	
	}
	public function index()
	{		
		$send = $this->input->post('send',TRUE);
		$type = $this->input->post('type',TRUE);
		$subject = $this->input->post('subject',TRUE);		
		$captcha = $this->input->post('captcha');
		if(!$captcha || $captcha != $this->session->userdata("vCode")){
			if($type=='ask_price')$type = 'contact';
			$msg  = "<script>alert('驗證碼錯誤');";			
			$msg .= "location.href='".site_url('index.php/web/'.$type)."'</script>";
			echo $msg;				
			exit;
		}		
		if($send ==''){			
			redirect(site_url('','location', 301)) ; 
			exit;			
		}else{
			if($type == 'jobs'){				
				$data = $this->jobs_mail();				
				$success = "我們非常重視您的個人履歷，將會儘速指派專人與您進行聯繫。";
			}else
			if($type == 'ask_price'){
				$data = $this->ask_price_mail();
				$success = "我們非常重視您的線上詢價，將會儘速指派專人與您進行聯繫。";
			}else
			if($type == 'contact'){
				$data = $this->contact_mail();
				$success = "我們非常重視您的寶貴意見，將會儘速指派專人與您進行聯繫。";
			}
		}			
		$config['protocol'] = 'smtp';		
		$config['charset'] = 'utf-8';
		$config['wordwrap'] = TRUE;
		$config['smtp_host'] = 'msa.hinet.net';
		$config['smtp_port'] = 25;
		//$config['smtp_user'] = '';
		//$config['smtp_pass'] = '';
		$config['mailtype'] = 'html';
		$this->email->initialize($config);		
		$this->email->from('arlen872@hotmail.com', '林口興業官網');
		$this->email->to('vmixp7@gmail.com,vcnt.chang@gmail.com'); 
		//$this->email->to('vmixp7@gmail.com'); 
		//$this->email->cc('another@another-example.com'); 
		//$this->email->bcc('them@their-example.com');
		$this->email->subject($subject);
		$this->email->message($data);		
		if(!$this->email->send()){
			$msg  = "<script>alert('寄信失敗,請聯絡客服人員');";			
			$msg .= "location.href='".site_url('index.php/web/'.$type)."'</script>";
			echo $msg;			
		}else{			
			$msg  = "<script>alert('".$success."');";			
			$msg .= "location.href='".site_url()."'</script>";
			echo $msg;	
		}			
		echo $this->email->print_debugger();				
	}
	
	
}

