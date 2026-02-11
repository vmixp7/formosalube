	<div id="banner">           
		<img src="<?php echo WebImg?>/product_industry.png"/>
	</div>
	<div id="sub_content">
	<center><h1>客戶互動訊息</h1></center>	
	<div id="showphoto">
	<div class="activity_block">
	<div class="activity_list">
		<a class="fancybox" rel="gallery0" href="<?php echo WebImg?>/hiking/<?php echo $row['stroke'];?>" title=""><img src="<?php echo WebImg?>/hiking/<?php echo $row['stroke'];?>" /></a>
	</div><br>
	<h3 style="margin:2px">2014年淨山健行隊行程表</h3>
	</div>	
	<?php 
		$k = 1; 
		foreach($hikings as $data){ ?>
		<div class="activity_block">					
		<div class="activity_list">
				<a class="fancybox" rel="gallery<?php echo $k;?>" href="<?php echo WebImg?>/hiking/H<?php echo $data->startday?>_01.jpg" title=""><img src="<?php echo WebImg?>/hiking/H<?php echo $data->startday?>_01.jpg" /></a>
			<?php for($i=2;$i <= $data->imgtotal;$i++){ if(strlen($i)==1) $i = '0'.$i;?>				
				<a class="fancybox" rel="gallery<?php echo $k;?>" href="<?php echo WebImg?>/hiking/H<?php echo $data->startday.'_'.$i?>.jpg" title=""></a>	
			<?php } ?>	
			</div><br>
			<h3 style="margin:2px"><?php echo $data->title?></h3>
			<span>日期：<?php echo $data->startday?></span>		
		</div>	
	<?php 
		$k++; 
		}	
	?>		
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

