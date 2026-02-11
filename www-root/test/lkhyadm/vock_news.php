<? include("index.php");?>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<meta http-equiv="Content-Script-Type" content="text/javascript" />
<meta http-equiv="Content-Style-Type" content="text/css" />
<script type="text/javascript" src="js/jquery.js"></script> 
<script type="text/javascript" src="js/jquery.ui.js"></script> 
<script type="text/javascript" src="js/jquery.ui.resizable.js"></script> 
<script type="text/javascript" src="js/wymeditor/jquery.wymeditor.min.js"></script> 
<script type="text/javascript" src="js/wymeditor/plugins/hovertools/jquery.wymeditor.hovertools.js"></script> 
<script type="text/javascript" src="js/wymeditor/plugins/resizable/jquery.wymeditor.resizable.js"></script> 
<script type="text/javascript" src="js/swfobject.js"></script> 
<script type="text/javascript" src="js/thickbox.js"></script>
<link rel="stylesheet" href="js/thickbox.css" type="text/css" media="screen" />
<body id='bb'>
<?
$send = (isset($_REQUEST['send']) && $_REQUEST['send']!='')?$_REQUEST['send']:'';
$id = (isset($_REQUEST['id']) && $_REQUEST['id']!='')?$_REQUEST['id']:'';
$user = (isset($_POST['user']) && $_POST['user']!='')?$_POST['user']:'';
$password = (isset($_POST['password']) && $_POST['password']!='')?$_POST['password']:'';
$title = (isset($_POST['title']) && $_POST['title']!='')?$_POST['title']:'';
$note = (isset($_POST['note']) && $_POST['note']!='')?$_POST['note']:'';
$alluse = (isset($_POST['alluse']) && $_POST['alluse']!='')?$_POST['alluse']:'';

switch($send){
	case '新增消息':
		add_file();
	break;
	case '修改消息':
		up_file();
	break;
	case '修改':
		up_article();
	break;
	case '刪除':
		del_file();
	break;
	default:
		up_article();
		show_article();
	break;
}

//修改頁面
function up_article(){
	global $id;	
	$send_word="新增消息";
	$str = "select * from news where id='$id'";
	$result = mysql_query($str) or die('文章不存在唷');
	while($row = mysql_fetch_array($result)){
		$title = $row['title'];
		$news = $row['article'];
		$create_date = $row['create_date'];
		$update_date = $row['update_date'];
		$user = $row['user'];
		$send_word ="修改消息";
	}
?>
<script type="text/javascript" src="js/tiny_mce.js"></script>
<script type="text/javascript">
	tinyMCE.init({
		// General options
		mode : "textareas",
		language : "zh-tw",
		theme : "advanced",
		plugins : "autolink,lists,pagebreak,style,layer,table,save,advhr,advimage,advlink,emotions,iespell,inlinepopups,insertdatetime,preview,media,searchreplace,print,contextmenu,paste,directionality,fullscreen,noneditable,visualchars,nonbreaking,xhtmlxtras,template,wordcount,advlist,autosave",

		// Theme options
		theme_advanced_buttons1 : "save,newdocument,|,bold,italic,underline,strikethrough,|,justifyleft,justifycenter,justifyright,justifyfull,styleselect,formatselect,fontselect,fontsizeselect",
		theme_advanced_buttons2 : "cut,copy,paste,pastetext,pasteword,|,search,replace,|,bullist,numlist,|,outdent,indent,blockquote,|,undo,redo,|,link,unlink,anchor,image,cleanup,help,code,|,insertdate,inserttime,preview,|,forecolor,backcolor",
		theme_advanced_buttons3 : "tablecontrols,|,hr,removeformat,visualaid,|,sub,sup,|,charmap,emotions,iespell,media,advhr,|,print,|,ltr,rtl,|,fullscreen",
		theme_advanced_buttons4 : "insertlayer,moveforward,movebackward,absolute,|,styleprops,|,cite,abbr,acronym,del,ins,attribs,|,visualchars,nonbreaking,template,pagebreak,restoredraft",
		theme_advanced_toolbar_location : "top",
		theme_advanced_toolbar_align : "left",
		theme_advanced_statusbar_location : "bottom",
		theme_advanced_resizing : true,

		// Example content CSS (should be your site CSS)
		content_css : "css/content.css",

		// Drop lists for link/image/media/template dialogs
		template_external_list_url : "lists/template_list.js",
		external_link_list_url : "lists/link_list.js",
		external_image_list_url : "lists/image_list.js",
		media_external_list_url : "lists/media_list.js",

		// Style formats
		style_formats : [
			{title : 'Bold text', inline : 'b'},
			{title : 'Red text', inline : 'span', styles : {color : '#ff0000'}},
			{title : 'Red header', block : 'h1', styles : {color : '#ff0000'}},
			{title : 'Example 1', inline : 'span', classes : 'example1'},
			{title : 'Example 2', inline : 'span', classes : 'example2'},
			{title : 'Table styles'},
			{title : 'Table row 1', selector : 'tr', classes : 'tablerow1'}
		],

		// Replace values for the template plugin
		template_replace_values : {
			username : "Some User",
			staffid : "991234"
		}
	});
</script>
<form enctype="multipart/form-data" action="vock_news.php" method="POST">
<div id="userform">
<table width="100%">
	<tr>
		<td align='center'>
			&nbsp;
		</td>
	</tr>
	<tr>
		<td>
			［最新消息 標題］<input type='text' size="80" name="title" id='title' value="<?=$title?>"/></textarea>
   		</td>
	</tr>
	<tr>
		<td>
			<textarea name="note" id='note' width="100%" class="wymeditor"/><?=$news?></textarea>
   		</td>
	</tr>
	<tr>
		<td align='center'>
			&nbsp;
      	</td>
	</tr>
	 <tr>
		<td align='center'>
			<input type="hidden" value="<?=$id?>" name='id' />
			<input type="submit" value="<?=$send_word?>" name='send' />
			<!--<a href='vock_news.php'><input type="button" value="回上一頁" name='send' /></a>-->
      	</td>
	</tr>
</table>   
</form>
<BR>
<?
}

