<?php
/* 
//強制轉向 https
if(!$_SERVER['HTTPS']){
	header( "HTTP/1.1 301 Moved Permanently" );
	header( "Location: https://".$_SERVER['HTTP_HOST'].$_SERVER['REQUEST_URI'] );
}
// 工程師
define('_IsGod', in_array($_SERVER['REMOTE_ADDR'],array('211.20.117.251','182.235.171.232')));
*/
ini_set("display_errors", "On"); // 顯示錯誤是否打開( On=開, Off=關 )
error_reporting(E_ALL); // 顯示錯誤是否打開( E_ALL=開, 0=關 )
// HTTP
define('WebUrl', 'http://'.$_SERVER['HTTP_HOST'].'/test/index.php');
define('WebUrls', 'http://'.$_SERVER['HTTP_HOST'].'/test');
define('WebImg', 'http://'.$_SERVER['HTTP_HOST'].'/test/images');
define('DirRoot', $_SERVER['DOCUMENT_ROOT']);
/*
// DIR
define('DIR_APPLICATION', $_SERVER['DOCUMENT_ROOT'].'/catalog/');
define('DIR_SYSTEM', $_SERVER['DOCUMENT_ROOT'].'/system/');
define('DIR_DATABASE', $_SERVER['DOCUMENT_ROOT'].'/system/database/');
define('DIR_LANGUAGE', $_SERVER['DOCUMENT_ROOT'].'/catalog/language/');
define('DIR_TEMPLATE', $_SERVER['DOCUMENT_ROOT'].'/catalog/view/theme/');
define('DIR_CONFIG', $_SERVER['DOCUMENT_ROOT'].'/system/config/');
define('DIR_IMAGE', $_SERVER['DOCUMENT_ROOT'].'/image/');
define('DIR_CACHE', $_SERVER['DOCUMENT_ROOT'].'/system/cache/');
define('DIR_DOWNLOAD', $_SERVER['DOCUMENT_ROOT'].'/download/');
define('DIR_LOGS', $_SERVER['DOCUMENT_ROOT'].'/system/logs/');
*/
?>