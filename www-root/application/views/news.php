	<div id="banner">           
		<img src="<?php echo WebImg?>/product_industry.png"/>
	</div>
	<div id="sub_content">
	<?php foreach($allnews as $key=>$news){ ?>		
		<div class="sub_list">
			<h5 id="news<?php echo $news->id;?>" class="date">> <?php echo $news->createtime;?></h5>
			<h3 class="qq"><?php echo $news->title;?></h3>
			<div class="aa"><?php echo $news->news;?></div>			
		</div>
		<hr>	
	<?php }	?>	
	</div>
<script>
$(function(){	 
    $('html,body').animate({scrollTop: $('#news<?php echo $id;?>').offset().top -50}, 800);    
});
</script>	