//寫入文章
function add_file(){
	global $user,$password,$title,$note,$post_name,$alluse;
		$ins_sql = "Insert into news (id,title,article,create_date,update_date) values (null,'$title','$note',now(),now())";
		mysql_query($ins_sql) or die('寫入文章錯誤');
		echo "<script>alert('寫入完成!!');location.href='vock_news.php'</script>";
}

//修改文章
function up_file(){
	global $user,$password,$title,$note,$post_name,$id,$alluse;	
	$ins_sql = "Update news SET title = '$title',article ='$note' , update_date=now()  where id='$id'";
	mysql_query($ins_sql) or die('寫入文章錯誤');
		echo "<script>alert('寫入完成!!');location.href='vock_news.php'</script>";
}

//刪除文章
function del_file(){
	global $id,$post_name;
	$del_sql = "DELETE from news where id='$id'";
	mysql_query($del_sql) or die('刪除文章錯誤');
		echo "<script>alert('刪除完成!!');location.href='vock_news.php'</script>";
}

function show_article(){
?>
<HR>
<style type="text/css" title="currentStyle">
			@import "media/css/demo_page.css";
			@import "media/css/demo_table.css";
			@import "media/css/demo_table_jui.css";
			#mytb{padding-left:50px;
			padding-right:80px;
			}
</style>
<script type="text/javascript" language="javascript" src="media/js/jquery.dataTables.js"></script>
		<script type="text/javascript" charset="utf-8">
			$(document).ready(function() {
				$('#news').dataTable( {
					"sPaginationType": "full_numbers"
				})			
		})
</script>
<table id="news" border="1" cellpadding="0" cellspacing="0" width="100%">
  <thead>
	<tr>
		<th>流水號  </th>
		<th>上傳時間</th>
		<th>最後更新時間</th>
		<th>文章標題</th>
		<th>修改檔案</th>
		<th>刪除檔案</th>
	</tr>
  </thead>
  <tbody>
  <?
	$sql = "select * from news ";
	$result = mysql_query($sql);
	while($row = mysql_fetch_array($result)){
			$up= "<a href='vock_news.php?send=修改&id=".$row['id']."'>修改</a>";
			$de= "<a href='vock_news.php?send=刪除&id=".$row['id']."' onclick='if(!confirm(\"確定要刪除此篇??\")){return false;}'>刪除</a>";		
	
		echo "<tr>
				<td align='center'>".$row['id']."</td>
				<td align='center'>".$row['create_date']."</td>
				<td align='center'>".$row['update_date']."</td>
				<td align='center'>".$row['title']."</td>
				<td align='center'>$up</td>
				<td align='center'>$de</td>
			</tr>";
	}
  ?>
  </tbody>
</table>

</div>
<?
}
?>