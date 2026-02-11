   
	<div id="center_block" style="padding-left:20px">	
		<h2>線上詢價<span class="must">(★)欄位必填</h2>
			<form id="ask_form" action="<?php echo WebUrl?>/email/" method="POST" >
			<input name="subject" type="hidden" value="線上詢價" />
			<div class="ask_price">
				<ul class="myform">
					<li>
					<label for="name"><span class="start">★</span>姓名：</label>
					<input id="name" name="ask_price[]" type="text" class="fildform" />
					</li>
					<li>
					<label for="tel"><span class="start">★</span>電話：</label>
					<input id="tel" name="ask_price[]" type="text" class="fildform" />
					</li>
					<li>
					<label for="mail">E-mail：</label>
					<input id="mail" name="ask_price[]" type="text" class="fildform" />
					</li>					
					
				</ul>				
			</div>
			<div class="ask_price">
				<ul class="myform">	
					<li>
					<label for="com">任職公司：</label>
					<input id="com" name="ask_price[]" type="text" class="fildform" />
					</li>
					<li>
					<label for="title">職稱：</label>
					<input id="title" name="ask_price[]" type="text" class="fildform" />
					</li>
					<li>
					<label for="device">設備名稱：</label>
					<input id="device" name="ask_price[]" type="text" class="fildform" />
					</li>				
				</ul>				
			</div>
			<div class="ask_price">
				<ul class="myform">					
					<li>					
					<label for="position"><span class="start">★</span>需求潤滑部位：</label>
					<input id="position" name="ask_price[]" type="text" class="fildform" />
					</li>
					<li>
					<label for="usepro"><span class="start">★</span>目前採用產品：</label>
					<input id="usepro" name="ask_price[]" type="text" class="fildform" />
					</li>
					<li>
					<label for="quantity"><span class="start">★</span>需求數量(公升)：</label>
					<input id="quantity" name="ask_price[]" type="text" class="fildform" />
					</li>					
				</ul>				
			</div>
			<div class="ask_price">
				<div>		
					<label for="addr">住址：</label>
					<input id="addr" name="ask_price[]" type="text" class="fildform" style="width:767px;margin:2px"/>			
				</div>			
				<div id="ask_note">				
					<label for="question">其它問題或說明：</label>
					<textarea id="question" name="ask_price[]" class="fildform" rows="5" style="width:767px;margin:2px"/></textarea>			
				</div>
				<div id="captcha" style="margin-left:137px">
					<label for="captcha1" style="width:5em"><span class="start">★</span>驗證碼：</label>
					<input style="width:80px" type="text" id="captcha1" name="captcha" />
					<img src="<?php echo WebUrl;?>/vcode" alt="驗證碼" title="點一下更換驗證碼" width="80" height="20" class="captcha1" />
					<span class="cap">(驗證碼不清楚,請點圖形變更)</span>
				</div>					
				<input name="type" type="hidden" value="ask_price"/>				
				<div id="job_send"><input type="submit" name="send" class="btn_save" value="送出"> <input type="reset" class="btn_save" value="重填"> </div>
				<div class="clear"></div>
			</div>
			</form>
	</div>	
	<div id="down_block">
		<h2>連絡我們<span class="must">(★)欄位必填</h2>
			<form id="cont_form" action="<?php echo WebUrl?>/email/" method="POST" >
			<input name="subject" type="hidden" value="連絡我們" />
			<div class="contact">
				<ul class="myform">
					<li>
					<label for="name"><span class="start">★</span>姓名：</label>
					<input id="name" name="contact[]" type="text" class="fildform" />
					</li>
					<li>
					<label for="area"><span class="start">★</span>住區：</label>
					<select id="area" name="contact[]" class="fildform" style="width:150px;margin:2px">
						<option value="">請選擇縣市</option>
					</select>
					</li>
					<li>
					<label for="tel"><span class="start">★</span>聯絡電話：</label>
					<input id="tel" name="contact[]" type="text" class="fildform" />
					</li>
					
				</ul>				
			</div>
			<div class="contact">
				<ul class="myform">
					<li>
					<label for="mail">E-mail：</label>
					<input id="mail" name="contact[]" type="text" class="fildform" />
					</li>
					<li>
					<label for="com">任職公司：</label>
					<input id="com" name="contact[]" type="text" class="fildform" />
					</li>
					<li>
					<label for="title">職稱：</label>
					<input id="title" name="contact[]" type="text" class="fildform" />
					</li>
					
				</ul>				
			</div>
			<div id="contact_note">				
				<label for="question" style="width:200px"><span class="start">★</span>問題或建議：</label><br>
				<textarea id="question" name="contact[]" class="fildform" cols="32" rows="5"/></textarea>			
			</div>
			<div id="captcha" style="margin-left:137px">
				<label for="captcha2" style="width:5em"><span class="start">★</span>驗證碼：</label>
				<input type="text" id="captcha2" name="captcha" />
				<img src="<?php echo WebUrl;?>/vcode" alt="驗證碼" title="點一下更換驗證碼" width="80" height="20" class="captcha2" />	
				<span class="cap">(驗證碼不清楚,請點圖形變更)</span>
			</div>				
			<input name="type" type="hidden" value="contact"/>
			<div id="job_send"><input type="submit" name="send" class="btn_save" value="送出"> <input type="reset" class="btn_save" value="重填"> </div>	
			<div class="clear"></div>
	</div>
<script>
County = new Array( "基隆市", "台北市", "新北市", "宜蘭縣", "新竹市", 
    "新竹縣", "桃園縣", "苗栗縣", "台中市", "彰化縣",
    "南投縣", "嘉義市", "嘉義縣", "雲林縣", "台南市",
    "高雄市", "澎湖縣", "屏東縣", "台東縣", "花蓮縣",
    "金門縣", "連江縣");
$(function(){
	for(i = 0; i < County.length; i++){	
		var op = '<option>'+County[i]+'</option>';
		$("#area").append(op);
	};
	$("#ask_form").submit(function(){
		var chkForm = '';
		if($("#ask_form #name").val()==""){
			chkForm = "姓名不可為空\n";			
		}
		if($("#ask_form #tel").val()==""){
			chkForm += "電話不可為空\n";			
		}
		if($("#ask_form #position").val()==""){
			chkForm += "需求潤滑部位不可為空\n";			
		}
		if($("#ask_form #usepro").val()==""){
			chkForm += "目前採用產品不可為空\n";			
		}
		if($("#ask_form #quantity").val()==""){
			chkForm += "需求數量(公升)不可為空\n";			
		}
		if(chkForm != ''){
			alert(chkForm);
			return false;
		}	
	})
	$("#cont_form").submit(function(){
		var chkForm = '';
		if($("#cont_form #name").val()==""){
			chkForm = "姓名不可為空\n";			
		}
		if($("#cont_form #area").val()==""){
			chkForm += "地區不可為空\n";			
		}
		if($("#cont_form #tel").val()==""){
			chkForm += "電話不可為空\n";			
		}
		if($("#cont_form #question").val()==""){
			chkForm += "問題或建議不可為空\n";			
		}		
		if(chkForm != ''){
			alert(chkForm);
			return false;
		}	
	})
	$('.captcha1').click(re_captcha1);
	$('.captcha2').click(re_captcha2);	
});
function re_captcha1(){	
		$(".captcha1").attr("src", "<?php echo WebUrl;?>/vcode/getCode/"+ Math.round(Math.random()*10));	
}
function re_captcha2(){	
		$(".captcha2").attr("src", "<?php echo WebUrl;?>/vcode/getCode/"+ Math.round(Math.random()*10));	
}
</script>	
