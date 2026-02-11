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
				<!-- <li><a href="<?php echo WebUrl.'/product/tech_support/datasheet/'.$proclass['id'];?>">產品資料表(PDS)</a></li> -->
				<!-- <li><a href="<?php echo WebUrl.'/product/tech_support/msds/'.$proclass['id'];?>">安全資料表(SDS)</a></li> -->
				<li><a class="fancybox fancybox.iframe" href="//www.fpcc.com.tw/tw/products/lubricant#down">產品資料表(PDS)</a></li>
				<li><a class="fancybox fancybox.iframe" href="//www.fpcc.com.tw/tw/products/lubricant#down">安全資料表(SDS)</a></li>
				<li><a href="<?php echo WebUrl?>/web/qa">常見問題</a></li>
			</ul>

		</div>
	</div>
	<div id="pro_content">
	<?php foreach($products as $product){ ?>
		<div class="pro_list">
			<div class="photo"><a class="fancybox fancybox.ajax" href="<?php echo WebUrl?>/product/proinfo/<?php echo $product->id?>"><img src="<?php echo WebImg?>/product/<?php echo $product->photo;?>?v=<?=time();?>"/></a></div>
			<p><span class="title"><?php echo $product->item;?></span><br><?php echo mb_substr($product->title,0,54,'utf-8');?>...</p>
			<div class="more"><a class="fancybox fancybox.ajax" href="<?php echo WebUrl?>/product/proinfo/<?php echo $product->id?>">more</a></div>
		</div>
	<?php }	?>
	<div class="page_block">
		<div class="page"><?php echo $page;?></div>
	</div>
	<div class="clear"></div>
	</div>
<script type="text/javascript">
$(function(){
	$('#menu #page3').addClass('active');
})
</script>


