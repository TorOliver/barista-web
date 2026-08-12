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
    var cont=document.form.short_cont.value;
    var price=document.form.price.value;
    var item=document.form.item.selectedIndex;
    
    if (item==0)
    {
    window.alert("Por favor, escolha uma categoria para o item.");
        return false;
    }

	if (title=="") {
		window.alert("Por favor, digite o nome do item.");
		document.form.title.focus();
		return false;
	}
    if (cont=="") {
		window.alert("Por favor, descreva o item em algumas palavras.");
		document.form.short_cont.focus();
		return false;
	}
    if (price=="") {
		window.alert("Por favor, digite um valor para o item.");
		document.form.price.focus();
		return false;
	}

	return true;
	document.form.submit()
}
</script>

<?php
function comboMaker($table)
{
   $sql = mysql_query("SELECT * FROM ".$table."");
   $combo = "<option value=\"0\">Escolha uma categoria</option>";
   while($row=mysql_fetch_array($sql))
   {
     $id = $row['id'];
     $title  = $row['title'];
     $combo = $combo . utf8_encode("<option value=\"$id\">$title</option>");
   }
   echo $combo;
}
?>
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
						<span>Novo Item</span>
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
							<label>Categoria:</label><br/>
                            <select name="item">
                            <?php comboMaker("h_services"); ?>
            	    		</select>
						</p>
                        
                        <p>
							<label>T&iacute;tulo:</label><br/>
							<input type="text" id="title" style="width:300px" name="title" maxlength="21" />
						</p>
                        
                        <p>
							<label>Descri&ccedil;&atilde;o:</label><br/>
							<input type="text" id="short_cont" style="width:300px" name="short_cont" maxlength="103" />
						</p>
                        
                        <p>
							<label>Valor:</label><br/>
							<input type="text" id="price" style="width:300px" name="price" />
						</p>
                        
                        <br/>
                        
                        <label>Imagem:</label>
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
								$dir="../images/items/";
			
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
                                $item=$_POST["item"];
								$title=utf8_decode($_POST["title"]);
								$content=utf8_decode($_POST["short_cont"]);
                                $price=$_POST["price"];
									
								mysql_query("INSERT INTO h_services_content (title, content, price, image, id_service) VALUES ('$title', '$content', '$price', '$img', '$item')");
                                
                                $sql = mysql_query("SELECT LAST_INSERT_ID() as id");
								extract(@mysql_fetch_assoc($sql));
                                
                                // -- INICIO LOG -- //
                                $log_rows = $_SESSION["log_limit"];
                                $now  = date("d-m-Y H:i:s");
                                $usr = $_SESSION['name'];
                                $msg = "Item inserido na &aacute;rea de Servi&ccedil;os.";
                                mysql_query("INSERT INTO h_log (id, content, date, user) VALUES ('', '$msg', '$now', '$usr')");
                                $last = mysql_insert_id();
                                $lmt = $last-$log_rows;
                                mysql_query("DELETE FROM h_log WHERE id='$lmt'");
                                // -- FIM LOG -- //
                                    
                                    echo "Item inserido com sucesso. Redirecionando...";
                                    echo "<script>location.href=\"items_add.php\";</script>";
									//echo "<script>location.href=\"serv_edit.php?id_serv=$id\";</script>";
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