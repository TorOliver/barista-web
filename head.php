	<?php
	header( 'Content-Type: text/html; charset=utf-8' );

	?>
	
	<title>Barista - Great People &amp; Atmosphere</title>
	
    <link rel="stylesheet" href="css/colorbox.css" />
	<link rel="stylesheet" href="css/style.css">
	<link rel="stylesheet" href="css/nivo-slider.css">
	
	<!--[if IE]><script src="http://html5shiv.googlecode.com/svn/trunk/html5.js"></script><![endif]-->
	<script src="js/jquery-1.7.2.min.js"></script>
    <script src="colorbox/jquery.colorbox.js"></script>
	<script src="js/jquery.nivo.slider.pack.js"></script>
	<script src="js/jcarousellite_1.0.1.pack.js"></script>
	<script src="js/cufon-yui.js"></script>
	<script src="js/AR_BLANCA_500.font.js"></script>
	<script src="js/settings-home.js"></script>
    
		<script>
			$(document).ready(function(){
				//Examples of how to assign the ColorBox event to elements
				$(".group1").colorbox({rel:'group1'});
				$(".group2").colorbox({rel:'group2', transition:"fade"});
				$(".group3").colorbox({rel:'group3', transition:"none", width:"75%", height:"75%"});
				$(".group4").colorbox({rel:'group4', slideshow:true});
				$(".ajax").colorbox();
				$(".youtube").colorbox({iframe:true, innerWidth:425, innerHeight:344});
				$(".iframe").colorbox({iframe:true, width:"80%", height:"80%"});
				$(".inline").colorbox({inline:true, width:"50%"});
				$(".callbacks").colorbox({
					onOpen:function(){ alert('onOpen: colorbox is about to open'); },
					onLoad:function(){ alert('onLoad: colorbox has started to load the targeted content'); },
					onComplete:function(){ alert('onComplete: colorbox has displayed the loaded content'); },
					onCleanup:function(){ alert('onCleanup: colorbox has begun the close process'); },
					onClosed:function(){ alert('onClosed: colorbox has completely closed'); }
				});
				
				//Example of preserving a JavaScript event for inline calls.
				$("#click").click(function(){ 
					$('#click').css({"background-color":"#f00", "color":"#fff", "cursor":"inherit"}).text("Open this window again and this message will still be here.");
					return false;
				});
			});
		</script>
    
<script type="text/javascript">
$(document).ready(function(){
						   
	//prepend span tag
	$(".photo a").prepend("<span></span>");
								  
});
</script>