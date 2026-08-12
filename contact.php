<!DOCTYPE HTML>
<html>
<head>
<?php
include "head.php";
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
                include "cont_form.php";
            ?>
			
			<article> <!-- INICIA CONTEUDO -> CORPO DA PÁGINA -->
				<h1>Localiza&ccedil;&atilde;o</h1>
				<div id="map_canvas" style="width:580px; height:580px;">
                <iframe width="580" height="580" frameborder="0" scrolling="no" marginheight="0" marginwidth="0" src="http://maps.google.com.br/maps?f=q&amp;source=s_q&amp;hl=pt-BR&amp;geocode=&amp;q=Sorocaba,+Jocelino+Guariglia+16&amp;aq=&amp;sll=-23.509829,-47.503467&amp;sspn=0.011117,0.021136&amp;ie=UTF8&amp;hq=&amp;hnear=R.+Jocelino+Guariglia,+16+-+Jardim+S%C3%A3o+Marcos,+Sorocaba+-+S%C3%A3o+Paulo,+18056-640&amp;ll=-23.509829,-47.503467&amp;spn=0.00276,0.005284&amp;t=m&amp;z=14&amp;output=embed"></iframe><br /><small><a href="http://maps.google.com.br/maps?f=q&amp;source=embed&amp;hl=pt-BR&amp;geocode=&amp;q=Sorocaba,+Jocelino+Guariglia+16&amp;aq=&amp;sll=-23.509829,-47.503467&amp;sspn=0.011117,0.021136&amp;ie=UTF8&amp;hq=&amp;hnear=R.+Jocelino+Guariglia,+16+-+Jardim+S%C3%A3o+Marcos,+Sorocaba+-+S%C3%A3o+Paulo,+18056-640&amp;ll=-23.509829,-47.503467&amp;spn=0.00276,0.005284&amp;t=m&amp;z=14" style="color:#0000FF;text-align:left">Exibir mapa ampliado</a></small>
                </div>
			</article> <!-- FIM CONTEUDO -> CORPO DA PÁGINA -->
			
			<div class="clear"></div>
		
		</section> 
		
        
    <?php
        include "footer.php";
    ?>
		
	</div>
	
</body>
</html>
