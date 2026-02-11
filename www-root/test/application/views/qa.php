	<div id="sub_content">	
	<?php foreach($qas as $qa){ ?>		
		<div class="sub_list">
			<h5 class="date">> <?php echo $qa->createtime;?></h5>
			<h3 class="qq">Q<?php echo $qa->num;?>：<?php echo $qa->que;?></h3>
			<div class="aa"><span>A<?php echo $qa->num;;?>：</span><?php echo $qa->ans;?></div>			
		</div>
		<hr>	
	<?php  }	?>	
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

