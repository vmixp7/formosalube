<? include("index.php");?>
<div id="userform">
  <table class="display" id="datatb" border="1" cellpadding="0" cellspacing="0">
 <thead>
  <tr>
    <th width="40" scope="col">編號</th>
    <th width="40" scope="col">商品品項</th>	
    <th width="100" scope="col">品名</th>	      
    <th width="90" scope="col">商品照</th> 
    <th width="40" scope="col">排序</th>
  </tr>
</thead>
<tbody>
<?
	$sql = "SELECT * from lk_product where new = 1 order by new_sort";
	$result = mysql_query($sql);
	$i=1;	
	while($row = mysql_fetch_array($result)){     
      echo "<tr>
      		<td>$i</td>            
             <td>$row[1]</td>
             <td>$row[2]</td>                          
             <td><img src='../images/product/$row[5]' width=100px/></td>		  		
             <td><input id='sort_$row[0]' type='text' name='sort' value='$row[9]'/></td>           
           </tr>";
		$i++;	
  }
?>	
	</tbody>
  </table>
</div>
<script type="text/javascript">
$(document).ready(function(){
  $("input").change(function(){
    col='new_sort';
	var id=$(this).attr('id');
	var val=$(this).val();
    $.post("ajax.php",{col:col,id:id,val:val},function(data){     
		location.reload();	
    });
  });
});
</script>