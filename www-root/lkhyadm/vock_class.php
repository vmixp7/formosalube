<?php
/* ----------------------------------------------------
用法:
1. $db = new Oracle_DB; 宣告 $db 變數為這個Oracle物件
2. 定義要查詢的語法  例如 $sql = "SELECT column_abc FROM table_xyz ";
3. $db->query($sql); 執行查詢動作 (query = parse + execute)
4. while(next_record()) { 動作; }
一筆一筆資料跑下去, 在括號裡寫想執行的動作
例如 echo $db->f('column'); 秀出該筆資料 column 欄位的內容
如果是 insert, update 這類不需要傳回欄位值的指令就只要 $db->query($sql); 而已
不需要 next_record() 這個步驟

所有錯誤訊息導入 WriteErrorLog 函數
可設定要不要出現在畫面方便 debug
並將錯誤 logs 寫入文字檔案中
---------------------------------------------------------*/

// mysql資料庫類別宣告及相關函式集合

class mysql_DB {
    var $host;
    var $db_name;
    var $user_name;
    var $password;
    var $lid = 0;             	// Link ID for database connection
    var $qid = 0;			// Query ID for current query
    var $sql;
    var $row;			// Current row in query result set
    var $record = array();	// Current row record data

    // Connects to DB and returns DB lid 
    // PRIVATE
    function connect() { 
        global $DB_connection_array;

        $DB_info = $DB_connection_array['main'];
        $this->host = $DB_info['host'];
        $this->db_name = $DB_info['db_name'];
        $this->user_name = $DB_info['user_name'];
        $this->password = $DB_info['password'];

        if ( $this->lid == 0 ) {
            $this->lid = mysql_connect($this->host, $this->user_name, $this->password); 
            if (!$this->lid) {
                $this->writeErrLog("Connect Database Fail!");
            } 
      
            if ( !@mysql_select_db($this->db_name, $this->lid) ) {
                $this->writeErrLog("Connect Database Fail!");
                return false;
            }
        }
        return $this->lid;
    }

    //資料庫斷線
    function dbclose(){
        if ( $this->lid != '' ) {
            mysql_close($this->lid);
            $this->lid = '';
        }
    }
    
    // Runs query and sets up the query id for the class.
    // PUBLIC
    function query($sql) {
        $sql = trim($sql);
        if ( empty($sql) ) {
            return false;
        }
        else {
            $this->sql = $sql;
        }

        if ( !$this->lid ) {
            if ( !$this->connect() ) {
                return false;
            }
        }
   
        if ( $this->qid ) {
            @mysql_free_result($this->qid);
            $this->qid = 0;
        }   

        //$sql = strtr($sql, ";", " ");

        $this->qid = mysql_query($sql, $this->lid);
        $this->row   = 0;
        if ( !$this->qid ) {
            $this->writeErrLog("Query Failed", $sql);
        }
        else {
            return $this->qid;
        }
    }
  
    // Return next record in result set
    // PUBLIC
    function next_record2() {
        $this->record = @mysql_fetch_array($this->qid);
        $this->row   ++;
    
        $stat = is_array($this->record);
        return $stat;
    }

    // Return next record in result set
    // PUBLIC
    function next_record() {
        $this->record = @mysql_fetch_assoc($this->qid);
        $this->row   ++;
    
        return $this->record;
    }

    // Field Value
    // PUBLIC
    function f($field_name) {
        if ( $this->row == -1 ) {
            $this->writeErrLog($this->sql . "無選定條件資料");
            return false;
        }

        //if ( !isset($this->record[$field_name]) ) {
            //$this->writeErrLog("Table column $field_name does not exist.");
            //return false;
        //}

        return $this->record[$field_name];
    }

    // Selective field value
    // PUBLIC
    function sf($field_name) {
        global $vars, $default;

        if ($vars["error"] and $vars["$field_name"]) {
        //  return stripslashes($vars["$field_name"]);
            return $vars["$field_name"];
        }
        else if ($default["$field_name"]) {
            //  return stripslashes($default["$field_name"]);
            return $default["$field_name"];
        }
        else {
            //  return stripslashes($this->record[$field_name]);
            return $this->record[$field_name];
        }
    }                             

    // Print field
    // PUBLIC
    function p($field_name) {
        //  print stripslashes($this->record[$field_name]);
        print $this->record[$field_name];
    }                             

