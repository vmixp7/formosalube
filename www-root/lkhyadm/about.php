<?php include("header.php");?>
<style>
textarea{
	width:350px;
}
.ab_img{
	width:120px;
	float:right;
}

</style>
<div id="userform">
<?php
	$sql = "SELECT * from lk_about";
	$result = mysql_query($sql) or die('error1');
	$row = mysql_fetch_array($result);
?>
<form name="thisform" method="POST" action="work.php"/>
  <table width="600px" border="0" cellpadding="0" cellspacing="0">
    <tr>
      <th scope="row">公司簡介</th>
      <td>
		<textarea type="text" name="int[]" rows="8" style="width:500px"><?=$row[1];?></textarea>
      </td>
    </tr>
	<tr>
      <th width="124" scope="row">經營目標</th>
      <td>
	  <textarea type="text" name="int[]" rows="3" /><?=$row[2];?></textarea>
		<div class="ab_img">
		  <img src="<?php echo WebImg?>/about/photo-1.jpg" />
		  <h5>photo-1.jpg</h5>
		</div>
	  </td>
    </tr>
     <tr>
      <th width="124" scope="row">辦公室</th>
      <td>
		<textarea type="text" name="int[]"  rows="5" /><?=$row[3];?></textarea>
		<div class="ab_img">
		<img src="<?php echo WebImg?>/office_1.jpg" />
		 <h5>office_1.jpg</h5>
		</div>
	  </td>
    </tr>
     <tr>
      <th width="124" scope="row">林口倉地址</th>
      <td>
		<textarea type="text" name="int[]" rows="5" /><?=$row[4];?></textarea>
		<div class="ab_img">
		<img src="<?php echo WebImg?>/warehouse_1.jpg" />
		 <h5>warehouse_1.jpg</h5>
		</div>
	  </td>
    </tr>
     <tr>
      <th width="124" scope="row">台中倉地址</th>
      <td>
		<textarea type="text" name="int[]" rows="5" /><?=$row[5];?></textarea>
		<div class="ab_img">
		<img src="<?php echo WebImg?>/warehouse_2.jpg" />
		 <h5>warehouse_2.jpg</h5>
		</div>
	  </td>
    </tr>
     <tr>
      <th width="124" scope="row">高雄倉地址</th>
      <td>
		<textarea type="text" name="int[]" rows="5"  /><?=$row[6];?></textarea>
		<div class="ab_img">
		<img src="<?php echo WebImg?>/office_1.jpg" />
		 <h5>warehouse_3.jpg</h5>
		</div>
	  </td>
    </tr>
    <tr>
    	<td colspan="2">
			<input type="hidden" name="tb" value="about"/>
    		<input type="submit" name="send" value="修改" /><button formtarget="_blank" formaction="<?php echo WebUrls?>/lkhyadm/plugins/jq_upload/about" >修改照片</button>
    	</td>
    </tr>
  </table>
</form>
</div>




