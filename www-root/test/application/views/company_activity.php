	<div id="banner">           
		<img src="<?php echo WebImg?>/product_industry.png"/>
	</div>
	<div id="sub_content">
	
	<?php $k=1; foreach($activitys as $data){ ?>		
		<div class="sub_list">
			<a class="fancybox" rel="gallery<?php echo $k;?>" href="<?php echo WebImg?>/seminar/Y<?php echo $data->startday?>_01.jpg" title=""><img src="<?php echo WebImg?>/seminar/Y<?php echo $data->startday?>_01.jpg" align="left" width="200px"/></a>
			<?php for($i=2;$i <= $data->imgtotal;$i++){ if(strlen($i)==1) $i = '0'.$i;?>				
				<a class="fancybox" rel="gallery<?php echo $k;?>" href="<?php echo WebImg?>/seminar/Y<?php echo $data->startday.'_'.$i?>.jpg" title=""></a>	
			<?php } ?>	
			<h2 style="margin:2px"><?php echo $data->title?></h2>
			<p>日期：<?php echo $data->startday?></p>			
			<div class="sub">
				<a class="fancybox" rel="gallery<?php echo $k;?>" href="<?php echo WebImg?>/seminar/Y<?php echo $data->startday?>_01.jpg" title="">活動內容</a>
				<?php for($i=2;$i <= $data->imgtotal;$i++){ if(strlen($i)==1) $i = '0'.$i;?>				
				<a class="fancybox" rel="gallery<?php echo $k;?>" href="<?php echo WebImg?>/seminar/Y<?php echo $data->startday.'_'.$i?>.jpg" title=""></a>	
			<?php } ?>	
			</div>
			<div class="clear"></div>
		</div>
		<hr>	
	<?php $k++; }	?>	
	</div>
<script>
$(function() {
	$(".fancybox").fancybox({
		openEffect	: 'none',
		closeEffect	: 'none'
	});
});
</script>	

