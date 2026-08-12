<!DOCTYPE HTML>
<html>
<?php
include "head.php";
include "config.php";
?>

</head>

        	<aside> <!-- INICIA CONTEUDO -> LADO DIREITO -->
				
                <section id="submenu">
					<h2>Confira nossos pre&ccedil;os!</h2>
				</section>
                
				<section id="specials">
                <?php
                    $sql=mysql_query("SELECT image FROM h_about_images") or die(mysql_error());
                    while($row=mysql_fetch_array($sql)){
						$img=$row['image'];
                        $dir = "images/about_images/right/".$img;
                ?>
					<p><a href="<?php echo $dir; ?>" rel="lightbox"><img src="thumb_makers/thumb_right.php?file=<?php echo $img."&w=200&h=140" ?>" width="280" height="180" alt="" /></a></p>
					<div class="clear"></div>
                <?php
                }
                ?>
				</section>
                
                <section id="cards">
					<h2>Aceitamos Cartões de Crédito</h2>
					<p><img src="images/cards.gif" alt="" /></p>
				</section>
								
			</aside> <!-- FIM CONTEUDO -> LADO DIREITO -->
