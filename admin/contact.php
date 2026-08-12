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
function confirmar(id,subject){
    //var subenc = utf8_enc(subject);
    //var subenc = encodeURIComponent(subject);
	if (confirm("Tem certeza que deseja excluir a mensagem '"+subject+"'?")){
		location.href="contact.php?action=excluir&id="+id;
	}
}
</script>

<link href="../lightbox/css/lightbox.css" rel="stylesheet" />
<script src="../lightbox/js/lightbox.js"></script>

<link rel="stylesheet" href="css/colorbox.css" />
<script src="colorbox/jquery.colorbox.js"></script>
<script>
$(document).ready(function(){
//Examples of how to assign the ColorBox event to elements
  $(".ajax").colorbox();
});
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
					
					mysql_query("DELETE FROM h_contact WHERE id='$id'");
                    
                    // -- INICIO LOG -- //
                    $log_rows = $_SESSION["log_limit"];
                    $now  = date("d-m-Y H:i:s");
                    $usr = $_SESSION['name'];
                    $msg = "Mensagem deletada da &aacute;rea de Contato.";
                    mysql_query("INSERT INTO h_log (id, content, date, user) VALUES ('', '$msg', '$now', '$usr')");
                    $last = mysql_insert_id();
                    $lmt = $last-$log_rows;
                    mysql_query("DELETE FROM h_log WHERE id='$lmt'");
                    // -- FIM LOG -- //

				}
				
            	$sql=mysql_query("SELECT * FROM h_contact ORDER BY id ASC");
				$nrows=@mysql_num_rows($sql);
				
				if($nrows==0){
                ?>
					<div class="alert_error">
						<p>
							<img src="images/icon_error.png" alt="delete" class="mid_align" />
							Nenhuma mensagem enviada.
						</p>
					</div>
                <?php
				}else{
                ?>
			
            <div class="onecolumn">
				<div class="header">
					<span>Mensagens de Contato Enviadas</span>
				</div>
				<br class="clear" />
				<div class="content">
                <label>Legenda:</label>
                <br class="clear" />
                <img src="images/icon_readed.png" alt="Mensagem lida" class="help" title="Mensagem lida." />&nbsp; Mensagem lida
                <br class="clear" />
                <img src="images/icon_new.png" alt="Mensagem não lida" class="help" title="Mensagem não lida." />&nbsp; Mensagem nova
                 <br class="clear" /> <br class="clear" />
					<form id="form_data" name="form_data" action="" method="post">
						<table class="data" width="100%" cellpadding="0" cellspacing="0">
							<thead>
								<tr>
                                    <th style="width:3%"></th>
                                    <th style="width:30%">Nome</th>
                                    <th style="width:27%">Assunto</th>
                                    <th style="width:25%">Data</th>
									<th style="width:15%">A&ccedil;&atilde;o</th>
								</tr>
							</thead>
							<tbody>
                            	<?php
                                    $qry=mysql_query("SELECT * FROM h_contact ORDER BY id ASC") or die(mysql_error());
                                	while($row=mysql_fetch_array($qry)){
										$id=$row['id'];
										$name=utf8_encode($row['name']);
                                        $subject=utf8_encode($row['subject']);
                                        $date=$row['date'];
                                        $status=$row["readed"];
                                        ?>
                                        <tr><td><?php 
                                        if($status==1){ ?>
                                            <img src="images/icon_readed.png" alt="Mensagem lida" class="help" title="Mensagem lida." />
                                        <?php
                                        } else { ?>
                                            <img src="images/icon_new.png" alt="Mensagem não lida" class="help" title="Mensagem não lida." />
                                        <?php
                                        }
                                         ?></td>
										<td><?php echo $name ?></td>
                                        <td><?php echo $subject ?></td>
                                        <td><?php echo $date ?></td>
											
												<td>
                                                    <a class='ajax' href="contact_read.php?id_msg=<?php echo $id; ?>" title="<?php echo $subject ?>">
													<img src="images/message_read.png" alt="Ler" class="help" title="Ler esta mensagem." />		
													</a>
                                                    <?php echo "<a href=\"javascript:void(0);\" onclick=\"confirmar($id,'$subject');\">"; ?>
                                                    &nbsp;<img src="images/message_delete.png" alt="Excluir" class="help" title="Excluir Mensagem." />	
													</a>
												</td>
											</tr>
                                <?php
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