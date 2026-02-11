<? include("index.php");?>
<div id="userform">
<?  
if(isset($_GET['send']) && $_GET['send']=="修改"){
	$sn = $_GET['sn'];
	$sql = "SELECT * from lk_promotions where id=$sn";
	$result = mysql_query($sql) or die('error1');
	$row = mysql_fetch_array($result);
?>	
<form name="thisform" method="POST" action="work.php"/>
  <table width="600px" border="0" cellpadding="0" cellspacing="0">
     <tr>
      <th width="124" scope="row">促銷訊息</th>
      <td><textarea type="text" name="int[]" class="ckeditor"><?=$row[1];?></textarea></td>      
    </tr>
     <tr>
      <th width="124" scope="row">日期</th>
      <td>         		
		<input class="datepicker" type="text" name="int[]" value="<?=$row[2];?>" />
      </td>      
    </tr>     
    <tr>
    	<td colspan="2">
    		<input type="submit" name="send" value="修改" /><input type="reset" value="重填"/>
    	</td>
    </tr>	
  </table>
  <input type="hidden" name="tb" value="promotions"/>
  <input type="hidden" name="sn" value="<?=$sn;?>"/>
</form>
<?
exit;
}
?>
<form name="thisform" method="POST" action="work.php"/>
  <table width="700px" border="0" cellpadding="0" cellspacing="0"> 
     <tr>
      <th width="124" scope="row">促銷訊息</th>
     <td><textarea type="text" name="int[]" style="width:600px" class="ckeditor"></textarea></td>      
    </tr>
     <tr>
      <th width="124" scope="row">日期</th>
      <td>         		
		<input class="datepicker" type="text" name="int[]" />
      </td>      
    </tr>     
    <tr>
    	<td colspan="2">
    		<input type="hidden" name="tb" value="promotions"/>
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
	<th scope="col">促銷訊息</th>	
	<th scope="col">日期</th> 	
    <th scope="col">&nbsp;</th>
    <th scope="col">&nbsp;</th>
  </tr>
</thead>
<tbody>
<?
	$sql = "SELECT * from lk_promotions order by id desc";
	$result = mysql_query($sql);
	$i=1;
	while($row = mysql_fetch_array($result)){		  
			$up= "<a class='edit' href='promotions.php?send=修改&sn=".$row[0]."'></a>";
			$de= "<a class='delete' href='work.php?tb=promotions&send=刪除&sn=".$row[0]."' onclick='if(!confirm(\"確定要刪除此篇??\")){return false;}'></a>";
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
  </tbody>
  </table>
</div>

