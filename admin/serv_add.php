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
		window.alert("Por favor, digite um nome para o serviço.");
		document.form.title.focus();
		return false;
	}

	return true;
	document.form.submit()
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
						<span>Novo Servi&ccedil;o</span>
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
                    	<form name="form" method="post" action="?action=add" enctype="multipart/form-data" onSubmit="return validate()">
                        
                        <p>
							<label>Nome:</label><br/>
							<input type="text" id="title" style="width:300px" name="title" />
						</p>
                        
                        <p>
							<label>Breve Descri&ccedil;&atilde;o:</label><br/>
							<input type="text" id="short_cont" style="width:300px" name="short_cont" maxlength="233" />
						</p>
                      
						<br/>
                        
                        <p>
							<input type="file" name="image" />
						</p>

						<br/>
						<p>
							<input type="submit" id="btn_modal" value="Enviar"  />
						</p>
                        </form>
                        

					</div>
                    <?php
							}
							else{
							
							$tempFile = strtolower($_FILES['image']['name']);
							$error=NULL;
							if($tempFile && preg_match("/.jpg/",$tempFile)){
								$tempFile = $_FILES['image']['tmp_name'];
								$dir="../images/main_serv/";
			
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
								$title=$_POST["title"];
								$short=$_POST["short_cont"];
									
								mysql_query("INSERT INTO h_home_content (title, short_cont, image) VALUES ('$title', '$short', '$img')");
                                
                                $sql = mysql_query("SELECT LAST_INSERT_ID() as id");
								extract(@mysql_fetch_assoc($sql));
                                
                                // -- INICIO LOG -- //
                                $log_rows = $_SESSION["log_limit"];
                                $now  = date("d-m-Y H:i:s");
                                $usr = $_SESSION['name'];
                                $msg = "Registro inserido na &aacute;rea de Servi&ccedil;os.";
                                mysql_query("INSERT INTO h_log (id, content, date, user) VALUES ('', '$msg', '$now', '$usr')");
                                $last = mysql_insert_id();
                                $lmt = $last-$log_rows;
                                mysql_query("DELETE FROM h_log WHERE id='$lmt'");
                                // -- FIM LOG -- //
                                
									echo "<script>location.href=\"serv_edit.php?id_serv=$id\";</script>";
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