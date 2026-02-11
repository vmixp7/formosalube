<?php include("header.php");?>
<script>
	$(function() {
		$( "#datepicker" ).datepicker({ dateFormat: 'yy-mm-dd' });
	});
</script>
<div id="userform">
<?php
if(isset($_GET['send']) && $_GET['send']=="修改1"){
	$sn = $_GET['sn'];
	$sql = "select * from lk_hiking_type where id = '$sn'";
	$result = mysql_query($sql);
	$row = mysql_fetch_array($result);
?>
 <form name="uploadf" action="work.php" method="POST" enctype="multipart/form-data" onsubmit="return getName()">
  <table width="800px" border="0" cellpadding="0" cellspacing="0">
     <tr>
      <th width="124" scope="row">活動項目</th>
      <td><input type="text" name="int[]" value="<?=$row[1];?>"/></td>
    </tr>
    <tr>
      <th width="124" scope="row">活動介紹</th>
      <td><textarea name="int[]" rows="5" style="width:500px"><?=$row[2];?></textarea></td>
    </tr>
     <tr>
      <th width="124" scope="row">行程表</th>
      <td><?php echo $row[3];?> <input type="file" name="upload[]"/></td>
    </tr>
	 <tr>
      <th width="124" scope="row">活動封面</th>
      <td><img src="<?=WebImg.'/hiking/'.$row[4];?>" width="100px"/><input type="file" name="upload[]"/></td>
    </tr>
    <tr>
    	<td colspan="2">
    		<input type="hidden" name="tb" value="hiking_type"/>
			<input type="hidden" name="sn" value="<?=$sn;?>"/>
    		<input type="submit" name="send" value="修改" /><input type="reset" value="重填"/>
    	</td>
    </tr>
  </table>
</form>
<?php
	exit;
}elseif(isset($_GET['send']) && $_GET['send']=="修改2"){
	$sn = $_GET['sn'];
	$sql = "select a.*,b.type from lk_hiking as a left join lk_hiking_type as b on(a.type_id=b.id) where a.id = '$sn'";
	$result = mysql_query($sql) or die('111');
	$row = mysql_fetch_array($result);
?>
<form name="thisform" method="POST" action="work.php"/>
  <table width="600px" border="0" cellpadding="0" cellspacing="0">
    <tr>
      <th width="124" scope="row">展覽類別</th>
	  <td>
		<select name="int[]">
		<?php
			echo "<option value='".$row['type_id']."'>".$row['type']."</option>";
		?>
		</select>
	  </td>
    </tr>
	<tr>
      <th width="124" scope="row">活動名稱</th>
      <td><input type="text" value="<?=$row[1];?>" name="int[]"/></td>
    </tr>
	<tr>
      <th width="124" scope="row">活動日期</th>
      <td><input type="text" class="datepicker" value="<?=$row[2];?>" name="int[]"/></td>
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
  <input type="hidden" name="tb" value="hiking"/>
  <input type="hidden" name="sn" value="<?=$sn;?>"/>
</form>
<?php
exit;
}
?>
 <form name="uploadf" action="work.php" method="POST" enctype="multipart/form-data" onsubmit="return getName()">
  <table width="800px" border="0" cellpadding="0" cellspacing="0">
     <tr>
      <th width="124" scope="row">活動項目</th>
      <td><input type="text" name="int[]" /></td>
    </tr>
    <tr>
      <th width="124" scope="row">活動介紹</th>
      <td><textarea name="int[]"></textarea></td>
    </tr>
     <tr>
      <th width="124" scope="row">行程表</th>
      <td><input type="file" name="upload[]"/></td>
    </tr>
	 <tr>
      <th width="124" scope="row">活動封面</th>
      <td><input type="file" name="upload[]"/></td>
    </tr>
    <tr>
    	<td colspan="2">
    		<input type="hidden" name="tb" value="hiking_type"/>
    		<input type="submit" name="send" value="新增" /><input type="reset" value="重填"/>
    	</td>
    </tr>
  </table>
</form>
<br>
 <table width="100%" border="1" cellpadding="0" cellspacing="0">
  <tr>
    <th scope="col">編號</th>
    <th scope="col">活動項目</th>
	<th scope="col">活動介紹</th>
    <th scope="col">修改</th>
    <th scope="col">刪除</th>
  </tr>
<?php
	$sql = "select * from lk_hiking_type";
	$result = mysql_query($sql);
	$i=1;
	while($row = mysql_fetch_array($result)){
			$up= "<a class='edit' href='hiking.php?send=修改1&sn=".$row[0]."'></a>";
			$de= "<a class='delete' href='work.php?tb=hiking_type&send=刪除&sn=".$row[0]."' onclick='if(!confirm(\"將會刪除此活動項目的所有資料,確定要刪除?\")){return false;}'></a>";
			echo "<tr>
      		 <td>$i</td>
             <td>$row[1]</td>
			 <td>$row[2]</td>
             <td>$up</td>
             <td>$de</td>
           </tr>";
           $i++;
  }
?>

</table>
<hr>
<form name="thisform" method="POST" action="work.php"/>
  <table width="600px" border="0" cellpadding="0" cellspacing="0">
    <tr>
      <th width="124" scope="row">活動項目</th>
		<td>
		<select name="int[]">
		<?php
			$sql = "SELECT * from lk_hiking_type";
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
    	<td colspan="2">
    		<input type="hidden" name="tb" value="hiking"/>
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
	<th scope="col">照片數</th>
	<th scope="col">上傳照片</th>
    <th scope="col">修改</th>
    <th scope="col">刪除</th>
  </tr>
  </thead>
  <tbody>
<?php
	$sql = "select a.*,b.* from lk_hiking as a left join lk_hiking_type as b on (a.type_id = b.id) order by a.id desc";
	$result = mysql_query($sql);
	$i=1;
	while($row = mysql_fetch_array($result)){
			$fname = substr($row['type'],0,1).$row['startday'];
			$up = "<a class='photo' href='plugins/jq_upload/hiking/' target='_blank' ></a>";
			$ed= "<a class='edit' href='hiking.php?send=修改2&sn=".$row[0]."' ></a>";
			$de= "<a class='delete' href='work.php?tb=hiking&send=刪除&sn=".$row[0]."&delname=".$fname."&qty=".$row['imgtotal']."' onclick='if(!confirm(\"確定要刪除此篇??\")){return false;}'></a>";
      echo "<tr>
      		 <td>$i</td>
             <td>$row[1]</td>
			 <td>".substr($row['type'],0,1)."</td>
			 <td>$row[2]</td>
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
		var tb='hiking_type';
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

