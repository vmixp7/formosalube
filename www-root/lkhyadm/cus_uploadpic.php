<?php  
    define(_EMPLOYEE_UPLOAD_,'上傳');
    define(_EMPLOYEE_PIC1_,'照片一');
    define(_EMPLOYEE_PIC2_,'照片二');
    define(_EMPLOYEE_PIC3_,'照片三');
    define(_COMMON_DOWNLOAD_,'下載');
?>
<script type="text/javascript" src="js/jquery.js"></script> 
<script>
	function show_pic(pic_url)
	{
		var pic = $('#'+pic_url).val();
		$('#show_pic').html('<a href="#" onclick="empty_pic()" ><img src="'+pic+'" board="0" width="200" height="200"></a>');
	}
	
	function empty_pic()
	{
		$('#show_pic').html('');
	}
</script>
<?php
$noMenuBar = 1;//表示不要出現menu列
$rcn = $_REQUEST['rcn'];
//------------------------------------------------------------------------------
//程式: uploadpic.php
//用途: 上傳圖片
//作者: 郭廖軒
//讀取:
//說明:
//-----------------------------------------------------------------------------
//include ("../config.inc.php");
//include ("$INCLUDE_DIR/DB.inc.php");
//include ("$BASE_DIR/auth.inc.php");
//include ("$INCLUDE_DIR/VFunction.inc.php");
//-----------------------------------------------------------------------------
?>

<form enctype="multipart/form-data" action="cus_uploadpic.php" method="POST">
	<input type="hidden" id="tmp_pic1" value="../public/cuspic/<?=$rcn?>-1" />
    <a href="#" onclick="show_pic('tmp_pic1');">[<?=_EMPLOYEE_PIC1_//照片一?>]</a>
    : <input name="userfile" type="file" size="10" />
    <input type=hidden name=rcn value="<?=$rcn?>">
    <input type=hidden name=number value="1">
    <input type="hidden" name="MAX_FILE_SIZE" value="1048576" />
    <input type="submit" name="send" value="<?=_EMPLOYEE_UPLOAD_//上傳?>" />
    <a href="../public/cuspic/<?=$rcn?>-1" target="_blank"><?=_COMMON_DOWNLOAD_//下載?></a>
</form>
<?php
/*
<form enctype="multipart/form-data" action="cus_uploadpic.php" method="POST">
	<input type="hidden" id="tmp_pic2" value="../public/cuspic/<?=$rcn?>-2" />
    <a href="#" onclick="show_pic('tmp_pic2');">[<?=_EMPLOYEE_PIC2_//照片二?>]</a>
    : <input name="userfile" type="file" size="10" />
    <input type=hidden name=rcn value="<?=$rcn?>">
    <input type=hidden name=number value="2">
    <input type="hidden" name="MAX_FILE_SIZE" value="1048576" />
    <input type="submit" name="send" value="<?=_EMPLOYEE_UPLOAD_//上傳?>" />
    <a href="../public/cuspic/<?=$rcn?>-2" target="_blank"><?=_COMMON_DOWNLOAD_//下載?></a>
</form>

<form enctype="multipart/form-data" action="cus_uploadpic.php" method="POST">
	<input type="hidden" id="tmp_pic3" value="../public/cuspic/<?=$rcn?>-3" />
    <a href="#" onclick="show_pic('tmp_pic3');">[<?=_EMPLOYEE_PIC3_//照片三?>]</a>
    : <input name="userfile" type="file" size="10" />
    <input type=hidden name=rcn value="<?=$rcn?>">
    <input type=hidden name=number value="3">
    <input type="hidden" name="MAX_FILE_SIZE" value="1048576" />
    <input type="submit" name="send" value="<?=_EMPLOYEE_UPLOAD_//上傳?>" />
    <a href="../public/cuspic/<?=$rcn?>-3" target="_blank"><?=_COMMON_DOWNLOAD_//下載?></a>
</form>
*/
?>
<div id="show_pic" >
</div>
    <script type='text/javascript'>
        var str = '<a href="public/cuspic/<?=$rcn?>-1" target="_blank"></a>';
        var a = document.referrer;
    </script>
<?php
if($send==_EMPLOYEE_UPLOAD_){ //上傳
   $mime = $_FILES['userfile']["type"];
   $rcn = $_REQUEST['rcn'];
   //-檢查上傳檔案的格式是否為jpg或gif檔-------------------------------------
   if(!($mime=="image/jpeg" || $mime=="image/pjpeg" || $mime=="image/gif")) {echo "檔案必須為jpeg或gif檔<br>";exit();}//"檔案必須為jpeg或gif檔<br>";
   //-檢查上傳檔案的大小是否有超過設定值--(在前面已指定最大值了)-------------
   if($_FILES['userfile']["size"] > $MAX_FILE_SIZE){echo "超過1M檔案限制<br>";exit();}//超過1M檔案限制
    //-指定上傳檔案的存放位址------------------------------------------------
    $uploaddir = $base_web_path."../public/cuspic/";
    //-作好 存檔路徑和檔名---------------------------------------------------
    $uploadfile = $uploaddir . "$rcn-$number";
	echo $_FILES['userfile']['tmp_name'].'<HR>'.$uploadfile.'<HR>';
    //-開始move傳送檔案------------------------------------------------------
    if (move_uploaded_file($_FILES['userfile']['tmp_name'], $uploadfile)) {
        echo "上傳檔案成功<br>";//上傳檔案成功
    } else {
        echo "上傳檔案失敗<br>";//上傳檔案失敗
    }
}


?>
