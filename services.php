<!DOCTYPE HTML>
<html>
<?php
include "head.php";

function remove_div($txt){
    $txt=str_replace("<div>","",$txt);
    $txt=str_replace("</div>","<br />",$txt);
    $txt=str_replace("<p>","",$txt);
    $txt=str_replace("</p>","<br />",$txt);
return $txt;
}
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
                <?php
                $id=$_GET["id"];
                    $sql=mysql_query("SELECT title, content FROM h_services WHERE id='$id'") or die(mysql_error());
                    while($row=mysql_fetch_array($sql)){
						$title=$row['title'];
						$cont=$row['content'];
                    }
                ?>
				<h1><?php echo utf8_encode($title); ?></h1>
				<p><?php echo remove_div(utf8_encode($cont)); ?></p>
			</article>
			
			<section id="products">
                <?php
                $qry=mysql_query('SELECT con.title as title, con.content as content, con.price as price, con.image as image, cat.title as category FROM h_services_content con, h_services cat WHERE cat.id='.$_GET["id"].' AND con.id_service = cat.id ORDER BY price ASC') or die(mysql_error());
                    while($row=mysql_fetch_array($qry)){
                        $title=$row['title'];
                        $cont=$row['content'];
                        $price=$row['price'];
                        $image=$row['image'];
                        $cat=$row['category'];
                ?>
				<div>
					 <a href="images/items/<?php echo $image ?>" rel="lightbox"><img src="thumb_makers/thumb_services.php?file=<?php echo $image."&w=180&h=120" ?>" width="180" height="120" alt="" /></a>
					<h3><span><?php echo utf8_encode($title) ?></span><br />$<?php echo $price ?></h3>
					<p><?php echo utf8_encode($cont) ?></p>
				</div>
                <?php
                }
                ?>
			</section>
			
			<div class="clear"></div>
		
		</section>
        
    <?php
        include "footer.php";
    ?>
		
	</div>
	
</body>
</html>
