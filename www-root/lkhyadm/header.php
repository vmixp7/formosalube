<?php
session_start();
if (empty($_SESSION['check'])) {
header('refresh:2; url=login.php');
echo "<meta http-equiv='Content-Type' content='text/html; charset=utf-8' /><h2 align=center>你尚未登入</h2>";
exit;
}
include("connect.php");
// include("vock_class.php");
set_time_limit(3600);
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<?php include("../config.php");?>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>林口興業網站後台</title>
<link href="adm.css" rel="stylesheet" type="text/css"/>
<link href="bootstrap/css/bootstrap.min.css" rel="stylesheet" media="screen">
<script type="text/javascript" src="js/jquery-1.6.2.min.js"></script>
<link type="text/css" href="css/ui-lightness/jquery-ui-1.8.16.custom.css" rel="stylesheet" />
<script type="text/javascript" src="js/jquery-ui-1.8.16.custom.min.js"></script>
<script src="plugins/ckeditor/ckeditor.js" type="text/javascript"></script>
<script src="bootstrap/js/bootstrap.min.js"></script>
<style type="text/css" title="currentStyle">@import "media/css/demo_page.css";@import "media/css/demo_table.css";@import "media/css/demo_table_jui.css";</style>
<script type="text/javascript" language="javascript" src="media/js/jquery.dataTables.js"></script>
<script type="text/javascript" charset="utf-8">
	$(function(){
		//datatable
		$('#datatb').dataTable( {
			"sPaginationType": "full_numbers"
		});
		// Datepicker
		$( ".datepicker" ).datepicker({ dateFormat: 'yy-mm-dd' });
	})
</script>
</head>
<div id="header">
<div id="top">
	<h1 class="inline">林口興業網站後台</h1>
	<span id="logout" class="inline"><a href="logout.php">登出</a></span>
</div>
<div id="tabs3">
  <ul>
    <!-- CSS Tabs -->
    <li id="current"><a href="../"><span>首頁</span></a></li>
    <li><a href="about.php"><span>公司簡介</span></a></li>
    <li><a href="product_add.php"><span>新增商品</span></a></li>
    <li><a href="product_edit.php"><span>商品編輯</span></a></li>
	<li><a href="new_sort.php"><span>最新產品排序</span></a></li>
	<li><a href="hot_sort.php"><span>熱門產品排序</span></a></li>
	<li><a href="support.php"><span>技術支援</span></a></li>
	<li><a href="knowledge.php"><span>潤滑知識</span></a></li>
	<li><a href="news.php"><span>市場最新消息</span></a></li>
	<li><a href="promotions.php"><span>促銷訊息</span></a></li>
	<li><a href="company_activity.php"><span>公司相關活動</span></a></li>
	<li><a href="activity.php"><span>展覽研討活動</span></a></li>
	<li><a href="hiking.php"><span>客戶互動訊息</span></a></li>
	<li><a href="qa.php"><span>問與答</span></a></li>
	<li><a href="jobs.php"><span>人才招募</span></a></li>
		<li><a href="technology.php"><span>技術服務</span></a></li>
  </ul>
</div>
</div>



