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
?>

<script language="javascript" type="text/javascript">
<!--
function validate(){
	var title=document.form.title.value;

	if (title=="") {
		window.alert("Por favor, informe um nome para a promocao.");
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
            <div class="column_left">
					<div class="header">
                    <?php
                    $id_promo=$_REQUEST["id_promo"];
					$sql=mysql_query("SELECT * FROM h_promo WHERE id='$id_promo'");
					while($row=mysql_fetch_array($sql)){
						$title=$row['title'];
						$content=$row['content'];
						$date=$row['date'];
                        $status=$row['show'];
                    }
					?>
						<span style="cursor: s-resize;">Editar - <?php echo utf8_encode($title); ?></span>
					</div>
					<br class="clear" />
					<div class="content">
                    <?php
                    	if(!isset($_REQUEST["action"])){
                            $action = "null";
                        }else{
                            $action = $_REQUEST["action"];
                        }
						if($action == "null"){
					?>
                        <form name="form" method="post" action="?action=edit&id_promo=<?php echo $id_promo; ?>" enctype="multipart/form-data" onSubmit="return validate()">
                        
							<label>T&iacute;tulo:</label><br />
							<input id="title" name="title" maxlength="34" style="width: 300px;" type="text" value="<?php echo utf8_encode($title); ?>" />

						<br />
	
							<label>Data:</label><br />
                            <input type="text" id="selector" name="date" style="width:300px" value="<?php echo $date; ?>"/>

						<br />

							<label>Breve Nota:</label><br />
                            <input type="text" name="content" maxlength="120" style="width:300px;" value="<?php echo utf8_encode($content); ?>"  />

                        <br />
    
							<label>Promo&ccedil;&atilde;o Ativa:</label><br />
                            <input type="radio" name="show" value="1"<?php if($status==1){ echo " checked=\"checked\""; } ?> /> Sim
                            <input type="radio" name="show" value="0"<?php if($status==0){ echo " checked=\"checked\""; } ?> /> Não

                        
                        
						<!--<p> NEED A JAVASCRIPT FUNCTION TO LIMIT THE MAXLENGHT 
							<label>Conte&uacute;do:</label><br />
							<textarea name="content" style="width: 350px; height: 95px;" rows="5" cols="35"><?php echo $content; ?></textarea>
						</p>-->
						<br /><br />

							<input type="submit" id="btn_modal" value="Editar"  />

                        </form>
					
                        <br class="clear"/>
                    <?php
						}
						else{
							$title=utf8_decode($_POST["title"]);
                            $content=utf8_decode($_POST["content"]);
							$date=$_POST["date"];
                            $show=$_POST['show'];

							mysql_query("UPDATE `a2492840_db`.`h_promo` SET `title` = '$title', `content` = '$content', `date` = '$date', `show` = '$show' WHERE `h_promo`.`id` ='$id_promo';");
                            
                            // -- INICIO LOG -- //
                                $log_rows = $_SESSION["log_limit"];
                                $now  = date("d-m-Y H:i:s");
                                $usr = $_SESSION['name'];
                                $msg = "Registro editado na &aacute;rea de Promo&ccedil;&otilde;es.";
                                mysql_query("INSERT INTO h_log (id, content, date, user) VALUES ('', '$msg', '$now', '$usr')");
                                $last = mysql_insert_id();
                                $lmt = $last-$log_rows;
                                mysql_query("DELETE FROM h_log WHERE id='$lmt'");
                            // -- FIM LOG -- //
                            
                            echo "Atualizando Informa&ccedil;&otilde;es...";
							echo "<script>location.href='promo.php';</script>";
							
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