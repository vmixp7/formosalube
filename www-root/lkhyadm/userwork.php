<?php
header('Content-Type:text/html; charset=utf-8');
include("connect.php");
include("vock_class.php");
$col = array("sn","carnum","name","tel","area","addr","buydate","warranty");
$warranty = $_POST['warranty'];
$int = $_POST['int'];
$send = $_REQUEST['send'];
$sn = $_REQUEST['sn'];
switch($send){
	case '新增車主':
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
	global $col,$int,$warranty;	
		$ins_sql = "Insert into user ($col[1],$col[2],$col[3],$col[4],$col[5],$col[6],$col[7]) values ('$int[0]','$int[1]','$int[2]','$int[3]','$int[4]','$int[5]','$warranty')";
		mysql_query($ins_sql) or die('寫入文章錯誤');
		echo "<script>alert('寫入完成!!');location.href='user.php'</script>";
}

//修改文章
function up_file(){
	global $int,$col,$sn,$warranty;		
	$ins_sql = "Update user SET $col[1] = '$int[0]',$col[2] = '$int[1]',$col[3] = '$int[2]',$col[4] = '$int[3]',$col[5] = '$int[4]',$col[6] = '$int[5]',$col[7] = '$warranty' where sn='$sn'";
	mysql_query($ins_sql) or die('寫入文章錯誤');
		echo "<script>alert('寫入完成!!');location.href='user.php'</script>";
}

//刪除文章
function del_file(){
	global $sn;	
	$del_sql = "DELETE from user where sn='$sn'";
	mysql_query($del_sql) or die('刪除文章錯誤');
		echo "<script>alert('刪除完成!!');location.href='user.php'</script>";
}
function show(){
	echo "妳沒有權限";
}
?>
