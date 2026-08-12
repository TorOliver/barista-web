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
	include("head.php");
    include "uploadify/ThumbLib.inc.php";
?>

<!-- VERIFICA SE O NOME DA IMAGEM A SER DELETADA FOI RECEBIDO PELO REQUEST -->
<?php 
	if(!isset($_REQUEST["image"])){
	   $img = "null";
	}else{
	   $img = $_REQUEST["image"];
	}
	if($img != "null"){
		if(is_file("../images/about_images/right/$img")){
			unlink("../images/about_images/right/$img");
            mysql_query("DELETE FROM h_about_images WHERE image='$img'");
            
        // -- INICIO LOG -- //
        $log_rows = $_SESSION["log_limit"];
        $now  = date("d-m-Y H:i:s");
        $usr = $_SESSION['name'];
        $msg = "Imagem deletada da &aacute;rea Sobre.";
        mysql_query("INSERT INTO h_log (id, content, date, user) VALUES ('', '$msg', '$now', '$usr')");
        $last = mysql_insert_id();
        $lmt = $last-$log_rows;
        mysql_query("DELETE FROM h_log WHERE id='$lmt'");
        // -- FIM LOG -- //
        
        echo "<script>location.href='img_about.php';</script>";
		}
	}
?>

<script type="text/javascript">
    function del(img){
        if(confirm('Deseja realmente apagar esta imagem?'+img)){
        document.location = "img_about.php?image="+img;
        }
    }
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
						<span>Sobre - Imagens / Coluna da Direita</span>
					</div>
					<br class="clear"/>
					<div class="content">
                    	<?php
                        if(!isset($_REQUEST["action"])){
                            $action = "null";
                        }else{
                            $action = $_REQUEST["action"];
                        }
                        
                        // VERIFICA O NUMERO DE IMAGENS NA PASTA
                            $handle = opendir("../images/about_images/right/");
                            $images = array();

                            while(false !== ($file = readdir($handle))) {
                                if ( $file != "." && $file != ".."){
                                $images[] = $file;
                                }
                            }
                            natsort($images);
                            foreach($images as $file){
                                @$nrows++;
                            }
                        
						if($action == "null"){
						?>
                    	<form name="form" method="post" action="?action=add" enctype="multipart/form-data">
                                               
                        <p>
                            <label>Fa&ccedil;a aqui o envio das imagens:</label><br/>
							<input type="file" name="image" />
						</p>

						<br/>
						<p>
							<input type="submit" id="btn_modal" value="Enviar"  />
						</p>
                        </form>
                        
                        <ul class="media_photos">
                        <?php
							$handle = opendir("../images/about_images/right");
							
							$images = array();
							while(false !== ($file = readdir($handle))) {
								if ( $file != "." && $file != ".."){
									$images[] = $file;
								}
							}
							natsort($images);
                            
							foreach($images as $file){
							$imgdir = "../images/about_images/right/".$file;
                            
					   ?>
                            <div class="uploadfyimgs">
                                <li><a rel="slide" href="<?php echo $imgdir; ?>"><img src="thumb_makers/thumb_about.php?file=<?php echo $file; ?>" border="0" align="middle" width="100" height="100" /></a></li>
                                <a href="javascript:del('<?php echo $file; ?>');"><img class="uploadfyimgsbtn" src="images/icon_delete.png" alt="Excluir" width="16" height="100" class="help" title="Clique aqui para deletar esta imagem."/></a>
                            </div>
					   <?php
                       }
                       ?></ul>
                        <br class="clear"/>
					</div>
                    <?php
							}
                            
                            else {
                            
                            // VERIFICA SE HÁ 4 IMAGENS NA PASTA, SE SIM ...
                             if(@$nrows >= 2){
                                echo "<script>window.alert(\"Erro! O limite de imagens é 2.\");</script>";
                                echo "<script>location.href=\"img_about.php\";</script>";
                            }
                            else if(@$nrows < 2){
                            
							$tempFile = strtolower($_FILES['image']['name']);
							$error=NULL;
							if($tempFile && preg_match("/.jpg/",$tempFile)){
								$tempFile = $_FILES['image']['tmp_name'];
								$dir="../images/about_images/right/";
			
								$img=md5(time()).".jpg";
			
								$targetFile = $dir.$img;
								$targetFileThumb = $dir."0".$img;
			
								move_uploaded_file($tempFile,$targetFile);
                                
								$thumb = PhpThumbFactory::create($targetFile);
								$thumb->resize(700, 2000);
								//$thumb->cropFromCenter(600, 350);
								$thumb->save($targetFileThumb);
			
								unlink($targetFile);
			
								$img="0".$img;
			
							}
							else if($tempFile && !preg_match("/.jpg/",$tempFile)){
								$error=1;
								echo "<script>alert('Formato da imagem inválido, use somente jpg.');</script>";
								echo "<script>history.go(-1);</script>";
							}
							else if(!$tempFile){
								$img=NULL;
							}
							if(!$error || $error == NULL){
									
								mysql_query("INSERT INTO h_about_images (image) VALUES ('$img')");
                                
                                $sql = mysql_query("SELECT LAST_INSERT_ID() as id");
								extract(@mysql_fetch_assoc($sql));
                                
                                // -- INICIO LOG -- //
                                $log_rows = $_SESSION["log_limit"];
                                $now  = date("d-m-Y H:i:s");
                                $usr = $_SESSION['name'];
                                $msg = "Imagens inseridas na &aacute;rea Sobre.";
                                mysql_query("INSERT INTO h_log (id, content, date, user) VALUES ('', '$msg', '$now', '$usr')");
                                $last = mysql_insert_id();
                                $lmt = $last-$log_rows;
                                mysql_query("DELETE FROM h_log WHERE id='$lmt'");
                                // -- FIM LOG -- //
                                    echo "... Imagem inserida com sucesso ...";
									echo "<script>location.href=\"img_about.php\";</script>";
                            }
							}
						}
							
						?>
				
				<!-- End left column window -->
            
		</div>
		
		<br class="clear"/>
		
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