<?php
// $DB_connection_array = array(
    // 'main' => array(
        // 'driver_name' => 'mysql',
        // 'host'        => 'localhost',
        // 'port'        => '22',
        // 'db_name'     => 'formosalube',
        // 'user_name'   => 'formosalube',
        // 'password'    => 'lkhy2014'
    // )
// );
$host = "localhost";
$dbname = "formosalube";
$user = "formosalube";
$paswd = "lkhy2014";
$link = mysql_connect($host,$user,$paswd) or die("connect db error1");
mysql_select_db($dbname,$link) or die("select db error2");
mysql_query('SET NAMES UTF8');
?>