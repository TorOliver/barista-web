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
	if (confirm("Tem certeza que deseja excluir o servico '"+title+"'?")){
		location.href="serv.php?action=excluir&id="+id;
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
            
            <?php
				if(!isset($_REQUEST["action"])){
                    $action = "null";
                }else{
                    $action = $_REQUEST["action"];
                }
				if($action=="excluir"){
					$id=$_REQUEST["id"];
					$folder="../images/main_serv/";
					
					$sql=mysql_query("SELECT image FROM h_home_content WHERE id='$id'");
					while($row=mysql_fetch_array($sql)){
						$image=$row['image'];
					}
					
					if(is_file($folder.$image)){
						unlink($folder.$image);
					}
					
					mysql_query("DELETE FROM h_home_content WHERE id='$id'");
                    
                    // -- INICIO LOG -- //
                    $log_rows = $_SESSION["log_limit"];
                    $now  = date("d-m-Y H:i:s");
                    $usr = $_SESSION['name'];
                    $msg = "Registro deletado da &aacute;rea de Servi&ccedil;os.";
                    mysql_query("INSERT INTO h_log (id, content, date, user) VALUES ('', '$msg', '$now', '$usr')");
                    $last = mysql_insert_id();
                    $lmt = $last-$log_rows;
                    mysql_query("DELETE FROM h_log WHERE id='$lmt'");
                    // -- FIM LOG -- //

				}
				
            	$sql=mysql_query("SELECT * FROM h_home_content ORDER BY title ASC");
				$nrows=@mysql_num_rows($sql);
				
				if($nrows==0){
                ?>
					<div class="alert_error">
						<p>
							<img src="images/icon_error.png" alt="delete" class="mid_align" />
							Nenhum servi&ccedil;o cadastrado.
						</p>
					</div>
                <?php
				}else{
                ?>
			
            <div class="onecolumn">
				<div class="header">
					<span>Editar Servi&ccedil;os</span>
				</div>
				<br class="clear" />
				<div class="content">
					<form id="form_data" name="form_data" action="" method="post">
						<table class="data" width="100%" cellpadding="0" cellspacing="0">
							<thead>
								<tr>
                                    <th style="width:75%">T&iacute;tulo</th>
									<th style="width:25%">A&ccedil;&atilde;o</th>
								</tr>
							</thead>
							<tbody>
                            	<?php 
                                	while($row=mysql_fetch_array($sql)){
										$id=$row['id'];
										$title=$row['title'];
                                        $titdec=utf8_encode($title);
										echo "<tr>
												<td>$titdec</td>
												<td>
													<a href=\"serv_edit.php?id_serv=$id\">
													<img src=\"images/icon_edit.png\" alt=\"Editar\" class=\"help\" title=\"Editar\">		
													</a>
												</td>
											</tr>";
									}
								?>
								
							</tbody>
						</table>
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