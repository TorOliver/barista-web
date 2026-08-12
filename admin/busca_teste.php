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
            
            	$sql=mysql_query("SELECT * FROM h_search ORDER BY name ASC");
				$nrows=@mysql_num_rows($sql);
				
				if($nrows==0){
                ?>
					<div class="alert_error">
						<p>
							<img src="images/icon_error.png" alt="delete" class="mid_align" />
							Nenhuma pessoa cadastrada.
						</p>
					</div>
                <?php
				}else{
                ?>
			
            <div class="onecolumn">
				<div class="header">
					<span>Teste de Busca</span>
				</div>
				<br class="clear" />
				<div class="content">
                    <!-- INPUT DE PESQUISA -->
                    <label>Pesquisar:</label><br/>
                    <input type="text" name="nome" style="width:300px" onkeyup="carregaAjax('pagina', 'busca.php?valor=' + this.value)" />
                    <!-- UM FORM? -->
					<form id="form_data" name="form_data" action="" method="post">
                            <div id="pagina"> <!-- POR ESTAR DENTRO DA DIV PAGINA, SE HOUVER PESQUISA, SUBSTITUI O CONTEÚDO -->
                            <!-- EXIBE OS DADOS PELA PRIMEIRA VEZ -->
                            <?php
                            $conexao=mysql_connect("mysql5.000webhost.com","a7905356_sigusr","wild3108") or die ("Connection attempt error!");
                            mysql_select_db("a7905356_sigdb") or die ("Database connection error!");

                            echo "<br /><br />
                                <table class=\"data\" width=\"100%\" cellpadding=\"0\" cellspacing=\"0\">
                                    <thead>
                                        <tr>
                                            <th style=\"width:10%\">ID</th>
                                            <th style=\"width:90%\">Nome</th>
                                        </tr>
                                    </thead>
                                    <tbody>";
    
                            $resultado=mysql_query("SELECT * FROM h_search") or die (mysql_error());
                            while($row=mysql_fetch_array($resultado)){
                                $id=$row['id'];
                                $title=utf8_encode($row['name']);
                                echo "<tr>
                                        <td>$id</td>
                                        <td>$title</td>
                                </tr>";
                            }
                                echo "</tbody>
                                </table>";

                            mysql_close($conexao);
                            ?>
                            <!-- EXIBE OS DADOS PELA PRIMEIRA VEZ -->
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