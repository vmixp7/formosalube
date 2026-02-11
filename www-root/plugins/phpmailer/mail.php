<html>
<head>
<title>PHPMailer - SMTP (Gmail) basic test</title>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
</head>
<body>
<?php
//error_reporting(E_ALL);
error_reporting(E_STRICT);

date_default_timezone_set('America/Toronto');

require_once('class.phpmailer.php');
//include("class.smtp.php"); // optional, gets called from within class.phpmailer.php if not already loaded
$sub = $_POST['sub'];
$name = $_POST['name'];
$com = $_POST['com'];
$content = $_POST['content'];
$tel = $_POST['tel'];
$mymail = $_POST['mymail'];
$mail = new PHPMailer();
$body = 1111111111111;
/*
$body = "
<html>
<head>
<style type=text/css>
<!--
#tb1 td{
	border: 1px solid #FFFFFF;
}
#tb1 th{
	font-weight:bold;
}
-->
</style>
</head>

<body>
<table width=600 border=0 cellspacing=0 cellpadding=0>
  <tr>
    <th width=40 align=right>主旨：</th>
    <td width=121>".$sub."&nbsp;</td>    
  </tr>
  <tr>
    <th align=right>姓名：</th>
    <td>".$name."&nbsp;</td>   
  </tr>
  <tr>
    <th align=right>公司：</th>
    <td>".$com."&nbsp;</td>  
  </tr>
  <tr>
    <th align=right>電子信箱：</th>
    <td>".$mymail."&nbsp;</td>   
  </tr>
  <tr>
    <th height=40 align=right>電話：</th>
    <td>".$tel."&nbsp;</td>  
  </tr>
  <tr>
    <th align=right>內容：</th>
    <td>".$content."&nbsp;</td>    
  </tr> 
</table>
</body>
</html>
";
*/
//$mail->SMTPAuth   = true;                // 安全密碼認證
//$mail->Username   = "admin";             // 郵件帳號
//$mail->Password   = "2u10013237xr";      // 郵件密碼
//$mail->AddAttachment("images/phpmailer.gif");      // attachment
//$mail->AddAttachment("images/phpmailer_mini.gif"); // attachment
$mail->CharSet = "utf-8";
$mail->IsSMTP();                          // 開啟SMTP功能
$mail->Host       = "msa.hinet.net";      // hinet寄送伺服器
$mail->Port       = 25;                   // 伺服器寄信連接阜
$mail->SetFrom("vmixp7@gmail.com", "tigi網站");
$mail->AddReplyTo("vmixp7@gmail.com", "tigi網站");
$mail->Subject    = "TIGI客戶資料表單";//信件主旨
$mail->AltBody    = "To view the message, please use an HTML compatible email viewer!"; // optional, comment out and test
$mail->MsgHTML($body);
$mail->AddAddress("vmixp7@gmail.com", "林亞穎");//收件人
$mail->AddAddress("arlen872@hotmail.com", "曼森");//收件人
//$mail->AddBCC("arlen872@hotmail.com");      //秘密副件
if(!$mail->Send()) {	
  echo "傳送失敗: " . $mail->ErrorInfo;
} else {
?>
	<script language="javascript"> 	
  alert("郵件已寄出!");
  location.href="http://www.tigi.com.tw";          //寄完返回首頁 
  </script>
<?
}
?>
</body>
</html>
