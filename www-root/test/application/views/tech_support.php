	<div id="banner">           
		<img src="<?php echo WebImg.'/'.$banner?>.png"/>
	</div>

	<div id="pro_right">   	 
		<div>
		<h2><?php echo $proclass['class'];?>用潤滑油簡介</h2>
			<p><?php echo $proclass['intro'];?></p>
			<hr>
			<h2>技術資源 | <span>TECH SUPPORT<span></h2>
			<ul>
				<li><a href="<?php echo WebUrl.'/product/tech_support/datasheet/'.$id;?>">產品 DATA SHEET</a></li>
				<li><a href="<?php echo WebUrl.'/product/tech_support/msds/'.$id;?>">MSDS物質安全資料表</a></li>
				<li><a href="<?php echo WebUrl?>/web/qa">常見問題</a></li>
			</ul>
			
		</div>
	</div>	
	<div id="pro_content">
		<div id="pro_support">	
				<h2><?php echo $title;?></h2>		
			<hr>
			<ul>
				<?php foreach($links as $link){ ?>
					<li><a href="<?php echo $link->link;?>"><?php echo $link->title;?></a></li>	
				<?php } ?>		
			</ul>
	<div class="clear"></div>	
	</div>
	</div>
<script type="text/javascript">
$(function(){
	$('#menu #page3').addClass('active');	
})
</script>	