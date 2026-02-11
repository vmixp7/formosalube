<link rel="stylesheet" type="text/css" href="<?php echo WebUrls?>/css/my.css" media="screen" />
<link rel="stylesheet" href="<?php echo WebUrls?>/css/default.css" type="text/css" media="screen" />
<link rel="stylesheet" href="<?php echo WebUrls?>/css/nivo-slider.css" type="text/css" media="screen" />
<script type="text/javascript" src="<?php echo WebUrls?>/js/jquery-1.9.0.min.js"></script>
<script type="text/javascript" src="<?php echo WebUrls?>/js/jquery.nivo.slider.pack.js"></script>
<div id="box_content">
<?php foreach($knows as $know){ 
  echo "<h2>".$know->title."</h2>";
  echo $know->content;
}
?>  
</div>  
	
