<?php include("header.php");?>
<style>
textarea{
	width:500px;
}
</style>
<div id="userform">
<?php
	// 查詢徵才說明
	$sql = "SELECT * FROM lk_contents WHERE item='jobs'";
	$result = mysql_query($sql) or die('error1');
	$row = mysql_fetch_array($result);
	// 將 <br> 轉換為換行符號，以便在 textarea 中正確顯示
	$row['content1'] = str_replace("<br>", "\n", $row['content1']);
	$row['content2'] = str_replace("<br>", "\n", $row['content2']);
?>
<form name="thisform" method="POST" action="work.php"/>
  <table width="600px" border="0" cellpadding="0" cellspacing="0">
    <tr>
      <th scope="row">徵才說明</th>
      <td>
		<textarea name="int[]" rows="10" style="width:500px"><?=$row['content1'];?></textarea>
      </td>
    </tr>
	<tr>
      <th width="124" scope="row">工作說明及福利</th>
      <td>
	  <textarea name="int[]" rows="10" style="width:500px"><?=$row['content2'];?></textarea>
	  </td>
    </tr>
    <tr>
    	<td colspan="2">
			<input type="hidden" name="tb" value="jobs"/>
    		<input type="submit" name="send" value="修改" />
    	</td>
    </tr>
  </table>
</form>
</div>
