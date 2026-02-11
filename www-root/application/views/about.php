
	<div id="main_block">
		<h1>背景介紹</h1>
		<p><?php echo nl2br($about['about']);?></p>
	<div class="clear"></div>
	</div>
	<div id="down_block" style="height:400px">
		<div id="news_list">
			<div id="com_target">
				<h2>經營目標</h2>
				<a class="fancybox" href="<?php echo WebImg?>/about/photo-1.jpg"><img src="<?php echo WebImg?>/about/photo-1.jpg" width="200px" align="left" class="r15"/></a>
				<p><?php echo nl2br($about['target']);?></p>
			<div class="clear"></div>
			</div>
			<div id="company_activity">
				<h2><a href="<?php echo WebUrl?>/web/company_activity">相關活動</a></h2>
				<p><?php echo $company;?></p>
				<div class="more right"><a href="<?php echo WebUrl?>/web/company_activity">more</a></div>
			</div>
			<div id="recruiting">
				<h2><a href="<?php echo WebUrl?>/web/jobs">人才招募</a></h2>
				<p>徵才說明,上班環境及福利,履歷回傳</p>
				<div class="more right"><a href="<?php echo WebUrl?>/web/jobs">more</a></div>
			</div>
		</div>
		<div id="product_list">
			<h2>服務據點</h2>
			<div class="data">
			   <div class="lk_office subdata"><a class="fancybox" href="<?php echo WebImg?>/about/office_1.jpg"><img src="<?php echo WebImg?>/about/office_1.jpg" align="left" style="height:80px"/></a>
				<p>
					<?php echo nl2br($about['addr_of']);?>
				</p>
			   </div>
			   <div class="lk_office subdata"><a class="fancybox" href="<?php echo WebImg?>/about/warehouse_1.jpg"><img src="<?php echo WebImg?>/about/warehouse_1.jpg" align="left" style="height:80px"/></a>
				<p>
					<?php echo nl2br($about['addr_lk']);?>
				</p>
			   </div>
			   <div class="lk_office subdata"><a class="fancybox" href="<?php echo WebImg?>/about/warehouse_2.jpg"><img src="<?php echo WebImg?>/about/warehouse_2.jpg" align="left" style="height:80px"/></a>
				<p>
					<?php echo nl2br($about['addr_tc']);?>
				</p>
			   </div>
			    <div class="lk_office subdata"><a class="fancybox" href="<?php echo WebImg?>/about/warehouse_3.jpg"><img src="<?php echo WebImg?>/about/warehouse_3.jpg" align="left" style="height:80px"/></a>
				<p>
					<?php echo nl2br($about['addr_ks']);?>
				</p>
			   </div>
			</div>
		</div>
	</div>

