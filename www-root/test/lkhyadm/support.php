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
	$sql = "SELECT a.*,b.class from lk_support as a left join lk_class as b on (a.class_id=b.id) where a.id=$sn";
	$result = mysql_query($sql) or die('error1');
	$row = mysql_fetch_array($result);
?>	
<form name="thisform" method="POST" action="work.php"/>
  <table width="600px" border="0" cellpadding="0" cellspacing="0">
     <tr>
      <th width="124" scope="row">油品</th>
      <td>	
		<select name="int[]"/>
			<?php 
			$sql = "SELECT * from lk_class";
			$result = mysql_query($sql) or die('error2');	
			while($row2 = mysql_fetch_array($result)){			
			?>
				<option value="<?php echo $row2[0];?>" <?php if($row2[0]==$row[1])echo 'selected';?> ><?php echo $row2[1];?></option>
			<?php } ?>			
		</select>		
	  </td>      
    </tr>
     <tr>
      <th width="124" scope="row">文件項目</th>
      <td>         		
		<select name="int[]">
			<option <?php if($row[2]=='datasheet')echo 'selected';?>>datasheet</option>
			<option <?php if($row[2]=='msds')echo 'selected';?>>msds</option>
		</select>
	 </td>      
    </tr> 
     <tr>
      <th width="124" scope="row">文件名稱</th>
      <td>         		
		<input type="text" name="int[]" value="<?=$row[3];?>" />
      </td>      
    </tr> 
     <tr>
      <th width="124" scope="row">連結</th>	   
      <td>	
		<textarea name="int[]"><?=$row[4];?></textarea>
      </td>      
    </tr> 	
    <tr>
    	<td colspan="2">
    		<input type="submit" name="send" value="修改" /><input type="reset" value="重填"/>
    	</td>
    </tr>	
  </table>
  <input type="hidden" name="tb" value="support"/>
  <input type="hidden" name="sn" value="<?=$sn;?>"/>
</form>
<?
exit;
}
?>
	<form name="thisform" method="POST" action="work.php"/>
  <table width="600px" border="0" cellpadding="0" cellspacing="0"> 
     <tr>
      <th width="124" scope="row">油品</th>
      <td>
		<?php
		$sql = "SELECT * from lk_class";
		$result = mysql_query($sql);
		?>
	    <select name="int[]"/>
			<?php while($row = mysql_fetch_array($result)){ 		
			echo "<option value='".$row[0]."'>".$row[1]."</option>";
			}
			?>
		</select>		
	  </td>
    </tr>
	 <tr>
      <th width="124" scope="row">文件項目</th>
      <td>
	  <select name="int[]"/>
		  <option>datasheet</option>
		  <option>msds</option>
	  </select>	
	 </td>
    </tr>     
 <tr>
      <th width="124" scope="row">文件名稱</th>
      <td><input type="text" name="int[]"/></td>
    </tr>     
 <tr>
      <th width="124" scope="row">連結</th>
      <td>
	  <textarea name="int[]"></textarea>
	  </td>
    </tr>    	
    <tr>
    	<td colspan="2">
    		<input type="hidden" name="tb" value="support"/>
    		<input type="submit" name="send" value="新增" /><input type="reset" value="重填"/>
    	</td>
    </tr>	
  </table>

</form>
<p></p>
  <table width="600" border="1" cellpadding="0" cellspacing="0">
  <tr>
    <th scope="col">編號</th>    
    <th scope="col">油品</th>
	<th scope="col">文件項目</th> 
	<th scope="col">文件名稱</th>
	<th scope="col">連結</th> 	
    <th scope="col">&nbsp;</th>
    <th scope="col">&nbsp;</th>
  </tr>
<?
	$sql = "SELECT a.*,b.class from lk_support as a left join lk_class as b on (a.class_id=b.id) order by id desc";
	$result = mysql_query($sql);
	$i=1;
	while($row = mysql_fetch_array($result)){		  
			$up= "<a class='edit' href='support.php?send=修改&sn=".$row[0]."'></a>";
			$de= "<a class='delete' href='work.php?tb=support&send=刪除&sn=".$row[0]."' onclick='if(!confirm(\"確定要刪除此篇??\")){return false;}'></a>";
      echo "<tr>
      			 <td>$i</td>
             <td>$row[5]</td>
			 <td>$row[2]</td>   
			 <td>$row[3]</td>
			 <td>$row[4]</td>   	
             <td>$up</td>
             <td>$de</td>
           </tr>";
           $i++;
  }
?>
  </table>

</div>

