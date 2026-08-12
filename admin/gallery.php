<?php
//Iniciando a sessão
session_start();
include("config.php");
if($_SESSION['online'] == 1){
	$sql = mysql_query("SELECT * FROM h_users WHERE id = ".$_SESSION['usr_id']);
	if(mysql_num_rows($sql)){
		$user = mysql_fetch_array($sql);
        $_SESSION['name'] = $user['name'];
    }
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01//EN" "http://www.w3.org/TR/html4/strict.dtd"> 
<html> 
<head>
<?php
include 'head.php';
?>

<!-- VERIFICA SE O NOME DA IMAGEM A SER DELETADA FOI RECEBIDO PELO REQUEST -->
<?php 
	if(!isset($_REQUEST["image"])){
	   $img = "null";
	}else{
	   $img = $_REQUEST["image"];
	}
	if($img != "null"){
		if(is_file("../images/gallery/$img")){
			unlink("../images/gallery/$img");
            
        // -- INICIO LOG -- //
        $log_rows = $_SESSION["log_limit"];
        $now  = date("d-m-Y H:i:s");
        $usr = $_SESSION['name'];
        $msg = "Imagem deletada da Galeria.";
        mysql_query("INSERT INTO h_log (id, content, date, user) VALUES ('', '$msg', '$now', '$usr')");
        $last = mysql_insert_id();
        $lmt = $last-$log_rows;
        mysql_query("DELETE FROM h_log WHERE id='$lmt'");
        // -- FIM LOG -- //
        
        echo "<script>location.href='gallery.php';</script>";
		}
	}
?>

<script type="text/javascript">
    function del(img){
        if(confirm('Deseja realmente apagar a imagem "'+img+'" ?')){
        document.location = "gallery.php?image="+img;
        }
    }
</script>

<link href="uploadify/uploadify.css" type="text/css" rel="stylesheet" />
<script type="text/javascript" src="uploadify/swfobject.js"></script>
<script type="text/javascript" src="uploadify/jquery.uploadify.v2.1.4.js"></script>

<script type="text/javascript">
	$(document).ready(function() {
	  $('#file_upload').uploadify({
		'uploader'  : 'uploadify/uploadify.swf',
		'script'    : 'uploadify/uploadify_gallery.php',
		'cancelImg' : 'uploadify/cancel.png',
		'fileExt'     : '*.jpg',
		'auto'      : true,
		'buttonText'  : 'Enviar Imagens',
		'multi'       : true,
		'onAllComplete'  : function(event, data) {
			alert('Imagens enviadas, redirecionando...');
			location.href="gallery.php";
		}
		
	  });

	});
</script>
</head>
<body>
<div class="content_wrapper">

	<?php
    include 'header.php';
    ?>
	
	<?php
    include 'left_menu.php';
    ?>
	
	<!-- Begin content -->
	<div id="content">
		<div class="inner">
        
            <br class="clear"/>

            <!-- Begin left column window -->
			<div class="onecolumn">

					<div class="header">
						<span>Galeria</span>
					</div>
					<br class="clear"/>
					<div class="content">
                    <?php
                    	$action=isset($_GET["action"]);
						if(!$action){
					?>
                    <label>Fa&ccedil;a aqui o envio das imagens:</label><br/>
					<input type="file" id="file_upload" name="file_upload" style="width:300px" />
                    <br class="clear"/>	
                    
                    <ul class="media_photos">
                    <?php
							$handle = opendir("../images/gallery");
							
							$images = array();
							while(false !== ($file = readdir($handle))) {
								if ( $file != "." && $file != ".."){
									$images[] = $file;
								}
							}
							natsort($images);
                            
							foreach($images as $file){
							$imgdir = "../images/gallery/".$file;
                            
					?>
                            <div class="uploadfyimgs">
                                <li><a rel="slide" href="<?php echo $imgdir; ?>"><img src="thumb_makers/thumb_gallery.php?file=<?php echo $file; ?>" border="0" align="middle" width="100" height="100" /></a></li>
                                <a href="javascript:del('<?php echo $file; ?>');"><img class="uploadfyimgsbtn" src="images/icon_delete.png" alt="Excluir" width="16" height="100" class="help" title="Clique aqui para deletar esta imagem."/></a>
                            </div>
                    <?php
								}

						}
					?></ul>
                        <br class="clear"/>
					</div>
            </div>
            <!-- End left column window -->
            
			
		</div>
		
		<br class="clear"/><br class="clear"/>
		
		
		<!-- Begin footer -->
		<?php include("footer.php"); ?>
		<!-- End footer -->
        
	</div>
	<!-- End content -->
</div>
</div>
</body>
</html>
<?php
}else{
	header("Location: login.php");
}
?>