<?php
/*
功能：執行school portal資料庫與AAA同步
code：Arlen
//PDO
$pdo = new PDO('dblib:host=localhost;dbname=oauth2;charset=UTF-8','root','1234567');
$results = $pdo->query("SELECT * FROM oa2_account INTO OUTFILE 'data.txt'");
$dummy = $result->fetchAll(); 
*/
?>
<script type="text/javascript" src="http://code.jquery.com/jquery-latest.min.js"></script>
<?php
//mysqldump 資料表
function ExportSql($tb){
	$command = "mysqldump --user=formosalube --password=lkhy2014 --host=localhost formosalube ".$tb." > /home/webs/www.formosalube.com.tw/test/uploads/".$tb.".sql";
	exec($command);
	$file_name = "uploads/".$tb.".sql";
	$txt = fopen($file_name, "r");
	$str = fread($txt, filesize($file_name));
	fclose($txt);
	return $str;
}
$tb = "lk_product";
$tb1_str = ExportSql($tb);
echo $tb1_str;
exit;
$url = "http://10.0.22.126/2.php";
$type = "updb";
$time = date("Y-m-d");
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL,$url);
curl_setopt($ch, CURLOPT_POST, $type);
curl_setopt($ch, CURLOPT_POST, $time);
curl_setopt($ch, CURLOPT_POST, $time);
curl_setopt($ch, CURLOPT_POST, $time);
curl_setopt($ch, CURLOPT_POST, $time);
curl_setopt($ch, CURLOPT_POST, $time);
$server_output = curl_exec($ch);
curl_close ($ch);
// further processing ....
if ($server_output == "ok") {echo 1;} else {echo 0;}

//mysql update
function ImportSql($tb){
	$command = "mysql --user=formosalube --password=lkhy2014 --host=localhost formosalube < /home/webs/www.formosalube.com.tw/test/uploads/".$tb.".sql";
	exec($command,$output);
	if(count($output) > 0){
		return "匯入失敗";
	}else{
		return "匯入成功";
	}
}

?>


	
