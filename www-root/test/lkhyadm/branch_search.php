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
    if(isset($_POST['send']) && $_POST['send'] != "確認新增") {
        $send = $_POST['send'];

    }
    
?>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta http-equiv="Content-Script-Type" content="text/javascript" />
    <meta http-equiv="Content-Style-Type" content="text/css" />
    <script type="text/javascript" src="js/jquery.js"></script> 
    <script type="text/javascript" src="js/jquery.ui.js"></script> 
    <script type="text/javascript" src="js/jquery.ui.resizable.js"></script> 
    <script type="text/javascript" src="js/wymeditor/jquery.wymeditor.min.js"></script> 
    <script type="text/javascript" src="js/wymeditor/plugins/hovertools/jquery.wymeditor.hovertools.js"></script> 
    <script type="text/javascript" src="js/wymeditor/plugins/resizable/jquery.wymeditor.resizable.js"></script> 
    <script type="text/javascript" src="js/swfobject.js"></script> 
    <script type="text/javascript" src="js/thickbox.js"></script>
    <link rel="stylesheet" href="js/thickbox.css" type="text/css" media="screen" />
    <link rel="stylesheet" href="css/frame.css" type="text/css" media="screen" />
    <style>
        #contents {
            float:left;
            padding-left:1cm;
            padding-top:1cm;
            padding-bottom:1cm;
        }
        th {
            background:#5C9CCC;
            border: 1px solid #4297D7;
            color: #FFFFFF;
            font-weight: bold;
            width:15%
        }
        /*td {
            border:1px solid;
        }*/
    </style>
    <script type='text/javascript'>
        $().ready(function(){
            $('#upload_photo').click(function(){
                var url='cus_uploadpic.php';
                window.open(url,'blank','toolbar=no,width=350,height=250');
            });
        });
    </script>
    <div id="contents">
        <form id="pvdg_new" name="pvdg_new" action="" method="POST" >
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
                            <select name="k" id="k" onChange="check_pro_value();" onFocus="check_pro_option();">
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <th class="RequiredField">地址</th>
                        <td >
                            <input type="text" name="zip" size="10"> 
                            <input type="text" name="address" size="50">
                        </td>
                    </tr>
                    <tr>
                        <th class="RequiredField">電話</th>
                        <td><input type="text" name="tel" ></td>
                    </tr>
                    <tr>
                        <th>傳真</th>
                        <td><input type="text" name="fax"></td>
                    </tr>
                    <tr>
                        <th>E-Mail</th>
                        <td><input type="text" name="email"></td>        
                    </tr>
                    <tr>
                        <th>照片</th>
                        <td><input type='button' id='upload_photo' name='upload_photo' value='上傳圖片'></td>
                    </tr>
                    <tr>
                        <th>說明</th>
                        <td>
                            <textarea id="note" name="note" cols='50'>
                            </textarea>
                        </td>
                    </tr>
                </table>
                <br>
                <input type="button" value="確認新增" onclick="submitCall(this.form)">
                <input type="hidden" value="確認新增" name="send">
            </fieldset>
        </form>
    </div>
