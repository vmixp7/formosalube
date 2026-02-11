<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Page{
	public function page(){
			//*******************************************分頁***********************************
			//(($PageNumber/$PageTotal)+1)  現在的頁數
			//$PageTotal    一頁幾筆資料
			//$total_count  總共幾筆資料
			//$TotalPage    總共幾頁
			$PageNumber = 0;
			$PageTotal = 6;
			$total_count = 80;			
			
			$TotalPage =  ceil($total_count / $PageTotal);   //總共幾頁			
			if ($TotalPage>4){
				if ((($PageNumber/$PageTotal)+1) >= 4){
					
					if ((($PageNumber/$PageTotal)+1)+2 >= $TotalPage){
						$start = $TotalPage - 5;
						$end   = $TotalPage;
					}else{
						$start = $PageNumber/$PageTotal  - 2;
						$end   = $PageNumber/$PageTotal  + 3;
					}
				}else{
					  $start = 0;
					  $end   = 5;
				}
			}else{
				$start = 0;
				$end   = $TotalPage;
			}
			
			if ($PageTotal < $total_count){
				$select_page_HTML = '';
				$ShowPage = 0;
				for($i=$start ; $i < $end ;$i++){
					$ShowPage++;
						if (($i+1)==($PageNumber/$PageTotal)+1){
							$select_page_HTML .= '<li style="color:#F00; font-weight:bold;font-size:16px;">'.($i+1).'</li>';
						}else{
							$select_page_HTML .= '<li><a href="'.WebUrl.'/product/proinfo/'.$i*$PageTotal.'/">'.($i+1).'</a></li>';
						}
				}			
				
				if (($PageNumber + $PageTotal) < $total_count){
					$NextCount = (($PageNumber/$PageTotal) + 1)*$PageTotal;  //算出目前頁數
					$noteNext = "";
				}else{
					$NextCount = $PageNumber;
					$noteNext = "onclick='return false;'";
				}
				if (($PageNumber - $PageTotal) >= 0){
					$UPCount = (($PageNumber/$PageTotal) - 1)*$PageTotal;  //算出目前頁數
					$noteUP  = "";
				}else{
					$UPCount = $PageNumber;
					$noteUP  = "onclick='return false;'";
				}
				
				
				
				$UP   = '<ul class="page"><li><a '.$noteUP.' href="'.WebUrl.'/product/proinfo/'.$UPCount.'/">上一頁</a></li>';
				$Next = '<li><a '.$noteNext.' href="'.WebUrl.'/product/proinfo/'.$NextCount.'/">下一頁</a></li></ul>';
			}else{
				 $select_page_HTML = '';
				 $UP               = '';
				 $Next             = '';
			}
			
			$SelectPage  = $UP . $select_page_HTML . $Next;
			return $SelectPage;
			//**********************************************************************************
	}
}						