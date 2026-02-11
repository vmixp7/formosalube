
	<div id="banner">           
		<img src="<?php echo WebImg?>/product_industry.png"/>
	</div>
	<div id="sub_content">
	<center><h1>展覽研討活動</h1></center>
	<div id="showphoto">	
	<?php 
		$k = 1;		
		foreach($activitys as $data){ $type = substr($data->activity_type,0,1); ?>
		<div class="activity_block">					
		<div class="activity_list">
				<a class="fancybox" rel="gallery<?php echo $k;?>" href="<?php echo WebImg?>/seminar/<?php echo $type.$data->startday?>_01.jpg" title=""><img src="<?php echo WebImg?>/seminar/<?php echo $type.$data->startday?>_01.jpg" /></a>
			<?php for($i=2;$i <= $data->imgtotal;$i++){ if(strlen($i)==1) $i = '0'.$i;?>				
				<a class="fancybox" rel="gallery<?php echo $k;?>" href="<?php echo WebImg?>/seminar/<?php echo $type.$data->startday.'_'.$i?>.jpg" title=""></a>	
			<?php } ?>	
			</div><br>
			<h3 style="margin:2px"><?php echo $data->title?></h3>
			<span>日期：<?php echo $data->startday?></span>				
		</div>	
		<?php 
			$k++; 
			}	
		?>		
		<div class="page_block_web" style="width:840px;">
			<div class="page"><?php echo $pagination;?></div>	
		</div>
		<div class="clear"></div>
	</div>		
	</div>
<script>
$(function() {
	$(".fancybox").fancybox({
		openEffect	: 'none',
		closeEffect	: 'none'
	});
});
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
