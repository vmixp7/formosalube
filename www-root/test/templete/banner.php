<div id="banner" class="slider-wrapper theme-default">           
		<div id="slider" class="nivoSlider">
			<img src="<?php echo WebImg?>/banner1.jpg" alt=""/>
			<img src="<?php echo WebImg?>/banner2.jpg" alt=""/>
			<img src="<?php echo WebImg?>/banner3.jpg" alt=""/>
			<img src="<?php echo WebImg?>/banner4.jpg" alt=""/>
			<img src="<?php echo WebImg?>/banner5.jpg" alt=""/>
		</div>		
    </div>	
	<div id="slogan">
		<img src="<?php echo WebImg?>/slogan1.png" alt=""/>
		<img src="<?php echo WebImg?>/slogan2.png" alt=""/>
		<img src="<?php echo WebImg?>/slogan3.png" alt=""/>
		<img src="<?php echo WebImg?>/slogan4.png" alt=""/>
		<img src="<?php echo WebImg?>/slogan5.png" alt=""/>
	</div>
<script type="text/javascript">
$(function(){	
	var page = '<?php echo $page?>';
	for(var i=1;i <= 6;i++){
		if(page==i){
			$('#menu #page'+i).addClass('active');		
		}	
	}
	$('#slogan').slideUp(100).delay(1000).fadeIn(300);	
	$('#slogan').cycle({
		fx: 'fade' ,
		timeout: 3200,
		delay:1000
		//speed:  1000,	
		//random:  1
	});	
	$('#slider').nivoSlider({
	pauseTime: 3500,
	pauseOnHover: false,
	effect: 'fade'	 
	});		
})
</script>    