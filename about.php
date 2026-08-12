<!DOCTYPE HTML>
<html>
<head>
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
<?php
	include 'config.php';
?>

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
			
			<article> <!-- INICIA CONTEUDO -> CORPO DA PÁGINA -->
                <?php
                    $sql=mysql_query("SELECT * FROM h_about") or die(mysql_error());
                    while($row=mysql_fetch_array($sql)){
						$title=$row['title'];
						$content=$row['content'];
						$image=$row['image'];
                ?>
				<h1><?php echo utf8_encode($title); ?></h1>
				<p><img src="thumb_makers/thumb_about.php?file=<?php echo $image."&w=580&h=305" ?>" alt="" /></p>
				<p><?php echo remove_div($content); ?></p>
                <?php
                }
                ?>
			</article> <!-- FIM CONTEUDO -> CORPO DA PÁGINA -->
			
			<div class="clear"></div>
		
		</section> 
		
        
    <?php
        include "footer.php";
    ?>
		
	</div>
	
</body>
</html>
