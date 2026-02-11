<?
header('Content-Type:text/html; charset=utf-8');
include("connect.php");
include("vock_class.php");
$int = $_POST['int'];
$send = $_REQUEST['send'];
$sn = $_REQUEST['sn'];
$tb = $_REQUEST['tb'];
$new = $_POST['new'];
$hot = $_POST['hot'];
$del_news = $_POST['del_news'];
$add_type = $_POST['add_type'];
$val = $_POST['val'];
if(isset($del_news)){
	$sql = "delete from lk_news";
	mysql_query($sql);
	echo "資料已全部刪除";
	exit;
}
if(isset($add_type)){
	$new_type = $_POST['new_type'];
	$sql = "insert into lk_activity_type (activity_type) values ('$new_type')";
	$result = mysql_query($sql);
	if($result){
		echo 1;
	}else{
		echo 0;
	}
	exit;
}
switch($send){
	case '新增':
    add_file();
	break;
	case '修改':
		up_file();
	break;
	case '刪除':
		del_file();
	break;
	default:		
		show();
	break;
}
//寫入文章
function add_file(){	
	 global $int,$tb,$new,$hot;
		if($tb=="hiking_type"){		
			$ins_sql = "Insert into lk_hiking_type (type,intro) values ('$int[0]','$int[1]')";
			$tb = "hiking";
			mysql_query($ins_sql) or die( $ins_sql );	
			$sql = "select id from lk_hiking_type order by id desc limit 0,1";
			$rs = mysql_query($sql);
			$row = mysql_fetch_array($rs);			
			$output = upload2($row[0]);			
			echo "<script>alert('寫入完成!!');location.href='$tb.php'</script>";
			exit;	
		}	
		if($tb=="hiking")$ins_sql = "Insert into lk_hiking (type_id,title,startday) values ('$int[0]','$int[1]','$int[2]')";
		if($tb=="news")$ins_sql = "Insert into lk_news (title,news,createtime) values ('$int[0]','$int[1]','$int[2]')";
		if($tb=="promotions")$ins_sql = "Insert into lk_promotions (data,createtime) values ('$int[0]','$int[1]')";
		if($tb=="activity"){
			$startday = str_replace('-','',$int[2]);
			$ins_sql = "Insert into lk_activity (type,title,startday,intro) values ('$int[0]','$int[1]','$startday','$int[3]')";
		}		
		if($tb=="item")$ins_sql = "Insert into lk_class (class) values ('$int[0]')";
		if($tb=="support")$ins_sql = "Insert into lk_support (class_id,filetype,title,link) values ('$int[0]','$int[1]','$int[2]','$int[3]')";
		if($tb=="qa"){
			$sql = "select count(*) from lk_qa";
			$rs = mysql_query($sql);
			$num = mysql_fetch_array($rs);
			$num = $num[0]+1;
			$ins_sql = "Insert into lk_qa (que,ans,createtime,num) values ('$int[0]','$int[1]','$int[2]','$num')";
		}	
		if($tb=="product_add"){			
			$ins_sql = "Insert into lk_product (class,item,title,intro,creatdate,new,hot) values ('$int[0]','$int[1]','$int[2]','$int[3]','$int[4]','$new','$hot')";				
			mysql_query($ins_sql) or die( $ins_sql );
			$sql = "select * from lk_product ORDER BY `sn` DESC LIMIT 0 , 1";
			$result = mysql_query($sql);
			$row = mysql_fetch_array($result);
			$fname = upload($row[0],$int);
			$ins_sql = "update lk_product set photo = '$fname' where sn = $row[0]";				
		}		
		mysql_query($ins_sql) or die( $ins_sql );
		echo "<script>alert('寫入完成!!');location.href='$tb.php'</script>";	
}
//修改文章
function up_file(){	
	global $int,$sn,$tb,$new,$hot,$val;
	if($tb=="activity_type"){	
			$ins_sql = "Update lk_activity_type SET activity_type ='$val' where id = $sn";			
			mysql_query($ins_sql) or die($ins_sql);			
			exit;
	}
	if($tb=="hiking_type"){	
			$ins_sql = "Update lk_hiking_type SET type ='$int[0]',intro='$int[1]' where id = $sn";	
			mysql_query($ins_sql) or die($ins_sql);		
			$output = upload3($sn);
			echo "<script>alert('寫入完成!!');location.href='hiking.php'</script>";	
	}
	if($tb=="news")$ins_sql = "Update lk_news SET title = '$int[0]',news = '$int[1]',createtime = '$int[2]' where id='$sn'";	
	if($tb=="promotions")$ins_sql = "Update lk_promotions SET data = '$int[0]',createtime = '$int[1]' where id='$sn'";	
	if($tb=="activity"){
		$startday = str_replace('-','',$int[2]);
		$ins_sql = "Update lk_activity SET type = '$int[0]',title = '$int[1]',startday = '$startday',intro = '$int[3]',imgtotal = '$int[4]' where id='$sn'";
	}	
	if($tb=="hiking")$ins_sql = "Update lk_hiking SET type_id = '$int[0]',title = '$int[1]',startday = '$int[2]',imgtotal = '$int[3]' where id='$sn'";
	if($tb=="item")$ins_sql = "Update lk_class SET class = '$int[0]' where id='$sn'";
	if($tb=="support")$ins_sql = "Update lk_support SET class_id = '$int[0]',filetype = '$int[1]',title = '$int[2]',link = '$int[3]' where id='$sn'";
	if($tb=="qa")$ins_sql = "update lk_qa set que = '$int[0]',ans = '$int[1]',createtime = '$int[2]' where id = $sn";	
	if($tb=="product_add"){			
			$fname = upload($sn,$int);
			if($fname==''){
				$ins_sql = "Update lk_product SET class = '$int[0]',item = '$int[1]',title = '$int[2]',intro = '$int[3]',creatdate = '$int[4]',new='$new',hot='$hot' where sn='$sn'";				
			}else{				
				$ins_sql = "Update lk_product SET class = '$int[0]',item = '$int[1]',title = '$int[2]',intro = '$int[3]',photo = '$fname',creatdate = '$int[4]',new='$new',hot='$hot' where sn='$sn'";			
			}
	}
	if($tb=="hiking_type"){			
			$fname = upload($sn,$int);
			if($fname==''){
				$ins_sql = "Update lk_product SET class = '$int[0]',item = '$int[1]',title = '$int[2]',intro = '$int[3]',creatdate = '$int[4]',new='$new',hot='$hot' where sn='$sn'";				
			}else{				
				$ins_sql = "Update lk_product SET class = '$int[0]',item = '$int[1]',title = '$int[2]',intro = '$int[3]',photo = '$fname',creatdate = '$int[4]',new='$new',hot='$hot' where sn='$sn'";			
			}
	}
	mysql_query($ins_sql) or die($ins_sql);
	if($tb=="product_add"){
		echo "<script>alert('寫入完成!!');location.href='product_edit.php'</script>";
	}else{	
	   echo "<script>alert('寫入完成!!');location.href='$tb.php'</script>";
    }
}
//刪除文章
function del_file(){
	global $sn,$tb,$name,$tmp,$path;
	if($tb=="hiking")$del_sql = "DELETE from lk_hiking where id='$sn'";
	if($tb=="hiking_type"){
		$del_sql = "DELETE from lk_hiking_type where id='$sn'";
		$sql = "SELECT * from lk_hiking_type where id = $sn";
		$result = mysql_query($sql);
		$row = mysql_fetch_array($result);
		$path = "../images/hiking/"; //上傳目錄	
		@unlink($path.$row['stroke']);
		@unlink($path.$row['img']);
		$tb="hiking";	
	}	
	if($tb=="news")$del_sql = "DELETE from lk_news where id='$sn'";
	if($tb=="activity")$del_sql = "DELETE from lk_activity where id='$sn'";
	if($tb=="activity_type"){
		$del_sql = "DELETE from lk_activity_type where id='$sn'";
		$tb = 'activity';
	}
	if($tb=="promotions")$del_sql = "DELETE from lk_promotions where id='$sn'";
	if($tb=="item")$del_sql = "DELETE from lk_class where id='$sn'";
	if($tb=="support")$del_sql = "DELETE from lk_support where id='$sn'";
	if($tb=="qa")$del_sql = "DELETE from lk_qa where id='$sn'";
	if($tb=="product_edit"){
		$del_sql = "DELETE from lk_product where sn='$sn'";
		$sql = "SELECT * from lk_product where sn = $sn";
		$result = mysql_query($sql);
		$row = mysql_fetch_array($result);
		$path = "../images/product/"; //上傳目錄	
		@unlink($path.$row['photo']);		
	}
	mysql_query($del_sql) or die('刪除文章錯誤');
	echo "<script>alert('刪除完成!!');location.href='$tb.php'</script>";
}
function show(){
	echo "你沒有權限";
}
function upload($fsn,$int){
	$pname = array("工業"=>"IL","重車"=>"CV","小車"=>"PV","機車"=>"MO","海運"=>"BO");
	$class = $int[0];
	foreach($pname as $key=>$val){
		if($class==$key)$class = $val;	
	}
	$name = $_FILES["upload"]["name"];
	$size =  $_FILES["upload"]["size"];
	$type =  $_FILES["upload"]["type"];
	$error =  $_FILES["upload"]["error"];
	$tmp =  $_FILES["upload"]["tmp_name"]; //暫存目錄
	$path = "../images/product/"; //上傳目錄	
	//改檔名
	$num=strpos($name, ".");   //抓取 "." 索引值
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
		return $name;
	}
}

