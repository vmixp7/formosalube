<?php include("header.php");?>
<script>
	$(function() {
		$( "#datepicker" ).datepicker({ dateFormat: 'yy-mm-dd' });
	});
</script>
<div id="userform">
<?php
if(isset($_GET['send']) && $_GET['send']=="修改"){
	$sn = $_GET['sn'];
	$sql = "select * from lk_activity where id = '$sn'";
	$result = mysql_query($sql);
	$row = mysql_fetch_array($result);
?>
<form name="thisform" method="POST" action="work.php"/>
  <table width="600px" border="0" cellpadding="0" cellspacing="0">
    <tr>
      <th width="124" scope="row">展覽類別</th>
		<td>
		<select name="int[]">
		<?php
				$sql2 = "select * from lk_activity_type";
			   $result2 = mysql_query($sql2);
			   while($row2 = mysql_fetch_array($result2)){
		?>
		<option value='<?=$row2[0];?>' <? if($row2[0]==$row['type'])echo 'selected';?>/><?=$row2[1];?></option>
		<?php
		}
		?>
		</select>
		</td>
    </tr>
	<tr>
      <th width="124" scope="row">展覽名稱</th>
      <td><input type="text" value="<?=$row[1];?>" name="int[]"/></td>
    </tr>
	<tr>
      <th width="124" scope="row">展出日期</th>
      <td><input type="text" class="datepicker" value="<?=$row[2];?>" name="int[]"/></td>
    </tr>
	 <tr>
      <th width="124" scope="row">研討會資訊</th>
      <td>
	  <textarea name="int[]" style="width:450px"><?=$row[6];?></textarea>
	  </td>
    </tr>
	<tr>
      <th width="124" scope="row">照片數</th>
      <td><input type="text" value="<?=$row[5];?>" name="int[]"/></td>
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
<?php
exit;
}
?>
<!--
<input type="text" id="new_type" style="width:150px"><button id="add_type" style="margin-top:-10px">新增類別</button>
 <table id="up_type" border="0" cellpadding="0" cellspacing="0">
    <tr>
      <th width="20" scope="row">編號</th>
      <th scope="row">展覽類別</th>
		 <th scope="row">刪除</th>
	</tr>
	<?php
	$sql = "SELECT * FROM  lk_activity_type";
	$result = mysql_query($sql);
	$i=1;
	while($row = mysql_fetch_array($result)){
			$up= "<a href='activity.php?send=修改&sn=".$row[0]."'>修改</a>";
			$de= "<a class='delete' href='work.php?tb=activity_type&send=刪除&sn=".$row[0]."' onclick='if(!confirm(\"確定要刪除此篇??\")){return false;}'></a>";
    ?>
	<tr>
		<td><?=$i;?></td>
		<td><input class="uptype" id="val_<?=$row[0];?>" type="text" value="<?=$row[1];?>"/> </td>
		<td><?=$de;?></td>
    </tr>
    <?php
	$i++;
	}
	?>
</table><br>
-->
<form name="thisform" method="POST" action="work.php"/>
  <table width="600px" border="0" cellpadding="0" cellspacing="0">
    <tr>
      <th width="124" scope="row">活動類別</th>
		<td>
		<select name="int[]">
		<?php
			$sql = "SELECT * from lk_activity_type";
			$result = mysql_query($sql) or die('error2');
			while($row2 = mysql_fetch_array($result)){
				echo "<option value='".$row2[0]."'>".$row2[1]."</option>";
			}
		?>
		</select>

		</td>
    </tr>
	<tr>
      <th width="124" scope="row">活動名稱</th>
      <td><input type="text" name="int[]"/></td>
    </tr>
	<tr>
      <th width="124" scope="row">活動日期</th>
      <td><input type="text" class="datepicker" name="int[]"/></td>
    </tr>
	 <tr>
      <th width="124" scope="row">研討會資訊</th>
      <td>
	  <textarea name="int[]" style="width:450px"></textarea>
	  </td>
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
  <table width="100%" border="1" cellpadding="0" cellspacing="0" id="datatb">
  <thead>
  <tr>
    <th scope="col">編號</th>
    <th scope="col">活動名稱</th>
	<th scope="col">相片代號</th>
	<th scope="col">活動日期</th>
	<th scope="col">研討會資訊</th>
	<th scope="col">照片數</th>
	<th scope="col">&nbsp;</th>
    <th scope="col">&nbsp;</th>
    <th scope="col">&nbsp;</th>
  </tr>
  </thead>
  <tbody>
<?php
	$sql = "select a.*,b.* from lk_activity as a left join lk_activity_type as b on (a.type = b.id)";
	$result = mysql_query($sql);
	$i=1;
	while($row = mysql_fetch_array($result)){
			$fname = substr($row['activity_type'],0,1).$row['startday'];
			$up = "<a class='photo' href='plugins/jq_upload/seminar/' target='_blank'></a>";
			$ed= "<a class='edit' href='activity.php?send=修改&sn=".$row[0]."'></a>";
			$de= "<a class='delete' href='work.php?tb=activity&send=刪除&sn=".$row[0]."&delname=".$fname."&qty=".$row['imgtotal']."' onclick='if(!confirm(\"確定要刪除此篇??\")){return false;}'></a>";
      echo "<tr>
			<td>$i</td>
			<td>$row[1]</td>
			<td>".substr($row['activity_type'],0,1)."</td>
			<td>$row[2]</td>
			<td>$row[6]</td>
			<td>$row[5]</td>
			<td>$up</td>
			<td>$ed</td>
			<td>$de</td>
			</tr>";
           $i++;
  }
?>
  </tbody>
  </table>
</div>
<script>
$(function(){
	$("#add_type").click(function(){
		var newType = $("#new_type").val();
		$.post("<?php echo WebUrls?>/lkhyadm/work.php",{add_type:"add_type",new_type:newType},function(data){
			if(data == 0){
				alert(999);
			}else{
				location.reload();
			}
		})
	});
	$(".uptype").change(function(){
		var tb='activity_type';
		var sn=$(this).attr('id');
		var val=$(this).val();
		sn = sn.substr(4);
		val=$(this).val();
		$.post("work.php",{send:'修改',tb:tb,val:val,sn:sn},function(data){
			location.reload();
		});
	});

})
</script>

