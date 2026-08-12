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
    var cont=document.form.short_cont.value;
    var price=document.form.price.value;
    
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
function comboMaker($table,$id_itm)
{
   $sql = mysql_query("SELECT * FROM ".$table."");
   while($row=mysql_fetch_array($sql))
   {
    $select="";
	if($row['id']==$id_itm){
	$select="selected=\"selected\"";
	}
	$id = $row['id'];
    $title  = $row['title'];
    $combo = $combo . utf8_encode("<option value=\"$id\" $select>$title</option>");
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
                    <?php
                   	$id_item=$_GET["id_item"];
					$sql=mysql_query("SELECT title, content, price, image, id_service FROM h_services_content WHERE id='$id_item'");
					while($row=mysql_fetch_array($sql)){
						$title=$row['title'];
						$content=$row['content'];
                        $price=$row['price'];
						$image=$row['image'];
                        $id_itm=$row['id_service'];
					}
					?>
                    
						<span>Editar Item - <?php echo utf8_encode($title); ?>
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
                    	<form name="form" method="post" action="?action=edit&id_item=<?php echo $id_item; ?>" enctype="multipart/form-data" onSubmit="return validate()">
                        
                        <p>
							<label>Categoria:</label><br/>
                            <select name="item">
                            <?php comboMaker("h_services",$id_itm); ?>
            	    		</select>
						</p>
                        
                        <p>
							<label>T&iacute;tulo:</label><br/>
							<input type="text" id="title" style="width:300px" name="title" maxlength="21" value="<?php echo utf8_encode($title); ?>" />
						</p>
                        
                        <p>
							<label>Descri&ccedil;&atilde;o:</label><br/>
							<input type="text" id="short_cont" style="width:300px" name="short_cont" maxlength="103" value="<?php echo utf8_encode($content); ?>" />
						</p>
                        
                        <p>
							<label>Valor:</label><br/>
							<input type="text" id="price" style="width:300px" name="price" value="<?php echo $price ?>" />
						</p>
                        
                        <br/>
                       
                        <p>
                        	<?php if($image){ ?>
							<label>Imagem Atual:</label><br />
                            <ul class="media_photos">
                            <li>
                            <a rel="slide" href="../images/items/<?php echo $image; ?>"><img src="thumb_makers/thumb_items.php?file=<?php echo $image; ?>" /></a>
                            </li>
                            </ul>
                            <br />
                        	<label>Mudar Imagem:</label><br/>
                            <?php }else{ ?>
                            <label>Imagem Atual:</label><br/>
                            <ul class="media_photos">
                            <li>
                            <a rel="slide" href="../images/items/noimg.jpg"><img src="../images/items/noimg.jpg" /></a>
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
									$dir="../images/items/";
									
									$img=$_FILES['image']['name'];
																	
									$targetFile = $dir.$img;
									
									$img=md5(time()).".jpg";
									
									$targetFileThumb = $dir."0".$img;
									
									move_uploaded_file($tempFile,$targetFile);
                                    
                                    $image = WideImage::load($targetFile);
                                    $image->resize(700, 2000);
                                    $image->saveToFile($targetFileThumb);
                                    
									if(is_file($dir.$image)){
										unlink($dir.$image);
									}
									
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
                            $item=$_POST["item"];
							$title=utf8_decode($_POST["title"]);
							$content=utf8_decode($_POST["short_cont"]);
                            $price=$_POST["price"];
							
							mysql_query("UPDATE h_services_content SET title='$title', content='$content', price='$price', image='$img', id_service='$item' WHERE id='$id_item'");
                            
                            // -- INICIO LOG -- //
                            $log_rows = $_SESSION["log_limit"];
                            $now  = date("d-m-Y H:i:s");
                            $usr = $_SESSION['name'];
                            $msg = "Item atualizado na &aacute;rea de Servi&ccedil;os.";
                            mysql_query("INSERT INTO h_log (id, content, date, user) VALUES ('', '$msg', '$now', '$usr')");
                            $last = mysql_insert_id();
                            $lmt = $last-$log_rows;
                            mysql_query("DELETE FROM h_log WHERE id='$lmt'");
                            // -- FIM LOG -- //
                            
                            echo "Atualizando Informa&ccedil;&otilde;es...";
							echo "<script>location.href='items_edit.php?id_item=$id_item';</script>";
							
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