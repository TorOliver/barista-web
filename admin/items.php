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
<script type="text/javascript">
function confirmar(id,title){
	if (confirm("Tem certeza que deseja excluir o item '"+title+"'?")){
		location.href="items.php?action=excluir&id="+id;
	}
}
</script>
<script src="js/script.js"></script>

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
            
            <?php
				if(!isset($_REQUEST["action"])){
                    $action = "null";
                }else{
                    $action = $_REQUEST["action"];
                }
				if($action=="excluir"){
					$id=$_REQUEST["id"];
					$folder="../images/items/";
					
					$sql=mysql_query("SELECT image FROM h_services_content WHERE id='$id'");
					while($row=mysql_fetch_array($sql)){
						$image=$row['image'];
					}
					
					if(is_file($folder.$image)){
						unlink($folder.$image);
					}
					
					mysql_query("DELETE FROM h_services_content WHERE id='$id'");
                    
                    // -- INICIO LOG -- //
                    $log_rows = $_SESSION["log_limit"];
                    $now  = date("d-m-Y H:i:s");
                    $usr = $_SESSION['name'];
                    $msg = "Item deletado da &aacute;rea de Servi&ccedil;os.";
                    mysql_query("INSERT INTO h_log (id, content, date, user) VALUES ('', '$msg', '$now', '$usr')");
                    $last = mysql_insert_id();
                    $lmt = $last-$log_rows;
                    mysql_query("DELETE FROM h_log WHERE id='$lmt'");
                    // -- FIM LOG -- //

				}
				
            	$sql=mysql_query("SELECT * FROM h_services_content ORDER BY title ASC");
				$nrows=@mysql_num_rows($sql);
				
				if($nrows==0){
                ?>
					<div class="alert_error">
						<p>
							<img src="images/icon_error.png" alt="delete" class="mid_align" />
							Nenhum item cadastrado.
						</p>
					</div>
                <?php
				}else{
                ?>
			
            <div class="onecolumn">
				<div class="header">
					<span>Editar Itens</span>
				</div>
				<br class="clear" />
				<div class="content">
                    <!-- INPUT DE PESQUISA -->
                    <label>Pesquisar:</label><br/>
                    <input type="text" name="search" style="width:300px" onkeyup="carregaAjax('pagina', 'busca_items.php?valor=' + this.value)" />
                    <!-- UM FORM? -->
					<form id="form_data" name="form_data" action="" method="post">
                            <div id="pagina"> <!-- POR ESTAR DENTRO DA DIV PAGINA, SE HOUVER PESQUISA, SUBSTITUI O CONTEÚDO -->
                            <!-- EXIBE OS DADOS PELA PRIMEIRA VEZ -->
                                <?php
								// Uses the global database connection already established in config.php
								echo "<br />
								<table class=\"data\" width=\"100%\" cellpadding=\"0\" cellspacing=\"0\">
								<thead>
								<tr>
								<th style=\"width:55%\">T&iacute;tulo</th>
								<th style=\"width:20%\">Categoria</th>
								<th style=\"width:25%\">A&ccedil;&atilde;o</th>
								</tr>
								</thead>
								<tbody>";

								$resultado = mysql_query("SELECT con.id as id, con.title as title, cat.title as category FROM h_services_content con, h_services cat WHERE con.id_service = cat.id ORDER BY category ASC") or die (mysql_error());

								while($row = mysql_fetch_array($resultado)){
									$id = $row['id'];
									
									// Convert Latin1 database values to UTF-8 for the browser
									$title = utf8_encode($row['title']);
									$cat   = utf8_encode($row['category']);
									
									echo "<tr>
											<td>$title</td>
											<td>$cat</td>
											<td>
											<a href=\"items_edit.php?id_item=$id\">
											<img src=\"images/icon_edit.png\" alt=\"Editar\" class=\"help\" title=\"Editar\"></a>
											<a href=\"javascript:void(0);\" onclick=\"confirmar($id,'" . addslashes($title) . "');\">
											<img src=\"images/icon_delete.png\" alt=\"Excluir\" class=\"help\" title=\"Excluir\"></a>
											</td>
										</tr>";
								}
								echo "</tbody>
								</table>";
								?>
                            </div>
					</form>
				</div>
			</div>
			<?php
				}
			?>
            <br class="clear"/>

            </div>
		
            <br class="clear"/>
		
		
		<!-- Begin footer -->
		<?php include("footer.php"); ?>
		<!-- End footer -->
        
	</div>
	<!-- End content -->
</div>
</body>
</html>
<?php
}else{
	header("Location: login.php");
}
?>