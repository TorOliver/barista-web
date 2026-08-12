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

<script language="javascript" type="text/javascript">
<!--
function validate(){
	var title=document.form.title.value;

	if (title=="") {
		window.alert("Por favor, informe um nome para o serviço.");
		document.form.title.focus();
		return false;
	}

	return true;
	document.form.submit()
}
//-->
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
                    <?php
                   	$id_serv=$_GET["id_serv"];
					$sql=mysql_query("SELECT title, short_cont, image FROM h_home_content WHERE id='$id_serv'");
					while($row=mysql_fetch_array($sql)){
						$title=$row['title'];
						$short_cont=$row['short_cont'];
						$image=$row['image'];
					}
					?>
                    
						<span>Editar Servi&ccedil;o - <?php echo utf8_encode($title); ?>
                        </span>
					</div>
					<br class="clear"/>
					<div class="content">
                    <?php
                    	if(!isset($_REQUEST["action"])){
                            $action = "null";
                        }else{
                            $action = $_REQUEST["action"];
                        }
						if($action == "null"){
					?>
                    	<form name="form" method="post" action="?action=edit&id_serv=<?php echo $id_serv; ?>" enctype="multipart/form-data" onSubmit="return validate()">
                        
                        <p>
							<label>T&iacute;tulo:</label><br/>
							<input type="text" id="title" style="width:300px" name="title" value="<?php echo utf8_encode($title); ?>" />
						</p>
                        
                        <br />
                        
                        <p>
							<label>Breve Descri&ccedil;&atilde;o:</label><br/>
							<input type="text" id="short_cont" style="width:300px" name="short_cont" maxlength="233" value="<?php echo utf8_encode($short_cont); ?>" />
						</p>
                        
                        <br />
                       
                        <p>
                        	<?php if($image){ ?>
							<label>Imagem Atual:</label><br />
                            <ul class="media_photos">
                            <li>
                            <a rel="slide" href="../images/main_serv/<?php echo $image; ?>"><img src="thumb_makers/thumb_services.php?file=<?php echo $image; ?>" /></a>
                            </li>
                            </ul>
                            <br />
                        	<label>Mudar Imagem:</label><br/>
                            <?php }else{ ?>
                            <label>Imagem Atual:</label><br/>
                            <ul class="media_photos">
                            <li>
                            <a rel="slide" href="../images/main_serv/noimg.jpg"><img src="../images/main_serv/noimg.jpg" /></a>
                            </li>
                            </ul>
                            <?php } ?>
							<input type="file" id="image" style="width:300px" name="image" />
						</p>

						<br/>
						<p>
							<input type="submit" id="btn_modal" value="Editar"  />
						</p>
                        <br /><br />
                        </form>
                        <br class="clear"/>
                    <?php
						}
						else{
							$tempFile = strtolower($_FILES['image']['name']);
							$error=NULL;
							
								if($tempFile && preg_match("/.jpg/",$tempFile)){
									$tempFile = $_FILES['image']['tmp_name'];
									$dir="../images/main_serv/";
									
									$img=$_FILES['image']['name'];
																	
									$targetFile = $dir.$img;
									
									$img=md5(time()).".jpg";
									
									$targetFileThumb = $dir."0".$img;
									
									move_uploaded_file($tempFile,$targetFile);
									
									if(is_file($dir.$image)){
										unlink($dir.$image);
									}
									
									$thumb = PhpThumbFactory::create($targetFile);
									$thumb->resize(600, 1000);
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
									$img=$image;
								}
							
                            if(!$error || $error == NULL){
					
							$title=utf8_decode($_POST["title"]);
							$short_cont=utf8_decode($_POST["short_cont"]);
							
							mysql_query("UPDATE h_home_content SET title='$title', short_cont='$short_cont', image='$img' WHERE id='$id_serv'");
                            
                            // -- INICIO LOG -- //
                            $log_rows = $_SESSION["log_limit"];
                            $now  = date("d-m-Y H:i:s");
                            $usr = $_SESSION['name'];
                            $msg = "Servi&ccedil;o atualizado na &aacute;rea Inicial.";
                            mysql_query("INSERT INTO h_log (id, content, date, user) VALUES ('', '$msg', '$now', '$usr')");
                            $last = mysql_insert_id();
                            $lmt = $last-$log_rows;
                            mysql_query("DELETE FROM h_log WHERE id='$lmt'");
                            // -- FIM LOG -- //
                            
                            echo "Atualizando Informa&ccedil;&otilde;es...";
							echo "<script>location.href='serv_edit.php?id_serv=$id_serv';</script>";
							
                            }
                        }
					?>   		
                        <br class="clear" />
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