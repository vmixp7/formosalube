
	<div id="banner">           
		<img src="<?php echo WebImg?>/product_industry.png"/>
	</div>
	<div id="sub_content">
	<center><h1>油品知識</h1></center>
	<div id="showphoto">	
		<?php foreach($knows as $data){ ?>
			<div class="activity_block">					
				<a class="fancybox fancybox.iframe" href="<?php echo WebUrls?>/uploads/pdf/<?php echo $data->pdf;?>">
				<div class="know"><img src="<?php echo WebImg?>/formosa_small.png" />
					<h4><?php echo $data->title;?></h4>
					<div class="clear"></div>
				</div>
				</a>	
			</div>	
		<?php }	?>	
		<div class="page_block_web" style="width:840px;">
			<div class="page"><?php echo $pagination;?></div>	
		</div>	
		<div class="clear"></div>
	</div>		
	</div>

<script>
	$(document).ready(function() {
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
})
</script>
	
<div id="fb-root"></div>
<script>(function(d, s, id) {
  var js, fjs = d.getElementsByTagName(s)[0];
  if (d.getElementById(id)) return;
  js = d.createElement(s); js.id = id;
  js.src = "//connect.facebook.net/zh_TW/all.js#xfbml=1&appId=1478612739032348";
  fjs.parentNode.insertBefore(js, fjs);
}(document, 'script', 'facebook-jssdk'));
</script> 