    // Selective print field
    // PUBLIC
    function sp($field_name) {
        global $vars, $default;

        if ($vars["error"] and $vars["$field_name"]) {
            //  print stripslashes($vars["$field_name"]);
            print $vars["$field_name"];
        }
        else if ($default["$field_name"]) {
            //  print stripslashes($default["$field_name"]);
            print $default["$field_name"];
        }
        else {
            //  print stripslashes($this->record[$field_name]);
            print $this->record[$field_name];
        }
    }                          

    // Returns the number of rows in query
    function num_rows() { 
        if ($this->lid) { 
            return @mysql_numrows($this->qid); 
        } 
        else { 
            return false; 
        } 
    }

    // 秀出自訂錯誤訊息
    // PRIVATE
    function writeErrLog($web_msg, $sql='') {
        global $Debug_Mode;
		$Path_Logs_DB_Mysql_Error = "/home/webs/www.formosalube.com.tw/www-root/logs/error_log";

        $filepath = $Path_Logs_DB_Mysql_Error . '/' . date('Y-m');

        if( !is_dir($filepath) ) {
            if ( !mkdir($filepath) ) {
                echo "Cannot open Database Error Log Path. Please check!! ($filepath)<br />";
            }
        }
        else {
            @touch($filepath);
        }

        $db_error_file = $filepath . '/' . date('Y-m-d') . '.txt';
        
        if ( !($fp = fopen($db_error_file, "a+")) ) {
            echo "Cannot open Database Error Log File, please check!! ($db_error_file)<br />";
            return false;
        }

        $log_msg  = "php_self: ".$_SERVER["PHP_SELF"]."\n";
        $log_msg .= "request_url: ".$_SERVER["REQUEST_URI"]."\n";
        $log_msg .= "errno: ".mysql_errno($this->lid)."\n";
        $log_msg .= "error: ".mysql_error($this->lid)."\n";

        $this->error_sql = $sql;
        //if ( $oci_error['offset'] > 0 ) {
            //$this->error_sql  = substr($sql, 0, $oci_error['offset']);
            //$this->error_sql .= "<font color='blue'><strong>" . substr($this->sql, $oci_error['offset'], strlen($this->sql)-$oci_error['offset']) . "</strong></font>";
        //}
        $log_msg .= "sqltext: ".$this->error_sql."\n";
        $web_msg .= "<br /><br />".nl2br($log_msg);

        $log_msg = strip_tags($log_msg);
        fwrite($fp, "[".date("Y/m/d H:i:s")."] \n" . $log_msg . "\n");
        fclose($fp);

        if ( $Debug_Mode ) {
            echo "<font color='red' size=+1>$web_msg</font><br />";
        }
        else {
            echo "
<html>
<head>
<meta http-equiv='Content-Language' content='zh-tw'>
<meta http-equiv='Content-Type' content='text/html; charset=utf-8'>
<title>資料庫連線失敗</title>
</head>

<body onkeydown='onkeydown()'>
<script type='text/javascript'>
//禁止ctrl+n和 禁止ctrl+r和 禁止shift+f10 禁止滑鼠右鍵和禁止f5
function onkeydown() {
	if ((event.altKey)||((event.keyCode==8)&&(event.srcElement.type!=\"text\"&&event.srcElement.type!=\"textarea\"&&event.srcElement.type!=\"password\"))||((event.ctrlKey)&&((event.keyCode==78)||(event.keyCode==82)))||(event.keyCode==116))
	{
		event.keyCode = 0;
		event.returnValue = false;
	}
}
</script>

<center>
<table border='0' cellspacing='0' width='420' id='AutoNumber1' cellpadding='1' bgcolor='#008000'>
  <tr>
    <td>
      <table border='0' cellspacing='0' cellpadding='5' width='100%' bgcolor='#FFFFFF'>
        <tr>
          <td width='100%'>
            因資料庫繁忙中, 無法回應您的點擊, 請稍後再試!
            <p>
          </td>
        </tr>
      </table>
    </td>
  </tr>
</table>
</body></html>";
        }
    }
}



    set_time_limit(0);
    $db = new mysql_DB;
    $db2 = new mysql_DB;
    $db3 = new mysql_DB;
    $db4 = new mysql_DB;

    $db->query("SET NAMES 'UTF8'");
    $db2->query("SET NAMES 'UTF8'");
    $db3->query("SET NAMES 'UTF8'");
    $db4->query("SET NAMES 'UTF8'");
?>
