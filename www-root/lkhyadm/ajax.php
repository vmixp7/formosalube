<?php
include("connect.php");
include("vock_class.php");
$col = $_POST['col'];
$id = substr($_POST['id'],5);
$val = $_POST['val'];
$sql="update lk_product set $col = '$val' where sn = $id";
$rs = mysql_query($sql);
mysql_query($rs);
echo $sql;

?>
