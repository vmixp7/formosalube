<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
/*
注意 : 為了讓驗證碼在一個頁面顯示在兩個以上位置, 這個程序不會每次都自動更新驗證碼

位置 : 放到 application\controllers\vcode.php

// control : 清除舊驗證碼
$this->session->unset_userdata('vCode');

// control : 比對驗證碼
$captcha = $this->input->post('captcha');
if(!$captcha || $captcha != $this->session->userdata("vCode")){
	return false;
}

// html
<input style="width:80px" type="text" id="captcha" name="captcha" placeholder="請輸入驗證碼" />
<img src="<?=base_url()?>vcode" alt="驗證碼" title="點一下更換驗證碼" width="80" height="30" class="captcha" />

// js : 更新驗證碼
$('.captcha').click(re_captcha);
function re_captcha(){
	$(".captcha").attr("src", "/vcode/getCode/"+ Math.round(Math.random()*10));
}
*/
class Vcode extends CI_Controller {

	var $mode;          // 1.文字模式, 2.字母模式(小寫), 3.文字字母(小寫)混合模式, 4.其他文字字母(小寫)優化模式, 5.其他文字字母(大寫)優化模式
	var $v_num;         // 驗證碼個數
	var $img_w;         // 圖像寬度
	var $img_h;         // 圖像高度
	var $int_pixel_num; // 干擾像數個數
	var $int_line_num;  // 干擾線條數量
	var $font_dir;      // 字型文件路徑
	var $border;        // 圖像邊框
	var $borderColor;   // 圖像邊框顏色
	var $dis;			// 傾斜

	function __construct()
	{
		parent::__construct();

	}
	function index()
	{
		$this->getCode();
	}
	function getCode($time=0)
	{
		$this->SetImage(4,4,100,40,60,2, 'font', false, '0,0,0', 3);
		// $this->SetImage(5,4,100,50,60,0);

		// 驗證碼
		$v_code = $this->_get_code($time);

		$this -> GenerateImage($v_code);
	}
	// 驗證碼
	private function _get_code($time=0){
		$old = $this->session->userdata('vCode');
		if($old){
			if(!$time || $time==$this->session->userdata('vCodeTime'))
				return $old;
		}
		$chars = $this -> GetChar($this -> mode);
		$cmax = strlen($chars)-1;
		$v_code = '';
		for($i = 0; $i < $this-> v_num; $i++){
			$n = mt_rand(0, $cmax);
			$v_code .= substr($chars,$n,1);
		}
		// 把驗證碼與時間賦與給 $_SESSION[vCode], 時間欄位可以驗證是否超時
		//$this->session->set_userdata('vCode', $v_code."|".time());
		$this->session->set_userdata('vCode', $v_code);
		$this->session->set_userdata('vCodeTime', $time);
		return $v_code;
	}
	function SetImage($mode, $v_num, $img_w, $img_h, $int_pixel_num, $int_line_num, $font_dir = 'font', $border=false, $borderColor='0,0,0', $dis=5)
	{
			$this -> mode = $mode;
			$this -> v_num = $v_num;
			$this -> img_w = $img_w;
			$this -> img_h = $img_h;
			$this -> int_pixel_num = $int_pixel_num;
			$this -> int_line_num = $int_line_num;
			$this -> font_dir = FCPATH . $font_dir;
			$this -> border = $border;
			$this -> borderColor = $borderColor;
			$this -> dis = $dis;
	}

	function GetChar($mode)
	{
		switch($mode){
			case 1: return "0123456789";
			case 2: return "abcdefghijklmnopqrstuvwxyz";
			case 3: return "0123456789abcdefghijklmnopqrstuvwxyz";
			case 4: return "0123456789abcdefghijkmnopqrstuvwxyz";
			case 5: return "34679ACDEFGHJKLMNPQRTWXY";
			default: return "3456789abcdhkprstwxy";
		}
	}

	function RandColor($rs, $re, $gs, $ge, $bs, $be)
	{
			$r = mt_rand($rs, $re);
			$g = mt_rand($gs, $ge);
			$b = mt_rand($bs, $be);
			return array($r, $g, $b);
	}

