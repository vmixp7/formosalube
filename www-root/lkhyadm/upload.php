<?php
$sql = "select * from lk_product ORDER BY `sn` DESC LIMIT 0 , 1";
$result = mysql_query($sql);
$row = mysql_fetch_array($result);
$fsn = $row[0]+1;
$pname = array("工業"=>"IL","重車"=>"CV","小車"=>"PV","機車"=>"MO","海運"=>"BO");
$class = $int[0];
foreach($pname as $key=>$val){
	if($class==$key)$class = $val;	
}
//上傳圖片
//$name =  iconv("utf-8","big5",$_POST["fname"]);
$name = $_FILES["upload"]["name"];
$size =  $_FILES["upload"]["size"];
$type =  $_FILES["upload"]["type"];
$error =  $_FILES["upload"]["error"];
$tmp =  $_FILES["upload"]["tmp_name"]; //暫存目錄
$path = "../images/product/"; //上傳目錄	
$num=strrpos($name, ".");   //抓取 "." 索引值
$subName1 = substr($name, $num+1); 
$subName1 = strtolower($subName1); //通通變小寫
if(!empty($name)){
	$name = $class.$fsn.".".$subName1;	
	/*if(!@mkdir("product/".$dir,0777)){ //建立目錄
	echo "error"; 
	exit;
	}
	*/	
	if(is_uploaded_file($tmp)){	
		if(!is_dir($path) || !is_writeable($path))die("目錄不存在或無法寫入");
		//if(file_exists($path.$name))die("檔名已重複,請更改檔名");
		if(move_uploaded_file($tmp,$path.$name)){
			 @unlink($tmp); //清除暫存
		}
	}
}
?>
