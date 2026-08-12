<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN"
"http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">

<html>
<head>
<?php
	include 'head.php';
?>

<link href="lightbox/css/lightbox.css" rel="stylesheet" />
<script src="lightbox/js/lightbox.js"></script>

</head>

<body>

	<div id="wrapper">
	
    <?php
        include "header.php";
    ?>
    
    <?php
        include "navigation.php";
    ?>
		
		<section id="content" class="inner">
			
            <?php
                include "right_column.php";
            ?>				
			
			<article>
				<h1>O que oferecemos</h1>
			</article>
			
                <div id="gallery">
                    <ul>
                    <?php
							$handle = opendir("images/gallery");
							
							$images = array();
							while(false !== ($file = readdir($handle))) {
								if ( $file != "." && $file != ".."){
									$images[] = $file;
								}
							}
							natsort($images);
                            
							foreach($images as $file){
							$imgdir = "images/gallery/".$file;
                            
					?>
                    	<li>
	                   	   <a href="<?php echo $imgdir; ?>" rel="lightbox[gallery]"><img src="thumb_makers/thumb_gallery.php?file=<?php echo $file."&w=180&h=120" ?>" width="180" height="120" alt=""/></a>
                        </li>
                                
                    <?php
							}
					?>
                    </ul>
			</div>
            
			<div class="clear"></div>
		
		</section>
		
    <?php
        include "footer.php";
    ?>
		
	</div>
	
</body>
</html>