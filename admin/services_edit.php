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
					$sql=mysql_query("SELECT title, content FROM h_services WHERE id='$id_serv'");
					while($row=mysql_fetch_array($sql)){
						$title=$row['title'];
						$content=$row['content'];
					}
					?>
                    
						<span>Editar Conte&uacute;do - <?php echo utf8_encode($title); ?>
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
							<label>Conte&uacute;do:</label><br/>
						    <textarea cols="80" id="id_content" name="content" rows="10"><?php echo utf8_encode($content); ?></textarea>
                            <script>
                            CKEDITOR.replace( 'id_content',
                            {
                                toolbar : 'MyToolbar'
                            });
                            </script>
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
					
							$title=utf8_decode($_POST["title"]);
							$content=utf8_decode($_POST["content"]);
							
							mysql_query("UPDATE h_services SET title='$title', content='$content' WHERE id='$id_serv'");
                            
                            // -- INICIO LOG -- //
                            $log_rows = $_SESSION["log_limit"];
                            $now  = date("d-m-Y H:i:s");
                            $usr = $_SESSION['name'];
                            $msg = "Registro atualizado na &aacute;rea de Servi&ccedil;os.";
                            mysql_query("INSERT INTO h_log (id, content, date, user) VALUES ('', '$msg', '$now', '$usr')");
                            $last = mysql_insert_id();
                            $lmt = $last-$log_rows;
                            mysql_query("DELETE FROM h_log WHERE id='$lmt'");
                            // -- FIM LOG -- //
                            
                            echo "Atualizando Informa&ccedil;&otilde;es...";
							echo "<script>location.href='services_edit.php?id_serv=$id_serv';</script>";
							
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