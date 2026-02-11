<script type="text/javascript" src="<?php echo WebUrls?>/js/jcarousellite_1.0.1.js"></script> 	
	<div id="center_block" style="height:490px">  
		<div id="product_block">
		<div class="block_5"> 
		<h2><a href="<?php echo WebUrl?>/product/industry">工業用油</a></h2>
			<img src="<?php echo WebImg?>/ind_s.jpg" />
			<p>台塑工業用潤滑油系列是由符合API Group II標準之高精煉基礎油配方，比一般礦物油等級之產品具備更優異潤滑保護性能、抗氧化及熱穩定性能，加上同時搭配精選耐極壓與抗磨耗添加劑，生產適合工業設備使用之潤滑油。台塑內部工廠設備大部分使用台塑自己工業用油品，且達到更好的成本效益及設備管理。</p>
			<div class="more"><a href="<?php echo WebUrl?>/product/industry">more</a></div>				
		</div>
		<div class="y_line"></div> 
		<div class="block_5"> 
			<h2><a href="<?php echo WebUrl?>/product/cvl">重車用油</a></h2>
			<img src="<?php echo WebImg?>/cvl_s.jpg" />	
			 <p>台塑 K POWER採用高精煉基礎油搭配高性能添加劑配方，可提供現代化要求重載、大馬力輸出以及高溫高壓操作環境下的柴油引擎絕佳的潤滑保護性能並提高燃油效能，同時採用符合國際柴油引擎潤滑油 的規範標準，提供消費者最佳選擇。台塑車隊及台宇汽車所代理的DAF皆指定使用台塑K POWER全系列油品。</p>
			<div class="more"><a href="<?php echo WebUrl?>/product/cvl">more</a></div>		
		</div>	
		<div class="y_line"></div> 
		<div class="block_5"> 
			<h2><a href="<?php echo WebUrl?>/product/pvl">小車用油</a></h2>
			<img src="<?php echo WebImg?>/pvl_s.jpg" />	
			 <p>＜ENERGY-SAVING TECHNOLOGY＞<br>對於現今及未來普遍要求節能的趨勢，台塑Auto+引擎機油特別融入節能新元素，採用低黏度與抗磨配方，強調節能與保護雙重功效，讓您的愛車既節省燃油且獲得完整潤滑保護。</p>
			<div class="more"><a href="<?php echo WebUrl?>/product/pvl">more</a></div>	
		</div>	
		<div class="y_line"></div> 
		<div class="block_5"> 
			<h2><a href="<?php echo WebUrl?>/product/moto">機車用油</a></h2>
			<img src="<?php echo WebImg?>/moto_s.jpg" />	
			 <p>＜動力新元素＞ <br>對於要求大馬力並追求極致駕駛樂趣的車主，台塑 JIIN摩托車引擎機油特別融入動力新元素，採用低摩擦係數搭配清淨活性配方，可減少積炭等沉積物的產生，並提昇引擎運轉效率，讓您平穩駕馭，愛車動力維持強而有勁</p>
			<div class="more"><a href="<?php echo WebUrl?>/product/moto">more</a></div>		
		</div>	
		<div class="y_line"></div> 
		<div class="block_5"> 
			<h2><a href="<?php echo WebUrl?>/product/boat">海運用油</a></h2>
			<img src="<?php echo WebImg?>/boat_s.jpg" />	
			<p>產品已隆重上市，有興趣的海運界用戶請電洽本公司客服中心</p>
			<div class="more"><a href="<?php echo WebUrl?>/product/boat">more</a></div>		
		</div>		
	  </div>	  
	</div>
	<div style="font-size:10px;margin:10px" align="right">*本產品介紹為轉載自鴻華潤滑油股份有限公司的網頁內容</div>
	<div id="product_down_block" style="height:400px">
		<div class="block_2">               
			 <h2><a href="<?php echo WebUrl?>/product/news">最新產品</a></h2>				
			 <div class="jcarousel_new">				
			 <ul>
				<?php foreach($new_pros as $product){ ?>
				<li>				
					<div class="photo"><a class="fancybox fancybox.ajax" href="<?php echo WebUrl?>/product/proinfo/<?php echo $product->sn?>"><img src="<?php echo WebImg?>/product/<?php echo $product->photo;?>" height="130px"/></a></div>
					<p><span class="title"><?php echo $product->item;?></span><br><?php echo mb_substr($product->title,0,45,'utf-8');?>...</p>		
				</li>				
				<?php }	?>
			 </ul>			
			
			</div>
			<div class="more"><a href="<?php echo WebUrl?>/product/news">more</a></div>
						
		</div>
		<div class="y_line_b"></div>
		<div class="block_2">               
			<h2><a href="<?php echo WebUrl?>/product/hot">熱門產品</a></h2>				
			<div class="jcarousel_hot">			
			 <ul>
				<?php foreach($hot_pros as $product){ ?>
				<li>
					<div class="photo"><a class="fancybox fancybox.ajax" href="<?php echo WebUrl?>/product/proinfo/<?php echo $product->sn?>"><img src="<?php echo WebImg?>/product/<?php echo $product->photo;?>" height="130px"/></a></div>
					<p><span class="title"><?php echo $product->item;?></span><br><?php echo mb_substr($product->title,0,45,'utf-8');?>...</p>	
				</li>				
				<?php }	?>
			 </ul>				
			</div>	
			<div class="more"><a href="<?php echo WebUrl?>/product/hot">more</a></div>
			
		</div>
		<div class="clear"></div>
	</div>
<script type="text/javascript">
$(function(){	
	
	 $(".jcarousel_new").jCarouselLite({     
		scroll: 1,			
		auto: 4000,
		speed: 1000
    });
	$(".jcarousel_hot").jCarouselLite({
		scroll: 1,			
		auto: 4000,
		speed: 1000
    });
	
})
</script>
 