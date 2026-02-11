	<div id="banner">           
		<img src="<?php echo WebImg?>/product_industry.png"/>
	</div>
	<div id="sub_content">
	
	<?php foreach($promotions as $data){ ?>		
		<div class="sub_list">			
			<h5 class="date">> <?php echo $data->createtime;?></h5>
			<p><?php echo $data->data?></p>
	<?php if($data->pdf !=''){ ?>			
			<div style="position: relative;height:20px"><span class="more right"><a href="<?php echo WebUrls.'/uploads/pdf/'.$data->pdf;?>" class="fancybox" target="_blank">more</a></span></div>
	<?php } ?>
			<div class="clear"></div>		
		</div>
		<hr>	
	<?php } ?>	
	<div class="page_block_web">
		<div class="page"><?php echo $pagination;?></div>	
	</div>
	<div class="clear"></div>
	</div>
<script>
$(function() {
	$(".fancybox").fancybox({
		openEffect	: 'none',
		closeEffect	: 'none'
	});
});
</script>	

