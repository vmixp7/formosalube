<?
session_start();
header("content-type:text/html; charset=utf-8");
$id = $_POST["uid"]; 
$pwd = $_POST["upass"];                         
//連結資料庫
include("connect.php");
include("vock_class.php");
    $sql  =  "select * from lk_pass where uid = '$id' and upass = '$pwd'";
    $rs   =   mysql_query($sql)or die("pass error");
    $total=   mysql_num_rows($rs);
$_SESSION['check'] = $total;
//判斷所選取資料的數目是否大於0，若大於0則表示資料庫有這筆帳號和密碼，即登入成功
    if($total > 0){    
?>   
     <script language="javascript"> 
       alert("登入成功！");
       location.href="index.php"; 
     </script>
<?	 
     exit;
     }      
else{
?>
     <script language="javascript"> 
       alert("帳號密碼錯誤！");
       location.href="login.php"; 
     </script>
     <?
    }    
?> 