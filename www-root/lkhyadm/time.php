<?php
include("header.php");
include("../connect.php");
include("vock_class.php");
set_time_limit(3600);
ini_set("display_errors", true);
?>
<div id="userform">
<?php
  $send = $_POST['send'];
  $st = $_POST['start'];
  $ov = $_POST['over'];
  if($send=="修改"){
  	$sql = "Update ctime SET start = '$st',over = '$ov' where sn = 1";
  	mysql_query($sql) or die('寫入文章錯誤');
	  echo "<script>alert('寫入完成!!');location.href='time.php'</script>";
    }
	$sql = "select * from ctime";
	$result = mysql_query($sql);
	$row = mysql_fetch_array($result);
?>
<form action="" method="POST"/>
上班時間：<input type="test" name="start" value="<?=$row[1];?>"/><br>
下班時間：<input type="test" name="over" value="<?=$row[2];?>"/>
<input type="submit" value="修改" name="send"/>
 </div>

