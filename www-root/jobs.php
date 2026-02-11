<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<meta name="keywords" content="機油,美孚1號,潤滑油,埃克森美孚,隆福行,汽車,美孚機油,Mobil" />
<meta name="description" content="隆福行股份有限公司自1959年起即為..."/>
<title>林口興業</title>
<link rel="stylesheet" type="text/css" href="<?php echo WebUrls?>/css/my.css" media="screen" />
<link rel="stylesheet" href="<?php echo WebUrls?>/css/default.css" type="text/css" media="screen" />
<link rel="stylesheet" href="<?php echo WebUrls?>/css/nivo-slider.css" type="text/css" media="screen" />
<link rel="stylesheet" href="<?php echo WebUrls?>/css/jquery.fancybox.css" type="text/css" media="screen" />
<script type="text/javascript" src="<?php echo WebUrls?>/js/jquery-1.9.0.min.js"></script>
<script type="text/javascript" src="<?php echo WebUrls?>/js/jquery.nivo.slider.pack.js"></script>
<script type="text/javascript" src="<?php echo WebUrls?>/js/jquery.cycle2.min.js"></script>
<script type="text/javascript" src="<?php echo WebUrls?>/js/jquery.colorbox-min.js"></script>
<script type="text/javascript" src="<?php echo WebUrls?>/js/jquery.fancybox.pack.js"></script>
<script type="text/javascript" src="<?php echo WebUrls?>/js/jquery.mousewheel-3.0.6.pack.js"></script>
<!--<script type="text/javascript" src="js/engine.min.js"></script>-->
</head>
<body>
<script type="text/javascript">
$(function(){
	$('#menu #page7').addClass('active');	
})
</script>
<?php 
if(!isset($mailmsg)){
	$mailmsg = '';
}
	echo $mailmsg;
?>
<div id="mybody">
	<div id="head">	
		<img src="<?php echo WebImg?>/logo.png" align="left"/>
		<div id="head_right">
			<img src="<?php echo WebImg?>/lk_logo.png"/>		
			<img src="<?php echo WebImg?>/company.png" />
			<img src="<?php echo WebImg?>/slogan.png" id="head_slogan"/>
			<div id="blog">
				<a href="#"><img src="<?php echo WebImg?>/icon1.gif"/></a>
				<a href="#"><img src="<?php echo WebImg?>/icon2.gif"/></a>
				<a href="#"><img src="<?php echo WebImg?>/icon3.gif"/></a>	
			</div>
			<div id="menubar">
				<ul id="menu">
					<li id="page1"><a href="<?php echo WebUrl?>">首頁</a></li>
					<li id="page2"><a href="<?php echo WebUrl?>/web/about">公司簡介</a></li>       
					<li id="page3"><a href="<?php echo WebUrl?>/web/product" >產品介紹</a></li>       
					<li id="page4"><a href="<?php echo WebUrl?>/web/download" >技術服務</a></li>
					<li id="page5"><a href="<?php echo WebUrl?>/web/contact" >客服中心</a></li>
					<li id="page6"><a href="<?php echo WebUrl?>/web/qa" >問與答</a></li>
					<li id="page7"><a href="<?php echo WebUrl?>/web/jobs" >人才招募</a></li>	
				</ul>
			</div>
		</div>
		<div class="clear"></div>
	</div>
	<div id="banner">           
		<img src="<?php echo WebImg?>/jobsgg.jpg" height="350px" align="left"/>
		<div id="jobs_info">
		<h3>徵才說明</h3>
			<p>林口興業為台塑潤滑油所授權的經銷商，憑藉著優質的專業能力與服務熱忱，得以在競爭的潤滑油市場上占有一席之地。而為了將好的產品與服務可以分享給更多的客戶群，我們需要更多的優質生力軍加入我們的專業銷售團隊，竭誠歡迎您來與我們一起努力。</p>
			<h3>工作說明及福利</h3>
			<p>工作性質：業務專員/工程師<br>
			上班地點：新北市林口區<br>
			上班時間：8:00~17:30<br>
			休假：週休2日<br>
			福利：享勞健保、獎金及津貼<br>
			條件：專科以上畢業，須<40歲<br>
			薪資：面談
		</p>
		</div>
		<div class="clear"></div>
	</div>
	<form action="<?php echo WebUrl?>/email/" method="POST" >
	<div id="sub_content">
		<h2>履歷回傳</h2>		
		<div class="jobs_price">
				<ul class="myform">
					<li>
					<label for="name">姓名:</label>
					<input id="name" name="jobs[]" type="text" class="fildform" />
					</li>
					<li>
					<label for="sex">性別:</label>
					<input id="sex" name="jobs[]" type="text" class="fildform" />
					</li>
					<li>
					<label for="birthday">出生日期:</label>
					<input id="birthday" name="jobs[]" type="text" class="fildform" />
					</li>
				</ul>				
			</div>
			<div class="jobs_price">
				<ul class="myform">					
					<li>
					<label for="tel">住家電話:</label>
					<input id="tel" name="jobs[]" type="text" class="fildform" />
					</li>
					<li>
					<label for="phone">手機:</label>
					<input id="phone" name="jobs[]" type="text" class="fildform" />
					</li>
					<li>
					<label for="email">E-mail:</label>
					<input id="email" name="jobs[]" type="text" class="fildform" />
					</li>
				</ul>				
			</div>			
			<div class="jobs_price">
					<ul class="myform">
					<li>
					<label for="before_com">前工作單位:</label>
					<input id="before_com" name="jobs[]" type="text" class="fildform" />
					</li>
					<li>
					<label for="before_title">職稱:</label>
					<input id="before_title" name="jobs[]" type="text" class="fildform" />
					</li>
					<li>
					<label for="before_time">任職期間:</label>
					<input id="before_time" name="jobs[]" type="text" class="fildform" />
					</li>
					</ul>
			</div>			
			<hr>	
			<div class="jobs_left">					
				<label for="school">最高學歷:</label>
				<input id="school" name="jobs[]" type="text" class="fildform" />
			</div>
			<div class="jobs_right">		
				<label for="addr">住址:</label>
				<input id="addr" name="jobs[]" type="text" />			
			</div>			
			<div id="jobs_intro" >				
					<label for="selfintro">自傳:</label>
					<textarea id="selfintro" name="jobs[]" class="fildform" cols="97" rows="5"/></textarea>			
			</div>
			<!--<div id="job_send"><input type="submit" value="送出"> <input type="reset" value="重填"> </div>-->
			<div class="clear"></div>	
	</div>
	</form>
<script>
$(function() {
	$(".fancybox").fancybox({
		openEffect	: 'none',
		closeEffect	: 'none'
	});
});
</script>	

