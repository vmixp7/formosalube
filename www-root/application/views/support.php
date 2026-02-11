	<div id="center_block" style="height:296px">
	<div class="block_3">
		 <h2 style="margin-bottom:23px">潤滑知識</h2>
		<?php foreach($knows as $key=>$know){ ?>

		<a class="fancybox fancybox.iframe" href="<?php echo WebUrls?>/uploads/pdf/<?php echo $know->pdf;?> ">
		<div class="know"><img src="<?php echo WebImg?>/formosa_small.png" />
			<h4><?php echo $know->title;?></h4>
			<div class="clear"></div>
		</div>
		</a>
		<?php if($key==2)break;	} ?>
		<a class="fancybox fancybox.iframe" href="//www.fpcc.com.tw/tw/products/lubricant#down" target="_blank">
		<div class="know"><img src="<?php echo WebImg?>/formosa_small.png" />
			<h4>技術資料公告</h4>
			<div class="clear"></div>
		</div>
		</a>

		<div class="more"><a href="http://www.formosalube.com.tw/index.php/web/knowledge">more</a></div>
	</div>
	<div class="y_line"></div>
    <div class="block_3">
        <h2>用油推薦</h2>
		<p><?php echo $technology['content1']; ?></p>
	</div>
	<div class="y_line"></div>
	<div class="block_3">
		<h2>用油監控</h2>
		<p><?php echo $technology['content2']; ?></p>
	</div>
	<div class="clear"></div>
	</div>
	<div id="down_block" style="height:350px">
		<div id="exhibition">
			<h2>廠內研討會</h2>
			<img src="<?php echo WebImg?>/ex_02.jpg" align="left" class="r15"/>
			<p>我們樂於分享設備潤滑的相關知識，透由專業的潤滑工程師與客戶端的機保、研發、採購等相關部門人員進行面對面的技術研討，除了可以增加潤滑知識外，也可以針對廠內所面臨的用油問題進行探討與解決。</p>
			<p>若有研討會的需求，歡迎您隨時與我們聯繫。</p>
			<div class="more" style="right:0;bottom:50px"><a href="<?php echo WebUrl?>/web/seminar">more</a></div>
		</div>

	</div>

