<? include("index.php");?>
<div id="userform">
<?
if(isset($_GET['send']) && $_GET['send']=="修改"){
	$sn = $_GET['sn'];
	$sql = "SELECT * from lk_news where id=$sn";
	$result = mysql_query($sql) or die('error1');
	$row = mysql_fetch_array($result);
?>	
<form name="thisform" method="POST" action="work.php"/>
  <table width="600px" border="0" cellpadding="0" cellspacing="0">
    <tr>
      <th scope="row">標題</th>
      <td>         		
		<input type="text" name="int[]" value="<?=$row[1];?>" />
      </td>      
    </tr>  
	<tr>
      <th width="124" scope="row">促銷訊息</th>
      <td><textarea type="text" name="int[]" rows="5" style="width:500px"><?=$row[2];?></textarea></td>      
    </tr>
     <tr>
      <th width="124" scope="row">日期</th>
      <td>         		
		<input type="text" class="datepicker" name="int[]" value="<?=$row[3];?>" />
      </td>      
    </tr>     
    <tr>
    	<td colspan="2">
    		<input type="submit" name="send" value="修改" /><input type="reset" value="重填"/>
    	</td>
    </tr>	
  </table>
  <input type="hidden" name="tb" value="news"/>
  <input type="hidden" name="sn" value="<?=$sn;?>"/>
</form>
<?
exit;
}
?>
<form name="thisform" method="POST" action="work.php"/>
  <table width="700px" border="0" cellpadding="0" cellspacing="0"> 
     <tr>
      <th width="124" scope="row">標題</th>
		<td><input type="text" name="int[]" style="width:600px"/></td>
    </tr>
     <tr>
      <th width="124" scope="row">促銷訊息</th>    
		 <td><textarea type="text" rows="5" name="int[]" style="width:600px"></textarea></td>         
    </tr>  
	<tr>
      <th width="124" scope="row">日期</th>
      <td>         		
		<input type="text" name="int[]" class="datepicker"/>
      </td>      
    </tr> 	
    <tr>
    	<td colspan="2">
    		<input type="hidden" name="tb" value="news"/>
    		<input type="submit" name="send" value="新增" /><input type="reset" value="重填"/>
    	</td>
    </tr>	
  </table>
</form>
<p></p>
<table width="600" border="1" cellpadding="0" cellspacing="0" class="display" id="datatb">
<thead> 
 <tr>
	<th scope="col">編號</th> 
	<th scope="col">標題</th>	
	<th scope="col">促銷訊息</th> 	
	<th scope="col">日期</th> 	
    <th scope="col">&nbsp;</th>
    <th scope="col">&nbsp;</th>
  </tr>
</thead>
<tbody>
<?
	$sql = "SELECT * from lk_news order by id desc";
	$result = mysql_query($sql);
	$i=1;
	while($row = mysql_fetch_array($result)){		  
			$up= "<a class='edit' href='news.php?send=修改&sn=".$row[0]."'></a>";
			$de= "<a class='delete' href='work.php?tb=news&send=刪除&sn=".$row[0]."' onclick='if(!confirm(\"確定要刪除此篇??\")){return false;}'></a>";
      echo "<tr>
      		 <td>$i</td>           
			 <td>$row[1]</td>
			 <td>$row[2]</td>
			 <td>$row[3]</td>			 
             <td>$up</td>
             <td>$de</td>
           </tr>";
           $i++;
  }
?>
  </tbody>
  </table>
	<div class="del_all">
		<button id="del_all">刪除所有資料</button>
	</div>
</div>
<div id="confirm" style="display:none">2222222222</div>
<script>
$(function(){
	$("#del_all").click(function(){
		if(confirm("你確定要刪除全部市場最新消息?")){
		$.post("<?php echo WebUrls?>/lkhyadm/work.php",{del_news:"del_news"},function(data){
			alert(data);
			location.reload();
		})
		}
	})
})
</script>	

