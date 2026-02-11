	<div id="banner">           
		<img src="<?php echo WebImg?>/product_industry.png"/>
	</div>
	<div id="sub_content">
	<center><h1>客戶互動訊息</h1></center>	
	<div id="showphoto">
	<?php 
		$k = 1; 
		foreach($hikings as $data){ $type = substr($data->type,0,1); ?>
		<div class="activity_block">					
		<div class="activity_list">
				<a class="fancybox" rel="gallery<?php echo $k;?>" href="<?php echo WebImg?>/hiking/<?php echo $type.$data->startday?>_01.jpg" title=""><img src="<?php echo WebImg?>/hiking/<?php echo $type.$data->startday?>_01.jpg" /></a>
			<?php for($i=2;$i <= $data->imgtotal;$i++){ if(strlen($i)==1) $i = '0'.$i;?>				
				<a class="fancybox" rel="gallery<?php echo $k;?>" href="<?php echo WebImg?>/hiking/<?php echo $type.$data->startday.'_'.$i?>.jpg" title=""></a>	
			<?php } ?>	
			</div><br>
			<h3 style="margin:2px"><?php echo $data->title?></h3>
			<span>日期：<?php echo $data->startday?></span>		
		</div>	
	<?php 
		$k++; 
		}	
	?>		
	<div class="page_block_web" style="width:878px">
		<div class="page"><?php echo $pagination;?></div>	
	</div>	
	
	<div class="clear"></div>	
	</div>
		<div class="down"><h3 style="margin:5px">歡迎您加入我們 ~健康鬥陣行~</h3>報名請電0912-215-979或E-mail: vcnt.chang@gmail.com</div>
	</div>
<script>
$(function() {
	$(".fancybox").fancybox({
		openEffect	: 'none',
		closeEffect	: 'none'
	});
});
</script>	

