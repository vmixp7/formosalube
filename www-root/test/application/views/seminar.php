	<div id="banner">           
		<img src="<?php echo WebImg?>/product_industry.png"/>
	</div>
	<div id="sub_content">
	<?php foreach($seminars as $data){ ?>		
		<div class="sub_list">
			<a class="fancybox" rel="gallery1" href="<?php echo WebImg?>/seminar/S<?php echo $data->startday;?>_01.jpg" title=""><img src="<?php echo WebImg?>/seminar/S<?php echo $data->startday;?>_01.jpg" align="left" width="200px"/></a>
			<?php for($i=2;$i <= $data->imgtotal;$i++){ if(strlen($i)==1) $i = '0'.$i;?>
				<a class="fancybox" rel="gallery1" href="<?php echo WebImg?>/seminar/S<?php echo $data->startday.'_'.$i;?>.jpg" title=""></a>			
			<?php } ?>
			<h2 class="title"><?php echo $data->title;?></h2>
			<p>
				<?php echo nl2br($data->intro);?>
			</p>
			<div class="sub">
				<a class="fancybox" rel="gallery1" href="<?php echo WebImg?>/seminar/S<?php echo $data->startday;?>_01.jpg" title="">觀看照片</a>
				<?php for($i=2;$i <= $data->imgtotal;$i++){ if(strlen($i)==1) $i = '0'.$i;?>
					<a class="fancybox" rel="gallery1" href="<?php echo WebImg?>/seminar/S<?php echo $data->startday.'_'.$i;?>.jpg" title=""></a>
				<?php } ?>			
			</div>     
			<div class="clear"></div>
		</div>
		<hr>	
	<?php }	?>	
	</div>
<script>
$(function() {
	$(".fancybox").fancybox({
		openEffect	: 'none',
		closeEffect	: 'none'
	});
});
</script>	

