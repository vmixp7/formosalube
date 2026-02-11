<?php include("header.php");?>
<script>
	$(function() {
		$( "#datepicker" ).datepicker({ dateFormat: 'yy-mm-dd' });
	});
</script>
<div id="userform">
<?php
if($_GET['send']=="修改"){
	$sn = $_GET['sn'];
	$sql = "select * from user where sn = '$sn'";
	$result = mysql_query($sql);
	$row = mysql_fetch_array($result);
?>
<form name="thisform" method="POST" action="userwork.php"/>
  <table width="600px" border="0" cellpadding="0" cellspacing="0">
    <tr>
      <th width="124" scope="row">車號</th>
      <td><input type="text" value="<?=$row[1];?>" name="int[]"/></td>
    </tr>
    <tr>
      <th scope="row">客戶姓名</th>
      <td><input type="text" value="<?=$row[2];?>" name="int[]"/></td>
    </tr>
    <tr>
      <th scope="row">電話</th>
      <td><input type="text" value="<?=$row[3];?>" name="int[]"/></td>
    </tr>
    <tr>
      <th scope="row">地區</th>
      <td>
      	<select name="int[]"/>
      		<option <?php if($row[4]=="桃園")echo "selected";?>>桃園</option>
      		<option <?php if($row[4]=="新竹")echo "selected";?>>新竹</option>
      		<option <?php if($row[4]=="苗栗")echo "selected";?>>苗栗</option>
      		<option <?php if($row[4]=="台中")echo "selected";?>>台中</option>
      	</select>
      </td>
    </tr>
    <tr>
      <th scope="row">地址</th>
      <td><input type="text" size="80" value="<?=$row[5];?>" name="int[]"/></td>
    </tr>
    <tr>
      <th scope="row">購買日期</th>
      <td><input type="text" value="<?=$row[6];?>" name="int[]" id="datepicker"/></td>
    </tr>
    <tr>
      <th scope="row">是否保固</th>
      <td><input type="radio" name="warranty" value="1" <?php if($row[7]==1)echo "checked";?>/>是<input type="radio" name="warranty" value="0" <?php if($row[7]==0)echo "checked";?>/>否</td>
    </tr>
    <tr>
    	<td colspan="2">
    		<input type="submit" name="send" value="修改" /><input type="reset" value="重填"/>
    	</td>
    </tr>
  </table>
  <input type="hidden" name="sn" value="<?=$sn;?>"/>
</form>
<?
exit;
}
?>
	<form name="thisform" method="POST" action="userwork.php"/>
  <table width="600px" border="0" cellpadding="0" cellspacing="0">
    <tr>
      <th width="124" scope="row">車號</th>
      <td><input type="text" name="int[]"/></td>
    </tr>
    <tr>
      <th scope="row">客戶姓名</th>
      <td><input type="text" name="int[]"/></td>
    </tr>
    <tr>
      <th scope="row">電話</th>
      <td><input type="text" name="int[]"/></td>
    </tr>
    <tr>
      <th scope="row">地區</th>
      <td>
      	<select name="int[]"/>
      		<option>桃園</option>
      		<option>新竹</option>
      		<option>苗栗</option>
      		<option>台中</option>
      	</select>
      </td>
    </tr>
    <tr>
      <th scope="row">地址</th>
      <td><input type="text" size="80" name="int[]"/></td>
    </tr>
    <tr>
      <th scope="row">購買日期</th>
      <td><input type="text" name="int[]" id="datepicker"/></td>
    </tr>
    <tr>
      <th scope="row">是否保固</th>
      <td><input type="radio" name="warranty" value="1">是<input type="radio" name="warranty" value="0">否</td>
    </tr>
    <tr>
    	<td colspan="2">
    		<input type="submit" name="send" value="新增車主" /><input type="reset" value="重填"/>
    	</td>
    </tr>
  </table>
</form>
<p></p>
  <table width="600" border="1" cellpadding="0" cellspacing="0">
  <tr>
    <th scope="col">編號</th>
    <th scope="col">車號</th>
    <th scope="col">客戶姓名</th>
    <th scope="col">電話</th>
    <th scope="col">地區</th>
    <th scope="col">地址</th>
    <th scope="col">購買日期</th>
    <th scope="col">是否保固</th>
    <th scope="col">&nbsp;</th>
    <th scope="col">&nbsp;</th>
  </tr>
<?php
	$sql = "select * from user";
	$result = mysql_query($sql);
	$i=1;
	while($row = mysql_fetch_array($result)){
			$up= "<a href='user.php?send=修改&sn=".$row[0]."'>修改</a>";
			$de= "<a href='userwork.php?send=刪除&sn=".$row[0]."' onclick='if(!confirm(\"確定要刪除此篇??\")){return false;}'>刪除</a>";
      echo "<tr>
      			 <td>$i</td>
             <td>$row[1]</td>
             <td>$row[2]</td>
             <td>$row[3]</td>
             <td>$row[4]</td>
             <td>$row[5]</td>
             <td>$row[6]</td>
             <td>$row[7]</td>
             <td>$up</td>
             <td>$de</td>
           </tr>";
           $i++;
  }
?>
  </table>

</div>

