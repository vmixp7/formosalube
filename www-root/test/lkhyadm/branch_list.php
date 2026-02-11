<?
    //alfie製作 
    //
    session_start();
    set_time_limit(3600);
    header('Content-Type:text/html; charset=utf-8');

    ini_set("display_errors", true);

    // database connection info
    include("../connect.php");
    include("index.php");
    //include("vock_class.php");
    $alfie_host = $DB_connection_array['main']['host'];
    $alfie_db_name = $DB_connection_array['main']['db_name'];
    $alfie_user_name = $DB_connection_array['main']['user_name'];
    $alfie_password = $DB_connection_array['main']['password'];
    $link = mysql_pconnect($alfie_host, $alfie_user_name, $alfie_password) or die('connect error'); 
    mysql_select_db($alfie_db_name,$link) or die('select db error'); 
    mysql_query('SET NAMES UTF8');
?>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta http-equiv="Content-Script-Type" content="text/javascript" />
    <meta http-equiv="Content-Style-Type" content="text/css" />
    <script type="text/javascript" src="js/jquery.js"></script> 
    <script type="text/javascript" src="js/jquery.ui.js"></script> 
    <link rel="stylesheet" href="css/frame.css" type="text/css" media="screen" />
    <style>
        #contents {
            float:left;
            padding-left:1cm;
            padding-top:1cm;
            padding-bottom:1cm;
            width:75%;
        }
        th,td{
            text-align:center;
        }
    </style>
    <style type="text/css" title="currentStyle">
    	@import "css/demo_page.css";
    	@import "css/demo_table.css";
    	@import "css/demo_table_jui.css";
    	@import "css/frame.css";
    </style>
    <script src="http://vock.alpha.oil.com.tw/js/jquery.dataTables.min.js"></script>
    <script>
    $(document).ready(function(){
    	$('#example').dataTable( {
    					"bJQueryUI": true,
    					"sPaginationType": "full_numbers"
    	} );
    });	
    </script>
    <div id="contents">
        <table id="example" width="100%">
            <thead>
                <tr>
                    <th>編號</th>
                    <th>公司名稱</th>
                    <th>店家種類</th>
                    <th colspan='2'>所在地</th>  
                    <th>修改檔案</th>
                    <th>刪除檔案</th>
                </tr>
            </thead>
            <tbody>
<?
    $str = "SELECT * FROM `branch`";
    $result = mysql_query($str) or die('SELECT ERROR');
    while($row = mysql_fetch_assoc($result)) {
        echo "<tr>";
        echo "<td>".$row['RCN']."</td>";
        $str2 = "SELECT `NAME` FROM `industry` WHERE `ID`='".$row['INDUSTRY']."';";
        $result2 = mysql_query($str2) or die('SELECT ERROR');
        list($industry) = mysql_fetch_row($result2);
        echo "<td>".$industry."</td>";
        echo "<td>".$row['COMPANY']."</td>";
        echo "<td>".$row['CITY']."</td>";
        echo "<td>".$row['AREA']."</td>";
        echo "<td><a href='branch_add.php?send=修改&rcn=".$row['RCN']."'>修改</a></td>";
        echo "<td><a href='branch_add.php?send=刪除&rcn=".$row['RCN']."' onclick='if(!confirm(\"確定要刪除此篇??\")){return false;}'>刪除</a></td>";
        echo "</tr>";
    }
?>
            </tbody>
        </table>
        <input type='button' onclick='location.href="branch_add.php";' value="新增店家">
    </div>
<?
    mysql_close();    
?>