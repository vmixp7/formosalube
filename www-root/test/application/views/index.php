<script type="text/javascript" src="<?php echo WebUrls?>/js/jcarousellite_1.0.1.js"></script>
	<div id="center_block" style="height:240px">   	 
    	<div class="center_content">               
		<h2><a href="#" onclick="vipMsg()">VIP會員登錄</a></h2>		
		<p>會員獨享尊榮特惠服務：</p>
		<ul class="myul">
			<li>線上購貨享累積福利點數，得折抵購貨金</li>
			<li>特價商品優先訂購權</li>
			<li>線上下訂與送貨進度查詢</li>
			<li>線上查詢交易與付款記錄</li>
		</ul>
		<div class="more"><a href="#" onclick="vipMsg()">more</a></div>
	</div>
	<div class="y_line"></div>
	<div class="center_content new_activity">
        <h2><a href="<?php echo WebUrl?>/web/activity">展覽研討活動</a></h2>       
		<ul class="left20">	
			<?php foreach($activitys as $key=>$data){ ?>			
			<li>
				<span class="date"><?php echo $data->startday?></span><br>
				<?php echo $data->title?>
			</li>
			<?php if($key == 2) break; } ?>
		</ul>
		<div class="more"><a href="<?php echo WebUrl?>/web/activity">more</a></div>          
	</div>
	<div class="y_line"></div>
	<div class="center_content new_activity"> 
		<h2><a href="<?php echo WebUrl?>/web/hiking">客戶互動訊息</a></h2>	
		<ul class="left20"> 
		<?php foreach($hikings as $key=>$hiking){ ?>			
				<li>
				<p>	
				<?php echo $hiking->type;?><br>						
				<?php if($hiking->stroke !=''){ 
				echo mb_substr($hiking->intro,0,27).'...';
				?>		
					<br><a style="font-size:10px" class="fancybox" href="<?php echo WebImg?>/hiking/<?php echo $hiking->stroke?>">(2014年的預訂行程,請參閱)</a>
				<?php }else{ 
				echo mb_substr($hiking->intro,0,39).'...';
				}
				?>	
				</p>
				</li>	
		<?php if($key == 1) break; } ?>
		</ul>	
		<div class="more"><a href="<?php echo WebUrl?>/web/hiking/">more</a></div>
	</div>	
    <div class="y_line"></div>
	<div class="center_content">               
		<h2><a href="<?php echo WebUrl?>/web/promotions">促銷訊息</a></h2>		
		<ul class="left20"> 
		<?php foreach($promotions as $key=>$promo){ ?>			
				<li>
				<p>	
				<?php 
					echo ( mb_strlen($promo->data) > 44 ? mb_substr($promo->data,0,44).'...' : $promo->data);								
				?>							
				</li>
				</p>	
		<?php if($key == 1) break; } ?>	
		</ul>			
		<div class="more"><a href="<?php echo WebUrl?>/web/promotions">more</a></div>          
	</div>
    
	<div class="clear"></div>	
	</div>	
	<div id="down_block" style="height:410px">
		<div id="news_list">
			<h2><a href="<?php echo WebUrl?>/web/news">市場最新消息</a></h2>                 	
			<div class="data">			      
				<ul class="left20">
					<?php foreach($allnews as $key=>$news){ ?>					
					<li><span class="date"><?php echo $news->createtime;?></span><br>					
						<a href="<?php echo WebUrl?>/web/news/<?php echo $news->id;?>"><?php echo $news->title;?></a>
					</li>
					
					<?php if($key==7)break; }	?>		
				</ul>	
			</div>
			<div class="more"><a href="<?php echo WebUrl?>/web/news">more</a></div>  
		</div>
		<div id="product_list">
			<h2><a href="<?php echo WebUrl?>/product/news">最新產品</a></h2>
			<div id="new_product" class="data">	
			<ul>
			<?php foreach($products as $product){ ?>
			<li>
			<div class="index_pro_list">
				<div class="photo"><a class="fancybox fancybox.ajax" href="<?php echo WebUrl?>/product/proinfo/<?php echo $product->sn?>"><img src="<?php echo WebImg?>/product/<?php echo $product->photo;?>"/></a></div>			
				<p><span class="title"><?php echo $product->item;?></span><br><?php echo mb_substr($product->title,0,45,'utf-8');?>...</p>			
			</div>
			</li>
			<?php }	?>			
			</ul>
			</div>	
		<div class="more"><a href="<?php echo WebUrl?>/product/news">more</a></div>	
		</div>
	</div>
<script type="text/javascript">
function vipMsg(){
	alert("建構中,請等候");
}
$(function(){
    $("#new_product").jCarouselLite({		
		//scroll: 2,
		auto: 4000,
		speed: 1000
    });
})	
</script>	