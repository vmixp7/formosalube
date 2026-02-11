<?php include("header.php");?>
<div id="userform">
<select id="sel_class" onChange="location.href='product_edit.php?class='+this.value">
<?php
	$sql = "SELECT * FROM lk_class";
	$result = mysql_query($sql);
	while($row = mysql_fetch_array($result)){
			echo "<option>".$row['class']."</option>";
	}
?>
</select>
<table class="display" id="datatb" border="1" cellpadding="0" cellspacing="0">
 <thead>
  <tr>
    <th width="40" scope="col">編號</th>
    <th width="40" scope="col">商品品項</th>
    <th width="100" scope="col">品名</th>
	<th width="200" scope="col">商品介紹</th>
    <th scope="col">規格</th>
    <th width="90" scope="col">商品照</th>
	<th width="40" scope="col">最新產品</th>
	<th width="40" scope="col">熱門產品</th>
	<th width="40" scope="col">排序</th>
    <th width="40" scope="col">&nbsp;</th>
    <th width="40" scope="col">&nbsp;</th>
  </tr>
</thead>
<tbody>
<?php
	isset($_GET['class'])?$class = $_GET['class']:$class = '工業';
	$sql = "SELECT * from lk_product where class = '$class' order by sort";
	$result = mysql_query($sql);
	$i=1;
	while($row = mysql_fetch_array($result)){
			$up= "<a class='edit' href='product_add.php?send=修改&sn=".$row[0]."'></a>";
			$de= "<a class='delete' href='work.php?tb=product_edit&send=刪除&sn=".$row[0]."' onclick='if(!confirm(\"確定要刪除此篇??\")){return false;}'></a>";
      $intro =  nl2br($row[7]);
      echo "<tr>
      			 <td>$i</td>
             <td>$row[1]</td>
             <td>$row[2]</td>
             <td>$row[3]</td>
             <td>$row[4]</td>
             <td><img src='../images/product/$row[5]' width=100px/></td>
			 <td>$row[7]</td>
             <td>$row[8]</td>
			<td>$row[11]</td>
             <td>$up</td>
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
	$("#sel_class option").each(function(){
        if($(this).text() == '<?php echo $class;?>'){
			$(this).prop('selected',true);
		}
	})
})
</script>

