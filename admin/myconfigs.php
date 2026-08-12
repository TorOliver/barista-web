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
<div id='ajax' style="background:url(images/cbox_setting_ajax.png) center no-repeat #ffffff; height:335px; width:480px; padding:30px 10px;">
<?php 
							if(!isset($_GET['action'])){
								$result=mysql_query("SELECT * FROM h_users WHERE id ='".$_SESSION["usr_id"]."'");
								while($row=mysql_fetch_array($result)){
									$name=$row['name'];
									$user=$row['login'];
									$pass=$row['password'];
									$email=$row['email'];
								}
						?>
                    	<form name="form" method="post" action="?action=editcfg" onSubmit="return validate()">
						<p>
							<label>Login:</label><br/>
							<input type="text" id="text_input1" name="login" maxlength="20" style="width:300px;" value="<?php echo $user; ?>"  />
						</p>
						<br/>
                        <p>
							<label>Nome:</label><br/>
							<input type="text" id="text_input1" name="name" maxlength="20" style="width:300px;" value="<?php echo $name; ?>"  />
						</p>
						<br/>
                        <p>
							<label>E-mail:</label><br/>
							<input type="text" id="text_input1" name="email" style="width:300px;text-transform:lowercase;" value="<?php echo $email; ?>" />
						</p>
                        <br/>
						<p>
							<label>Senha:</label><br/>
							<input type="password" id="text_input1" name="password" style="width:300px;" value="<?php echo $pass; ?>" />
						</p>
						<br/>
                        <br/>
						<p>
							<input type="submit" id="btn_modal" value="Editar"/>
						</p>
                        </form>
                        <?php
							}
						?>
</div>
<?php
}else{
	header("Location: login.php");
}
?>