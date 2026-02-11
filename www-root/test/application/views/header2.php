<?php echo $head;?>
<body>
<div id="mybody">
	<div id="head">	
		<img src="<?php echo WebImg?>/logo.png" align="left"/>
		<div id="head_right">
			<img src="<?php echo WebImg?>/lk_logo.png"/>		
			<img src="<?php echo WebImg?>/company.png" />
			<img src="<?php echo WebImg?>/slogan.png" id="head_slogan"/>
			<div id="blog">
				<div id="good">請給我一個讚</div>
				<div style="width:70px" class="fb-like" data-href="http://www.formosalube.com.tw/" data-width="70" data-layout="button_count" data-action="like" data-show-faces="false" data-share="false"></div>
			</div>
			<div id="fb-root"></div>
			<script>
			(function(d, s, id) {
			  var js, fjs = d.getElementsByTagName(s)[0];
			  if (d.getElementById(id)) return;
			  js = d.createElement(s); js.id = id;
			  js.src = "//connect.facebook.net/zh_TW/all.js#xfbml=1";
			  fjs.parentNode.insertBefore(js, fjs);
			}(document, 'script', 'facebook-jssdk'));
			</script>
			<div id="menubar">
				<ul id="menu">
					<li id="page1"><a href="<?php echo WebUrl?>">首頁</a></li>
					<li id="page2"><a href="<?php echo WebUrl?>/web/about">公司簡介</a></li>       
					<li id="page3"><a href="<?php echo WebUrl?>/web/product" >產品介紹</a></li>       
					<li id="page4"><a href="<?php echo WebUrl?>/web/support" >技術服務</a></li>
					<li id="page5"><a href="<?php echo WebUrl?>/web/contact" >客服中心</a></li>
					<li id="page6"><a href="<?php echo WebUrl?>/web/qa" >問與答</a></li>
					<li id="page7"><a href="<?php echo WebUrl?>/web/jobs" >人才招募</a></li>		
				</ul>
			</div>
		</div>
		<div class="clear"></div>
	</div>
