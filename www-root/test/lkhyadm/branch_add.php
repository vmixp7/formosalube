<?
    //alfie製作 
    //
    session_start();
    set_time_limit(3600);
    header('Content-Type:text/html; charset=utf-8');

    ini_set("display_errors", true);

    //database connection info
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
    <script type="text/javascript" src="js/zip_addr.js"></script>
    <link rel="stylesheet" href="css/frame.css" type="text/css" media="screen" />
    <style>
        #contents {
            float:left;
            padding-left:1cm;
            padding-top:1cm;
            padding-bottom:1cm;
            width:75%;
        }
        th {
            background:#5C9CCC;
            border: 1px solid #4297D7;
            color: #FFFFFF;
            font-weight: bold;
            width:15%
        }
    </style>
    <div id="contents">
<?
    $send = (isset($_REQUEST['send']) && $_REQUEST['send']!='')?$_REQUEST['send']:'';
    $rcn = (isset($_REQUEST['rcn']) && $_REQUEST['rcn']!='')?$_REQUEST['rcn']:'';
    $user = (isset($_POST['user']) && $_POST['user']!='')?$_POST['user']:'';
    $password = (isset($_POST['password']) && $_POST['password']!='')?$_POST['password']:'';
    switch($send) {
    	case '確認新增':
    		insert_file();
    	break;
    	case '確認修改':
    		update_file();
    	break;
    	case '修改':
    		edit_file();
    	break;
    	case '刪除':
    		del_file();
    	break;
    	default:
    		add_file();
    		//show_list();
    	break;
    }
    echo "</div>";
