<!DOCTYPE HTML>
<html>
<head>
<?php
    include 'head.php';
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
		
        <div id="banner">
			<div id="slider">
        <?php
        $handle = opendir("images/slider");

        $images = array();
        while(false !== ($file = readdir($handle))) {
            if ( $file != "." && $file != ".."){
                $images[] = $file;
            }
        }
        
        natsort($images);
        foreach($images as $file){
        $imgdir = "images/slider/".$file;
        if(is_file($imgdir)){
        ?>
              <img src="images/slider/<?php echo $file; ?>" alt="" width="900" height="430" />
        <?php
        }
        }
        ?>
			</div>
		</div>
		
		<div id="content">
        
                <?php
                    $sql=mysql_query("SELECT title, short_cont, image FROM h_home_content") or die(mysql_error());
                    $x=1;
                    while($row=mysql_fetch_array($sql)){
						$title=$row['title'];
						$short_cont=$row['short_cont'];
						$image=$row['image'];
                ?>
                                
				<div class="col">
					<h2><?php echo utf8_encode($title); ?></h2>
                    <img src="thumb_makers/thumb_main.php?file=<?php echo $image."&w=200&h=140" ?>" width="200" height="140"/>
					<p><?php echo utf8_encode($short_cont); ?></p>
					<p class="more"><a href="services.php?id=<?php echo $x ?>">Mais</a></p>
				</div>
                <?php
                    $x++;
                    }
                ?>
                
				<div class="clear"></div>
		
		</div>
		

		
    <?php
        include "footer.php";
    ?>
		
	</div>
	
</body>
</html>
