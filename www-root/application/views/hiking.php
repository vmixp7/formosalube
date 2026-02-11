	<div id="banner">           
		<img src="<?php echo WebImg?>/product_industry.png"/>
	</div>
	<div id="sub_content">
	<?php foreach($hikings as $data){ ?>		
		<div class="sub_list">
			<img src="<?php echo WebImg?>/hiking/<?php echo $data->img;?>" align="left" width="200px"/>
			<h2 class="title"><?php echo substr($data->type,2);?></h2>
			<p><?php echo nl2br($data->intro);?></p>
			<?php if($data->stroke!=""){ ?>	
			<p><a href="<?php echo WebImg.'/hiking/'.$data->stroke;?>" class="fancybox fancybox.iframe">(預訂行程,請參閱)</a></p>
			<?php }	?>	
			<div class="sub"><a href="<?php echo WebUrl;?>/web/hiking_sub/<?php echo $data->id;?>">活動內容</a></div>			
			<div class="clear"></div>
		</div>
		<hr>	
	<?php }	?>	
	</div>
<script>
$(function(){	 
    $('html,body').animate({scrollTop: $('#news<?php echo $id;?>').offset().top -50}, 800);    
});
</script>	

