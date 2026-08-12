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
            <?php
                if(isset($_GET["show"])){ $active=$_GET["show"]; } else { $active = ''; }
                if(isset($_GET["id_promo"])){ $id=$_GET["id_promo"]; } else { $id = ''; }
								
				if(($active==1 || $active==0) && $id != ''){
                    mysql_query("UPDATE `a2492840_db`.`h_promo` SET `show` = '$active' WHERE `h_promo`.`id` ='$id';");
                    //echo "<script>location.href='promo.php'</script>";
                 }
                
            	$sql=mysql_query("SELECT * FROM h_promo ORDER BY id desc");
				$nrows=@mysql_num_rows($sql);
				
				if($nrows==0){
					echo "
					<div class=\"alert_error\">
						<p>
							<img src=\"images/icon_error.png\" alt=\"delete\" class=\"mid_align\">
							Nenhuma promo&ccedil;&atilde;o cadastrada.
						</p>
					</div>";
				}
				if($nrows>0){
			?>
            <div class="onecolumn">
				<div class="header">
					<span>Promo&ccedil;&otilde;es Cadastradas</span>
				</div>
				<br class="clear" />
				<div class="content">
					<form id="form_data" name="form_data" action="" method="post">
						<table class="data" width="100%" cellpadding="0" cellspacing="0">
							<thead>
								<tr>
                                    <th style="width:5%">Status</th>
                                    <th style="width:70%">T&iacute;tulo</th>
									<th style="width:25%">A&ccedil;&atilde;o</th>
								</tr>
							</thead>
							<tbody>
                            	<?php
                                $qry=mysql_query("SELECT * FROM h_promo");
                                while($row=mysql_fetch_array($qry)){
	                            ?>
                                        <tr>
                                        <td align="center">
                                <?php if($row["show"]==1){ ?>
                                        <img src="images/active.png" alt="Promo&ccedil;&atilde;o ativa" class="help" title="Promo&ccedil;&atilde;o ativa." />
                                <?php
                                        $show=0;
	                            } else { ?>
                                       <img src="images/inactive.png" alt="Promo&ccedil;&atilde;o inativa" class="help" title="Promo&ccedil;&atilde;o inativa." />
                                <?php
                                       $show=1;
	                            }
                                ?></td>
												<td><?php echo utf8_encode($row["title"]); ?></td>
											
												<td>
													<a href="promo_edit.php?id_promo=<?php echo $row["id"]; ?>">
													<img src="images/icon_edit.png" alt="Visualizar ou Editar" class="help" title="Editar esta promo&ccedil;&atilde;o." />		
													</a>
                                                	<a href="promo.php?id_promo=<?php echo $row["id"]; ?>&show=<?php echo $show; ?>">
													<img src="images/refresh.png" alt="Ativar / Desativar" class="help" title="Ativar / Desativar esta promo&ccedil;&atilde;o." />		
													</a>
												</td>
											</tr>
                                <?php
									}
								?>
								
							</tbody>
						</table>
						<div id="chart_wrapper" class="chart_wrapper"></div>
					<!-- End bar chart table-->
					</form>
					
				</div>
			</div>
            <!-- TABELA -->
			<?php
				}
			?>
			<br class="clear"/>
            
			
		</div>
		
		<br class="clear"/><br class="clear"/>
		
		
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