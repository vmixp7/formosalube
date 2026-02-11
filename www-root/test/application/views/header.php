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
				<div id="good" >請給我一個讚</div>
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
	<div id="banner" class="slider-wrapper theme-default">           
		<div id="slider" class="nivoSlider">			
			<img src="<?php echo WebImg?>/banner1.jpg" alt=""/>
			<img src="<?php echo WebImg?>/banner2.jpg" alt=""/>
			<img src="<?php echo WebImg?>/banner3.jpg" alt=""/>
			<img src="<?php echo WebImg?>/banner4.jpg" alt=""/>
			<img src="<?php echo WebImg?>/banner5.jpg" alt=""/>
		</div>		
    </div>	

	<div id="slogan" style="display:none"></div>
    
<script>
	$(function(){
	var page = '<?php echo $page?>';
	for(var i=1;i <= 6;i++){
		if(page==i){
			$('#menu #page'+i).addClass('active');		
		}	
	}

    
    //放入 小黃圖 預設值
    $(document).ready(function(){
        var default_png = '<img src="<?php echo WebImg?>/slogan1.png" alt=""/>'; 
         $('#slogan').fadeOut(100).delay(1000).fadeIn(300).html(default_png);;	 
    });
    
    //產生效果
	$('#slider').nivoSlider({
		pauseTime: 5500,
		pauseOnHover: false,
		effect: 'fade',
        beforeChange: function(){
			$('.ban1').css('top','20px');
            $('#slogan').fadeOut(300).delay(1200).fadeIn(300);	            
        },
        afterChange: function(){
            var wrap = $('#slider'),
                data = wrap.data('nivo:vars'),
                current_jpg = data.currentImage.attr('src'),
                realjpg = current_jpg.replace("/banner","/slogan"),
                realjpg2 = '<img src="'+realjpg.replace(".jpg",".png")+'" alt=""/>';  
            $('#slogan').html(realjpg2)
        }
	});

	//fancy box
	$(".fancybox").fancybox({
		maxWidth	: 800,
		maxHeight	: 600,
		fitToView	: false,
		width		: '70%',
		height		: '70%',
		autoSize	: false,
		closeClick	: false,
		openEffect	: 'fade',
		closeEffect	: 'fade'
	});	 
});	
</script>	