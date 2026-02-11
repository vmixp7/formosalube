	<div id="banner">
		<!--<img src="<?php //echo WebImg?>/jobs2.jpg" height="332px" align="left"/>-->
		<div id="jobs_info">
			<h3>徵才說明</h3>
			<p><?php echo $jobs['content1'];?></p>
			<h3>工作說明及福利</h3>
			<p><?php echo $jobs['content2'];?></p>
		</div>
		<div class="clear"></div>
	</div>
	<div id="sub_content">
		<h2>履歷回傳</h2>
			<form action="<?php echo WebUrl?>/email/" method="POST" >
			<input name="subject" type="hidden" value="履歷回傳" />
			<div class="jobs">
				<ul class="myform">
					<li>
					<label for="name"><span class="start">★</span>姓名：</label>
					<input id="name" name="jobs[]" type="text" class="fildform" required />
					</li>
					<li>
					<label for="sex"><span class="start">★</span>性別：</label>
						<input name="sex" type="radio" value="男" required/>男
						<input name="sex" type="radio" value="女"/>女
					</li>
					<li>
					<label for="datepicker">出生日期：</label>
					<input class="datepicker" name="jobs[]" type="text" class="fildform" />
					</li>
				</ul>
			</div>
			<div class="jobs">
				<ul class="myform">
					<li>
					<label for="email">住家電話：</label>
					<input id="email" name="jobs[]" type="text" class="fildform" />
					</li>
					<li>
					<label for="phone"><span class="start">★</span>手機：</label>
					<input id="phone" name="jobs[]" type="text" class="fildform"                     type="tel"
                    maxlength="10"
                    pattern="^09\d{8}$"
					required />
					</li>
					<li>
					<label for="name"><span class="start">★</span>E-mail：</label>
					<input
						id="name"
						name="jobs[]"
						type="text"
						class="fildform"
						required
					/>
					</li>
				</ul>
			</div>
			<div class="jobs">
					<ul class="myform">
					<li>
					<label for="name">前工作單位：</label>
					<input id="name" name="jobs[]" type="text" class="fildform" />
					</li>
					<li>
					<label for="email">職稱：</label>
					<input id="email" name="jobs[]" type="text" class="fildform" />
					</li>
					<li>
					<label for="phone">任職期間：</label>
					<input class="datepicker" name="jobs[]" type="text" class="fildform" style="width:79px"/>到
					<input class="datepicker" name="jobs[]" type="text" class="fildform" style="width:79px"/>
					</li>
					</ul>
			</div>
			<hr>
			<div class="jobs_left">
				<label for="school">最高學歷：</label>
				<input id="school" name="jobs[]" type="text" class="fildform" />
			</div>
			<div class="jobs_right">
				<label for="addr">住址：</label>
				<input id="addr" name="jobs[]" type="text" class="fildform" style="width:492px;margin:2px"/>
			</div>
			<div id="jobs_intro" >
				<label for="note">自傳：</label>
				<textarea id="note" name="jobs[]" class="fildform" rows="5" style="margin:0px;width:790px"/></textarea>
			</div>
			<div id="captcha">
				<label for="captcha3" style="width:5em"><span class="start">★</span>驗證碼：</label>
				<input type="text" id="captcha3" name="captcha" />
				<img src="<?php echo WebUrl;?>/vcode" alt="驗證碼" title="點一下更換驗證碼" width="80" height="20" class="captcha" />
				<span class="cap">(驗證碼不清楚,請點圖形變更)</span>
			</div>
			<input name="type" type="hidden" value="jobs"/>
			<div id="job_send">

			<input type="submit" name="send" class="btn_save" value="送出"> <input type="reset" class="btn_save" value="重填"> </div>
			</form>
			<div class="clear"></div>
	</div>
<script>

$(function(){
$('#menu #page7').addClass('active');
$(".fancybox").fancybox({
	openEffect	: 'none',
	closeEffect	: 'none'
});
var opt={
   dayNames:["星期日","星期一","星期二","星期三","星期四","星期五","星期六"],
   dayNamesMin:["日","一","二","三","四","五","六"],
   monthNames:["一月","二月","三月","四月","五月","六月","七月","八月","九月","十月","十一月","十二月"],
   monthNamesShort:["一月","二月","三月","四月","五月","六月","七月","八月","九月","十月","十一月","十二月"],
   prevText:"上月",
   nextText:"次月",
   weekHeader:"週",
   showMonthAfterYear:true,
   dateFormat:"yy-mm-dd"
   };
$.datepicker.setDefaults(opt);
$(".datepicker").datepicker({
      dateFormat: 'yy-mm-dd',
	  yearRange: "1950:c",
      changeMonth: true,
      changeYear: true
});
$('.captcha').click(re_captcha);
});
function re_captcha(){
	$(".captcha").attr("src", "<?php echo WebUrl;?>/vcode/getCode/"+ Math.round(Math.random()*10));
}

</script>