	function GenerateImage($v_code){
		$fonts = scandir($this -> font_dir);
		// $fmax = count($fonts) - 2;
		$fmax = count($fonts) - 1;
		$fontrand = mt_rand(2, $fmax);
		$font = $this -> font_dir."/".$fonts[$fontrand];

		// 扭曲圖形
		$im = imagecreatetruecolor ($this -> img_w, $this -> img_h);
		$color = imagecolorallocate($im, 32, 81, 183);
		$ranum = mt_rand(0, 2);
		if($ranum == 0){
				$color = imagecolorallocate($im, 32, 81, 183);
		}else if($ranum == 1){
				$color = imagecolorallocate($im, 17, 158, 20);
		}else{
				$color = imagecolorallocate($im, 196, 31, 11);
		}
		imagefill($im, 0, 0, imagecolorallocate($im, 255, 255, 255) );
		$fontsize = min(round($this -> img_w*0.25),round($this -> img_h*0.7));
		$angle = mt_rand(-5, 5);	// 傾斜
		$y = round(($this -> img_h*0.75) + ($angle*$fontsize*0.02));
		imagettftext ($im, $fontsize, $angle, 10, $y, $color, $font, $v_code);
		// 干擾線條
		if($fontsize > 20){
			for($i = 0; $i < $this -> int_line_num; $i++){
				$rand_color_line = $color;
				imageline($im, mt_rand(2,intval($this -> img_w/3)), mt_rand(5,$this -> img_h - 5), mt_rand(intval($this -> img_w*2/3),$this -> img_w), mt_rand(0,$this -> img_h), $rand_color_line);
			}
		}

		$ranum = mt_rand(0, 1);
		$dis_range = mt_rand(floor($this -> dis*0.5), $this -> dis);		// 扭曲
		$distortion_im = imagecreatetruecolor ($this -> img_w ,$this -> img_h);
		imagefill($distortion_im, 0, 0, imagecolorallocate($distortion_im, 255, 255, 255));
		for ($i = 0; $i < $this -> img_w; $i++) {
			for ($j = 0; $j < $this -> img_h; $j++) {
				$rgb = imagecolorat($im, $i, $j);
				if($ranum == 0){
					// if( (int)($i+40+cos($j/$this -> img_h * 2 * M_PI) * 10) <= imagesx($distortion_im) && (int)($i+20+cos($j/$this -> img_h * 2 * M_PI) * 10) >=0 ) {
						imagesetpixel ($distortion_im, (int)($i+cos($j/$this -> img_h * 2 * M_PI - M_PI * 0.4) * $dis_range), $j, $rgb);
					// }
				}else{
					// if( (int)($i+40+sin($j/$this -> img_h * 2 * M_PI) * 10) <= imagesx($distortion_im) && (int)($i+20+sin($j/$this -> img_h * 2 * M_PI) * 10) >=0 ) {
						imagesetpixel ($distortion_im, (int)($i+sin($j/$this -> img_h * 2 * M_PI - M_PI * 0.4) * $dis_range), $j, $rgb);
					// }
				}
			}
		}

		// 干擾像素
		if($fontsize > 15){
			for($i = 0; $i < $this -> int_pixel_num; $i++){
				$rand_color_pixel = $color;
				imagesetpixel($distortion_im, mt_rand() % $this -> img_w, mt_rand() % $this -> img_h, $rand_color_pixel);
			}
		}

		// 繪製邊框
		if($this -> border){
			$a = explode(',',$this -> borderColor);
			$border_color_line = imagecolorallocate($im, $a[0], $a[1], $a[2]);
			imageline($distortion_im, 0, 0, $this -> img_w, 0, $border_color_line); // 上橫
			imageline($distortion_im, 0, 0, 0, $this -> img_h, $border_color_line); // 左豎
			imageline($distortion_im, 0, $this -> img_h-1, $this -> img_w, $this -> img_h-1, $border_color_line); // 下橫
			imageline($distortion_im, $this -> img_w-1, 0, $this -> img_w-1, $this -> img_h, $border_color_line); // 右豎
		}

		// imageantialias($distortion_im, true); // 消除鋸齒 2018/08/28php版本not work先取消

		// 生成圖像給瀏覽器
		if (function_exists("imagegif")) {
				header ("Content-type: image/gif");
				imagegif($distortion_im);
		}else if (function_exists("imagepng")) {
				header ("Content-type: image/png");
				imagepng($distortion_im);
		}else if (function_exists("imagejpeg")) {
				header ("Content-type: image/jpeg");
				imagejpeg($distortion_im, "", 80);
		}else if (function_exists("imagewbmp")) {
				header ("Content-type: image/vnd.wap.wbmp");
				imagewbmp($distortion_im);
		}else{
			die("No Image Support On This Server !");
		}

		imagedestroy($im);
		imagedestroy($distortion_im);
	}
}