<?php
//Iniciando a sessão
include("config.php");
if($_SESSION['online'] == 1){
	$sql = mysql_query("SELECT * FROM h_users WHERE id = ".$_SESSION['usr_id']);
	if(mysql_num_rows($sql)){
		$user = mysql_fetch_array($sql);
        $usr = $user[1];
        $_SESSION['name'] = $usr;
?>
<?php
	include 'config.php';
?>
            <div class="onecolumn">
				<div class="header">
					<span style="cursor: n-resize;">Registro de A&ccedil;&otilde;es</span>
				</div>
				<br class="clear" />
				<div style="display: block;" class="content">
					<form id="form_data" name="form_data" action="" method="post">
						<table class="data" cellpadding="0" cellspacing="0" width="100%">
							<thead>
                            <!-- Table Head begin -->
								<tr>
									<th style="width: 10px;">ID</th>
									<th style="width: 55%;">A&ccedil;&atilde;o</th>
									<th style="width: 20%;">Data</th>
									<th style="width: 20%;">Usu&aacute;rio</th>
								</tr>
                            <!-- Table Head end -->
							</thead>
							<tbody>
                            <?php
                            $sql=mysql_query("SELECT * FROM h_log ORDER BY id DESC") or die(mysql_error());
                            while($row=mysql_fetch_array($sql)){
                                $id=$row['id'];
                                $content=$row['content'];
                                $date=$row['date'];
                                $user=$row['user'];
                            ?>
                            <!-- Row begin -->
								<tr>
									<td><?php echo $id ?></td>
									<td><?php echo $content ?></td>
									<td><?php echo $date ?></td>
									<td><?php echo $user ?></td>
								</tr>
                            <?php
                            }
                            ?>
                            <!-- Row end -->
							</tbody>
						</table>
					<!-- End bar chart table-->
					</form>
				</div>
			</div>
<?php
    }
}else{
	header("Location: login.php");
}
?>