<!DOCTYPE html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<link href="https://ajax.googleapis.com/ajax/libs/jqueryui/1.8/themes/base/jquery-ui.css" rel="stylesheet" type="text/css"/>
<link href="bootstrap/css/bootstrap.min.css" rel="stylesheet" media="screen">
<script type="text/javascript" src="https://code.jquery.com/jquery-latest.min.js"></script>
<script type="text/javascript" src="js/jquery-ui-1.8.16.custom.min.js"></script>
<script src="bootstrap/js/bootstrap.min.js"></script> 
<title>林口興業後台登入</title>
<style type="text/css">
<!--
body{
	font-family:"微軟正黑體";
}
.login {	
	margin: 100px auto 0 auto;	
	width:300px;
	padding:30px;	
}
.login input{
	font-size:22px;
	padding:10px;	
}
-->
</style>
</head>

<body>
<div class="login"> 
  <center><h1>管理者登入</h1></center>
  <form action="check.php" method="post" class="form-signin">  

  <input class="span4" type="text" name="uid" placeholder="帳號"/><br>
  <input class="span4" type="password" name="upass" placeholder="密碼"/>

  <div align="center"><input class="btn btn-large btn-primary" type="submit" name="send" value="送出" /></div>
  </form>
</div>
</body>
</html>
