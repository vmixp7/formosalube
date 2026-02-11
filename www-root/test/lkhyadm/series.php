<? include("index.php");?>
<script>
	$(function() {
		$( "#datepicker" ).datepicker({ dateFormat: 'yy-mm-dd' });
	});
</script>
<div id="userform">
<?  
if(isset($_GET['send']) && $_GET['send']=="修改"){
	$sn = $_GET['sn'];
	$sql = "select * from lk_activity where id = '$sn'";
	$result = mysql_query($sql);
	$row = mysql_fetch_array($result);
?>	
<form name="thisform" method="POST" action="work.php"/>
  <table width="600px" border="0" cellpadding="0" cellspacing="0">   
    <tr>
      <th width="124" scope="row">商品系列別</th>
      <td><input type="text" value="<?=$row[1];?>" name="int[]"/></td>
    </tr>
    <tr>
    	<td colspan="2">
    		<input type="submit" name="send" value="修改" /><input type="reset" value="重填"/>
    	</td>
    </tr>	
  </table>
  <input type="hidden" name="tb" value="activity"/>
  <input type="hidden" name="sn" value="<?=$sn;?>"/>
</form>
<?
exit;
}
?>
	<form name="thisform" method="POST" action="work.php"/>
  <table width="600px" border="0" cellpadding="0" cellspacing="0">   
    <tr>
      <th width="124" scope="row">商品系列別</th>
      <td><input type="text" name="int[]"/></td>
    </tr>    
    <tr>
    	<td colspan="2">
    		<input type="hidden" name="tb" value="activity"/>
    		<input type="submit" name="send" value="新增" /><input type="reset" value="重填"/>
    	</td>
    </tr>	
  </table>

</form>
<p></p>
  <table width="600" border="1" cellpadding="0" cellspacing="0">
  <tr>
    <th scope="col">編號</th>
    <th scope="col">名稱</th>      
    <th scope="col">&nbsp;</th>
    <th scope="col">&nbsp;</th>
  </tr>
<?
	$sql = "select * from lk_activity";
	$result = mysql_query($sql);
	$i=1;
	while($row = mysql_fetch_array($result)){		  
			$up= "<a href='activity.php?send=修改&sn=".$row[0]."'>修改</a>";
			$de= "<a href='work.php?tb=activity&send=刪除&sn=".$row[0]."' onclick='if(!confirm(\"確定要刪除此篇??\")){return false;}'>刪除</a>";
      echo "<tr>
      			 <td>$i</td>
             <td>$row[1]</td>
             <td>$up</td>
             <td>$de</td>
           </tr>";
           $i++;
  }
?>
  </table>

</div>