//============function start=======================
    function add_file() {
?>
        <script type='text/javascript'>
            $().ready(function(){
                //insert city options
                $('#city').append('<option value="-1">請選擇</option>');
                $('#city').append('<option value="7">'+County[7]+'</option>');
                $('#city').append('<option value="5">'+County[5]+'</option>');
                $('#city').append('<option value="6">'+County[6]+'</option>');
                $('#city').append('<option value="8">'+County[8]+'</option>');
                $('#city').append('<option value="9">'+County[9]+'</option>');
                $('#area').append("<option value='-1'>請選擇</option>");
                //make area options
                $('#city').change(function(e){
                    $('#area').html('');
                    $('#area').append("<option value='-1'>請選擇</option>");
                    $(Zone[$(this).val()]).each(function(index,ele){
                        $('#area').append("<option value='"+index+"'>"+ele+"</option>");
                    });
                });
                //get zip value
                $('#area').change(function(e){
                    $('input[name=zip]').val(ZipCode[$('#city').val()][$(this).val()]);
                });
                $('#upload_photo').click(function(){
                    var url='cus_uploadpic.php?rcn=<?=$rcn?>';
                    window.open(url,'blank','toolbar=no,width=350,height=250');
                });
            });
        </script>
        <form id="MainReg" name="MainReg" action="" method="POST" >
            <input type='hidden' value="" name='comefrom'>
            <fieldset class="ui-widget-content ui-corner-all" style="width: 100%">
                <legend class="ui-widget-header ui-corner-all">新增分店資料</legend>
                <table width="100%" class="mytable">
                    <tr>
                        <th width="10%">登錄日期</th>
                        <td ><input type="text" name="visit_date" value="<?=date('Y-m-d')?>"></td>
                    </tr>
                    <tr>
                        <th class="RequiredField">公司名稱</th>
                        <td >
                          <input type="text" name="company" id="company" size="50" value="">
                          <input type="hidden" name="comid" id="comid">
                          <input type="hidden" name="autocomplete_label" id="autocomplete_label" value="0">
                        </td>
                    </tr>
                    <tr>
                        <th class="BSCField">店家種類</th>
                        <td >
                            <select name="industry" id="industry">
                                <option value='-1'>請選擇店家種類</option>
<?
    //=============叫出店家種類==================
    $str_in = "SELECT * FROM `industry` WHERE ISUSED='Y';";
    $result_in = mysql_query($str_in) or die('SELECT ERROR');
    while($row_in = mysql_fetch_assoc($result_in)) {
        echo '<option value="'.$row_in['ID'].'">'.$row_in['NAME'].'</option>';
    } 
    //===========================================
?>
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <th class="RequiredField">地址</th>
                        <td >
                            <input type="text" name="zip" size="9" maxlength="5">
                            <select name="city" id="city" size="1" ></select>
                            <select name="area" id="area" size="1" ></select>
                            <input type="text" name="address" size="30">
                        </td>
                    </tr>
                    <tr>
                        <th class="RequiredField">電話</th>
                        <td><input type="text" name="tel" ></td>
                    </tr>
                    <tr>
                        <th class="RequiredField">手機</th>
                        <td><input type="text" name="ctel" ></td>
                    </tr>
                    <tr>
                        <th>傳真</th>
                        <td><input type="text" name="fax"></td>
                    </tr>
                    <tr>
                        <th>聯絡人</th>
                        <td><input type="text" name="attn"></td>
                    </tr>
                    <tr>
                        <th>負責人</th>
                        <td><input type="text" name="boss"></td>
                    </tr>
                    <tr>
                        <th>E-Mail</th>
                        <td><input type="text" name="email"></td>        
                    </tr>
                    <!--<tr>
                        <th>照片</th>
                        <td><div id='pic_link' name='pic_link'></div><input type='button' id='upload_photo' name='upload_photo' value='上傳圖片'></td>
                    </tr>-->
                    <tr>
                        <th>說明</th>
                        <td>
                            <textarea id="note" name="note" cols='50'></textarea>
                        </td>
                    </tr>
                </table>
                <br>
                <input type="submit" value="確認新增">
                <input type="hidden" value="確認新增" name="send">
            </fieldset>
        </form>
<?
    }
    function insert_file() {
        $note = $_POST['note'];
        $city = get_city($_POST['city']);
        $area = get_area($_POST['city'],$_POST['area']);
        $str = "INSERT INTO `branch` (`VISIT_DATE`,`EMDN`,`COMPANY`,`INDUSTRY`,`ATTN`,`BOSS`,`TEL`,`FAX`,`ZIP`,`ADDRESS`,`CITY`,`AREA`,`NOTE`,`RCN`,`CTEL`,`EMAIL`) 
                VALUES (
                '{$_POST['visit_date']}',
                'admin','{$_POST['company']}',
                '{$_POST['industry']}',
                '{$_POST['attn']}',
                '{$_POST['boss']}',
                '{$_POST['tel']}',
                '{$_POST['fax']}',
                '{$_POST['zip']}',
                '{$_POST['address']}',
                '{$city}',
                '{$area}',
                '{$note}',
                '',
                '{$_POST['ctel']}',
                '{$_POST['email']}'     
                );";
        mysql_query($str) or die('INSERT ERROR');
        echo "<script type=\"text/javascript\">
                  alert('新增成功');
                  location.href = 'branch_list.php';
              </script>";  
    }
    function edit_file() {
        global $rcn;
        global $city_arr;
        $str = "SELECT * FROM `branch` WHERE `RCN`='$rcn';";
        $result = mysql_query($str) or die('SELECT ERROR');
        $row = mysql_fetch_assoc($result);
        $note = $row['NOTE'];
?>
        <script type='text/javascript'>
            $().ready(function(){
                //insert city options
                $('#city').append('<option value="-1">請選擇</option>');
                $('#city').append('<option value="7">'+County[7]+'</option>');
                $('#city').append('<option value="5">'+County[5]+'</option>');
                $('#city').append('<option value="6">'+County[6]+'</option>');
                $('#city').append('<option value="8">'+County[8]+'</option>');
                $('#city').append('<option value="9">'+County[9]+'</option>');
                $('#area').append("<option value='-1'>請選擇</option>");
                //make area options
                $('#city').change(function(e){
                    $('#area').html('');
                    $('#area').append("<option value='-1'>請選擇</option>");
                    $(Zone[$(this).val()]).each(function(index,ele){
                        $('#area').append("<option value='"+index+"'>"+ele+"</option>");
                    });
                });
                //get zip value
                $('#area').change(function(e){
                    $('input[name=zip]').val(ZipCode[$('#city').val()][$(this).val()]);
                });
                //show address
                var tmp_city = $.inArray("<?=$row['CITY']?>",County);
                var tmp_zone = $.inArray("<?=$row['AREA']?>",Zone[tmp_city])
                $('#city').val(tmp_city);
                $('#city').change();
                $('#area').val(tmp_zone);
                $('#area').change();
                
                $('#upload_photo').click(function(){
                    var url='cus_uploadpic.php?rcn=<?=$rcn?>';
                    window.open(url,'blank','toolbar=no,width=350,height=250');
                });              
            });
        </script>
        <form id="MainReg" name="MainReg" action="" method="POST" >
            <input type='hidden' value="" name='comefrom'>
            <fieldset class="ui-widget-content ui-corner-all" style="width: 100%">
                <legend class="ui-widget-header ui-corner-all">修改分店資料</legend>
                <table width="100%" class="mytable">
                    <tr>
                        <th>登錄日期</th>
                        <td ><input type="text" name="visit_date" value="<?=$row['VISIT_DATE']?>"></td>
                    </tr>
                    <tr>
                        <th>公司名稱</th>
                        <td >
                          <input type="text" name="company" id="company" size="50" value="<?=$row['COMPANY']?>">
                        </td>
                    </tr>
                    <tr>
                        <th class="BSCField">店家種類</th>
                        <td >
                            <select name="industry" id="industry">
                                <option value='-1'>請選擇店家種類</option>
<?
    //=============叫出店家種類==================
    $str_in = "SELECT * FROM `industry` WHERE ISUSED='Y';";
    $result_in = mysql_query($str_in) or die('SELECT ERROR');
    while($row_in = mysql_fetch_assoc($result_in)) {
        if($row_in['ID'] == $row['INDUSTRY']) {
            $selected = "selected";
        } else {
            $selected = "";
        }
        echo '<option value="'.$row_in['ID'].'" '.$selected.'>'.$row_in['NAME'].'</option>';
    } 
    //===========================================
?>
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <th class="RequiredField">地址</th>
                        <td >
                            <input type="text" name="zip" size="9" maxlength="5">
                            <select name="city" id="city" size="1" ></select>
                            <select name="area" id="area" size="1" ></select>
                            <input type="text" name="address" size="30" value="<?=$row['ADDRESS']?>">
                        </td>
                    </tr>
                    <tr>
                        <th class="RequiredField">電話</th>
                        <td><input type="text" name="tel" value="<?=$row['TEL']?>"></td>
                    </tr>
                    <tr>
                        <th class="RequiredField">手機</th>
                        <td><input type="text" name="ctel" value="<?=$row['CTEL']?>"></td>
                    </tr>
                    <tr>
                        <th>傳真</th>
                        <td><input type="text" name="fax" value="<?=$row['FAX']?>"></td>
                    </tr>
                    <tr>
                        <th>聯絡人</th>
                        <td><input type="text" name="attn" value="<?=$row['ATTN']?>"></td>
                    </tr>
                    <tr>
                        <th>負責人</th>
                        <td><input type="text" name="boss" value="<?=$row['BOSS']?>"></td>
                    </tr>
                    <tr>
                        <th>E-Mail</th>
                        <td><input type="text" name="email" value="<?=$row['EMAIL']?>"></td>        
                    </tr>
                    <tr>
                        <th>照片</th>
                        <td><div id='pic_link' name='pic_link'></div><input type='button' id='upload_photo' name='upload_photo' value='上傳圖片'></td>
                    </tr>
                    <tr>
                        <th>說明</th>
                        <td>
                            <textarea id="note" name="note" cols='50'><?=$note?></textarea>
                        </td>
                    </tr>
                </table>
                <br>
                <input type="submit" value="確認修改">
                <input type="hidden" value="確認修改" name="send">
            </fieldset>
        </form>
<?
    }
    function update_file() {
        global $rcn;
        $note = $_POST['note'];
        $city = get_city($_POST['city']);
        $area = get_area($_POST['city'],$_POST['area']);
        $str = "UPDATE `branch` SET
                `VISIT_DATE` = '{$_POST['visit_date']}',
                `EMDN` = 'admin',
                `COMPANY` = '{$_POST['company']}',
                `INDUSTRY` = '{$_POST['industry']}',
                `ATTN` = '{$_POST['attn']}',
                `BOSS` = '{$_POST['boss']}',
                `TEL` = '{$_POST['tel']}',
                `FAX` = '{$_POST['fax']}',
                `ZIP` = '{$_POST['zip']}',
                `ADDRESS` = '{$_POST['address']}', 
                `CITY` = '{$city}',
                `AREA` = '{$area}',
                `NOTE` = '{$note}',
                `CTEL` = '{$_POST['ctel']}',
                `EMAIL` = '{$_POST['email']}'     
                WHERE `RCN` = '{$rcn}'
                ;";
        mysql_query($str) or die('UPDATE ERROR');

        echo "<script type=\"text/javascript\">
                  alert('修改成功');
                  location.href = 'branch_list.php';
              </script>";
        
    }
    function del_file() {
        global $rcn;
        $str = "DELETE FROM `branch` WHERE `RCN`='".$rcn."';";
        mysql_query($str) or die('DELETE ERROR');
        echo "<script type=\"text/javascript\">
                  alert('刪除成功');
                  location.href = 'branch_list.php';
              </script>";
    }
    function get_city($value) {
        $County = array(5=>"新竹市",6=>"新竹縣",7=>"桃園縣", 8=>"苗栗縣", 9=>"台中市");
        return $County[$value];
    }
    function get_area($value1,$value2) {
        $Zone = array();

        // for "新竹市"
        $Zone[5] = array("東區","北區","香山區");
        // for "新竹縣"
        $Zone[6] = array("竹北市","湖口鄉","新豐鄉","新埔鄉","關西鎮","芎林鄉","寶山鄉","竹東鎮","五峰鄉","橫山鄉","尖石鄉","北埔鄉","峨嵋鄉");
        // for "桃園縣"
        $Zone[7] = array("中壢市","平鎮市","龍潭鄉","楊梅鎮","新屋鄉","觀音鄉","桃園市","龜山鄉","八德市","大溪鎮","復興鄉","大園鄉","蘆竹鄉");
        // for "苗栗縣"
        $Zone[8] = array("竹南鎮","頭份鎮","三灣鄉","南庄鄉","獅潭鄉","後龍鎮","通霄鎮",
          "苑裡鎮","苗栗市","造橋鄉","頭屋鄉","公館鄉","大湖鄉","泰安鄉","鉰鑼鄉","三義鄉",
          "西湖鄉","卓蘭鄉");
        // for "臺中市"
        $Zone[9] = array("中區","東區","南區","西區","北區","北屯區",
          "西屯區","南屯區","太平區","大里區","霧峰區","烏日區","豐原區","后里區","石岡區",
          "東勢區","和平區","新社區","潭子區","大雅區","神岡區","大肚區","沙鹿區","龍井區",
          "梧棲區","清水區","大甲區","外圃區","大安區");
        return $Zone[$value1][$value2];
    }
?>      
