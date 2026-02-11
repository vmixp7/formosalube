<? include("index.php");?>
<script language="JavaScript">
function getName() {
  var Ary = document.uploadf.upload.value.split('\\');
  document.uploadf.fname.value=Ary[Ary.length-1];
  return true;
}
</script>
<style>
	img{width:50px;}
</style>	
<div id="userform">
<?  
if(isset($_GET['send']) && $_GET['send']=="修改"){
	$sn = $_GET['sn'];
	$sql = "SELECT * from lk_product where sn = $sn";
	$result = mysql_query($sql);
	$row = mysql_fetch_array($result);
?>	
<form name="uploadf" action="work.php" method="POST" enctype="multipart/form-data" onsubmit="return getName()">
  <table width="800px" border="0" cellpadding="0" cellspacing="0">  
     <tr>
      <th width="124" scope="row">商品項目</th>
      <td>    	
      	<select name="int[]"/>
			<?
			   $sql2 = "select * from lk_class";
			   $result2 = mysql_query($sql2);
			   while($row2 = mysql_fetch_array($result2)){
			?>
				<option value='<?=$row2[1];?>' <? if($row2[1]==$row[1])echo 'selected';?>/><?=$row2[1];?></option> 		
			<? 
			}
			?>    	  			
      	</select>	
      </td>      
    </tr>   
	<tr>
      <th width="124" scope="row">品名</th>
      <td><input type="text" name="int[]" value="<?=$row[2];?>"/></td>
    </tr> 
    <tr>
      <th width="124" scope="row">商品介紹</th>
      <td><textarea name="int[]" rows="5" cols="55"><?=$row[3];?></textarea></td>
    </tr>
	<tr>
      <th width="124" scope="row">商品規格</th>
      <td><textarea name="int[]" rows="5" class="ckeditor" style="width:800px"><?=$row[4];?></textarea></td>
    </tr> 		
     <tr>
      <th width="124" scope="row">商品圖</th>
      <td><img src="../images/product/<?=$row[5];?>"/><input type="file" name="upload"/></td>
    </tr>   
    <tr>
      <th width="124" scope="row">上傳日期</th>
      <td><input type="text" name="int[]" value="<?=$row[6];?>"/></td>
    </tr>
	 <tr>
      <th width="124" scope="row">其他</th>
      <td>最新產品<input id="pro_new" type="checkbox" name="new" value="1" <?if($row[7]==1)echo 'checked';?>/> 熱門產品<input id="pro_hot" type="checkbox" name="hot" value="1" <?if($row[8]==1)echo 'checked';?>/></td>
    </tr>	
    <tr>
    	<td colspan="2">
    		<input type="hidden" name="sn" value="<?=$sn;?>"/>
    		<input type="hidden" name="tb" value="product_add"/>
    		<input type="submit" name="send" value="修改" /><input type="reset" value="重填"/>
    	</td>
    </tr>	
  </table>
</form>
<?php
exit;
}
?>
 <form name="uploadf" action="work.php" method="POST" enctype="multipart/form-data" onsubmit="return getName()">
  <table width="800px" border="0" cellpadding="0" cellspacing="0">  
     <tr>
      <th width="124" scope="row">商品項目</th>
      <td>    	
      	<select name="int[]"/>
      	<option >請選擇</option>
        <?
	       $sql = "select * from lk_class";
	       $result = mysql_query($sql);
	       while($row = mysql_fetch_array($result)){ 		
           echo "<option value='$row[1]'>$row[1]</option>";
         }
         ?>    		
      	</select>	
      </td>      
    </tr>
	<tr>
      <th width="124" scope="row">品名</th>
      <td><input type="text" name="int[]" /></td>
    </tr>     	
    <tr>
      <th width="124" scope="row">商品介紹</th>
      <td><textarea name="int[]"></textarea></td>
    </tr> 
	<tr>
      <th width="124" scope="row">商品規格</th>
      <td><textarea name="int[]" class="ckeditor" style="width:600px"></textarea></td>
    </tr>        
     <tr>
      <th width="124" scope="row">商品圖</th>
      <td><input type="file" name="upload"/></td>
    </tr>   
	<tr>
      <th width="124" scope="row">上傳日期</th>
      <td><input type="text" name="int[]"/></td>
    </tr> 
  	<tr>
      <th width="124" scope="row">其他</th>
      <td>最新產品<input type="checkbox" name="new" value="1"/> 熱門產品<input type="checkbox" name="hot" value="1"/></td>
    </tr>
    <tr>
    	<td colspan="2">    		
    		<input type="hidden" name="tb" value="product_add"/>
    		<input type="submit" name="send" value="新增" /><input type="reset" value="重填"/>
    	</td>
    </tr>	
  </table>
</form>
</div>