function upload2($id){	
	$name = $_FILES["upload"]["name"];
	$size =  $_FILES["upload"]["size"];
	$type =  $_FILES["upload"]["type"];
	$error =  $_FILES["upload"]["error"];
	$tmp =  $_FILES["upload"]["tmp_name"]; //暫存目錄
	$path = "../images/hiking/"; //上傳目錄	
	
	for($i=0;$i<2;$i++){
		if(!empty($name[$i])){			
			/*改檔名
			$num=strpos($name[$i], ".");   //抓取 "." 索引值
			$subName1 = substr($name[$i], $num+1); 
			$subName1 = strtolower($subName1); //通通變小寫			
			*/
			$name[$i] = 'type'.$id.'_'.$name[$i];	
			if(is_uploaded_file($tmp[$i])){	
				if(!is_dir($path) || !is_writeable($path))die("目錄不存在或無法寫入");
				//if(file_exists($path.$name))die("檔名已重複,請更改檔名");
				if(move_uploaded_file($tmp[$i],$path.$name[$i])){
					 @unlink($tmp[$i]); //清除暫存
				}
			}			
		}
	}
	$ins_sql = "update lk_hiking_type set stroke = '$name[0]',img = '$name[1]' where id = $id";
	mysql_query($ins_sql);
	return $ins_sql;
}
function upload3($id){	
	$name = $_FILES["upload"]["name"];
	$size =  $_FILES["upload"]["size"];
	$type =  $_FILES["upload"]["type"];
	$error =  $_FILES["upload"]["error"];
	$tmp =  $_FILES["upload"]["tmp_name"]; //暫存目錄
	$path = "../images/hiking/"; //上傳目錄	
	
	for($i=0;$i<2;$i++){
		if(!empty($name[$i])){			
			/*改檔名
			$num=strpos($name[$i], ".");   //抓取 "." 索引值
			$subName1 = substr($name[$i], $num+1); 
			$subName1 = strtolower($subName1); //通通變小寫			
			*/
			$name[$i] = 'type'.$id.'_'.$name[$i];	
			if(is_uploaded_file($tmp[$i])){	
				if(!is_dir($path) || !is_writeable($path))die("目錄不存在或無法寫入");
				//if(file_exists($path.$name))die("檔名已重複,請更改檔名");
				if(move_uploaded_file($tmp[$i],$path.$name[$i])){
					 @unlink($tmp[$i]); //清除暫存
				}
			}			
		}
	}
	
	if(!empty($name[0]) && empty($name[1])){
		$ins_sql = "update lk_hiking_type set stroke = '$name[0]' where id = $id"; 
		return mysql_query($ins_sql) or die($ins_sql);	
	}elseif(!empty($name[1]) && empty($name[0])){
		$ins_sql = "update lk_hiking_type set img = '$name[1]' where id = $id"; 
		return mysql_query($ins_sql) or die($ins_sql);	
	}elseif(!empty($name[0]) && !empty($name[1])){	
		$ins_sql = "update lk_hiking_type set stroke = '$name[0]',img = '$name[1]' where id = $id";
		return mysql_query($ins_sql) or die($ins_sql);		
	}	
	
}

?>